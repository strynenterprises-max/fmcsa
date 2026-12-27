@extends('layouts.admin')
@section('title', 'Support Tickets')
@section('page_title', 'Customer Support Tickets')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Support Tickets</h1>
        <p class="text-muted-ui small mb-0">Respond to customer inquiries, billing questions, and SAFER data requests.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="shadcn-card p-3 p-md-4 h-100"><div class="text-muted-ui small">Total Tickets</div><div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($ticketStats['total']) }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="shadcn-card p-3 p-md-4 h-100"><div class="text-muted-ui small">Open</div><div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($ticketStats['open']) }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="shadcn-card p-3 p-md-4 h-100"><div class="text-muted-ui small">In Progress</div><div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($ticketStats['in_progress']) }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="shadcn-card p-3 p-md-4 h-100"><div class="text-muted-ui small">Resolved / Closed</div><div class="fs-3 fw-bold text-accent tabular-nums my-2">{{ number_format($ticketStats['resolved']) }}</div></div></div>
</div>

<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                @foreach (['' => 'All', 'open' => 'Open', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $st => $label)
                    <a href="{{ route('admin.support-tickets.index', $st ? ['status' => $st] : []) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status', '') === $st ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.76rem;">{{ $label }}</a>
                @endforeach
            </div>
            <form method="GET" class="d-flex gap-2">
                @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                <input type="text" name="q" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Ticket #, subject, company...">
                <button type="submit" class="btn shadcn-btn-dark btn-sm">Search</button>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small tabular-nums">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2">Ticket #</th>
                    <th class="py-2">Subject</th>
                    <th class="py-2">Company</th>
                    <th class="py-2">Priority</th>
                    <th class="py-2">Status</th>
                    <th class="py-2 text-end">Created</th>
                    <th class="pe-4 py-2 text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    <tr>
                        <td class="ps-4 py-3 fw-semibold text-navy">{{ $ticket->ticket_number }}</td>
                        <td class="fw-medium text-navy">{{ $ticket->subject }}</td>
                        <td class="text-muted-ui">{{ $ticket->company?->name ?? 'N/A' }}</td>
                        <td class="text-capitalize">{{ $ticket->priority }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $ticket->status)) }}</td>
                        <td class="text-end text-muted-ui">{{ $ticket->created_at->diffForHumans() }}</td>
                        <td class="pe-4 text-end"><a href="{{ route('admin.support-tickets.show', $ticket) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;">Open</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted-ui py-5">No support tickets submitted yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($tickets->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">{{ $tickets->onEachSide(1)->links() }}</div>
    @endif
</div>
@endsection
