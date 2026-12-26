@extends('layouts.admin')
@section('title', 'Subscription Plans')
@section('page_title', 'Subscription Plans')
@section('content')
@php
    $totalPlans = $plans->count();
    $activePlans = $plans->where('is_active', true)->count();
    $bulkPlans = $plans->where('bulk_export_allowed', true)->count();
    $totalSubscriptions = $plans->sum('subscriptions_count');
@endphp

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Subscription Plans</h1>
        <p class="text-muted-ui small mb-0">Configure SaaS pricing tiers, monthly search quotas, team limits, and export permissions.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.subscriptions.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-receipt"></i>
            <span>Subscriptions</span>
        </a>
        <a href="{{ route('admin.companies.index') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-buildings"></i>
            <span>Companies</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Total Plans</span>
                <i class="bi bi-layers"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($totalPlans) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Configured tiers</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Active Plans</span>
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($activePlans) }}</div>
            <div class="text-accent fw-medium" style="font-size: 0.74rem;">&#9650; Available for signup</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Bulk Export Plans</span>
                <i class="bi bi-file-earmark-excel"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($bulkPlans) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">XLSX &amp; CSV bulk enabled</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Assigned Subscriptions</span>
                <i class="bi bi-receipt"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($totalSubscriptions) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Across all companies</div>
        </div>
    </div>
</div>

