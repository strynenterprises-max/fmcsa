@extends('layouts.app')
@section('title', 'Team Management')
@section('page_title', 'Team Management')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Add Team Member</div>
            <div class="card-body">
                <form method="POST" action="{{ route('company.team.store') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label small">Full Name</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Email</label><input type="email" name="email" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small">Temporary Password</label><input type="password" name="password" class="form-control form-control-sm" required></div>
                    <div class="mb-2">
                        <label class="form-label small">Role</label>
                        <select name="role" class="form-select form-select-sm">
                            <option value="employee">Employee</option>
                            <option value="company_admin">Company Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Employee Permissions</label>
                        @foreach ($availablePermissions as $perm)
                            <div class="form-check small">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $perm }}" id="perm_{{ $perm }}" checked>
                                <label class="form-check-label" for="perm_{{ $perm }}">{{ ucwords(str_replace('_', ' ', $perm)) }}</label>
                            </div>
                        @endforeach
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Add Member</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Workspace Members ({{ $memberships->count() }} / {{ $company->effectiveMaxUsers() }})</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($memberships as $m)
                            <tr>
                                <td class="fw-semibold">{{ $m->user->name }}</td>
                                <td>{{ $m->user->email }}</td>
                                <td><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $m->role }}</span></td>
                                <td><span class="badge bg-{{ $m->is_active ? 'success' : 'danger' }}">{{ $m->is_active ? 'Active' : 'Inactive' }}</span></td>
                                <td class="text-end">
                                    @if ($m->user_id !== $company->owner_id)
                                        <form method="POST" action="{{ route('company.team.destroy', $m) }}" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
