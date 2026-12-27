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

    $rawDuns = trim((string) ($snapshot?->duns_number ?? ''));
    $cleanDuns = ($rawDuns !== '' && !preg_match('/^[0\s\-]+$/', $rawDuns)) ? $rawDuns : null;

    $opClasses = $snapshot?->operation_classifications ?? [];
    $selectedOpClasses = collect($opClasses)->filter()->keys()->values();
    $carrierOps = $snapshot?->carrier_operations ?? [];
    $selectedCarrierOps = collect($carrierOps)->filter()->keys()->values();
    $cargoClasses = $snapshot?->cargo_classifications ?? [];
    $selectedCargoClasses = collect($cargoClasses)->filter()->keys()->values();

    $usi = $snapshot?->us_inspections ?? [];
    $usc = $snapshot?->us_crashes ?? [];
    $cai = $snapshot?->canadian_inspections ?? [];
    $cac = $snapshot?->canadian_crashes ?? [];
    $safety = $snapshot?->safety_rating_data ?? [];
    $ratingValue = ($safety['rating'] ?? null) ?: ($carrier->safety_rating ?? 'Not Rated');
    if (strtolower((string) $ratingValue) === 'none') {
        $ratingValue = 'Not Rated';
    }

    $inspectionRows = [
        [
            'label' => 'Vehicle',
            'inspections' => $usi['vehicle_inspections'] ?? null,
            'oos' => $usi['vehicle_oos'] ?? null,
            'pct' => $usi['vehicle_oos_pct'] ?? null,
            'natl' => $usi['national_vehicle_oos_pct'] ?? ($usi['vehicle_natl_avg'] ?? null),
        ],
        [
            'label' => 'Driver',
            'inspections' => $usi['driver_inspections'] ?? null,
            'oos' => $usi['driver_oos'] ?? null,
            'pct' => $usi['driver_oos_pct'] ?? null,
            'natl' => $usi['national_driver_oos_pct'] ?? ($usi['driver_natl_avg'] ?? null),
        ],
        [
            'label' => 'Hazmat',
            'inspections' => $usi['hazmat_inspections'] ?? null,
            'oos' => $usi['hazmat_oos'] ?? null,
            'pct' => $usi['hazmat_oos_pct'] ?? null,
            'natl' => $usi['national_hazmat_oos_pct'] ?? ($usi['hazmat_natl_avg'] ?? null),
        ],
    ];
@endphp

