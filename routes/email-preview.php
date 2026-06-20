<?php

use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketReporter;
use Illuminate\Support\Facades\Route;

Route::get('/__preview-email/{type}', function (string $type) {
    // Try real data first, fallback to dummy
    $ticket = Ticket::with('category')->first();

    if (! $ticket) {
        $category = Category::first();
        $ticket = new Ticket([
            'ticket_number' => 'TKT-20250619-001',
            'title' => 'Laptop tidak bisa booting',
            'priority' => 'High',
            'status' => 'Open',
            'sla_deadline' => now()->addHours(8),
            'category_id' => $category?->id,
        ]);
        $ticket->setRelation('category', $category ?? new Category(['name' => 'Hardware']));
    }

    $reporter = TicketReporter::first();
    if (! $reporter) {
        $reporter = new TicketReporter([
            'full_name' => 'Ahmad Faisal',
            'email' => 'ahmad@example.com',
            'nik' => '1234567890',
            'whatsapp' => '08123456789',
        ]);
    }

    $trackingUrl = '#';

    if ($type === 'reporter') {
        return view('emails.ticket-created', compact('ticket', 'reporter', 'trackingUrl'));
    }

    if ($type === 'admin') {
        return view('emails.new-ticket-admin', compact('ticket', 'reporter'));
    }

    return 'Invalid type. Use /__preview-email/reporter or /__preview-email/admin';
})->middleware('web');
