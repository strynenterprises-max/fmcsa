@extends('layouts.app')
@section('title', 'Saved Lists')
@section('page_title', 'Custom Carrier Lists')
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Create New List</div>
            <div class="card-body">
                <form method="POST" action="{{ route('company.lists.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small">List Name *</label>
                        <input type="text" name="name" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Description</label>
                        <textarea name="description" class="form-control form-control-sm" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Create List</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>List Name</th><th>Carriers</th><th>Created</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($lists as $list)
                            <tr>
                                <td><a href="{{ route('company.lists.show', $list) }}" class="fw-semibold text-decoration-none">{{ $list->name }}</a></td>
                                <td>{{ $list->items_count }}</td>
                                <td class="small text-muted">{{ $list->created_at->format('Y-m-d') }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('company.lists.destroy', $list) }}" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No custom lists yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
