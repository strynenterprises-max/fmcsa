@extends('layouts.admin')
@section('title', $ticket->ticket_number)
@section('page_title', 'Support Ticket ' . $ticket->ticket_number)
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('admin.support-tickets.index') }}" class="text-muted-ui text-decoration-none">Support Tickets</a></li>
                <li class="breadcrumb-item active text-navy fw-medium">{{ $ticket->ticket_number }}</li>
            </ol>
        </nav>
        <h1 class="h5 fw-bold text-navy mb-0">{{ $ticket->subject }}</h1>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="shadcn-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2 small">
                <span class="fw-semibold text-navy">{{ $ticket->user?->name ?? 'Customer' }} ({{ $ticket->company?->name }})</span>
                <span class="text-muted-ui">{{ $ticket->created_at->format('M d, Y H:i') }}</span>
            </div>
            <div class="small text-navy">{{ $ticket->message }}</div>
        </div>

        <div class="d-flex flex-column gap-3 mb-4">
            @foreach ($ticket->replies as $reply)
                <div class="shadcn-card p-3" style="{{ $reply->is_staff_reply ? 'border-left: 3px solid var(--ui-accent) !important;' : '' }}">
                    <div class="d-flex justify-content-between align-items-center mb-1 small">
                        <span class="fw-semibold text-navy">{{ $reply->user?->name ?? 'User' }} {{ $reply->is_staff_reply ? '· CARRIERNEX Support' : '' }}</span>
                        <span class="text-muted-ui">{{ $reply->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="small text-navy">{{ $reply->message }}</div>
                </div>
            @endforeach
        </div>

        <div class="shadcn-card p-4">
            <div class="fw-semibold text-navy mb-3">Send Staff Reply</div>
            <form method="POST" action="{{ route('admin.support-tickets.reply', $ticket) }}" class="d-grid gap-3">
                @csrf
                <textarea name="message" rows="3" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" placeholder="Write your response..." required></textarea>
                <div class="row g-2 align-items-center">
                    <div class="col-sm-4">
                        <select name="status" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                            <option value="in_progress" @selected($ticket->status === 'in_progress')>In Progress</option>
                            <option value="resolved" @selected($ticket->status === 'resolved')>Resolved</option>
                            <option value="closed" @selected($ticket->status === 'closed')>Closed</option>
                            <option value="open" @selected($ticket->status === 'open')>Open</option>
                        </select>
                    </div>
                    <div class="col-sm-4">
                        <button type="submit" class="btn shadcn-btn-dark btn-sm w-100">Send Reply &amp; Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="shadcn-card p-4 small">
            <div class="fw-semibold text-navy mb-3">Ticket Details</div>
            <div class="d-flex justify-content-between py-2 border-bottom" style="border-color: var(--ui-border) !important;"><span class="text-muted-ui">Ticket #</span><span class="fw-semibold text-navy">{{ $ticket->ticket_number }}</span></div>
            <div class="d-flex justify-content-between py-2 border-bottom" style="border-color: var(--ui-border) !important;"><span class="text-muted-ui">Category</span><span class="text-capitalize">{{ str_replace('_', ' ', $ticket->category) }}</span></div>
            <div class="d-flex justify-content-between py-2 border-bottom" style="border-color: var(--ui-border) !important;"><span class="text-muted-ui">Priority</span><span class="text-capitalize">{{ $ticket->priority }}</span></div>
            <div class="d-flex justify-content-between py-2"><span class="text-muted-ui">Status</span><span class="fw-semibold text-navy text-capitalize">{{ str_replace('_', ' ', $ticket->status) }}</span></div>
        </div>
    </div>
</div>
@endsection
