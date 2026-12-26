@extends('layouts.admin')
@section('title', 'Subscription Plans')
@section('page_title', 'Subscription Plans')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Create Plan</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.plans.store') }}" class="small">
                    @csrf
                    <div class="mb-2"><label class="form-label">Name</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><label class="form-label">Monthly ($)</label><input type="number" step="0.01" name="monthly_price" class="form-control form-control-sm" required></div>
                        <div class="col-6"><label class="form-label">Annual ($)</label><input type="number" step="0.01" name="annual_price" class="form-control form-control-sm" required></div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><label class="form-label">Search Limit</label><input type="number" name="monthly_search_limit" class="form-control form-control-sm" value="100" required></div>
                        <div class="col-6"><label class="form-label">Max Users</label><input type="number" name="max_users" class="form-control form-control-sm" value="5" required></div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><label class="form-label">Saved Carriers</label><input type="number" name="max_saved_carriers" class="form-control form-control-sm" value="500" required></div>
                        <div class="col-6"><label class="form-label">Concurrency</label><input type="number" name="max_concurrent_jobs" class="form-control form-control-sm" value="2" required></div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><label class="form-label">History Days</label><input type="number" name="history_days" class="form-control form-control-sm" value="90" required></div>
                        <div class="col-6"><label class="form-label">Trial Days</label><input type="number" name="trial_days" class="form-control form-control-sm" value="14" required></div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="bulk_export_allowed" value="1" id="bulkExp">
                        <label class="form-check-label" for="bulkExp">Allow Bulk Export</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Create Plan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Plan</th><th>Monthly / Annual</th><th>Searches</th><th>Users</th><th>Bulk Export</th><th>Subs</th></tr></thead>
                    <tbody>
                        @foreach ($plans as $plan)
                            <tr>
                                <td class="fw-semibold">{{ $plan->name }}</td>
                                <td>${{ number_format($plan->monthly_price, 0) }} / ${{ number_format($plan->annual_price, 0) }}</td>
                                <td>{{ $plan->monthly_search_limit }}</td>
                                <td>{{ $plan->max_users }}</td>
                                <td>{{ $plan->bulk_export_allowed ? 'Yes' : 'No' }}</td>
                                <td>{{ $plan->subscriptions_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
