@extends('layouts.app')
@section('title', ($snapshot?->legal_name ?? $carrier->legal_name ?? 'Carrier Profile') . ' — Carrier Profile')
@section('page_title', 'Carrier Profile')
@section('content')
@php
    $legalName = $snapshot?->legal_name ?? $carrier->legal_name ?? 'Unavailable';
    $dbaName = $snapshot?->dba_name ?? $carrier->dba_name;
    $statusText = trim((string) ($snapshot?->usdot_status ?? $carrier->usdot_status ?? ''));
    $isActive = $statusText !== '' && str_starts_with(strtoupper($statusText), 'ACTIVE');
    $isLatest = $snapshots->isEmpty() || ($snapshot && $snapshots->first()->id === $snapshot->id);

    $opClasses = $snapshot?->operation_classifications ?? [];
    $carrierOps = $snapshot?->carrier_operations ?? [];
    $cargoClasses = $snapshot?->cargo_classifications ?? [];
    $selectedCargoCount = collect($cargoClasses)->filter()->count();

    $usi = $snapshot?->us_inspections ?? [];
    $usc = $snapshot?->us_crashes ?? [];
    $cai = $snapshot?->canadian_inspections ?? [];
    $cac = $snapshot?->canadian_crashes ?? [];
    $safety = $snapshot?->safety_rating_data ?? [];
@endphp

