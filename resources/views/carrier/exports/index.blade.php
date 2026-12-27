@extends('layouts.app')
@section('title', 'Exports')
@section('page_title', 'Excel & CSV Exports')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Excel &amp; CSV Exports</h1>
        <p class="text-muted-ui small mb-0">Generate custom-column carrier spreadsheets and download historical workspace exports.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('company.carriers.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-database"></i>
            <span>Carrier Database</span>
        </a>
        <a href="{{ route('company.search') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-search"></i>
            <span>Search Carrier</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Total Exports</span>
                <i class="bi bi-file-earmark-spreadsheet"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($exportStats['total']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Workspace export jobs</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Completed Files</span>
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($exportStats['completed']) }}</div>
            <div class="text-accent fw-medium" style="font-size: 0.74rem;">Ready for download</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Rows Exported</span>
                <i class="bi bi-table"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($exportStats['total_rows']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Carrier records delivered</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('company.carriers.index') }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Saved Carriers</span>
                    <i class="bi bi-database"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($exportStats['saved_carriers']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">Available for bulk export</div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- New Bulk Export Card --}}
    <div class="col-lg-4">
        <div class="shadcn-card overflow-hidden" x-data="exportBuilderState()">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--ui-border) !important;">
                <span class="fw-semibold text-navy">New Bulk Export</span>
                <span class="badge rounded-pill tabular-nums" style="background: var(--ui-muted); color: var(--ui-text-muted); border: 1px solid var(--ui-border); font-size: 0.68rem;">
                    <span x-text="selectedCount"></span> / {{ count($availableColumns) }} cols
                </span>
            </div>
            <div class="p-4">
                <form method="POST" action="{{ route('company.exports.store') }}">
                    @csrf
                    <input type="hidden" name="scope" value="all">
                    <input type="hidden" name="format" :value="format">

                    <div class="mb-3">
                        <label class="form-label small fw-medium text-navy">File Format</label>
                        <div class="btn-group btn-group-sm w-100" style="background: var(--ui-muted); padding: 3px; border-radius: 8px;">
                            <button type="button"
                                    class="btn btn-sm border-0 rounded-2 py-1"
                                    :class="format === 'xlsx' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'"
                                    @click="format = 'xlsx'">
                                Excel (.xlsx)
                            </button>
                            <button type="button"
                                    class="btn btn-sm border-0 rounded-2 py-1"
                                    :class="format === 'csv' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'"
                                    @click="format = 'csv'">
                                CSV (.csv)
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label small fw-medium text-navy mb-0">Columns to Include</label>
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-accent fw-medium" style="font-size: 0.74rem;" @click="toggleAll()">
                                <span x-text="allSelected ? 'Deselect All' : 'Select All'"></span>
                            </button>
                        </div>
                        <div class="rounded-2 border p-2 small" style="max-height: 270px; overflow-y: auto; border-color: var(--ui-border) !important; background: #FAFBFC;">
                            @foreach ($availableColumns as $key => $label)
                                <div class="form-check py-1 px-2 ms-3">
                                    <input class="form-check-input shadow-none export-col-checkbox"
                                           type="checkbox"
                                           name="columns[]"
                                           value="{{ $key }}"
                                           id="col_{{ $key }}"
                                           checked
                                           @change="updateCount()">
                                    <label class="form-check-label text-navy" for="col_{{ $key }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn shadcn-btn-dark btn-sm w-100 d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-download"></i>
                        <span>Generate Export ({{ number_format($exportStats['saved_carriers']) }} Carriers)</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Export History Table --}}
    <div class="col-lg-8">
        <div class="shadcn-card overflow-hidden">
            <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                        <a href="{{ route('company.exports.index', request()->except(['format', 'page'])) }}"
                           class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ !request('format') ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}"
                           style="font-size: 0.78rem;">All</a>
                        <a href="{{ route('company.exports.index', array_merge(request()->except('page'), ['format' => 'xlsx'])) }}"
                           class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ strtolower((string) request('format')) === 'xlsx' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}"
                           style="font-size: 0.78rem;">XLSX</a>
                        <a href="{{ route('company.exports.index', array_merge(request()->except('page'), ['format' => 'csv'])) }}"
                           class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ strtolower((string) request('format')) === 'csv' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}"
                           style="font-size: 0.78rem;">CSV</a>
                    </div>
                    <span class="small text-muted-ui tabular-nums">Showing {{ $exports->count() }} of {{ $exports->total() }} exports</span>
                </div>

                <form method="GET" action="{{ route('company.exports.index') }}" class="row g-2 align-items-center">
                    @if (request('format'))
                        <input type="hidden" name="format" value="{{ request('format') }}">
                    @endif
                    <div class="col-sm-9">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-muted-ui" style="border-color: var(--ui-border);"><i class="bi bi-search"></i></span>
                            <input type="text" name="q" class="form-control border-start-0 shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search export filename...">
                        </div>
                    </div>
                    <div class="col-sm-3 d-flex gap-2">
                        <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Filter</button>
                        @if (request()->hasAny(['q', 'format']))
                            <a href="{{ route('company.exports.index') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr>
                            <th class="ps-4 py-2 fw-medium">File</th>
                            <th class="py-2 fw-medium">Format</th>
                            <th class="py-2 fw-medium text-end">Rows</th>
                            <th class="py-2 fw-medium">Requested By</th>
                            <th class="py-2 fw-medium">Status</th>
                            <th class="py-2 fw-medium text-end">Date</th>
                            <th class="pe-4 py-2 fw-medium text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody class="tabular-nums">
                        @forelse ($exports as $export)
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-semibold text-navy">{{ $export->file_name ?? 'Pending export' }}</div>
                                    <div class="text-muted-ui text-capitalize" style="font-size: 0.72rem;">Scope: {{ $export->scope ?? 'all' }}</div>
                                </td>
                                <td>
                                    <span class="px-2 py-1 rounded-1 border fw-semibold text-uppercase text-navy" style="background: var(--ui-muted); border-color: var(--ui-border) !important; font-size: 0.7rem;">
                                        {{ $export->format }}
                                    </span>
                                </td>
                                <td class="text-end fw-medium text-navy">{{ number_format($export->row_count) }}</td>
                                <td class="text-muted-ui">{{ $export->user?->name ?? 'Team Member' }}</td>
                                <td>
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                        <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $export->status === 'completed' ? '#27815C' : ($export->status === 'failed' ? '#DC2626' : '#D97706') }};"></span>
                                        <span>{{ ucfirst($export->status) }}</span>
                                    </span>
                                </td>
                                <td class="text-end text-muted-ui">{{ $export->created_at->format('M d, Y H:i') }}</td>
                                <td class="pe-4 text-end">
                                    @if ($export->status === 'completed')
                                        <a href="{{ route('company.exports.download', $export) }}" class="shadcn-btn-outline btn-sm py-1 px-2 text-decoration-none d-inline-flex align-items-center gap-1" style="font-size: 0.74rem;">
                                            <i class="bi bi-download"></i>
                                            <span>Download</span>
                                        </a>
                                    @else
                                        <span class="text-muted-ui">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-file-earmark-excel fs-3 text-muted-ui d-block mb-2"></i>
                                    <div class="fw-semibold text-navy mb-1">No exports generated yet</div>
                                    <p class="text-muted-ui small mb-0">Select your format and columns on the left to generate your first export.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($exports->hasPages())
                <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">
                    {{ $exports->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function exportBuilderState() {
    return {
        format: 'xlsx',
        totalCount: {{ count($availableColumns) }},
        selectedCount: {{ count($availableColumns) }},
        get allSelected() {
            return this.selectedCount === this.totalCount;
        },
        updateCount() {
            this.selectedCount = document.querySelectorAll('.export-col-checkbox:checked').length;
        },
        toggleAll() {
            const nextState = !this.allSelected;
            document.querySelectorAll('.export-col-checkbox').forEach(cb => {
                cb.checked = nextState;
            });
            this.updateCount();
        }
    };
}
</script>
@endsection
