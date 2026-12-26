@extends('layouts.admin')
@section('title', 'Companies')
@section('page_title', 'Registered Companies')
@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4"><input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Search company name, email, slug..."></div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="suspended" @selected(request('status') === 'suspended')>Suspended</option>
                    <option value="pending_approval" @selected(request('status') === 'pending_approval')>Pending Approval</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="subscription_status" class="form-select form-select-sm">
                    <option value="">All Subscriptions</option>
                    <option value="trialing" @selected(request('subscription_status') === 'trialing')>Trialing</option>
                    <option value="active" @selected(request('subscription_status') === 'active')>Active</option>
                    <option value="expired" @selected(request('subscription_status') === 'expired')>Expired</option>
                </select>
            </div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100">Filter</button></div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>Company</th><th>Owner</th><th>Plan</th><th>Sub Status</th><th>Workspace</th><th>Last Activity</th><th></th></tr></thead>
            <tbody>
                @foreach ($companies as $comp)
                    <tr>
                        <td class="fw-semibold"><a href="{{ route('admin.companies.show', $comp) }}" class="text-decoration-none">{{ $comp->name }}</a></td>
                        <td>{{ $comp->owner?->email ?? 'N/A' }}</td>
                        <td>{{ $comp->latestSubscription?->plan?->name ?? 'None' }}</td>
                        <td>{{ ucfirst($comp->latestSubscription?->status ?? 'none') }}</td>
                        <td><span class="badge bg-{{ $comp->status === 'active' ? 'success' : ($comp->status === 'suspended' ? 'danger' : 'warning') }}">{{ ucfirst($comp->status) }}</span></td>
                        <td class="text-muted">{{ $comp->last_activity_at?->diffForHumans() ?? 'Never' }}</td>
                        <td class="text-end"><a href="{{ route('admin.companies.show', $comp) }}" class="btn btn-outline-primary btn-sm">Manage</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($companies->hasPages())<div class="card-footer bg-white">{{ $companies->links() }}</div>@endif
</div>
@endsection