<div x-data="carrierProfileState()">
    {{-- Breadcrumb --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('company.carriers.index') }}" class="text-muted-ui text-decoration-none">Carrier Database</a></li>
                <li class="breadcrumb-item active text-navy fw-medium" aria-current="page">USDOT {{ $carrier->usdot_number ?? 'N/A' }}</li>
            </ol>
        </nav>
        @if (!$isLatest && $snapshot)
            <a href="{{ route('company.carriers.show', $carrier) }}" class="badge rounded-pill text-decoration-none px-3 py-1" style="background: #FEF3C7; color: #92400E;">
                <i class="bi bi-clock-history me-1"></i>Viewing Historical Snapshot #{{ $snapshot->id }} &middot; Return to Latest
            </a>
        @endif
    </div>

    {{-- Enterprise Profile Header Card --}}
    <div class="shadcn-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h1 class="h4 fw-bold text-navy mb-0">{{ $legalName }}</h1>
                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.74rem; border-color: var(--ui-border) !important;">
                        <span class="rounded-circle" style="width: 7px; height: 7px; background: {{ $isActive ? '#27815C' : ($statusText ? '#DC2626' : '#94A3B8') }};"></span>
                        <span class="fw-medium">{{ $statusText !== '' ? $statusText : 'Status Unavailable' }}</span>
                    </span>
                </div>
                @if ($dbaName)
                    <div class="text-muted-ui small mb-2">DBA: {{ $dbaName }}</div>
                @endif
                <div class="d-flex flex-wrap align-items-center gap-2 small mt-2">
                    <span class="px-2 py-1 rounded-1 border fw-semibold text-navy tabular-nums" style="background: var(--ui-muted); border-color: var(--ui-border) !important; font-size: 0.74rem;">
                        USDOT: {{ $carrier->usdot_number ?? 'Unavailable' }}
                    </span>
                    @if ($carrier->mc_number)
                        <span class="px-2 py-1 rounded-1 border fw-medium text-navy tabular-nums" style="background: #FFFFFF; border-color: var(--ui-border) !important; font-size: 0.74rem;">
                            {{ $carrier->mc_number }}
                        </span>
                    @endif
                    @if ($carrier->mx_number)
                        <span class="px-2 py-1 rounded-1 border fw-medium text-navy tabular-nums" style="background: #FFFFFF; border-color: var(--ui-border) !important; font-size: 0.74rem;">
                            {{ $carrier->mx_number }}
                        </span>
                    @endif
                    @if ($carrier->ff_number)
                        <span class="px-2 py-1 rounded-1 border fw-medium text-navy tabular-nums" style="background: #FFFFFF; border-color: var(--ui-border) !important; font-size: 0.74rem;">
                            {{ $carrier->ff_number }}
                        </span>
                    @endif
                    <span class="text-muted-ui tabular-nums" style="font-size: 0.75rem;">
                        <i class="bi bi-clock me-1"></i>Retrieved {{ $snapshot?->retrieved_at?->format('M d, Y H:i') ?? 'N/A' }}
                    </span>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <form method="POST" action="{{ route('company.carriers.refresh', $carrier) }}">
                    @csrf
                    <button type="submit" class="shadcn-btn-outline btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-arrow-clockwise"></i>
                        <span>Refresh Snapshot</span>
                    </button>
                </form>

                @if (!$companyCarrier || !$companyCarrier->is_saved)
                    <form method="POST" action="{{ route('company.carriers.save', $carrier) }}">
                        @csrf
                        <button type="submit" class="btn shadcn-btn-accent btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-bookmark-plus"></i>
                            <span>Save Carrier</span>
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('company.carriers.destroy', $carrier) }}" onsubmit="return confirm('Remove this carrier from your company workspace?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="shadcn-btn-outline btn-sm d-inline-flex align-items-center gap-1 text-danger">
                            <i class="bi bi-bookmark-check-fill text-accent"></i>
                            <span>Saved (Remove)</span>
                        </button>
                    </form>
                @endif

                <form method="POST" action="{{ route('company.exports.store') }}">
                    @csrf
                    <input type="hidden" name="scope" value="single">
                    <input type="hidden" name="carrier_id" value="{{ $carrier->id }}">
                    <input type="hidden" name="format" value="xlsx">
                    <button type="submit" class="btn shadcn-btn-dark btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-file-earmark-excel"></i>
                        <span>Export XLSX</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if ($snapshot)
        {{-- 4-Card KPI Summary Strip --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Power Units</span>
                        <i class="bi bi-truck"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2">
                        {{ $snapshot->power_units !== null ? number_format($snapshot->power_units) : 'N/A' }}
                    </div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">
                        Non-CMV: {{ $snapshot->non_cmv_units !== null ? number_format($snapshot->non_cmv_units) : 'N/A' }}
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Drivers</span>
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2">
                        {{ $snapshot->drivers !== null ? number_format($snapshot->drivers) : 'N/A' }}
                    </div>
                    <div class="text-muted-ui tabular-nums" style="font-size: 0.74rem;">
                        MCS-150 Miles: {{ $snapshot->mcs_150_mileage !== null ? number_format($snapshot->mcs_150_mileage) : 'N/A' }}
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Operating Authority</span>
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="fs-6 fw-bold text-navy my-2">
                        {{ \Illuminate\Support\Str::limit($snapshot->operating_authority_status ?? 'Unavailable', 38) }}
                    </div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">
                        Entity: {{ \Illuminate\Support\Str::limit($snapshot->entity_type ?? 'Unavailable', 26) }}
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Safety Rating</span>
                        <i class="bi bi-clipboard2-check"></i>
                    </div>
                    <div class="fs-5 fw-bold text-navy my-2">
                        {{ $safety['rating'] ?? $carrier->safety_rating ?? 'Not Rated' }}
                    </div>
                    <div class="text-muted-ui tabular-nums" style="font-size: 0.74rem;">
                        Rating Date: {{ $safety['rating_date'] ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Segmented Tab Navigation --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="btn-group btn-group-sm flex-wrap" style="background: var(--ui-muted); padding: 3px; border-radius: 8px;">
                <button type="button" class="btn btn-sm border-0 rounded-2 px-3 py-1" :class="tab === 'overview' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'" @click="tab = 'overview'" style="font-size: 0.8rem;">
                    Overview
                </button>
                <button type="button" class="btn btn-sm border-0 rounded-2 px-3 py-1" :class="tab === 'operations' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'" @click="tab = 'operations'" style="font-size: 0.8rem;">
                    Operations &amp; Cargo <span class="ms-1 badge rounded-pill" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.66rem;">{{ $selectedCargoCount }}</span>
                </button>
                <button type="button" class="btn btn-sm border-0 rounded-2 px-3 py-1" :class="tab === 'safety' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'" @click="tab = 'safety'" style="font-size: 0.8rem;">
                    Safety &amp; Inspections
                </button>
                <button type="button" class="btn btn-sm border-0 rounded-2 px-3 py-1" :class="tab === 'history' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'" @click="tab = 'history'" style="font-size: 0.8rem;">
                    History ({{ $snapshots->count() }})
                </button>
                <button type="button" class="btn btn-sm border-0 rounded-2 px-3 py-1" :class="tab === 'workspace' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'" @click="tab = 'workspace'" style="font-size: 0.8rem;">
                    Notes &amp; Lists ({{ $notes->count() }})
                </button>
            </div>
            <div class="text-muted-ui small tabular-nums">
                Data As Of: <span class="fw-medium text-navy">{{ $snapshot->data_as_of_date?->toDateString() ?? 'Unavailable' }}</span>
            </div>
        </div>

        {{-- Tab 1: Overview --}}
        <div x-show="tab === 'overview'" class="row g-3">
            <div class="col-lg-6">
                <div class="shadcn-card p-3 p-md-4 h-100">
                    <div class="fw-semibold text-navy mb-3 pb-2 border-bottom" style="border-color: var(--ui-border) !important;">
                        <i class="bi bi-building me-2 text-muted-ui"></i>Company &amp; Authority Information
                    </div>
                    <dl class="row mb-0 small g-2">
                        <dt class="col-sm-5 text-muted-ui fw-normal">Entity Type</dt>
                        <dd class="col-sm-7 fw-medium text-navy mb-1">{{ $snapshot->entity_type ?? 'Unavailable' }}</dd>

                        <dt class="col-sm-5 text-muted-ui fw-normal">USDOT Status</dt>
                        <dd class="col-sm-7 fw-medium text-navy mb-1">{{ $snapshot->usdot_status ?? 'Unavailable' }}</dd>

                        <dt class="col-sm-5 text-muted-ui fw-normal">Out-of-Service Date</dt>
                        <dd class="col-sm-7 text-navy mb-1 tabular-nums">{{ $snapshot->out_of_service_date?->toDateString() ?? 'None' }}</dd>

                        <dt class="col-sm-5 text-muted-ui fw-normal">Operating Authority</dt>
                        <dd class="col-sm-7 fw-medium text-navy mb-1">{{ $snapshot->operating_authority_status ?? 'Unavailable' }}</dd>

                        <dt class="col-sm-5 text-muted-ui fw-normal">State Carrier ID</dt>
                        <dd class="col-sm-7 text-navy mb-1 tabular-nums">{{ $snapshot->state_carrier_id ?? 'Unavailable' }}</dd>

                        <dt class="col-sm-5 text-muted-ui fw-normal">DUNS Number</dt>
                        <dd class="col-sm-7 text-navy mb-1 tabular-nums">{{ $snapshot->duns_number ?? 'Unavailable' }}</dd>

                        <dt class="col-sm-5 text-muted-ui fw-normal">Source</dt>
                        <dd class="col-sm-7 text-muted-ui mb-0">
                            @if ($snapshot->source_url)
                                <a href="{{ $snapshot->source_url }}" target="_blank" rel="noopener noreferrer" class="text-accent text-decoration-none">FMCSA SAFER Snapshot &#8599;</a>
                            @else
                                FMCSA SAFER
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="shadcn-card p-3 p-md-4 h-100">
                    <div class="fw-semibold text-navy mb-3 pb-2 border-bottom" style="border-color: var(--ui-border) !important;">
                        <i class="bi bi-geo-alt me-2 text-muted-ui"></i>Location, Contact &amp; MCS-150
                    </div>
                    <dl class="row mb-0 small g-2">
                        <dt class="col-sm-5 text-muted-ui fw-normal">Physical Address</dt>
                        <dd class="col-sm-7 fw-medium text-navy mb-1">{{ $snapshot->physical_address ?? 'Unavailable' }}</dd>

                        <dt class="col-sm-5 text-muted-ui fw-normal">Mailing Address</dt>
                        <dd class="col-sm-7 text-navy mb-1">{{ $snapshot->mailing_address ?? 'Unavailable' }}</dd>

                        <dt class="col-sm-5 text-muted-ui fw-normal">Phone Number</dt>
                        <dd class="col-sm-7 fw-medium text-navy mb-1 tabular-nums">{{ $snapshot->phone ?? 'Unavailable' }}</dd>

                        <dt class="col-sm-5 text-muted-ui fw-normal">Power Units / Non-CMV</dt>
                        <dd class="col-sm-7 text-navy mb-1 tabular-nums">
                            {{ $snapshot->power_units !== null ? number_format($snapshot->power_units) : 'Unavailable' }}
                            / {{ $snapshot->non_cmv_units !== null ? number_format($snapshot->non_cmv_units) : 'Unavailable' }}
                        </dd>

                        <dt class="col-sm-5 text-muted-ui fw-normal">Drivers</dt>
                        <dd class="col-sm-7 text-navy mb-1 tabular-nums">{{ $snapshot->drivers !== null ? number_format($snapshot->drivers) : 'Unavailable' }}</dd>

                        <dt class="col-sm-5 text-muted-ui fw-normal">MCS-150 Form Date</dt>
                        <dd class="col-sm-7 text-navy mb-1 tabular-nums">{{ $snapshot->mcs_150_form_date?->toDateString() ?? 'Unavailable' }}</dd>

                        <dt class="col-sm-5 text-muted-ui fw-normal">MCS-150 Mileage</dt>
                        <dd class="col-sm-7 text-navy mb-0 tabular-nums">
                            {{ $snapshot->mcs_150_mileage !== null ? number_format($snapshot->mcs_150_mileage) . ($snapshot->mcs_150_mileage_year ? " ({$snapshot->mcs_150_mileage_year})" : '') : 'Unavailable' }}
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Tab 2: Operations & Cargo --}}
        <div x-show="tab === 'operations'" x-cloak class="row g-3">
            <div class="col-lg-4">
                <div class="shadcn-card p-3 p-md-4 h-100">
                    <div class="fw-semibold text-navy mb-3 pb-2 border-bottom" style="border-color: var(--ui-border) !important;">Operation Classification</div>
                    <div class="d-flex flex-column gap-2 small">
                        @forelse ($opClasses as $label => $selected)
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom" style="border-color: var(--ui-border) !important;">
                                <span class="{{ $selected ? 'fw-medium text-navy' : 'text-muted-ui' }}">{{ $label }}</span>
                                @if ($selected)
                                    <span class="badge rounded-pill" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.7rem;">Selected</span>
                                @else
                                    <span class="text-muted-ui" style="font-size: 0.72rem;">—</span>
                                @endif
                            </div>
                        @empty
                            <div class="text-muted-ui">No operation classification data available.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="shadcn-card p-3 p-md-4 h-100">
                    <div class="fw-semibold text-navy mb-3 pb-2 border-bottom" style="border-color: var(--ui-border) !important;">Carrier Operation</div>
                    <div class="d-flex flex-column gap-2 small">
                        @forelse ($carrierOps as $label => $selected)
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom" style="border-color: var(--ui-border) !important;">
                                <span class="{{ $selected ? 'fw-medium text-navy' : 'text-muted-ui' }}">{{ $label }}</span>
                                @if ($selected)
                                    <span class="badge rounded-pill" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.7rem;">Selected</span>
                                @else
                                    <span class="text-muted-ui" style="font-size: 0.72rem;">—</span>
                                @endif
                            </div>
                        @empty
                            <div class="text-muted-ui">No carrier operation data available.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="shadcn-card p-3 p-md-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom" style="border-color: var(--ui-border) !important;">
                        <span class="fw-semibold text-navy">Cargo Classification</span>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-accent fw-medium" style="font-size: 0.74rem;" @click="showAllCargo = !showAllCargo">
                            <span x-text="showAllCargo ? 'Selected only' : 'Show all ({{ count($cargoClasses) }})'"></span>
                        </button>
                    </div>
                    <div class="d-flex flex-column gap-2 small" style="max-height: 400px; overflow-y: auto;">
                        @forelse ($cargoClasses as $label => $selected)
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom"
                                 style="border-color: var(--ui-border) !important;"
                                 @if (!$selected) x-show="showAllCargo" x-cloak @endif>
                                <span class="{{ $selected ? 'fw-medium text-navy' : 'text-muted-ui' }}">{{ $label }}</span>
                                @if ($selected)
                                    <span class="badge rounded-pill" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.7rem;">Selected</span>
                                @else
                                    <span class="text-muted-ui" style="font-size: 0.72rem;">—</span>
                                @endif
                            </div>
                        @empty
                            <div class="text-muted-ui">No cargo classification data available.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Tab 3: Safety & Inspections --}}
        <div x-show="tab === 'safety'" x-cloak class="row g-3">
            <div class="col-12">
                <div class="shadcn-card p-3 p-md-4">
                    <div class="fw-semibold text-navy mb-3 pb-2 border-bottom" style="border-color: var(--ui-border) !important;">Safety Rating Summary</div>
                    <div class="row g-3 small">
                        <div class="col-6 col-md-3">
                            <div class="text-muted-ui">Rating</div>
                            <div class="fw-semibold text-navy mt-1">{{ $safety['rating'] ?? 'Unavailable' }}</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-muted-ui">Rating Date</div>
                            <div class="fw-semibold text-navy mt-1 tabular-nums">{{ $safety['rating_date'] ?? 'Unavailable' }}</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-muted-ui">Review Date</div>
                            <div class="fw-semibold text-navy mt-1 tabular-nums">{{ $safety['review_date'] ?? 'Unavailable' }}</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-muted-ui">Review Type</div>
                            <div class="fw-semibold text-navy mt-1">{{ $safety['review_type'] ?? 'Unavailable' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="shadcn-card overflow-hidden h-100">
                    <div class="p-3 p-md-4 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">
                        US Inspections &amp; Out-of-Service Rates
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 small tabular-nums">
                            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                                <tr>
                                    <th class="ps-4 py-2 fw-medium">Category</th>
                                    <th class="py-2 fw-medium text-end">Inspections</th>
                                    <th class="py-2 fw-medium text-end">Out of Service</th>
                                    <th class="py-2 fw-medium text-end">OOS %</th>
                                    <th class="pe-4 py-2 fw-medium text-end">Nat'l Avg</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4 py-2 fw-medium text-navy">Vehicle</td>
                                    <td class="text-end">{{ $usi['vehicle_inspections'] ?? '—' }}</td>
                                    <td class="text-end">{{ $usi['vehicle_oos'] ?? '—' }}</td>
                                    <td class="text-end fw-semibold text-navy">{{ isset($usi['vehicle_oos_pct']) && $usi['vehicle_oos_pct'] !== null ? $usi['vehicle_oos_pct'].'%' : '—' }}</td>
                                    <td class="pe-4 text-end text-muted-ui">{{ isset($usi['vehicle_natl_avg']) && $usi['vehicle_natl_avg'] !== null ? $usi['vehicle_natl_avg'].'%' : '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-4 py-2 fw-medium text-navy">Driver</td>
                                    <td class="text-end">{{ $usi['driver_inspections'] ?? '—' }}</td>
                                    <td class="text-end">{{ $usi['driver_oos'] ?? '—' }}</td>
                                    <td class="text-end fw-semibold text-navy">{{ isset($usi['driver_oos_pct']) && $usi['driver_oos_pct'] !== null ? $usi['driver_oos_pct'].'%' : '—' }}</td>
                                    <td class="pe-4 text-end text-muted-ui">{{ isset($usi['driver_natl_avg']) && $usi['driver_natl_avg'] !== null ? $usi['driver_natl_avg'].'%' : '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-4 py-2 fw-medium text-navy">Hazmat</td>
                                    <td class="text-end">{{ $usi['hazmat_inspections'] ?? '—' }}</td>
                                    <td class="text-end">{{ $usi['hazmat_oos'] ?? '—' }}</td>
                                    <td class="text-end fw-semibold text-navy">{{ isset($usi['hazmat_oos_pct']) && $usi['hazmat_oos_pct'] !== null ? $usi['hazmat_oos_pct'].'%' : '—' }}</td>
                                    <td class="pe-4 text-end text-muted-ui">{{ isset($usi['hazmat_natl_avg']) && $usi['hazmat_natl_avg'] !== null ? $usi['hazmat_natl_avg'].'%' : '—' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="shadcn-card p-3 p-md-4 mb-3">
                    <div class="fw-semibold text-navy mb-3">US Crash Summary</div>
                    <div class="row g-2 text-center tabular-nums">
                        <div class="col-3">
                            <div class="p-2 rounded-2 border" style="border-color: var(--ui-border) !important; background: var(--ui-muted);">
                                <div class="fs-5 fw-bold text-navy">{{ $usc['fatal'] ?? '—' }}</div>
                                <div class="text-muted-ui" style="font-size: 0.7rem;">Fatal</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded-2 border" style="border-color: var(--ui-border) !important; background: var(--ui-muted);">
                                <div class="fs-5 fw-bold text-navy">{{ $usc['injury'] ?? '—' }}</div>
                                <div class="text-muted-ui" style="font-size: 0.7rem;">Injury</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded-2 border" style="border-color: var(--ui-border) !important; background: var(--ui-muted);">
                                <div class="fs-5 fw-bold text-navy">{{ $usc['tow'] ?? '—' }}</div>
                                <div class="text-muted-ui" style="font-size: 0.7rem;">Tow</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded-2 border" style="border-color: var(--ui-border) !important; background: #FFFFFF;">
                                <div class="fs-5 fw-bold text-navy">{{ $usc['total'] ?? '—' }}</div>
                                <div class="text-muted-ui fw-medium" style="font-size: 0.7rem;">Total</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="shadcn-card p-3 p-md-4">
                    <div class="fw-semibold text-navy mb-2">Canadian Inspections &amp; Crashes</div>
                    <div class="small text-muted-ui mb-1">
                        Inspections &mdash; Vehicle: <strong class="text-navy">{{ $cai['vehicle_inspections'] ?? '—' }}</strong>,
                        Driver: <strong class="text-navy">{{ $cai['driver_inspections'] ?? '—' }}</strong>,
                        Hazmat: <strong class="text-navy">{{ $cai['hazmat_inspections'] ?? '—' }}</strong>
                    </div>
                    <div class="small text-muted-ui">
                        Crashes &mdash; Fatal: <strong class="text-navy">{{ $cac['fatal'] ?? '—' }}</strong>,
                        Injury: <strong class="text-navy">{{ $cac['injury'] ?? '—' }}</strong>,
                        Tow: <strong class="text-navy">{{ $cac['tow'] ?? '—' }}</strong>,
                        Total: <strong class="text-navy">{{ $cac['total'] ?? '—' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tab 4: Snapshot History --}}
        <div x-show="tab === 'history'" x-cloak class="shadcn-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small tabular-nums">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr>
                            <th class="ps-4 py-2 fw-medium">Snapshot</th>
                            <th class="py-2 fw-medium">Retrieved At</th>
                            <th class="py-2 fw-medium">Legal Name</th>
                            <th class="py-2 fw-medium">Status</th>
                            <th class="py-2 fw-medium text-end">Units</th>
                            <th class="py-2 fw-medium">Changed Fields</th>
                            <th class="pe-4 py-2 fw-medium text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($snapshots as $hist)
                            <tr class="{{ $hist->id === $snapshot->id ? 'bg-light' : '' }}">
                                <td class="ps-4 py-3 fw-semibold text-navy">#{{ $hist->id }}</td>
                                <td class="text-muted-ui">{{ $hist->retrieved_at->format('Y-m-d H:i:s') }}</td>
                                <td class="text-navy">{{ $hist->legal_name ?? 'Unavailable' }}</td>
                                <td>{{ $hist->usdot_status ?? 'Unavailable' }}</td>
                                <td class="text-end">{{ $hist->power_units ?? 'N/A' }}</td>
                                <td>
                                    @if ($hist->diff_from_previous)
                                        @foreach (array_keys($hist->diff_from_previous) as $field)
                                            <span class="badge rounded-1 me-1" style="background: var(--ui-muted); color: var(--ui-text); border: 1px solid var(--ui-border); font-size: 0.68rem;">{{ $field }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted-ui">Initial / None</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-end">
                                    @if ($hist->id === $snapshot->id)
                                        <span class="badge rounded-pill" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.7rem;">Viewing</span>
                                    @else
                                        <a href="{{ route('company.carriers.show', [$carrier, 'snapshot_id' => $hist->id]) }}" class="shadcn-btn-outline btn-sm py-1 px-2 text-decoration-none" style="font-size: 0.74rem;">View</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tab 5: Notes & Lists --}}
        <div x-show="tab === 'workspace'" x-cloak class="row g-3">
            <div class="col-lg-7">
                <div class="shadcn-card p-3 p-md-4 h-100">
                    <div class="fw-semibold text-navy mb-3">Internal Company Notes</div>
                    <form method="POST" action="{{ route('company.carriers.notes.store', $carrier) }}" class="mb-4">
                        @csrf
                        <textarea name="note" class="form-control form-control-sm shadow-none mb-2" style="border-color: var(--ui-border);" rows="3" placeholder="Add an internal compliance, dispatch, or rate note for your team..." required></textarea>
                        <button type="submit" class="btn shadcn-btn-dark btn-sm">Add Note</button>
                    </form>
                    <div class="d-flex flex-column gap-3">
                        @forelse ($notes as $note)
                            <div class="p-3 rounded-2 border" style="border-color: var(--ui-border) !important; background: var(--ui-muted);">
                                <div class="d-flex justify-content-between align-items-center mb-1 small">
                                    <span class="fw-semibold text-navy">{{ $note->user?->name ?? 'Team Member' }}</span>
                                    <span class="text-muted-ui" style="font-size: 0.72rem;">{{ $note->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="small text-navy">{{ $note->note }}</div>
                            </div>
                        @empty
                            <div class="text-muted-ui small">No internal notes yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="shadcn-card p-3 p-md-4 h-100">
                    <div class="fw-semibold text-navy mb-3">Assign to Carrier List</div>
                    @if (!empty($assignedListIds))
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @foreach ($lists->whereIn('id', $assignedListIds) as $assignedList)
                                <a href="{{ route('company.lists.show', $assignedList) }}" class="badge rounded-pill text-decoration-none px-2 py-1" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.74rem;">
                                    <i class="bi bi-folder-check me-1"></i>{{ $assignedList->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                    @if ($lists->isEmpty())
                        <p class="small text-muted-ui mb-2">No lists created yet.</p>
                        <a href="{{ route('company.lists.index') }}" class="shadcn-btn-outline btn-sm text-decoration-none">Create a List</a>
                    @else
                        <form method="POST" action="{{ route('company.carriers.add-to-list', $carrier) }}" class="d-flex gap-2">
                            @csrf
                            <select name="carrier_list_id" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                                @foreach ($lists as $list)
                                    <option value="{{ $list->id }}">{{ $list->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn shadcn-btn-dark btn-sm text-nowrap">Add to List</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div class="shadcn-card p-5 text-center">
            <i class="bi bi-database-exclamation fs-2 text-muted-ui d-block mb-2"></i>
            <div class="fw-semibold text-navy mb-1">No snapshot data available</div>
            <p class="text-muted-ui small mb-3">Click Refresh Snapshot above to collect the latest SAFER Company Snapshot for this carrier.</p>
        </div>
    @endif
</div>

<script>
function carrierProfileState() {
    return {
        tab: 'overview',
        showAllCargo: false
    };
}
</script>
@endsection
