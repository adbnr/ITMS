<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ticket_number',
        'title',
        'description',
        'category_id',
        'priority',
        'status',
        'user_id',
        'reporter_id',
        'assigned_to',
        'sla_deadline',
        'on_hold_reason',
        'on_hold_note',
        'on_hold_at',
        'total_hold_minutes',
        'resolved_at',
        'resolution_note',
        'closed_by',
        'ip_address',
        'user_agent',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'sla_deadline' => 'datetime',
            'on_hold_at' => 'datetime',
            'resolved_at' => 'datetime',
            'total_hold_minutes' => 'integer',
        ];
    }

    // ─── Relationships ─────────────────────────────────

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class , 'user_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class , 'assigned_to');
    }

    public function closedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class , 'closed_by');
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(TicketReporter::class , 'reporter_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TicketComment::class);
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class , 'attachable');
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class , 'related_ticket_id');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(TicketStatusLog::class)->orderByDesc('changed_at');
    }

    // ─── Scopes ─────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['Open', 'In Progress', 'On Hold']);
    }

    public function scopeHistory($query)
    {
        return $query->whereIn('status', ['Resolved', 'Closed']);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'Open');
    }

    public function scopeOnHold($query)
    {
        return $query->where('status', 'On Hold');
    }

    public function scopePublic($query)
    {
        return $query->where('source', 'public');
    }

    public function scopeOverdue($query)
    {
        return $query->whereNotNull('sla_deadline')
            ->whereRaw('DATE_ADD(sla_deadline, INTERVAL total_hold_minutes MINUTE) < ?', [now()])
            ->whereNotIn('status', ['Resolved', 'Closed', 'On Hold']);
    }

    public function scopeByPriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    // ─── Helpers ────────────────────────────────

    public function isOverdue(): bool
    {
        if (! $this->sla_deadline || in_array($this->status, ['Resolved', 'Closed', 'On Hold'])) {
            return false;
        }

        return $this->getEffectiveSlaDeadline()->isPast();
    }

    public function isOnHold(): bool
    {
        return $this->status === 'On Hold';
    }

    public function getEffectiveSlaDeadline(): \DateTimeInterface
    {
        if (! $this->sla_deadline) {
            return now();
        }

        return $this->sla_deadline->copy()->addMinutes($this->total_hold_minutes ?? 0);
    }

    public function getHoldReasonLabel(): string
    {
        return TicketStatusLog::HOLD_REASONS[$this->on_hold_reason] ?? $this->on_hold_reason ?? '-';
    }

    public function getAllStatuses(): array
    {
        return ['Open', 'In Progress', 'On Hold', 'Resolved', 'Closed'];
    }

    public static function generateTicketNumber(): string
    {
        $date = now()->format('Ymd');
        $lastTicket = static::where('ticket_number', 'like', "TKT-{$date}-%")
            ->orderByDesc('ticket_number')
            ->first();

        $sequence = $lastTicket
            ? (int)substr($lastTicket->ticket_number, -4) + 1
            : 1;

        return sprintf('TKT-%s-%04d', $date, $sequence);
    }
}
