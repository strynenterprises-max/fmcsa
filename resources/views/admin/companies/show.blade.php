@extends('layouts.admin')
@section('title', $company->name)
@section('page_title', 'Company: ' . $company->name)
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Monthly Searches</div><div class="fs-4 fw-bold">{{ $usage->searches_count }} / {{ $company->effectiveMonthlySearchLimit() }}</div></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Saved Carriers</div><div class="fs-4 fw-bold">{{ $savedCarriersCount }}</div></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Success / Failed</div><div class="fs-4 fw-bold">{{ $successfulSearches }} / {{ $failedSearches }}</div></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Total Exports</div><div class="fs-4 fw-bold">{{ $totalExports }}</div></div></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Workspace Status &amp; Plan</div>
            <div class="card-body small">
                <p><strong>Status:</strong> {{ ucfirst($company->status) }} | <strong>Owner:</strong> {{ $company->owner?->name }} ({{ $company->owner?->email }})</p>
                @if ($company->isSuspended())
                    <form method="POST" action="{{ route('admin.companies.activate', $company) }}" class="mb-3">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Reactivate Company</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.companies.suspend', $company) }}" class="mb-3 d-flex gap-2">
                        @csrf
                        <input type="text" name="suspension_reason" class="form-control form-control-sm" placeholder="Suspension reason (optional)">
                        <button type="submit" class="btn btn-danger btn-sm">Suspend</button>
                    </form>
                @endif

                <form method="POST" action="{{ route('admin.companies.change-plan', $company) }}" class="row g-2 border-top pt-3">
                    @csrf
                    <div class="col-4">
                        <select name="plan_id" class="form-select form-select-sm">
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->id }}" @selected($company->latestSubscription?->plan_id === $plan->id)>{{ $plan->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-3">
                        <select name="billing_cycle" class="form-select form-select-sm">
                            <option value="monthly">Monthly</option>
                            <option value="annual">Annual</option>
                        </select>
                    </div>
                    <div class="col-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="active">Active</option>
                            <option value="trialing">Trialing</option>
                            <option value="grace_period">Grace</option>
                            <option value="expired">Expired</option>
                        </select>
                    </div>
                    <div class="col-2"><button type="submit" class="btn btn-primary btn-sm w-100">Assign</button></div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Usage Limit Overrides</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.companies.limits', $company) }}" class="row g-2 small">
                    @csrf @method('PUT')
                    <div class="col-6"><label class="form-label">Monthly Searches</label><input type="number" name="max_monthly_searches_override" class="form-control form-control-sm" value="{{ $company->max_monthly_searches_override }}" placeholder="Plan default"></div>
                    <div class="col-6"><label class="form-label">Max Users</label><input type="number" name="max_users_override" class="form-control form-control-sm" value="{{ $company->max_users_override }}" placeholder="Plan default"></div>
                    <div class="col-6"><label class="form-label">Max Saved Carriers</label><input type="number" name="max_saved_carriers_override" class="form-control form-control-sm" value="{{ $company->max_saved_carriers_override }}" placeholder="Plan default"></div>
                    <div class="col-6"><label class="form-label">Max Concurrent Jobs</label><input type="number" name="max_concurrent_jobs_override" class="form-control form-control-sm" value="{{ $company->max_concurrent_jobs_override }}" placeholder="Plan default"></div>
                    <div class="col-12 mt-2"><button type="submit" class="btn btn-primary btn-sm">Save Overrides</button></div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Company Users ({{ $company->memberships->count() }})</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 small">
                    <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Role</th></tr></thead>
                    <tbody>
                        @foreach ($company->memberships as $m)
                            <tr><td>{{ $m->user->name }}</td><td>{{ $m->user->email }}</td><td>{{ $m->role }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Recent Scraping Jobs</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 small">
                    <thead class="table-light"><tr><th>Query</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                        @foreach ($recentJobs as $job)
                            <tr>
                                <td>{{ strtoupper($job->search_type) }}: {{ $job->search_query }}</td>
                                <td>{{ ucfirst($job->status) }}</td>
                                <td class="text-muted">{{ $job->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
