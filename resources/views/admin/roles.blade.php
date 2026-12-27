@extends('layouts.admin')
@section('title', 'Roles & Permissions')
@section('page_title', 'Roles & Permissions')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Roles &amp; Permissions</h1>
        <p class="text-muted-ui small mb-0">Platform RBAC architecture across Super Admins, Company Admins, and Workspace Employees.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
        <i class="bi bi-people"></i><span>Manage Users</span>
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Super Admins</div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($roleStats['super_admins']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Full platform control</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Company Admins</div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($roleStats['company_admins']) }}</div>
            <div class="text-accent fw-medium" style="font-size: 0.74rem;">Active workspace owners</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Workspace Employees</div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($roleStats['employees']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Scoped by permission</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Inactive Memberships</div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($roleStats['inactive_memberships']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Revoked workspace access</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Permission Matrix</div>
            <div class="p-4 d-flex flex-column gap-3 small">
                @foreach ($permissionMatrix as $key => $desc)
                    <div class="d-flex justify-content-between align-items-start pb-2 border-bottom" style="border-color: var(--ui-border) !important;">
                        <div>
                            <div class="fw-semibold text-navy"><code>{{ $key }}</code></div>
                            <div class="text-muted-ui" style="font-size: 0.76rem;">{{ $desc }}</div>
                        </div>
                        <span class="badge rounded-pill" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.68rem;">Enforced</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Company Role Assignments</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr>
                            <th class="ps-4 py-2">User</th>
                            <th class="py-2">Company</th>
                            <th class="py-2">Role</th>
                            <th class="py-2">Permissions</th>
                            <th class="pe-4 py-2 text-end">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($memberships as $m)
                            <tr>
                                <td class="ps-4 py-2 fw-semibold text-navy">{{ $m->user?->name ?? 'N/A' }}</td>
                                <td class="text-muted-ui">{{ $m->company?->name ?? 'N/A' }}</td>
                                <td class="text-capitalize fw-medium text-navy">{{ str_replace('_', ' ', $m->role) }}</td>
                                <td class="text-muted-ui" style="font-size: 0.74rem;">
                                    {{ $m->role === 'company_admin' ? 'All workspace permissions' : implode(', ', $m->permissions ?? []) }}
                                </td>
                                <td class="pe-4 text-end">
                                    <span class="badge rounded-pill" style="background: {{ $m->is_active ? 'var(--ui-accent-soft)' : 'var(--ui-muted)' }}; color: {{ $m->is_active ? 'var(--ui-accent)' : 'var(--ui-text-muted)' }}; font-size: 0.68rem;">
                                        {{ $m->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted-ui py-4">No memberships found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($memberships->hasPages())
                <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">{{ $memberships->onEachSide(1)->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
