<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketStatusLog extends Model
{
    protected $fillable = [
        'ticket_id',
        'old_status',
        'new_status',
        'on_hold_reason',
        'note',
        'changed_by',
        'changed_at',
    ];

    protected function casts(): array
    {
        return [
            'changed_at' => 'datetime',
        ];
    }

    public const HOLD_REASONS = [
        'waiting_for_parts' => 'Waiting for Parts',
        'waiting_for_vendor' => 'Waiting for Vendor',
        'waiting_for_user' => 'Waiting for User',
        'waiting_for_approval' => 'Waiting for Approval',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function changedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function getHoldReasonLabelAttribute(): string
    {
        return self::HOLD_REASONS[$this->on_hold_reason] ?? $this->on_hold_reason ?? '-';
    }
}
