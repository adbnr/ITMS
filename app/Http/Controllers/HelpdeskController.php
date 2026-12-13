<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePublicTicketRequest;
use App\Models\Category;
use App\Models\GuideFaq;
use App\Models\GuideTip;
use App\Models\Priority;
use App\Models\Ticket;
use App\Services\HelpdeskService;
use Illuminate\Http\Request;

class HelpdeskController extends Controller
{
    public function __construct(private
        HelpdeskService $helpdeskService,
        )
    {
    }

    /**
     * Self-service helpdesk portal.
     */
    public function index()
    {
        $activeCount = Ticket::active()->count();
        $resolvedTodayCount = Ticket::whereDate('resolved_at', today())->count();
        $tips = GuideTip::active()->ordered()->limit(4)->get();
        $faqs = GuideFaq::active()->ordered()->limit(4)->get();

        return view('helpdesk.index', compact('activeCount', 'resolvedTodayCount', 'tips', 'faqs'));
    }

    /**
     * Panduan / FAQ page.
     */
    public function guide(Request $request)
    {
        $searchQuery = trim((string) $request->query('q', ''));

        $tips = GuideTip::active()->ordered()
            ->when($searchQuery !== '', function ($query) use ($searchQuery) {
                $query->where(function ($sub) use ($searchQuery) {
                    $sub->where('title', 'like', "%{$searchQuery}%")
                        ->orWhere('body', 'like', "%{$searchQuery}%");
                });
            })
            ->get();

        $faqs = GuideFaq::active()->ordered()
            ->when($searchQuery !== '', function ($query) use ($searchQuery) {
                $query->where(function ($sub) use ($searchQuery) {
                    $sub->where('question', 'like', "%{$searchQuery}%")
                        ->orWhere('answer', 'like', "%{$searchQuery}%");
                });
            })
            ->get();

        return view('helpdesk.guide', compact('tips', 'faqs', 'searchQuery'));
    }

    /**
     * Show public ticket form.
     */
    public function create()
    {
        $categories = Category::ticketCategories()->active()->get();
        $priorities = Priority::active()->ordered()->get();

        return view('helpdesk.create', compact('categories', 'priorities'));
    }

    /**
     * Handle public ticket submission.
     */
    public function store(StorePublicTicketRequest $request)
    {
        $result = $this->helpdeskService->createPublicTicket(
            $request->validated(),
            $request,
        );

        return redirect()->route('helpdesk.success', [
            'ticket' => $result['ticket']->ticket_number,
        ])->with('tracking_url', $result['tracking_url']);
    }

    /**
     * Success page after ticket submission.
     */
    public function success(Request $request)
    {
        $ticketNumber = $request->query('ticket');
        $trackingUrl = session('tracking_url');

        if (!$ticketNumber) {
            return redirect()->route('helpdesk.index');
        }

        return view('helpdesk.success', compact('ticketNumber', 'trackingUrl'));
    }

    /**
     * Ticket tracking form.
     */
    public function track()
    {
        return view('helpdesk.track');
    }

    /**
     * Show tracking result (signed URL).
     */
    public function trackResult(Request $request)
    {
        // Validate signed URL
        if (!$request->hasValidSignature()) {
            abort(403, 'Tautan pelacakan tidak valid atau sudah kedaluwarsa.');
        }

        $ticket = $this->helpdeskService->trackTicket(
            $request->query('ticket'),
        );

        if (!$ticket) {
            return redirect()->route('helpdesk.track')
                ->with('error', 'Tiket tidak ditemukan.');
        }

        return view('helpdesk.track-result', compact('ticket'));
    }

    /**
     * Handle track form submission — generates signed URL and redirects.
     */
    public function trackSubmit(Request $request)
    {
        $request->validate([
            'ticket_number' => 'required|string',
        ]);

        // Verify ticket exists
        $ticket = $this->helpdeskService->trackTicket(
            $request->ticket_number,
        );

        if (!$ticket) {
            return redirect()->route('helpdesk.track')
                ->with('error', 'Nomor tiket tidak ditemukan.')
                ->withInput();
        }

        // Generate signed URL and redirect
        $url = $this->helpdeskService->generateTrackingUrl(
            $request->ticket_number,
        );

        return redirect($url);
    }
}
