<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Models\TicketReporter;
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
        public TicketReporter $reporter,
    ) {
        $this->ticket->loadMissing('category');
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): Mailable
    {
        return new class($this->ticket, $this->reporter) extends Mailable
        {
            public function __construct(
                public Ticket $ticket,
                public TicketReporter $reporter,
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
        };
    }

    public function toArray(object $notifiable): array
    {
        return [
            'ticket_id' => $this->ticket->id,
            'ticket_number' => $this->ticket->ticket_number,
            'title' => $this->ticket->title,
            'priority' => $this->ticket->priority,
            'reporter_name' => $this->reporter->full_name,
            'reporter_email' => $this->reporter->email,
            'category' => $this->ticket->category->name ?? '-',
        ];
    }
}
