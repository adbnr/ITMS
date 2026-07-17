<?php

namespace App\Services;

use App\Mail\TicketAssignedMail;
use App\Mail\TicketCommentMail;
use App\Mail\TicketStatusChangedMail;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\TicketStatusLog;
use App\Models\User;
use App\Notifications\NewTicketNotification;
use App\Repositories\Contracts\TicketRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class TicketService
{
    public const SLA_HOURS = [
        'Critical' => 4,
        'High' => 8,
        'Medium' => 24,
        'Low' => 48,
    ];

    public function __construct(private
        TicketRepositoryInterface $ticketRepo,
    ) {
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->ticketRepo->getFiltered($filters, $perPage);
    }

    public function listActive(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->ticketRepo->getActive($filters, $perPage);
    }

    public function listHistory(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->ticketRepo->getHistory($filters, $perPage);
    }

    public function create(array $data, User $creator): Ticket
    {
        return DB::transaction(function () use ($data, $creator) {
            $data['ticket_number'] = Ticket::generateTicketNumber();
            $data['user_id'] = $creator->id;
            $data['status'] = 'Open';
            $data['sla_deadline'] = $this->calculateSlaDeadline($data['priority'] ?? 'Medium');

            $assigneeId = $data['assigned_to'] ?? null;

            $ticket = $this->ticketRepo->create($data);

            $this->logStatusChange($ticket, null, 'Open', null, null, $creator->id);

            $this->notifyAdminsOfNewTicket($ticket, $creator);

            if ($assigneeId) {
                $this->sendAssignmentEmail($ticket, (int) $assigneeId);
            }

            return $ticket;
        });
    }

    public function update(Ticket $ticket, array $data): Ticket
    {
        return DB::transaction(function () use ($ticket, $data) {
            if (isset($data['priority']) && $data['priority'] !== $ticket->priority) {
                $data['sla_deadline'] = $this->calculateSlaDeadline($data['priority']);
            }

            $oldStatus = $ticket->status;
            $newStatus = $data['status'] ?? $oldStatus;
            $oldAssigneeId = $ticket->assigned_to;
            $newAssigneeId = array_key_exists('assigned_to', $data)
                ? $data['assigned_to']
                : $oldAssigneeId;

            if ($newStatus === 'Resolved' && $oldStatus !== 'Resolved') {
                $data['resolved_at'] = now();
            }

            // Handle On Hold exit: accumulate hold minutes
            if ($oldStatus === 'On Hold' && $newStatus !== 'On Hold') {
                $data['total_hold_minutes'] = $ticket->total_hold_minutes
                    + ($ticket->on_hold_at ? now()->diffInMinutes($ticket->on_hold_at) : 0);
                $data['on_hold_at'] = null;
                $data['on_hold_reason'] = null;
                $data['on_hold_note'] = null;
            }

            $updated = $this->ticketRepo->update($ticket, $data);

            // Log + email if status changed
            if ($newStatus !== $oldStatus) {
                $changedBy = auth()->id();
                $this->logStatusChange(
                    $updated, $oldStatus, $newStatus,
                    $data['on_hold_reason'] ?? null,
                    $data['on_hold_note'] ?? null,
                    $changedBy
                );
                $this->sendStatusChangeEmail($updated, $oldStatus, $newStatus, $data['on_hold_note'] ?? null, $changedBy);
            }

            // Email newly assigned staff when assignee changes via edit form
            if ($newAssigneeId && (int) $newAssigneeId !== (int) ($oldAssigneeId ?? 0)) {
                $this->sendAssignmentEmail($updated, (int) $newAssigneeId);
            }

            return $updated;
        });
    }

    public function assign(Ticket $ticket, int $userId): Ticket
    {
        return DB::transaction(function () use ($ticket, $userId) {
            $oldStatus = $ticket->status;
            $newStatus = $oldStatus === 'Open' ? 'In Progress' : $oldStatus;

            $updated = $this->ticketRepo->update($ticket, [
                'assigned_to' => $userId,
                'status' => $newStatus,
            ]);

            if ($newStatus !== $oldStatus) {
                $this->logStatusChange($updated, $oldStatus, $newStatus, null, null, auth()->id());
                $this->sendStatusChangeEmail($updated, $oldStatus, $newStatus, null, auth()->id());
            }

            $this->sendAssignmentEmail($updated, $userId);

            return $updated;
        });
    }

    public function hold(Ticket $ticket, string $reason, ?string $note = null): Ticket
    {
        return DB::transaction(function () use ($ticket, $reason, $note) {
            $oldStatus = $ticket->status;

            $updated = $this->ticketRepo->update($ticket, [
                'status' => 'On Hold',
                'on_hold_reason' => $reason,
                'on_hold_note' => $note,
                'on_hold_at' => now(),
            ]);

            $this->logStatusChange($updated, $oldStatus, 'On Hold', $reason, $note, auth()->id());
            $this->sendStatusChangeEmail($updated, $oldStatus, 'On Hold', $note, auth()->id());

            return $updated;
        });
    }

    public function resume(Ticket $ticket): Ticket
    {
        return DB::transaction(function () use ($ticket) {
            // Accumulate hold minutes
            $holdMinutes = $ticket->on_hold_at ? now()->diffInMinutes($ticket->on_hold_at) : 0;
            $totalHold = ($ticket->total_hold_minutes ?? 0) + $holdMinutes;

            $updated = $this->ticketRepo->update($ticket, [
                'status' => 'In Progress',
                'total_hold_minutes' => $totalHold,
                'on_hold_at' => null,
                'on_hold_reason' => null,
                'on_hold_note' => null,
            ]);

            $this->logStatusChange($updated, 'On Hold', 'In Progress', null, null, auth()->id());
            $this->sendStatusChangeEmail($updated, 'On Hold', 'In Progress', null, auth()->id());

            return $updated;
        });
    }

    public function addComment(Ticket $ticket, array $data, User $user): TicketComment
    {
        $comment = $ticket->comments()->create([
            'user_id' => $user->id,
            'body' => $data['body'],
            'is_internal' => $data['is_internal'] ?? false,
        ]);

        // Send email for public comments only
        if (! ($data['is_internal'] ?? false)) {
            $this->sendCommentEmail($ticket, $comment, $user);
        }

        return $comment;
    }

    public function resolve(Ticket $ticket, string $resolutionNote): Ticket
    {
        return DB::transaction(function () use ($ticket, $resolutionNote) {
            $oldStatus = $ticket->status;
            $data = [
                'status' => 'Resolved',
                'resolved_at' => now(),
                'resolution_note' => $resolutionNote,
            ];

            // If was On Hold, accumulate hold time
            if ($oldStatus === 'On Hold' && $ticket->on_hold_at) {
                $data['total_hold_minutes'] = ($ticket->total_hold_minutes ?? 0) + now()->diffInMinutes($ticket->on_hold_at);
                $data['on_hold_at'] = null;
                $data['on_hold_reason'] = null;
                $data['on_hold_note'] = null;
            }

            $updated = $this->ticketRepo->update($ticket, $data);

            $this->logStatusChange($updated, $oldStatus, 'Resolved', null, null, auth()->id());
            $this->sendStatusChangeEmail($updated, $oldStatus, 'Resolved', $resolutionNote, auth()->id());

            return $updated;
        });
    }

    public function close(Ticket $ticket, User $closedBy): Ticket
    {
        return DB::transaction(function () use ($ticket, $closedBy) {
            $oldStatus = $ticket->status;

            $data = [
                'status' => 'Closed',
                'closed_by' => $closedBy->id,
            ];

            // If was On Hold, accumulate hold time
            if ($oldStatus === 'On Hold' && $ticket->on_hold_at) {
                $data['total_hold_minutes'] = ($ticket->total_hold_minutes ?? 0) + now()->diffInMinutes($ticket->on_hold_at);
                $data['on_hold_at'] = null;
                $data['on_hold_reason'] = null;
                $data['on_hold_note'] = null;
            }

            $updated = $this->ticketRepo->update($ticket, $data);

            $this->logStatusChange($updated, $oldStatus, 'Closed', null, null, $closedBy->id);
            $this->sendStatusChangeEmail($updated, $oldStatus, 'Closed', null, $closedBy->id);

            return $updated;
        });
    }

    public function delete(Ticket $ticket): bool
    {
        $ticket->load(['comments.attachments', 'attachments']);

        $this->deleteAttachmentFiles($ticket->attachments);
        $ticket->comments->each(fn ($comment) => $this->deleteAttachmentFiles($comment->attachments));

        return DB::transaction(fn () => $ticket->forceDelete());
    }

    private function deleteAttachmentFiles($attachments): void
    {
        foreach ($attachments as $attachment) {
            try {
                Storage::disk('public')->delete($attachment->file_path);
            } catch (\Throwable $e) {
                Log::warning('Failed to delete attachment file: ' . $e->getMessage());
            }
        }
    }

    // ─── SLA Helpers ──────────────────────────────────

    public function calculateSlaDeadline(string $priority): \DateTimeInterface
    {
        $hours = self::SLA_HOURS[$priority] ?? 24;
        return now()->addHours($hours);
    }

    public function getSlaPerformance(string $dateFrom = null, string $dateTo = null): array
    {
        $query = Ticket::query()
            ->whereIn('status', ['Resolved', 'Closed'])
            ->when($dateFrom, fn($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($dateTo, fn($q, $v) => $q->whereDate('created_at', '<=', $v));

        $total = (clone $query)->count();
        $metSla = (clone $query)->whereRaw('resolved_at <= DATE_ADD(sla_deadline, INTERVAL total_hold_minutes MINUTE)')->count();
        $breached = $total - $metSla;

        return [
            'total' => $total,
            'met_sla' => $metSla,
            'breached_sla' => $breached,
            'compliance_rate' => $total > 0 ? round(($metSla / $total) * 100, 2) : 0,
        ];
    }

    // ─── Private Helpers ──────────────────────────────

    private function logStatusChange(Ticket $ticket, ?string $old, string $new, ?string $reason, ?string $note, ?int $changedBy): void
    {
        TicketStatusLog::create([
            'ticket_id' => $ticket->id,
            'old_status' => $old,
            'new_status' => $new,
            'on_hold_reason' => $reason,
            'note' => $note,
            'changed_by' => $changedBy,
            'changed_at' => now(),
        ]);
    }

    private function notifyAdminsOfNewTicket(Ticket $ticket, User $creator): void
    {
        $adminsAndManagers = User::query()
            ->where('is_active', true)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->where('id', '!=', $creator->id)
            ->whereHas('roles', function ($q) {
                $q->whereIn('slug', ['admin', 'manager']);
            })
            ->get();

        if ($adminsAndManagers->isEmpty()) {
            return;
        }

        $this->sendMailSafely(function () use ($ticket, $creator, $adminsAndManagers) {
            Notification::send(
                $adminsAndManagers,
                new NewTicketNotification($ticket, null, $creator)
            );
        });
    }

    private function sendAssignmentEmail(Ticket $ticket, int $userId): void
    {
        $assignee = User::find($userId);

        if (! $assignee || empty($assignee->email)) {
            return;
        }

        $this->sendMailSafely(
            fn () => Mail::to($assignee->email)->send(new TicketAssignedMail($ticket, $assignee))
        );
    }

    private function sendStatusChangeEmail(Ticket $ticket, string $oldStatus, string $newStatus, ?string $note, ?int $changedBy): void
    {
        $changedByName = $changedBy ? User::find($changedBy)?->name : null;
        $recipientEmail = $this->getRecipientEmail($ticket);

        if (! $recipientEmail) {
            return;
        }

        $this->sendMailSafely(function () use ($ticket, $oldStatus, $newStatus, $note, $changedByName, $recipientEmail) {
            Mail::to($recipientEmail)->send(
                new TicketStatusChangedMail($ticket, $oldStatus, $newStatus, $note, $changedByName)
            );
        });
    }

    private function sendCommentEmail(Ticket $ticket, TicketComment $comment, User $commenter): void
    {
        $recipientEmail = $this->getRecipientEmail($ticket);

        // Don't send if commenter is the same as recipient
        if ($recipientEmail && $commenter->email !== $recipientEmail) {
            $this->sendMailSafely(fn () => Mail::to($recipientEmail)->send(new TicketCommentMail($ticket, $comment)));
        }
    }

    private function getRecipientEmail(Ticket $ticket): ?string
    {
        // Public ticket: send to reporter email
        if ($ticket->reporter_id && $ticket->reporter) {
            return $ticket->reporter->email;
        }

        // Internal ticket: send to creator
        if ($ticket->user_id && $ticket->creator) {
            return $ticket->creator->email;
        }

        return null;
    }

    private function sendMailSafely(callable $callback): void
    {
        try {
            $callback();
        } catch (\Throwable $e) {
            Log::warning('Failed to send ticket email: ' . $e->getMessage());
        }
    }
}
