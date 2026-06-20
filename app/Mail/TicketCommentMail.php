<?php

namespace App\Mail;

use App\Models\Ticket;
use App\Models\TicketComment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketCommentMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Ticket $ticket,
        public TicketComment $comment,
    ) {
        $this->ticket->loadMissing('category');
        $this->comment->loadMissing('user');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[IT Helpdesk] Balasan Baru — Ticket #' . $this->ticket->ticket_number,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.ticket-comment');
    }
}
