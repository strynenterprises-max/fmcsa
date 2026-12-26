@extends('layouts.admin')
@section('title', 'Users')
@section('page_title', 'Platform Users')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Platform Users</h1>
        <p class="text-muted-ui small mb-0">Monitor user accounts, email verification status, company memberships, and access state.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.companies.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-buildings"></i>
            <span>Companies</span>
        </a>
        <a href="{{ route('admin.users.export') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Export CSV</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Total Users</span>
                    <i class="bi bi-people"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($userStats['total']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">All platform accounts</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.users.index', ['status' => 'active']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Active Accounts</span>
                    <i class="bi bi-person-check"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($userStats['active']) }}</div>
                <div class="text-accent fw-medium" style="font-size: 0.74rem;">&#9650; Enabled access</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.users.index', ['status' => 'unverified']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Verified Emails</span>
                    <i class="bi bi-envelope-check"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($userStats['verified']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">Click to filter unverified</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.users.index', ['role' => 'super_admin']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Super Admins</span>
                    <i class="bi bi-shield-lock"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($userStats['super_admins']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">Platform administrators</div>
            </div>
        </a>
    </div>
</div>

{{-- Main Users Table Card --}}
<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ !request('role') && !request('status') ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">All</a>
                <a href="{{ route('admin.users.index', ['role' => 'tenant']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('role') === 'tenant' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Tenant Users</a>
                <a href="{{ route('admin.users.index', ['role' => 'super_admin']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('role') === 'super_admin' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Super Admins</a>
                <a href="{{ route('admin.users.index', ['status' => 'unverified']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'unverified' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Unverified</a>
            </div>
            <span class="small text-muted-ui tabular-nums">Showing {{ $users->count() }} of {{ $users->total() }} users</span>
        </div>

        <form method="GET" class="row g-2 align-items-center">
            @if (request('role'))<input type="hidden" name="role" value="{{ request('role') }}">@endif
            <div class="col-md-6">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted-ui" style="border-color: var(--ui-border);"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search by name, email, or phone...">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                    <option value="">All Account States</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    <option value="unverified" @selected(request('status') === 'unverified')>Unverified Email</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Apply Filters</button>
                @if (request()->hasAny(['q', 'role', 'status']))
                    <a href="{{ route('admin.users.index') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">User</th>
                    <th class="py-2 fw-medium">Role</th>
                    <th class="py-2 fw-medium">Companies</th>
                    <th class="py-2 fw-medium">Email Status</th>
                    <th class="py-2 fw-medium">Account</th>
                    <th class="py-2 fw-medium">Last Login</th>
                    <th class="pe-4 py-2 fw-medium text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="tabular-nums">
                @forelse ($users as $u)
                    @php
                        $initials = collect(explode(' ', trim($u->name)))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                    @endphp
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-semibold flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.74rem; background-color: {{ $u->is_super_admin ? 'var(--ui-primary)' : '#526274' }};">
                                    {{ $initials }}
                                </span>
                                <div>
                                    <div class="fw-semibold text-navy">{{ $u->name }}</div>
                                    <div class="text-muted-ui" style="font-size: 0.72rem;">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if ($u->is_super_admin)
                                <span class="badge rounded-1 fw-semibold" style="background: var(--ui-accent-soft); color: var(--ui-accent);">Super Admin</span>
                            @else
                                <span class="badge rounded-1 fw-medium" style="background: var(--ui-muted); color: var(--ui-text);">Tenant User</span>
                            @endif
                        </td>
                        <td>
                            @forelse ($u->companies as $comp)
                                <a href="{{ route('admin.companies.show', $comp) }}" class="text-navy text-decoration-none fw-medium d-inline-block me-1">{{ $comp->name }}</a>@if (!$loop->last),@endif
                            @empty
                                <span class="text-muted-ui">—</span>
                            @endforelse
                        </td>
                        <td>
                            @if ($u->email_verified_at)
                                <span class="text-accent fw-medium"><i class="bi bi-check-circle-fill me-1"></i>Verified</span>
                            @else
                                <span class="text-muted-ui"><i class="bi bi-clock me-1"></i>Pending</span>
                            @endif
                        </td>
                        <td>
                            <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $u->is_active ? '#27815C' : '#DC2626' }};"></span>
                                {{ $u->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-muted-ui">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                        <td class="pe-4 text-end">
                            @if ($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle-status', $u) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm py-1 px-2 {{ $u->is_active ? 'btn-outline-danger' : 'shadcn-btn-accent' }}">
                                        {{ $u->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            @else
                                <span class="text-muted-ui" style="font-size: 0.72rem;">Current Session</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted-ui py-5">
                            <i class="bi bi-people fs-3 d-block mb-2"></i>
                            No users matched your current filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
