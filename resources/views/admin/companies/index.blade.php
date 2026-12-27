@extends('layouts.admin')
@section('title', 'Companies')
@section('page_title', 'Registered Companies')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Registered Companies</h1>
        <p class="text-muted-ui small mb-0">Manage tenant workspaces, usage billing, operational limits, and account status.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.billing.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-cash-stack"></i>
            <span>Usage Billing</span>
        </a>
        <a href="{{ route('admin.companies.export') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Export CSV</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.companies.index') }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Total Companies</span>
                    <i class="bi bi-buildings"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($companyStats['total']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">All registered workspaces</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.companies.index', ['status' => 'active']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Active Workspaces</span>
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($companyStats['active']) }}</div>
                <div class="text-accent fw-medium" style="font-size: 0.74rem;">&#9650; Operational</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.companies.index', ['status' => 'suspended']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Suspended</span>
                    <i class="bi bi-slash-circle"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($companyStats['suspended']) }}</div>
                <div style="color: var(--ui-accent-red); font-size: 0.74rem;" class="fw-medium">Access restricted</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.companies.index', ['status' => 'pending_approval']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Pending Approval</span>
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($companyStats['pending']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">Awaiting review</div>
            </div>
        </a>
    </div>
</div>

{{-- Main Companies Table Card --}}
<div class="shadcn-card overflow-hidden">
    {{-- Filter & Search Toolbar --}}
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                <a href="{{ route('admin.companies.index') }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ !request('status') ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">All</a>
                <a href="{{ route('admin.companies.index', ['status' => 'active']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'active' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Active</a>
                <a href="{{ route('admin.companies.index', ['status' => 'suspended']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'suspended' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Suspended</a>
                <a href="{{ route('admin.companies.index', ['status' => 'pending_approval']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'pending_approval' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Pending</a>
            </div>
            <span class="small text-muted-ui tabular-nums">Showing {{ $companies->count() }} of {{ $companies->total() }} companies</span>
        </div>

        <form method="GET" class="row g-2 align-items-center">
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted-ui" style="border-color: var(--ui-border);"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search company name, email, or slug...">
                </div>
            </div>
            <div class="col-md-4">
                <select name="subscription_status" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                    <option value="">All Subscription Statuses</option>
                    <option value="trialing" @selected(request('subscription_status') === 'trialing')>Trialing</option>
                    <option value="active" @selected(request('subscription_status') === 'active')>Active</option>
                    <option value="grace_period" @selected(request('subscription_status') === 'grace_period')>Grace Period</option>
                    <option value="expired" @selected(request('subscription_status') === 'expired')>Expired</option>
                    <option value="cancelled" @selected(request('subscription_status') === 'cancelled')>Cancelled</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Apply Filters</button>
                @if (request()->hasAny(['q', 'status', 'subscription_status']))
                    <a href="{{ route('admin.companies.index') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Company</th>
                    <th class="py-2 fw-medium">Owner</th>
                    <th class="py-2 fw-medium">Plan &amp; Billing</th>
                    <th class="py-2 fw-medium text-end">Users</th>
                    <th class="py-2 fw-medium text-end">Searches</th>
                    <th class="py-2 fw-medium">Workspace</th>
                    <th class="py-2 fw-medium">Last Activity</th>
                    <th class="pe-4 py-2 fw-medium text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="tabular-nums">
                @forelse ($companies as $comp)
                    @php
                        $subStatus = $comp->latestSubscription?->status ?? 'none';
                        $initials = collect(explode(' ', trim($comp->name)))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                    @endphp
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-2 border fw-semibold flex-shrink-0 text-navy" style="width: 34px; height: 34px; background: var(--ui-muted); border-color: var(--ui-border) !important; font-size: 0.74rem;">
                                    {{ $initials }}
                                </span>
                                <div>
                                    <a href="{{ route('admin.companies.show', $comp) }}" class="text-navy fw-semibold text-decoration-none d-block">{{ $comp->name }}</a>
                                    <span class="text-muted-ui" style="font-size: 0.72rem;">{{ $comp->slug }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-navy fw-medium">{{ $comp->owner?->name ?? 'N/A' }}</div>
                            <div class="text-muted-ui" style="font-size: 0.72rem;">{{ $comp->owner?->email ?? 'N/A' }}</div>
                        </td>
                        <td>
                            <div class="text-navy fw-medium">{{ $comp->latestSubscription?->plan?->name ?? 'None' }}</div>
                            <span class="text-muted-ui" style="font-size: 0.72rem;">{{ ucfirst($subStatus) }}</span>
                        </td>
                        <td class="text-end fw-medium text-navy">{{ $comp->memberships_count }}</td>
                        <td class="text-end fw-medium text-navy">{{ $comp->scraping_jobs_count }}</td>
                        <td>
                            <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $comp->status === 'active' ? '#27815C' : ($comp->status === 'suspended' ? '#DC2626' : '#F59E0B') }};"></span>
                                {{ ucfirst(str_replace('_', ' ', $comp->status)) }}
                            </span>
                        </td>
                        <td class="text-muted-ui">{{ $comp->last_activity_at?->diffForHumans() ?? 'Never' }}</td>
                        <td class="pe-4 text-end">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.companies.show', $comp) }}" class="btn shadcn-btn-outline btn-sm py-1 px-2">Manage</a>
                                @if ($comp->isSuspended())
                                    <form method="POST" action="{{ route('admin.companies.activate', $comp) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn shadcn-btn-accent btn-sm py-1 px-2" title="Activate">Activate</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.companies.suspend', $comp) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Suspend">Suspend</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted-ui py-5">
                            <i class="bi bi-buildings fs-3 d-block mb-2"></i>
                            No companies matched your current filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($companies->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">
            {{ $companies->links() }}
        </div>
    @endif
</div>
@endsection
