@extends('layouts.app')
@section('title', $ticket->ticket_number)
@section('page_title', 'Ticket ' . $ticket->ticket_number)
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('company.support-tickets.index') }}" class="text-muted-ui text-decoration-none">Support Tickets</a></li>
                <li class="breadcrumb-item active text-navy fw-medium">{{ $ticket->ticket_number }}</li>
            </ol>
        </nav>
        <h1 class="h5 fw-bold text-navy mb-0">{{ $ticket->subject }}</h1>
    </div>
    <span class="badge rounded-pill px-3 py-1" style="background: var(--ui-muted); color: var(--ui-text);">{{ ucwords(str_replace('_', ' ', $ticket->status)) }}</span>
</div>

<div class="shadcn-card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2 small">
        <span class="fw-semibold text-navy">{{ $ticket->user?->name ?? 'You' }}</span>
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
    <div class="fw-semibold text-navy mb-3">Add Reply</div>
    <form method="POST" action="{{ route('company.support-tickets.reply', $ticket) }}" class="d-grid gap-3">
        @csrf
        <textarea name="message" rows="3" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" placeholder="Write your message..." required></textarea>
        <div><button type="submit" class="btn shadcn-btn-dark btn-sm">Send Reply</button></div>
    </form>
</div>
@endsection
