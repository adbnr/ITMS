<?php

namespace App\Console\Commands;

use App\Mail\TicketAssignedMail;
use App\Mail\TicketCommentMail;
use App\Mail\TicketCreatedMail;
use App\Mail\TicketStatusChangedMail;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\TicketReporter;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class TestEmails extends Command
{
    protected $signature = 'app:test-emails {email}';
    protected $description = 'Send test emails to specified address';

    public function handle(): int
    {
        $email = $this->argument('email');

        $this->info("Testing all email types to: {$email}");
        $this->newLine();

        // Get or create test data
        $category = Category::first();
        $user = User::first();
        $assignee = User::where('id', '!=', $user->id)->first();

        if (! $category || ! $user || ! $assignee) {
            $this->error('Insufficient test data. Please run seeders first.');

            return self::FAILURE;
        }

        // Create test ticket
        $ticket = Ticket::create([
            'ticket_number' => Ticket::generateTicketNumber(),
            'title' => 'Test Email Notification',
            'description' => 'Ini adalah ticket untuk testing email notification.',
            'category_id' => $category->id,
            'priority' => 'Medium',
            'status' => 'Open',
            'user_id' => $user->id,
            'sla_deadline' => now()->addHours(24),
        ]);

        $this->info("✓ Test ticket created: {$ticket->ticket_number}");

        // 1. Ticket Created
        $this->testTicketCreated($ticket, $user, $email);

        // 2. Ticket Assigned
        $ticket->update(['assigned_to' => $assignee->id]);
        $this->testTicketAssigned($ticket, $assignee, $email);

        // 3. Status Changed - Open → In Progress
        $ticket->update(['status' => 'In Progress']);
        $this->testStatusChanged($ticket, 'Open', 'In Progress', $user, $email);

        // 4. Comment Added
        $comment = TicketComment::create([
            'ticket_id' => $ticket->id,
            'user_id' => $assignee->id,
            'body' => 'Ini adalah balasan test untuk notifikasi email. Sedang dalam pengerjaan.',
        ]);
        $this->testTicketComment($ticket, $comment, $email);

        // 5. Status Changed - In Progress → On Hold
        $ticket->update([
            'status' => 'On Hold',
            'on_hold_reason' => 'waiting_for_parts',
            'on_hold_note' => 'Menunggu sparepart dari vendor',
            'on_hold_at' => now(),
        ]);
        $this->testStatusChanged($ticket, 'In Progress', 'On Hold', $user, $email, 'Menunggu sparepart dari vendor');

        // 6. Status Changed - On Hold → Resolved
        $ticket->update([
            'status' => 'Resolved',
            'on_hold_at' => null,
            'resolved_at' => now(),
            'resolution_note' => 'Masalah telah diselesaikan setelah sparepart diterima.',
        ]);
        $this->testStatusChanged($ticket, 'On Hold', 'Resolved', $user, $email, 'Masalah telah diselesaikan setelah sparepart diterima.');

        // 7. Status Changed - Resolved → Closed
        $ticket->update([
            'status' => 'Closed',
            'closed_by' => $user->id,
        ]);
        $this->testStatusChanged($ticket, 'Resolved', 'Closed', $user, $email);

        // Cleanup
        $comment->delete();
        $ticket->forceDelete();

        $this->newLine();
        $this->info('✓ All test emails sent successfully!');
        $this->info("  Please check inbox at: {$email}");

        return self::SUCCESS;
    }

    private function testTicketCreated(Ticket $ticket, User $user, string $email): void
    {
        $this->info('  1. Sending Ticket Created Mail...');
        $reporter = new TicketReporter([
            'name' => $user->name,
            'email' => $user->email,
            'department' => 'IT Department',
        ]);

        // Generate signed tracking URL (valid for 7 days)
        $trackingUrl = URL::signedRoute('helpdesk.track.result', [
            'ticket' => $ticket->ticket_number,
        ], now()->addDays(7));

        Mail::to($email)->send(new TicketCreatedMail($ticket, $reporter, $trackingUrl));
        $this->info('     ✓ Sent');
    }

    private function testTicketAssigned(Ticket $ticket, User $assignee, string $email): void
    {
        $this->info('  2. Sending Ticket Assigned Mail...');
        Mail::to($email)->send(new TicketAssignedMail($ticket, $assignee));
        $this->info('     ✓ Sent');
    }

    private function testStatusChanged(Ticket $ticket, string $oldStatus, string $newStatus, User $user, string $email, ?string $note = null): void
    {
        $this->info("  3. Sending Status Changed Mail ({$oldStatus} → {$newStatus})...");
        Mail::to($email)->send(new TicketStatusChangedMail(
            ticket: $ticket,
            oldStatus: $oldStatus,
            newStatus: $newStatus,
            note: $note,
            changedByName: $user->name,
        ));
        $this->info('     ✓ Sent');
    }

    private function testTicketComment(Ticket $ticket, TicketComment $comment, string $email): void
    {
        $this->info('  4. Sending Ticket Comment Mail...');
        Mail::to($email)->send(new TicketCommentMail($ticket, $comment));
        $this->info('     ✓ Sent');
    }
}