{{-- Two-Column Plan Management --}}
<div class="row g-4" x-data="{ editingPlan: null }">
    <div class="col-lg-4">
        <div class="shadcn-card p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom" style="border-color: var(--ui-border) !important;">
                <div>
                    <div class="fw-semibold text-navy">Create Plan</div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">Add a new subscription tier</div>
                </div>
                <i class="bi bi-plus-circle text-accent"></i>
            </div>

            <form method="POST" action="{{ route('admin.plans.store') }}" class="small">
                @csrf
                <div class="mb-2">
                    <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">PLAN NAME*</label>
                    <input type="text" name="name" class="form-control form-control-sm" style="border-color: var(--ui-border);" placeholder="e.g. Scale" required>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">DESCRIPTION</label>
                    <input type="text" name="description" class="form-control form-control-sm" style="border-color: var(--ui-border);" placeholder="Short plan summary">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">MONTHLY ($)</label>
                        <input type="number" step="0.01" name="monthly_price" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">ANNUAL ($)</label>
                        <input type="number" step="0.01" name="annual_price" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" required>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">MONTHLY SEARCHES</label>
                        <input type="number" name="monthly_search_limit" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" value="100" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">MAX USERS</label>
                        <input type="number" name="max_users" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" value="5" required>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">SAVED CARRIERS</label>
                        <input type="number" name="max_saved_carriers" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" value="500" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">CONCURRENCY</label>
                        <input type="number" name="max_concurrent_jobs" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" value="2" required>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">HISTORY DAYS</label>
                        <input type="number" name="history_days" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" value="90" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">TRIAL DAYS</label>
                        <input type="number" name="trial_days" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" value="14" required>
                    </div>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="bulk_export_allowed" value="1" id="bulkExp">
                    <label class="form-check-label text-navy" for="bulkExp">Allow Bulk XLSX &amp; CSV Export</label>
                </div>
                <button type="submit" class="btn shadcn-btn-dark w-100">Create Plan</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="shadcn-card overflow-hidden">
            <div class="px-3 px-md-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--ui-border) !important;">
                <div>
                    <div class="fw-semibold text-navy">Configured Plans</div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">Click Edit to adjust pricing, quotas, or activation state</div>
                </div>
                <span class="small text-muted-ui tabular-nums">{{ $totalPlans }} plans</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr>
                            <th class="ps-4 py-2 fw-medium">Plan</th>
                            <th class="py-2 fw-medium">Pricing</th>
                            <th class="py-2 fw-medium text-end">Searches</th>
                            <th class="py-2 fw-medium text-end">Users</th>
                            <th class="py-2 fw-medium">Bulk Export</th>
                            <th class="py-2 fw-medium text-end">Subs</th>
                            <th class="py-2 fw-medium">Status</th>
                            <th class="pe-4 py-2 fw-medium text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody class="tabular-nums">
                        @forelse ($plans as $plan)
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-semibold text-navy">{{ $plan->name }}</div>
                                    <div class="text-muted-ui" style="font-size: 0.72rem;">{{ $plan->slug }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-navy">${{ number_format($plan->monthly_price, 0) }}/mo</div>
                                    <div class="text-muted-ui" style="font-size: 0.72rem;">${{ number_format($plan->annual_price, 0) }}/yr</div>
                                </td>
                                <td class="text-end fw-medium text-navy">{{ number_format($plan->monthly_search_limit) }}</td>
                                <td class="text-end fw-medium text-navy">{{ $plan->max_users }}</td>
                                <td>
                                    @if ($plan->bulk_export_allowed)
                                        <span class="badge rounded-1 fw-medium" style="background: var(--ui-accent-soft); color: var(--ui-accent);">Allowed</span>
                                    @else
                                        <span class="badge rounded-1 fw-medium" style="background: var(--ui-muted); color: var(--ui-text-muted);">Single Only</span>
                                    @endif
                                </td>
                                <td class="text-end fw-semibold text-navy">{{ $plan->subscriptions_count }}</td>
                                <td>
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                        <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $plan->is_active ? '#27815C' : '#DC2626' }};"></span>
                                        {{ $plan->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="pe-4 text-end">
                                    <button type="button"
                                            class="btn shadcn-btn-outline btn-sm py-1 px-2"
                                            @click="editingPlan = {{ Js::from([
                                                'id' => $plan->id,
                                                'name' => $plan->name,
                                                'monthly_price' => $plan->monthly_price,
                                                'annual_price' => $plan->annual_price,
                                                'monthly_search_limit' => $plan->monthly_search_limit,
                                                'max_users' => $plan->max_users,
                                                'max_saved_carriers' => $plan->max_saved_carriers,
                                                'max_concurrent_jobs' => $plan->max_concurrent_jobs,
                                                'history_days' => $plan->history_days,
                                                'trial_days' => $plan->trial_days,
                                                'bulk_export_allowed' => (bool) $plan->bulk_export_allowed,
                                                'is_active' => (bool) $plan->is_active,
                                                'update_url' => route('admin.plans.update', $plan),
                                            ]) }}">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted-ui py-5">No plans configured yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Edit Plan Modal --}}
    <div x-show="editingPlan" x-cloak :class="editingPlan ? 'd-flex' : 'd-none'" class="position-fixed top-0 start-0 w-100 h-100 align-items-center justify-content-center p-3" style="z-index: 1090; background: rgba(23, 37, 54, 0.48);" @click.self="editingPlan = null">
        <div class="shadcn-card w-100 p-4 shadow-lg" style="max-width: 520px;" x-show="editingPlan">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom" style="border-color: var(--ui-border) !important;">
                <h2 class="h6 fw-bold text-navy mb-0">Edit Plan: <span x-text="editingPlan?.name"></span></h2>
                <button type="button" class="btn btn-sm shadcn-btn-outline" @click="editingPlan = null"><i class="bi bi-x-lg"></i></button>
            </div>

            <form method="POST" :action="editingPlan?.update_url" class="small">
                @csrf
                @method('PUT')
                <div class="mb-2">
                    <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">PLAN NAME</label>
                    <input type="text" name="name" class="form-control form-control-sm" style="border-color: var(--ui-border);" :value="editingPlan?.name" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">MONTHLY ($)</label><input type="number" step="0.01" name="monthly_price" class="form-control form-control-sm tabular-nums" :value="editingPlan?.monthly_price" required></div>
                    <div class="col-6"><label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">ANNUAL ($)</label><input type="number" step="0.01" name="annual_price" class="form-control form-control-sm tabular-nums" :value="editingPlan?.annual_price" required></div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">MONTHLY SEARCHES</label><input type="number" name="monthly_search_limit" class="form-control form-control-sm tabular-nums" :value="editingPlan?.monthly_search_limit" required></div>
                    <div class="col-6"><label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">MAX USERS</label><input type="number" name="max_users" class="form-control form-control-sm tabular-nums" :value="editingPlan?.max_users" required></div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">SAVED CARRIERS</label><input type="number" name="max_saved_carriers" class="form-control form-control-sm tabular-nums" :value="editingPlan?.max_saved_carriers" required></div>
                    <div class="col-6"><label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">CONCURRENCY</label><input type="number" name="max_concurrent_jobs" class="form-control form-control-sm tabular-nums" :value="editingPlan?.max_concurrent_jobs" required></div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6"><label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">HISTORY DAYS</label><input type="number" name="history_days" class="form-control form-control-sm tabular-nums" :value="editingPlan?.history_days" required></div>
                    <div class="col-6"><label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">TRIAL DAYS</label><input type="number" name="trial_days" class="form-control form-control-sm tabular-nums" :value="editingPlan?.trial_days" required></div>
                </div>
                <div class="d-flex gap-4 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="bulk_export_allowed" value="1" id="editBulk" :checked="editingPlan?.bulk_export_allowed">
                        <label class="form-check-label text-navy" for="editBulk">Allow Bulk Export</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editActive" :checked="editingPlan?.is_active">
                        <label class="form-check-label text-navy" for="editActive">Plan Active</label>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn shadcn-btn-outline btn-sm" @click="editingPlan = null">Cancel</button>
                    <button type="submit" class="btn shadcn-btn-dark btn-sm">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
