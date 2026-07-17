<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Models\TicketReporter;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Notifications\Notification;

class NewTicketNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Ticket $ticket,
        public ?TicketReporter $reporter = null,
        public ?User $creator = null,
    ) {
        $this->ticket->loadMissing(['category', 'creator']);
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): Mailable
    {
        $ticket = $this->ticket;
        $reporterName = $this->reporterName();
        $reporterEmail = $this->reporterEmail();

        // MailChannel does not inject "To" when toMail() returns a Mailable —
        // the address must be set on the mailable itself.
        return (new class($ticket, $reporterName, $reporterEmail) extends Mailable
        {
            public function __construct(
                public Ticket $ticket,
                public string $reporterName,
                public string $reporterEmail,
            ) {}

            public function envelope(): Envelope
            {
                return new Envelope(
                    subject: '[IT Helpdesk] Ticket Baru #'.$this->ticket->ticket_number,
                );
            }

            public function content(): Content
            {
                return new Content(view: 'emails.new-ticket-admin');
            }
        })->to($notifiable->email);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'ticket_id' => $this->ticket->id,
            'ticket_number' => $this->ticket->ticket_number,
            'title' => $this->ticket->title,
            'priority' => $this->ticket->priority,
            'reporter_name' => $this->reporterName(),
            'reporter_email' => $this->reporterEmail(),
            'category' => $this->ticket->category->name ?? '-',
        ];
    }

    private function reporterName(): string
    {
        if ($this->reporter) {
            return $this->reporter->full_name;
        }

        $creator = $this->creator ?? $this->ticket->creator;

        return $creator?->name ?? 'Internal User';
    }

    private function reporterEmail(): string
    {
        if ($this->reporter) {
            return $this->reporter->email;
        }

        $creator = $this->creator ?? $this->ticket->creator;

        return $creator?->email ?? '-';
    }
}
