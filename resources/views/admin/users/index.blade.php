@extends('layouts.admin')
@section('title', 'Users')
@section('page_title', 'Platform Users')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Role</th><th>Companies</th><th>Verified</th><th>Last Login</th></tr></thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td class="fw-semibold">{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td><span class="badge bg-{{ $u->is_super_admin ? 'warning text-dark' : 'secondary' }}">{{ $u->is_super_admin ? 'Super Admin' : 'Tenant User' }}</span></td>
                        <td>{{ $u->companies->pluck('name')->implode(', ') ?: '—' }}</td>
                        <td>{{ $u->email_verified_at ? 'Yes' : 'No' }}</td>
                        <td class="text-muted">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($users->hasPages())<div class="card-footer bg-white">{{ $users->links() }}</div>@endif
</div>
@endsection
