@extends('layouts.app')
@section('title', 'Activity Logs')
@section('page_title', 'Workspace Activity Logs')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Workspace Activity Logs</h1>
        <p class="text-muted-ui small mb-0">Auditable trail of team actions, carrier updates, spending limit changes, and security events.</p>
    </div>
</div>

<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5"><input type="text" name="action" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ request('action') }}" placeholder="Filter by action (e.g. spending_limit, team)..."></div>
            <div class="col-md-4">
                <select name="user_id" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                    <option value="">All Team Members</option>
                    @foreach ($teamMembers as $member)
                        <option value="{{ $member->id }}" @selected((int) request('user_id') === $member->id)>{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Filter</button>
                @if (request()->hasAny(['action', 'user_id']))<a href="{{ route('company.activity-logs') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>@endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small tabular-nums">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2">Timestamp</th>
                    <th class="py-2">User</th>
                    <th class="py-2">Action</th>
                    <th class="pe-4 py-2 text-end">IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="ps-4 py-3 text-muted-ui">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                        <td class="fw-medium text-navy">{{ $log->user?->name ?? 'System' }}</td>
                        <td><span class="px-2 py-1 rounded-1 border bg-light text-navy" style="border-color: var(--ui-border) !important; font-size: 0.72rem;">{{ $log->action }}</span></td>
                        <td class="pe-4 text-end text-muted-ui">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted-ui py-5">No workspace activity logged yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($logs->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">{{ $logs->onEachSide(1)->links() }}</div>
    @endif
</div>
@endsection
