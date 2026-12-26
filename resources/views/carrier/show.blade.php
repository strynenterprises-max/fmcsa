@extends('layouts.app')
@section('title', $carrier->legal_name ?? 'Carrier Profile')
@section('page_title', 'Carrier Profile')
@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <h2 class="h4 fw-bold mb-1">{{ $snapshot?->legal_name ?? $carrier->legal_name ?? 'Unavailable' }}</h2>
            @if ($snapshot?->dba_name ?? $carrier->dba_name)
                <div class="text-muted mb-2">DBA: {{ $snapshot?->dba_name ?? $carrier->dba_name }}</div>
            @endif
            <div class="d-flex flex-wrap gap-2 small">
                <span class="badge bg-primary-subtle text-primary-emphasis">USDOT: {{ $carrier->usdot_number ?? 'Unavailable' }}</span>
                @if ($carrier->mc_number)<span class="badge bg-info-subtle text-info-emphasis">{{ $carrier->mc_number }}</span>@endif
                @if ($carrier->mx_number)<span class="badge bg-info-subtle text-info-emphasis">{{ $carrier->mx_number }}</span>@endif
                <span class="badge bg-secondary-subtle text-secondary-emphasis">Status: {{ $snapshot?->usdot_status ?? 'Unavailable' }}</span>
                <span class="badge bg-light text-dark border">Retrieved: {{ $snapshot?->retrieved_at?->format('Y-m-d H:i') ?? 'N/A' }}</span>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <form method="POST" action="{{ route('company.carriers.refresh', $carrier) }}">
                @csrf
                <button type="submit" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-clockwise me-1"></i>Refresh Snapshot</button>
            </form>
            @if (!$companyCarrier || !$companyCarrier->is_saved)
                <form method="POST" action="{{ route('company.carriers.save', $carrier) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-bookmark-plus me-1"></i>Save Carrier</button>
                </form>
            @else
                <form method="POST" action="{{ route('company.carriers.destroy', $carrier) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Remove</button>
                </form>
            @endif
            <form method="POST" action="{{ route('company.exports.store') }}">
                @csrf
                <input type="hidden" name="scope" value="single">
                <input type="hidden" name="carrier_id" value="{{ $carrier->id }}">
                <input type="hidden" name="format" value="xlsx">
                <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel me-1"></i>Export XLSX</button>
            </form>
        </div>
    </div>
</div>

