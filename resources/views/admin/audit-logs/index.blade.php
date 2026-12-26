@extends('layouts.admin')
@section('title', 'Audit Logs')
@section('page_title', 'Security Audit Logs')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Security Audit Logs</h1>
        <p class="text-muted-ui small mb-0">Immutable trail of administrative actions, tenant onboarding events, and security changes.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.settings') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-sliders"></i>
            <span>System Settings</span>
        </a>
        <a href="{{ route('admin.audit-logs.export') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Export CSV</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.audit-logs') }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Total Events</span>
                    <i class="bi bi-shield-check"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($auditStats['total']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">Recorded audit entries</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.audit-logs', ['scope' => 'admin']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Admin Actions</span>
                    <i class="bi bi-person-lock"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($auditStats['admin_actions']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">Super Admin operations</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Events Today</span>
                <i class="bi bi-calendar-event"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($auditStats['today']) }}</div>
            <div class="text-accent fw-medium" style="font-size: 0.74rem;">Last 24h activity</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Unique Actors</span>
                <i class="bi bi-people"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($auditStats['unique_actors']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Distinct user accounts</div>
        </div>
    </div>
</div>

{{-- Main Audit Logs Table Card --}}
<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                <a href="{{ route('admin.audit-logs') }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ !request('scope') ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">All</a>
                <a href="{{ route('admin.audit-logs', ['scope' => 'admin']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('scope') === 'admin' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Admin Actions</a>
                <a href="{{ route('admin.audit-logs', ['scope' => 'tenant']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('scope') === 'tenant' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Tenant Events</a>
            </div>
            <span class="small text-muted-ui tabular-nums">Showing {{ $logs->count() }} of {{ $logs->total() }} entries</span>
        </div>

        <form method="GET" class="row g-2 align-items-center">
            @if (request('scope'))<input type="hidden" name="scope" value="{{ request('scope') }}">@endif
            <div class="col-md-9">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted-ui" style="border-color: var(--ui-border);"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search action, user email, company name, or IP address...">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Apply Filters</button>
                @if (request()->hasAny(['q', 'scope']))
                    <a href="{{ route('admin.audit-logs') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Timestamp</th>
                    <th class="py-2 fw-medium">Actor</th>
                    <th class="py-2 fw-medium">Company</th>
                    <th class="py-2 fw-medium">Action</th>
                    <th class="pe-4 py-2 fw-medium text-end">IP Address</th>
                </tr>
            </thead>
            <tbody class="tabular-nums">
                @forelse ($logs as $log)
                    <tr>
                        <td class="ps-4 py-3 text-muted-ui text-nowrap">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <div class="fw-medium text-navy">{{ $log->user?->name ?? 'System' }}</div>
                            <div class="text-muted-ui" style="font-size: 0.72rem;">{{ $log->user?->email ?? 'Automated' }}</div>
                        </td>
                        <td>
                            @if ($log->company)
                                <a href="{{ route('admin.companies.show', $log->company) }}" class="text-navy text-decoration-none fw-medium">{{ $log->company->name }}</a>
                            @else
                                <span class="text-muted-ui">Platform</span>
                            @endif
                        </td>
                        <td><code class="text-navy" style="font-size: 0.76rem;">{{ $log->action }}</code></td>
                        <td class="pe-4 text-end text-muted-ui">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted-ui py-5">
                            <i class="bi bi-shield-check fs-3 d-block mb-2"></i>
                            No audit log entries matched your current filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($logs->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
