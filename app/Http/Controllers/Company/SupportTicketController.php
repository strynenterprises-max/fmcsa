<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\SupportTicket;
use App\Models\SupportTicketReply;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SupportTicketController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $tickets = SupportTicket::where('company_id', $company->id)
            ->with('user')
            ->latest()
            ->paginate(15);

        $ticketStats = [
            'total' => SupportTicket::where('company_id', $company->id)->count(),
            'open' => SupportTicket::where('company_id', $company->id)->whereIn('status', ['open', 'in_progress'])->count(),
            'resolved' => SupportTicket::where('company_id', $company->id)->whereIn('status', ['resolved', 'closed'])->count(),
        ];

        return view('company.support-tickets.index', compact('company', 'tickets', 'ticketStats'));
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:200'],
            'category' => ['required', 'in:general,billing,safer_data,technical'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $ticket = SupportTicket::create([
            'company_id' => $company->id,
            'user_id' => $request->user()->id,
            'ticket_number' => 'TKT-'.strtoupper(Str::random(6)),
            'subject' => $validated['subject'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'status' => 'open',
            'message' => $validated['message'],
        ]);

        AuditLog::record('company.support_ticket_created', $request->user()->id, $company->id, $ticket);

        return redirect()->route('company.support-tickets.show', $ticket)
            ->with('success', "Support ticket {$ticket->ticket_number} submitted.");
    }

    public function show(Request $request, SupportTicket $ticket): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        abort_unless($ticket->company_id === $company->id, 403);

        $ticket->load(['user', 'replies.user']);

        return view('company.support-tickets.show', compact('company', 'ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        abort_unless($ticket->company_id === $company->id, 403);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        SupportTicketReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'is_staff_reply' => false,
            'message' => $validated['message'],
        ]);

        if ($ticket->status === 'closed') {
            $ticket->update(['status' => 'open', 'resolved_at' => null]);
        }

        return back()->with('success', 'Reply added to ticket.');
    }
}
