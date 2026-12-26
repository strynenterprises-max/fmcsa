@extends('layouts.admin')
@section('title', 'Proxy Management')
@section('page_title', 'Proxy Management')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Add Proxy</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.proxies.store') }}" class="small">
                    @csrf
                    <div class="mb-2"><label class="form-label">Name</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                    <div class="row g-2 mb-2">
                        <div class="col-8"><label class="form-label">Host</label><input type="text" name="host" class="form-control form-control-sm" required></div>
                        <div class="col-4"><label class="form-label">Port</label><input type="number" name="port" class="form-control form-control-sm" required></div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Protocol</label>
                        <select name="protocol" class="form-select form-select-sm">
                            <option value="http">HTTP</option>
                            <option value="https">HTTPS</option>
                            <option value="socks5">SOCKS5</option>
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label">Username (Optional)</label><input type="text" name="username" class="form-control form-control-sm"></div>
                    <div class="mb-3"><label class="form-label">Password (Encrypted at Rest)</label><input type="password" name="password" class="form-control form-control-sm"></div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Save Proxy</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Name</th><th>Endpoint</th><th>Status</th><th>Success / Fail</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse ($proxies as $proxy)
                            <tr>
                                <td class="fw-semibold">{{ $proxy->name }}</td>
                                <td>{{ strtoupper($proxy->protocol) }}://{{ $proxy->host }}:{{ $proxy->port }}</td>
                                <td><span class="badge bg-{{ $proxy->last_status === 'healthy' ? 'success' : ($proxy->last_status === 'failed' ? 'danger' : 'secondary') }}">{{ ucfirst($proxy->last_status) }}</span></td>
                                <td>{{ $proxy->success_count }} / {{ $proxy->failure_count }}</td>
                                <td class="d-flex gap-1">
                                    <form method="POST" action="{{ route('admin.proxies.test', $proxy) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-primary btn-sm">Test</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.proxies.destroy', $proxy) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No proxies configured. Direct server requests will be used.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
