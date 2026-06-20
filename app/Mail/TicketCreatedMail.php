<?php

namespace App\Mail;

use App\Models\Ticket;
use App\Models\TicketReporter;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Ticket $ticket,
        public TicketReporter $reporter,
        public string $trackingUrl,
    ) {
        $this->ticket->loadMissing('category');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[IT Helpdesk] Ticket #'.$this->ticket->ticket_number.' — Laporan Diterima',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket-created',
        );
    }
}
