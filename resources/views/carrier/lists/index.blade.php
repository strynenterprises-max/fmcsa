@extends('layouts.app')
@section('title', 'Saved Lists')
@section('page_title', 'Custom Carrier Lists')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Custom Carrier Lists</h1>
        <p class="text-muted-ui small mb-0">Organize saved carriers into segmented dispatch, compliance, and lane-specific lists.</p>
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
                <span>Total Lists</span>
                <i class="bi bi-folder2-open"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($listStats['total_lists']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Workspace collections</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Assigned Carriers</span>
                <i class="bi bi-truck"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($listStats['total_assignments']) }}</div>
            <div class="text-accent fw-medium" style="font-size: 0.74rem;">Across all lists</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Populated Lists</span>
                <i class="bi bi-check2-square"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($listStats['populated_lists']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">With 1+ carriers</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Latest Created</span>
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="fs-5 fw-bold text-navy my-2">{{ $listStats['latest_at'] }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Most recent list</div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Create New List Card --}}
    <div class="col-lg-4">
        <div class="shadcn-card overflow-hidden">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">
                Create New List
            </div>
            <div class="p-4">
                <form method="POST" action="{{ route('company.lists.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-medium text-navy">List Name <span class="text-danger">*</span></label>
                        <input type="text"
                               name="name"
                               class="form-control form-control-sm shadow-none"
                               style="border-color: var(--ui-border);"
                               placeholder="e.g. Midwest Reefer Carriers"
                               value="{{ old('name') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-medium text-navy">Description</label>
                        <textarea name="description"
                                  class="form-control form-control-sm shadow-none"
                                  style="border-color: var(--ui-border);"
                                  rows="3"
                                  placeholder="Optional notes about lane coverage, equipment, or compliance criteria...">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-4" x-data="{ color: '{{ old('color', '#172536') }}' }">
                        <label class="form-label small fw-medium text-navy d-block">Color Tag</label>
                        <input type="hidden" name="color" :value="color">
                        <div class="d-flex align-items-center gap-2">
                            @foreach (['#172536' => 'Navy', '#27815C' => 'Green', '#2563EB' => 'Blue', '#D97706' => 'Amber', '#526274' => 'Slate'] as $hex => $label)
                                <button type="button"
                                        class="btn p-0 rounded-circle d-inline-flex align-items-center justify-content-center"
                                        style="width: 26px; height: 26px; background: {{ $hex }};"
                                        :style="color === '{{ $hex }}' ? 'outline: 2px solid #172536; outline-offset: 2px;' : ''"
                                        @click="color = '{{ $hex }}'"
                                        title="{{ $label }}">
                                    <i x-show="color === '{{ $hex }}'" class="bi bi-check text-white" style="font-size: 0.85rem;"></i>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn shadcn-btn-dark btn-sm w-100">
                        <i class="bi bi-plus-lg me-1"></i>Create List
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Lists Directory Table --}}
    <div class="col-lg-8">
        <div class="shadcn-card overflow-hidden">
            <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <span class="fw-semibold text-navy">Workspace Lists</span>
                    <span class="small text-muted-ui tabular-nums">{{ $lists->count() }} {{ \Illuminate\Support\Str::plural('list', $lists->count()) }}</span>
                </div>

                <form method="GET" action="{{ route('company.lists.index') }}" class="row g-2 align-items-center">
                    <div class="col-sm-9">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-muted-ui" style="border-color: var(--ui-border);"><i class="bi bi-search"></i></span>
                            <input type="text" name="q" class="form-control border-start-0 shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search list name or description...">
                        </div>
                    </div>
                    <div class="col-sm-3 d-flex gap-2">
                        <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Search</button>
                        @if (request('q'))
                            <a href="{{ route('company.lists.index') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr>
                            <th class="ps-4 py-2 fw-medium">List</th>
                            <th class="py-2 fw-medium text-end">Carriers</th>
                            <th class="py-2 fw-medium">Created By</th>
                            <th class="py-2 fw-medium text-end">Created</th>
                            <th class="pe-4 py-2 fw-medium text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="tabular-nums">
                        @forelse ($lists as $list)
                            <tr>
                                <td class="ps-4 py-3">
                                    <a href="{{ route('company.lists.show', $list) }}" class="d-inline-flex align-items-center gap-2 fw-semibold text-navy text-decoration-none">
                                        <span class="rounded-circle flex-shrink-0" style="width: 8px; height: 8px; background: {{ $list->color ?? '#172536' }};"></span>
                                        <span>{{ $list->name }}</span>
                                    </a>
                                    @if ($list->description)
                                        <div class="text-muted-ui mt-1" style="font-size: 0.74rem;">{{ \Illuminate\Support\Str::limit($list->description, 75) }}</div>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <span class="px-2 py-1 rounded-pill border fw-semibold text-navy" style="background: var(--ui-muted); border-color: var(--ui-border) !important; font-size: 0.72rem;">
                                        {{ number_format($list->items_count) }}
                                    </span>
                                </td>
                                <td class="text-muted-ui">{{ $list->creator?->name ?? 'Team Member' }}</td>
                                <td class="text-end text-muted-ui">{{ $list->created_at->format('M d, Y') }}</td>
                                <td class="pe-4 text-end">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <a href="{{ route('company.lists.show', $list) }}" class="shadcn-btn-outline btn-sm py-1 px-2 text-decoration-none" style="font-size: 0.74rem;">
                                            Open
                                        </a>
                                        <form method="POST" action="{{ route('company.lists.destroy', $list) }}" class="d-inline" onsubmit="return confirm('Delete this list? Carriers will remain in your database.');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm py-1 px-2 border text-danger bg-white" style="border-color: var(--ui-border) !important; font-size: 0.74rem;" title="Delete list">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-folder2-open fs-3 text-muted-ui d-block mb-2"></i>
                                    <div class="fw-semibold text-navy mb-1">No custom lists found</div>
                                    <p class="text-muted-ui small mb-0">
                                        @if (request('q'))
                                            No lists matched "{{ request('q') }}".
                                        @else
                                            Create your first carrier list using the form on the left.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