<div x-data="carrierProfileState()">
    {{-- Top Breadcrumb & Historical Notice --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('company.carriers.index') }}" class="text-muted-ui text-decoration-none">Carrier Database</a></li>
                <li class="breadcrumb-item active text-navy fw-medium" aria-current="page">{{ $legalName }}</li>
            </ol>
        </nav>
        @if (!$isLatest && $snapshot)
            <a href="{{ route('company.carriers.show', $carrier) }}" class="badge rounded-pill text-decoration-none px-3 py-1" style="background: #FEF3C7; color: #92400E;">
                <i class="bi bi-clock-history me-1"></i>Viewing Historical Snapshot #{{ $snapshot->id }} &middot; Return to Latest
            </a>
        @endif
    </div>

    {{-- Executive Header Card --}}
    <div class="shadcn-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div class="d-flex align-items-start gap-3">
                <div class="d-none d-sm-flex align-items-center justify-content-center rounded-3 border flex-shrink-0"
                     style="width: 48px; height: 48px; background: var(--ui-muted); border-color: var(--ui-border) !important;">
                    <i class="bi bi-building fs-5 text-navy"></i>
                </div>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <h1 class="h4 fw-bold text-navy mb-0">{{ $legalName }}</h1>
                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.73rem; border-color: var(--ui-border) !important;">
                            <span class="rounded-circle" style="width: 7px; height: 7px; background: {{ $isActive ? '#27815C' : ($statusText ? '#DC2626' : '#94A3B8') }};"></span>
                            <span class="fw-semibold text-navy">{{ $statusText !== '' ? $statusText : 'Status Unavailable' }}</span>
                        </span>
                        @if ($snapshot?->entity_type)
                            <span class="px-2 py-1 rounded-1 fw-medium" style="background: var(--ui-muted); color: var(--ui-text-muted); font-size: 0.72rem;">
                                {{ $snapshot->entity_type }}
                            </span>
                        @endif
                    </div>

                    @if ($dbaName)
                        <div class="text-muted-ui small mb-2">DBA: {{ $dbaName }}</div>
                    @endif

                    <div class="d-flex flex-wrap align-items-center gap-2 small mt-2">
                        <button type="button"
                                class="btn btn-sm px-2 py-1 rounded-1 border fw-semibold text-navy tabular-nums d-inline-flex align-items-center gap-1"
                                style="background: var(--ui-muted); border-color: var(--ui-border) !important; font-size: 0.74rem;"
                                @click="copyText('{{ $carrier->usdot_number }}', 'usdot')">
                            <span>USDOT {{ $carrier->usdot_number ?? 'Unavailable' }}</span>
                            <i class="bi" :class="copied === 'usdot' ? 'bi-check2 text-accent' : 'bi-copy text-muted-ui'" style="font-size: 0.68rem;"></i>
                        </button>

                        @if ($carrier->mc_number)
                            <button type="button"
                                    class="btn btn-sm px-2 py-1 rounded-1 border fw-medium text-navy tabular-nums d-inline-flex align-items-center gap-1"
                                    style="background: #FFFFFF; border-color: var(--ui-border) !important; font-size: 0.74rem;"
                                    @click="copyText('{{ $carrier->mc_number }}', 'mc')">
                                <span>{{ $carrier->mc_number }}</span>
                                <i class="bi" :class="copied === 'mc' ? 'bi-check2 text-accent' : 'bi-copy text-muted-ui'" style="font-size: 0.68rem;"></i>
                            </button>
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

                        <span class="text-muted-ui tabular-nums ms-1" style="font-size: 0.74rem;">
                            <i class="bi bi-clock me-1"></i>Snapshot #{{ $snapshot?->id ?? '—' }} &middot; {{ $snapshot?->retrieved_at?->format('M d, Y H:i') ?? 'N/A' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Primary Actions --}}
            <div class="d-flex flex-wrap align-items-center gap-2">
                <form method="POST" action="{{ route('company.carriers.refresh', $carrier) }}">
                    @csrf
                    <button type="submit" class="shadcn-btn-outline btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-arrow-clockwise"></i>
                        <span>Refresh</span>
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
                        <button type="submit" class="shadcn-btn-outline btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-bookmark-check-fill text-accent"></i>
                            <span>Saved</span>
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
                <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Power Units</span>
                        <i class="bi bi-truck"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2">
                        {{ $snapshot->power_units !== null ? number_format($snapshot->power_units) : 'N/A' }}
                    </div>
                    <div class="text-muted-ui tabular-nums" style="font-size: 0.74rem;">
                        Non-CMV Units: {{ $snapshot->non_cmv_units !== null ? number_format($snapshot->non_cmv_units) : 'N/A' }}
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Drivers</span>
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2">
                        {{ $snapshot->drivers !== null ? number_format($snapshot->drivers) : 'N/A' }}
                    </div>
                    <div class="text-muted-ui tabular-nums" style="font-size: 0.74rem;">
                        MCS-150 Mileage: {{ $snapshot->mcs_150_mileage !== null ? number_format($snapshot->mcs_150_mileage) : 'N/A' }}
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Operating Authority</span>
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="fw-bold text-navy my-2" style="font-size: 0.92rem; line-height: 1.35;">
                        {{ $snapshot->operating_authority_status ?? 'Unavailable' }}
                    </div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">
                        Entity: {{ $snapshot->entity_type ?? 'Unavailable' }}
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Safety Rating</span>
                        <i class="bi bi-clipboard2-check"></i>
                    </div>
                    <div class="fs-4 fw-bold text-navy my-2">
                        {{ $ratingValue }}
                    </div>
                    <div class="text-muted-ui tabular-nums" style="font-size: 0.74rem;">
                        Rating Date: {{ $safety['rating_date'] ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- 2-Column Enterprise Intelligence Layout --}}
        <div class="row g-4">
            {{-- Left 8 Columns: Core SAFER Intelligence --}}
            <div class="col-lg-8 d-flex flex-column gap-4">
                {{-- 1. Company & Contact Details --}}
                <div class="shadcn-card overflow-hidden">
                    <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--ui-border) !important;">
                        <span class="fw-semibold text-navy">Company &amp; Contact Information</span>
                        @if ($snapshot->source_url)
                            <a href="{{ $snapshot->source_url }}" target="_blank" rel="noopener noreferrer" class="small text-accent text-decoration-none fw-medium">
                                View on SAFER &#8599;
                            </a>
                        @endif
                    </div>
                    <div class="p-4">
                        <div class="row g-3 small">
                            <div class="col-md-6">
                                <div class="text-muted-ui mb-1" style="font-size: 0.74rem;">Physical Address</div>
                                <div class="fw-medium text-navy">{{ $snapshot->physical_address ?? 'Unavailable' }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-muted-ui mb-1" style="font-size: 0.74rem;">Mailing Address</div>
                                <div class="fw-medium text-navy">{{ $snapshot->mailing_address ?? 'Unavailable' }}</div>
                            </div>
                            <div class="col-sm-4">
                                <div class="text-muted-ui mb-1" style="font-size: 0.74rem;">Phone</div>
                                <div class="fw-semibold text-navy tabular-nums">{{ $snapshot->phone ?? 'Unavailable' }}</div>
                            </div>
                            <div class="col-sm-4">
                                <div class="text-muted-ui mb-1" style="font-size: 0.74rem;">State Carrier ID</div>
                                <div class="fw-medium text-navy tabular-nums">{{ $snapshot->state_carrier_id ?? 'Unavailable' }}</div>
                            </div>
                            <div class="col-sm-4">
                                <div class="text-muted-ui mb-1" style="font-size: 0.74rem;">DUNS Number</div>
                                <div class="fw-medium text-navy tabular-nums">{{ $cleanDuns ?? 'Unavailable' }}</div>
                            </div>
                            @if ($snapshot->out_of_service_date)
                                <div class="col-12">
                                    <div class="p-2 px-3 rounded-2 border d-inline-flex align-items-center gap-2" style="background: #FEF2F2; border-color: #FECACA !important; color: #991B1B;">
                                        <i class="bi bi-exclamation-octagon"></i>
                                        <span class="fw-medium">Out-of-Service Date: {{ $snapshot->out_of_service_date->toDateString() }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- 2. Operations & Cargo Classifications --}}
                <div class="shadcn-card overflow-hidden">
                    <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--ui-border) !important;">
                        <span class="fw-semibold text-navy">Operations &amp; Cargo Classifications</span>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-accent fw-medium" style="font-size: 0.76rem;" @click="showAllClassifications = !showAllClassifications">
                            <span x-text="showAllClassifications ? 'Show Active Only' : 'Inspect All Categories'"></span>
                        </button>
                    </div>
                    <div class="p-4 d-flex flex-column gap-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="text-muted-ui mb-2" style="font-size: 0.74rem;">Operation Classification</div>
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse ($selectedOpClasses as $label)
                                        <span class="badge rounded-pill px-2 py-1 fw-medium" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.73rem;">
                                            <i class="bi bi-check2 me-1"></i>{{ $label }}
                                        </span>
                                    @empty
                                        <span class="small text-muted-ui">None selected</span>
                                    @endforelse
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-muted-ui mb-2" style="font-size: 0.74rem;">Carrier Operation</div>
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse ($selectedCarrierOps as $label)
                                        <span class="badge rounded-pill px-2 py-1 fw-medium" style="background: var(--ui-muted); color: var(--ui-text); border: 1px solid var(--ui-border); font-size: 0.73rem;">
                                            {{ $label }}
                                        </span>
                                    @empty
                                        <span class="small text-muted-ui">None selected</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 border-top" style="border-color: var(--ui-border) !important;">
                            <div class="text-muted-ui mb-2" style="font-size: 0.74rem;">
                                Cargo Carried ({{ $selectedCargoClasses->count() }} of {{ count($cargoClasses) }} selected)
                            </div>
                            <div class="d-flex flex-wrap gap-1">
                                @forelse ($selectedCargoClasses as $label)
                                    <span class="badge rounded-1 px-2 py-1 fw-medium" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.73rem;">
                                        {{ $label }}
                                    </span>
                                @empty
                                    <span class="small text-muted-ui">No cargo classifications selected on SAFER.</span>
                                @endforelse
                            </div>
                        </div>

                        {{-- Expandable Full Matrix --}}
                        <div x-show="showAllClassifications" x-cloak class="pt-3 border-top" style="border-color: var(--ui-border) !important;">
                            <div class="row g-3 small">
                                <div class="col-md-4">
                                    <div class="fw-semibold text-navy mb-2">All Operation Classes</div>
                                    @foreach ($opClasses as $label => $selected)
                                        <div class="d-flex justify-content-between py-1 border-bottom" style="border-color: var(--ui-border) !important;">
                                            <span class="{{ $selected ? 'text-navy fw-medium' : 'text-muted-ui' }}">{{ $label }}</span>
                                            <span>{{ $selected ? 'Yes' : '—' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="col-md-8">
                                    <div class="fw-semibold text-navy mb-2">All Cargo Categories</div>
                                    <div class="row g-2">
                                        @foreach ($cargoClasses as $label => $selected)
                                            <div class="col-sm-6">
                                                <div class="d-flex justify-content-between py-1 border-bottom" style="border-color: var(--ui-border) !important;">
                                                    <span class="{{ $selected ? 'text-navy fw-medium' : 'text-muted-ui' }}">{{ $label }}</span>
                                                    <span class="{{ $selected ? 'text-accent fw-semibold' : 'text-muted-ui' }}">{{ $selected ? 'Yes' : '—' }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. Safety, US Inspections & Crashes --}}
                <div class="shadcn-card overflow-hidden">
                    <div class="px-4 py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-color: var(--ui-border) !important;">
                        <span class="fw-semibold text-navy">US Inspections &amp; Crash History</span>
                        <span class="small text-muted-ui tabular-nums">Reference Date: {{ $usi['reference_date'] ?? 'N/A' }}</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0 small tabular-nums">
                            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                                <tr>
                                    <th class="ps-4 py-2 fw-medium">Inspection Type</th>
                                    <th class="py-2 fw-medium text-end">Inspections</th>
                                    <th class="py-2 fw-medium text-end">OOS Count</th>
                                    <th class="py-2 fw-medium text-end">Carrier OOS %</th>
                                    <th class="pe-4 py-2 fw-medium text-end">National Avg</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($inspectionRows as $row)
                                    @php
                                        $pct = $row['pct'];
                                        $natl = $row['natl'];
                                        $aboveAvg = $pct !== null && $natl !== null && $pct > $natl;
                                    @endphp
                                    <tr>
                                        <td class="ps-4 py-3 fw-medium text-navy">{{ $row['label'] }}</td>
                                        <td class="text-end">{{ $row['inspections'] !== null ? number_format($row['inspections']) : '—' }}</td>
                                        <td class="text-end">{{ $row['oos'] !== null ? number_format($row['oos']) : '—' }}</td>
                                        <td class="text-end">
                                            @if ($pct !== null)
                                                <span class="fw-semibold {{ $aboveAvg ? 'text-danger' : 'text-accent' }}">{{ $pct }}%</span>
                                            @else
                                                <span class="text-muted-ui">—</span>
                                            @endif
                                        </td>
                                        <td class="pe-4 text-end text-muted-ui">{{ $natl !== null ? $natl . '%' : '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-4 border-top" style="border-color: var(--ui-border) !important; background: #FAFBFC;">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-7">
                                <div class="text-muted-ui mb-2" style="font-size: 0.74rem;">US Crash Summary (24 Months)</div>
                                <div class="row g-2 text-center tabular-nums">
                                    <div class="col-3">
                                        <div class="p-2 rounded-2 border bg-white" style="border-color: var(--ui-border) !important;">
                                            <div class="fs-5 fw-bold text-navy">{{ $usc['fatal'] ?? '—' }}</div>
                                            <div class="text-muted-ui" style="font-size: 0.68rem;">Fatal</div>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="p-2 rounded-2 border bg-white" style="border-color: var(--ui-border) !important;">
                                            <div class="fs-5 fw-bold text-navy">{{ $usc['injury'] ?? '—' }}</div>
                                            <div class="text-muted-ui" style="font-size: 0.68rem;">Injury</div>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="p-2 rounded-2 border bg-white" style="border-color: var(--ui-border) !important;">
                                            <div class="fs-5 fw-bold text-navy">{{ $usc['tow'] ?? '—' }}</div>
                                            <div class="text-muted-ui" style="font-size: 0.68rem;">Tow</div>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="p-2 rounded-2 border bg-white" style="border-color: var(--ui-border) !important;">
                                            <div class="fs-5 fw-bold text-navy">{{ $usc['total'] ?? '—' }}</div>
                                            <div class="text-muted-ui fw-semibold" style="font-size: 0.68rem;">Total</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5 small">
                                <div class="text-muted-ui mb-2" style="font-size: 0.74rem;">Canadian Inspections &amp; Crashes</div>
                                <div class="d-flex justify-content-between py-1 border-bottom" style="border-color: var(--ui-border) !important;">
                                    <span class="text-muted-ui">Inspections (V / D / H)</span>
                                    <span class="fw-medium text-navy tabular-nums">
                                        {{ $cai['vehicle_inspections'] ?? '—' }} / {{ $cai['driver_inspections'] ?? '—' }} / {{ $cai['hazmat_inspections'] ?? '—' }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between py-1">
                                    <span class="text-muted-ui">Crashes (F / I / T / Total)</span>
                                    <span class="fw-medium text-navy tabular-nums">
                                        {{ $cac['fatal'] ?? '—' }} / {{ $cac['injury'] ?? '—' }} / {{ $cac['tow'] ?? '—' }} / {{ $cac['total'] ?? '—' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 4. Snapshot History --}}
                <div class="shadcn-card overflow-hidden">
                    <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--ui-border) !important;">
                        <span class="fw-semibold text-navy">Snapshot History</span>
                        <span class="small text-muted-ui tabular-nums">{{ $snapshots->count() }} recorded</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small tabular-nums">
                            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                                <tr>
                                    <th class="ps-4 py-2 fw-medium">Snapshot</th>
                                    <th class="py-2 fw-medium">Retrieved At</th>
                                    <th class="py-2 fw-medium">Status</th>
                                    <th class="py-2 fw-medium text-end">Units</th>
                                    <th class="py-2 fw-medium">Changes</th>
                                    <th class="pe-4 py-2 fw-medium text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($snapshots as $hist)
                                    <tr class="{{ $hist->id === $snapshot->id ? 'bg-light' : '' }}">
                                        <td class="ps-4 py-2 fw-semibold text-navy">#{{ $hist->id }}</td>
                                        <td class="text-muted-ui">{{ $hist->retrieved_at->format('Y-m-d H:i') }}</td>
                                        <td>{{ $hist->usdot_status ?? 'Unavailable' }}</td>
                                        <td class="text-end">{{ $hist->power_units ?? 'N/A' }}</td>
                                        <td>
                                            @if ($hist->diff_from_previous)
                                                @foreach (array_keys($hist->diff_from_previous) as $field)
                                                    <span class="badge rounded-1 me-1" style="background: var(--ui-muted); color: var(--ui-text); border: 1px solid var(--ui-border); font-size: 0.66rem;">{{ $field }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted-ui">Initial / None</span>
                                            @endif
                                        </td>
                                        <td class="pe-4 text-end">
                                            @if ($hist->id === $snapshot->id)
                                                <span class="badge rounded-pill" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.68rem;">Active</span>
                                            @else
                                                <a href="{{ route('company.carriers.show', [$carrier, 'snapshot_id' => $hist->id]) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;">View</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Right 4 Columns: Fleet, Lists, Notes & Audit --}}
            <div class="col-lg-4 d-flex flex-column gap-4">
                {{-- MCS-150 & Data Freshness --}}
                <div class="shadcn-card p-3 p-md-4">
                    <div class="fw-semibold text-navy mb-3 pb-2 border-bottom" style="border-color: var(--ui-border) !important;">
                        MCS-150 &amp; Source Metadata
                    </div>
                    <div class="d-flex flex-column gap-2 small tabular-nums">
                        <div class="d-flex justify-content-between py-1 border-bottom" style="border-color: var(--ui-border) !important;">
                            <span class="text-muted-ui">MCS-150 Form Date</span>
                            <span class="fw-medium text-navy">{{ $snapshot->mcs_150_form_date?->toDateString() ?? 'Unavailable' }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom" style="border-color: var(--ui-border) !important;">
                            <span class="text-muted-ui">MCS-150 Mileage</span>
                            <span class="fw-medium text-navy">
                                {{ $snapshot->mcs_150_mileage !== null ? number_format($snapshot->mcs_150_mileage) . ($snapshot->mcs_150_mileage_year ? " ({$snapshot->mcs_150_mileage_year})" : '') : 'Unavailable' }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom" style="border-color: var(--ui-border) !important;">
                            <span class="text-muted-ui">Safety Review Date</span>
                            <span class="fw-medium text-navy">{{ $safety['review_date'] ?? 'Unavailable' }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom" style="border-color: var(--ui-border) !important;">
                            <span class="text-muted-ui">Safety Review Type</span>
                            <span class="fw-medium text-navy">{{ $safety['review_type'] ?? 'Unavailable' }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted-ui">Source Data As Of</span>
                            <span class="fw-semibold text-navy">{{ $snapshot->data_as_of_date?->toDateString() ?? 'Unavailable' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Workspace Lists --}}
                <div class="shadcn-card p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold text-navy">Workspace Lists</span>
                        <a href="{{ route('company.lists.index') }}" class="small text-muted-ui text-decoration-none">Manage</a>
                    </div>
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
                            <button type="submit" class="btn shadcn-btn-dark btn-sm text-nowrap">Add</button>
                        </form>
                    @endif
                </div>

                {{-- Internal Team Notes --}}
                <div class="shadcn-card p-3 p-md-4">
                    <div class="fw-semibold text-navy mb-3">Internal Team Notes</div>
                    <form method="POST" action="{{ route('company.carriers.notes.store', $carrier) }}" class="mb-3">
                        @csrf
                        <textarea name="note" class="form-control form-control-sm shadow-none mb-2" style="border-color: var(--ui-border);" rows="2" placeholder="Add compliance, dispatch, or rate note..." required></textarea>
                        <button type="submit" class="btn shadcn-btn-dark btn-sm w-100">Add Note</button>
                    </form>
                    <div class="d-flex flex-column gap-2" style="max-height: 280px; overflow-y: auto;">
                        @forelse ($notes as $note)
                            <div class="p-2 px-3 rounded-2 border" style="border-color: var(--ui-border) !important; background: var(--ui-muted);">
                                <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 0.72rem;">
                                    <span class="fw-semibold text-navy">{{ $note->user?->name ?? 'Team Member' }}</span>
                                    <span class="text-muted-ui">{{ $note->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="small text-navy">{{ $note->note }}</div>
                            </div>
                        @empty
                            <div class="text-muted-ui small">No internal notes yet.</div>
                        @endforelse
                    </div>
                </div>

                {{-- Collection Logs --}}
                @if ($logs->isNotEmpty())
                    <div class="shadcn-card p-3 p-md-4">
                        <div class="fw-semibold text-navy mb-3">Recent Collection Runs</div>
                        <div class="d-flex flex-column gap-2 small tabular-nums">
                            @foreach ($logs->take(5) as $log)
                                <div class="d-flex justify-content-between align-items-center py-1 border-bottom" style="border-color: var(--ui-border) !important;">
                                    <div>
                                        <span class="fw-medium text-navy">#{{ $log->id }}</span>
                                        <span class="text-muted-ui ms-1">{{ $log->created_at->format('M d, H:i') }}</span>
                                    </div>
                                    <span class="badge rounded-pill" style="background: {{ $log->status === 'completed' ? 'var(--ui-accent-soft)' : 'var(--ui-muted)' }}; color: {{ $log->status === 'completed' ? 'var(--ui-accent)' : 'var(--ui-text-muted)' }}; font-size: 0.68rem;">
                                        {{ ucfirst($log->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="shadcn-card p-5 text-center">
            <i class="bi bi-database-exclamation fs-2 text-muted-ui d-block mb-2"></i>
            <div class="fw-semibold text-navy mb-1">No snapshot data available</div>
            <p class="text-muted-ui small mb-3">Click Refresh above to collect the latest SAFER Company Snapshot for this carrier.</p>
        </div>
    @endif
</div>

<script>
function carrierProfileState() {
    return {
        showAllClassifications: false,
        copied: null,
        copyText(value, key) {
            if (!value || !navigator.clipboard) return;
            navigator.clipboard.writeText(value).then(() => {
                this.copied = key;
                setTimeout(() => {
                    if (this.copied === key) this.copied = null;
                }, 1500);
            });
        }
    };
}
</script>
@endsection
