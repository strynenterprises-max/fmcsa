@extends('layouts.app')
@section('title', 'Exports')
@section('page_title', 'Excel & CSV Exports')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">New Bulk Export</div>
            <div class="card-body">
                <form method="POST" action="{{ route('company.exports.store') }}">
                    @csrf
                    <input type="hidden" name="scope" value="all">
                    <div class="mb-3">
                        <label class="form-label small">Format</label>
                        <select name="format" class="form-select form-select-sm">
                            <option value="xlsx">Excel (.xlsx)</option>
                            <option value="csv">CSV (.csv)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Columns to Include</label>
                        <div class="border rounded p-2 small" style="max-height: 240px; overflow-y: auto;">
                            @foreach ($availableColumns as $key => $label)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="columns[]" value="{{ $key }}" id="col_{{ $key }}" checked>
                                    <label class="form-check-label" for="col_{{ $key }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm w-100"><i class="bi bi-download me-1"></i>Generate Export</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Export History</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>File</th><th>Format</th><th>Rows</th><th>Status</th><th>Date</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($exports as $export)
                            <tr>
                                <td>{{ $export->file_name ?? 'Pending' }}</td>
                                <td class="text-uppercase">{{ $export->format }}</td>
                                <td>{{ $export->row_count }}</td>
                                <td><span class="badge bg-{{ $export->status === 'completed' ? 'success' : 'secondary' }}">{{ ucfirst($export->status) }}</span></td>
                                <td class="text-muted">{{ $export->created_at->format('Y-m-d H:i') }}</td>
                                <td class="text-end">
                                    @if ($export->status === 'completed')
                                        <a href="{{ route('company.exports.download', $export) }}" class="btn btn-outline-primary btn-sm">Download</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No exports yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($exports->hasPages())<div class="card-footer bg-white">{{ $exports->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection
