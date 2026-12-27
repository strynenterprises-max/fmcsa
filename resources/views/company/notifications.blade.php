@extends('layouts.app')
@section('title', 'Notifications')
@section('page_title', 'Workspace Notifications')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Workspace Notifications</h1>
        <p class="text-muted-ui small mb-0">Platform announcements, monthly billing &amp; spending limit alerts, and recent collection updates.</p>
    </div>
    <a href="{{ route('company.scraping-history') }}" class="shadcn-btn-outline text-decoration-none">Scraping History</a>
</div>

@if ($globalBanner)
    <div class="shadcn-card p-3 p-md-4 mb-4" style="border-left: 4px solid var(--ui-accent) !important;">
        <div class="fw-semibold text-navy small mb-1"><i class="bi bi-megaphone me-2 text-accent"></i>Platform Announcement</div>
        <div class="small text-muted-ui">{{ $globalBanner }}</div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Billing &amp; Spending Alerts</div>
            <div class="p-3 p-md-4 d-flex flex-column gap-3">
                @forelse ($billingNotifications as $n)
                    <div class="p-3 rounded-2 border" style="background: var(--ui-muted); border-color: var(--ui-border) !important;">
                        <div class="d-flex justify-content-between align-items-center mb-1 small">
                            <span class="fw-semibold text-navy">{{ $n->title }}</span>
                            <span class="text-muted-ui tabular-nums" style="font-size: 0.72rem;">{{ $n->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="small text-muted-ui">{{ $n->message }}</div>
                    </div>
                @empty
                    <div class="text-muted-ui small text-center py-4">No billing or spending threshold alerts yet.</div>
                @endforelse
            </div>
            @if ($billingNotifications->hasPages())
                <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">{{ $billingNotifications->onEachSide(1)->links() }}</div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Recent Collection Activity</div>
            <div class="p-3 p-md-4 d-flex flex-column gap-2 small tabular-nums">
                @forelse ($recentJobs as $job)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color: var(--ui-border) !important;">
                        <div class="min-w-0">
                            <div class="fw-medium text-navy text-truncate">{{ $job->carrier?->legal_name ?? strtoupper($job->search_type).' '.$job->search_query }}</div>
                            <div class="text-muted-ui" style="font-size: 0.72rem;">{{ $job->created_at->diffForHumans() }}</div>
                        </div>
                        <span class="badge rounded-pill" style="background: {{ $job->status === 'completed' ? 'var(--ui-accent-soft)' : 'var(--ui-muted)' }}; color: {{ $job->status === 'completed' ? 'var(--ui-accent)' : 'var(--ui-text-muted)' }}; font-size: 0.68rem;">
                            {{ ucfirst($job->status) }}
                        </span>
                    </div>
                @empty
                    <div class="text-muted-ui text-center py-4">No recent collection jobs.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
