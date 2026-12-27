@extends('layouts.app')
@section('title', 'Support Tickets')
@section('page_title', 'Support Tickets')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Support Tickets</h1>
        <p class="text-muted-ui small mb-0">Contact CARRIERNEX support for billing inquiries, SAFER data questions, or technical help.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-4"><div class="shadcn-card p-3 p-md-4"><div class="text-muted-ui small">Total</div><div class="fs-3 fw-bold text-navy tabular-nums mt-1">{{ $ticketStats['total'] }}</div></div></div>
    <div class="col-4"><div class="shadcn-card p-3 p-md-4"><div class="text-muted-ui small">Open</div><div class="fs-3 fw-bold text-navy tabular-nums mt-1">{{ $ticketStats['open'] }}</div></div></div>
    <div class="col-4"><div class="shadcn-card p-3 p-md-4"><div class="text-muted-ui small">Resolved</div><div class="fs-3 fw-bold text-accent tabular-nums mt-1">{{ $ticketStats['resolved'] }}</div></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="shadcn-card p-4">
            <div class="fw-semibold text-navy mb-3">Open New Ticket</div>
            <form method="POST" action="{{ route('company.support-tickets.store') }}" class="d-grid gap-3">
                @csrf
                <div>
                    <label class="form-label small fw-medium text-navy">Subject</label>
                    <input type="text" name="subject" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" required>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-medium text-navy">Category</label>
                        <select name="category" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                            <option value="general">General</option>
                            <option value="billing">Billing &amp; Invoices</option>
                            <option value="safer_data">SAFER Data</option>
                            <option value="technical">Technical</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-medium text-navy">Priority</label>
                        <select name="priority" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-medium text-navy">Message</label>
                    <textarea name="message" rows="4" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" required></textarea>
                </div>
                <button type="submit" class="btn shadcn-btn-dark btn-sm">Submit Ticket</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="shadcn-card overflow-hidden">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Your Workspace Tickets</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small tabular-nums">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr>
                            <th class="ps-4 py-2">Ticket #</th>
                            <th class="py-2">Subject</th>
                            <th class="py-2">Priority</th>
                            <th class="py-2">Status</th>
                            <th class="pe-4 py-2 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tickets as $t)
                            <tr>
                                <td class="ps-4 py-3 fw-semibold text-navy">{{ $t->ticket_number }}</td>
                                <td class="fw-medium text-navy">{{ $t->subject }}</td>
                                <td class="text-capitalize">{{ $t->priority }}</td>
                                <td>{{ ucwords(str_replace('_', ' ', $t->status)) }}</td>
                                <td class="pe-4 text-end"><a href="{{ route('company.support-tickets.show', $t) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;">View</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted-ui py-5">No support tickets yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($tickets->hasPages())
                <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">{{ $tickets->onEachSide(1)->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