@if ($snapshot)
<div x-data="{ tab: 'overview' }">
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item"><button class="nav-link" :class="tab === 'overview' && 'active'" @click="tab = 'overview'">Overview</button></li>
        <li class="nav-item"><button class="nav-link" :class="tab === 'operations' && 'active'" @click="tab = 'operations'">Operations &amp; Cargo</button></li>
        <li class="nav-item"><button class="nav-link" :class="tab === 'safety' && 'active'" @click="tab = 'safety'">Safety &amp; Inspections</button></li>
        <li class="nav-item"><button class="nav-link" :class="tab === 'history' && 'active'" @click="tab = 'history'">History ({{ $snapshots->count() }})</button></li>
        <li class="nav-item"><button class="nav-link" :class="tab === 'workspace' && 'active'" @click="tab = 'workspace'">Notes &amp; Lists</button></li>
    </ul>

    <div x-show="tab === 'overview'" class="row g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Company Information</div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-5 text-muted">Entity Type</dt><dd class="col-sm-7">{{ $snapshot->entity_type ?? 'Unavailable' }}</dd>
                        <dt class="col-sm-5 text-muted">Operating Authority</dt><dd class="col-sm-7">{{ $snapshot->operating_authority_status ?? 'Unavailable' }}</dd>
                        <dt class="col-sm-5 text-muted">Physical Address</dt><dd class="col-sm-7">{{ $snapshot->physical_address ?? 'Unavailable' }}</dd>
                        <dt class="col-sm-5 text-muted">Mailing Address</dt><dd class="col-sm-7">{{ $snapshot->mailing_address ?? 'Unavailable' }}</dd>
                        <dt class="col-sm-5 text-muted">Phone</dt><dd class="col-sm-7">{{ $snapshot->phone ?? 'Unavailable' }}</dd>
                        <dt class="col-sm-5 text-muted">DUNS Number</dt><dd class="col-sm-7">{{ $snapshot->duns_number ?? 'Unavailable' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Fleet &amp; MCS-150</div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-5 text-muted">Power Units</dt><dd class="col-sm-7">{{ $snapshot->power_units !== null ? $snapshot->power_units : 'Unavailable' }}</dd>
                        <dt class="col-sm-5 text-muted">Non-CMV Units</dt><dd class="col-sm-7">{{ $snapshot->non_cmv_units !== null ? $snapshot->non_cmv_units : 'Unavailable' }}</dd>
                        <dt class="col-sm-5 text-muted">Drivers</dt><dd class="col-sm-7">{{ $snapshot->drivers !== null ? $snapshot->drivers : 'Unavailable' }}</dd>
                        <dt class="col-sm-5 text-muted">MCS-150 Form Date</dt><dd class="col-sm-7">{{ $snapshot->mcs_150_form_date?->toDateString() ?? 'Unavailable' }}</dd>
                        <dt class="col-sm-5 text-muted">MCS-150 Mileage</dt><dd class="col-sm-7">{{ $snapshot->mcs_150_mileage !== null ? number_format($snapshot->mcs_150_mileage) . ($snapshot->mcs_150_mileage_year ? " ({$snapshot->mcs_150_mileage_year})" : '') : 'Unavailable' }}</dd>
                        <dt class="col-sm-5 text-muted">Source Data As Of</dt><dd class="col-sm-7">{{ $snapshot->data_as_of_date?->toDateString() ?? 'Unavailable' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div x-show="tab === 'operations'" x-cloak class="row g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Operation Classification</div>
                <div class="card-body small">
                    @foreach (($snapshot->operation_classifications ?? []) as $label => $selected)
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span>{{ $label }}</span>
                            <span class="badge bg-{{ $selected ? 'success' : 'light text-muted' }}">{{ $selected ? 'Selected' : 'No' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Carrier Operation</div>
                <div class="card-body small">
                    @foreach (($snapshot->carrier_operations ?? []) as $label => $selected)
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span>{{ $label }}</span>
                            <span class="badge bg-{{ $selected ? 'success' : 'light text-muted' }}">{{ $selected ? 'Selected' : 'No' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Cargo Classification</div>
                <div class="card-body small" style="max-height: 420px; overflow-y: auto;">
                    @foreach (($snapshot->cargo_classifications ?? []) as $label => $selected)
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span>{{ $label }}</span>
                            <span class="badge bg-{{ $selected ? 'success' : 'light text-muted' }}">{{ $selected ? 'Selected' : 'No' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div x-show="tab === 'safety'" x-cloak class="row g-3">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Safety Rating</div>
                <div class="card-body small">
                    Rating: <strong>{{ $snapshot->safety_rating_data['rating'] ?? 'Unavailable' }}</strong> |
                    Rating Date: <strong>{{ $snapshot->safety_rating_data['rating_date'] ?? 'Unavailable' }}</strong> |
                    Review Date: <strong>{{ $snapshot->safety_rating_data['review_date'] ?? 'Unavailable' }}</strong> |
                    Review Type: <strong>{{ $snapshot->safety_rating_data['review_type'] ?? 'Unavailable' }}</strong>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">US Inspections &amp; Crashes</div>
                <div class="card-body small">
                    @php $usi = $snapshot->us_inspections ?? []; $usc = $snapshot->us_crashes ?? []; @endphp
                    <p class="mb-1"><strong>Inspections:</strong> Vehicle: {{ $usi['vehicle_inspections'] ?? 'Unavailable' }}, Driver: {{ $usi['driver_inspections'] ?? 'Unavailable' }}, Hazmat: {{ $usi['hazmat_inspections'] ?? 'Unavailable' }}</p>
                    <p class="mb-1"><strong>OOS %:</strong> Vehicle: {{ $usi['vehicle_oos_pct'] !== null ? $usi['vehicle_oos_pct'].'%' : 'Unavailable' }}, Driver: {{ $usi['driver_oos_pct'] !== null ? $usi['driver_oos_pct'].'%' : 'Unavailable' }}</p>
                    <p class="mb-0"><strong>Crashes:</strong> Fatal: {{ $usc['fatal'] ?? 'Unavailable' }}, Injury: {{ $usc['injury'] ?? 'Unavailable' }}, Tow: {{ $usc['tow'] ?? 'Unavailable' }}, Total: {{ $usc['total'] ?? 'Unavailable' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Canadian Inspections &amp; Crashes</div>
                <div class="card-body small">
                    @php $cai = $snapshot->canadian_inspections ?? []; $cac = $snapshot->canadian_crashes ?? []; @endphp
                    <p class="mb-1"><strong>Inspections:</strong> Vehicle: {{ $cai['vehicle_inspections'] ?? 'Unavailable' }}, Driver: {{ $cai['driver_inspections'] ?? 'Unavailable' }}, Hazmat: {{ $cai['hazmat_inspections'] ?? 'Unavailable' }}</p>
                    <p class="mb-0"><strong>Crashes:</strong> Fatal: {{ $cac['fatal'] ?? 'Unavailable' }}, Injury: {{ $cac['injury'] ?? 'Unavailable' }}, Tow: {{ $cac['tow'] ?? 'Unavailable' }}, Total: {{ $cac['total'] ?? 'Unavailable' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div x-show="tab === 'history'" x-cloak class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr><th>Snapshot #</th><th>Retrieved At</th><th>Legal Name</th><th>Status</th><th>Units</th><th>Changes</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($snapshots as $hist)
                        <tr class="{{ $hist->id === $snapshot->id ? 'table-primary' : '' }}">
                            <td>#{{ $hist->id }}</td>
                            <td>{{ $hist->retrieved_at->format('Y-m-d H:i:s') }}</td>
                            <td>{{ $hist->legal_name ?? 'Unavailable' }}</td>
                            <td>{{ $hist->usdot_status ?? 'Unavailable' }}</td>
                            <td>{{ $hist->power_units ?? 'N/A' }}</td>
                            <td>{{ $hist->diff_from_previous ? implode(', ', array_keys($hist->diff_from_previous)) : 'Initial / None' }}</td>
                            <td><a href="{{ route('company.carriers.show', [$carrier, 'snapshot_id' => $hist->id]) }}" class="btn btn-xs btn-outline-secondary btn-sm">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="tab === 'workspace'" x-cloak class="row g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Internal Company Notes</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('company.carriers.notes.store', $carrier) }}" class="mb-3">
                        @csrf
                        <textarea name="note" class="form-control form-control-sm mb-2" rows="2" placeholder="Add internal note for your team..." required></textarea>
                        <button type="submit" class="btn btn-primary btn-sm">Add Note</button>
                    </form>
                    @forelse ($notes as $note)
                        <div class="border-top pt-2 mt-2 small">
                            <div class="fw-semibold">{{ $note->user?->name ?? 'Team Member' }} <span class="text-muted fw-normal">· {{ $note->created_at->diffForHumans() }}</span></div>
                            <div>{{ $note->note }}</div>
                        </div>
                    @empty
                        <div class="text-muted small">No internal notes yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Assign to Carrier List</div>
                <div class="card-body">
                    @if ($lists->isEmpty())
                        <p class="small text-muted">No lists created yet. <a href="{{ route('company.lists.index') }}">Create a list</a>.</p>
                    @else
                        <form method="POST" action="{{ route('company.carriers.add-to-list', $carrier) }}" class="d-flex gap-2">
                            @csrf
                            <select name="carrier_list_id" class="form-select form-select-sm">
                                @foreach ($lists as $list)
                                    <option value="{{ $list->id }}">{{ $list->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">Add</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
