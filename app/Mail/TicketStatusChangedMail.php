<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketStatusChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Ticket $ticket,
        public string $oldStatus,
        public string $newStatus,
        public ?string $note = null,
        public ?string $changedByName = null,
    ) {
        $this->ticket->loadMissing(['category', 'assignee']);
    }

    public function envelope(): Envelope
    {
        $labels = [
            'In Progress' => 'Sedang Dikerjakan',
            'On Hold' => 'Ditunda',
            'Resolved' => 'Telah Diselesaikan',
            'Closed' => 'Ditutup',
        ];

        $label = $labels[$this->newStatus] ?? $this->newStatus;

        return new Envelope(
            subject: '[IT Helpdesk] Ticket #' . $this->ticket->ticket_number . " — {$label}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.ticket-status-changed');
    }
}
