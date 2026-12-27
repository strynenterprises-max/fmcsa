@extends('layouts.admin')
@section('title', 'Notifications')
@section('page_title', 'Platform & Billing Notifications')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Notifications Center</h1>
        <p class="text-muted-ui small mb-0">Broadcast workspace announcements and inspect automated billing/threshold alerts.</p>
    </div>
</div>

<div class="shadcn-card p-4 mb-4">
    <div class="fw-semibold text-navy mb-2">Global Workspace Banner</div>
    <p class="text-muted-ui small mb-3">Displayed at the top of every Company Workspace when set. Leave blank to clear.</p>
    <form method="POST" action="{{ route('admin.notifications.banner') }}" class="row g-2 align-items-center">
        @csrf @method('PUT')
        <div class="col-md-9">
            <input type="text" name="system_notification" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ old('system_notification', $globalBanner) }}" placeholder="e.g. Scheduled FMCSA maintenance window on Sunday 02:00 UTC...">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn shadcn-btn-dark btn-sm w-100">Update Banner</button>
        </div>
    </form>
</div>

<div class="shadcn-card overflow-hidden">
    <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Automated Billing &amp; Threshold Alerts</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small tabular-nums">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2">Company</th>
                    <th class="py-2">Type</th>
                    <th class="py-2">Title</th>
                    <th class="py-2">Message</th>
                    <th class="pe-4 py-2 text-end">Sent</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($billingNotifications as $n)
                    <tr>
                        <td class="ps-4 py-3 fw-semibold text-navy">{{ $n->company?->name ?? 'N/A' }}</td>
                        <td class="text-muted-ui">{{ $n->notification_type }}</td>
                        <td class="fw-medium text-navy">{{ $n->title }}</td>
                        <td class="text-muted-ui">{{ \Illuminate\Support\Str::limit($n->message, 80) }}</td>
                        <td class="pe-4 text-end text-muted-ui">{{ $n->created_at->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted-ui py-5">No billing notifications dispatched yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($billingNotifications->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">{{ $billingNotifications->onEachSide(1)->links() }}</div>
    @endif
</div>
@endsection
