@extends('layouts.app')
@section('title', 'Usage Ledger')
@section('page_title', 'Usage Ledger')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Billable Collection Ledger</h1>
        <p class="text-muted-ui small mb-0">Itemized history of successful carrier collections (${{ $summary['rate_per_collection'] }} current rate). Failed searches are never billed.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('company.billing.index') }}" class="shadcn-btn-outline text-decoration-none">Usage Summary</a>
        <a href="{{ route('company.billing.invoices.index') }}" class="shadcn-btn-outline text-decoration-none">Monthly Invoices</a>
    </div>
</div>

<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <form method="GET" action="{{ route('company.billing.usage.index') }}" class="row g-2 align-items-center">
            <div class="col-6 col-md-2">
                <input type="date" name="from" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ request('from') }}">
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="to" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ request('to') }}">
            </div>
            <div class="col-6 col-md-2">
                <select name="user_id" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                    <option value="">All Users</option>
                    @foreach ($teamMembers as $member)
                        <option value="{{ $member->id }}" @selected((int) request('user_id') === $member->id)>{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                    <option value="">All Statuses</option>
                    <option value="unbilled" @selected(request('status') === 'unbilled')>Unbilled</option>
                    <option value="invoiced" @selected(request('status') === 'invoiced')>Invoiced</option>
                    <option value="void" @selected(request('status') === 'void')>Void</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" name="carrier_q" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ request('carrier_q') }}" placeholder="Carrier / USDOT / MC">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Filter</button>
                @if (request()->hasAny(['from', 'to', 'user_id', 'status', 'carrier_q']))
                    <a href="{{ route('company.billing.usage.index') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small tabular-nums">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Date &amp; Time</th>
                    <th class="py-2 fw-medium">Carrier</th>
                    <th class="py-2 fw-medium">USDOT / MC</th>
                    <th class="py-2 fw-medium">Initiating User</th>
                    <th class="py-2 fw-medium">Status</th>
                    <th class="pe-4 py-2 fw-medium text-end">Charge</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($usageRecords as $record)
                    <tr>
                        <td class="ps-4 py-3 text-muted-ui">{{ $record->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            @if ($record->carrier)
                                <a href="{{ route('company.carriers.show', $record->carrier) }}" class="fw-semibold text-navy text-decoration-none">{{ $record->carrier->legal_name ?? 'Carrier #'.$record->carrier_id }}</a>
                            @else
                                <span class="text-muted-ui">Unavailable</span>
                            @endif
                        </td>
                        <td class="text-muted-ui">{{ $record->carrier?->usdot_number ?? '—' }} {{ $record->carrier?->mc_number ? '/ '.$record->carrier->mc_number : '' }}</td>
                        <td class="text-muted-ui">{{ $record->user?->name ?? 'System' }}</td>
                        <td>{{ ucfirst($record->status) }}</td>
                        <td class="pe-4 text-end fw-semibold text-navy">${{ number_format((float) $record->total_amount, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted-ui py-5">No billable collections recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($usageRecords->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">{{ $usageRecords->onEachSide(1)->links() }}</div>
    @endif
</div>
@endsection
