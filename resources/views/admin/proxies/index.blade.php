@extends('layouts.admin')
@section('title', 'Proxy Management')
@section('page_title', 'Proxy Management')
@section('content')
@php
    $totalProxies = $proxies->count();
    $activeProxies = $proxies->where('is_active', true)->count();
    $healthyProxies = $proxies->where('last_status', 'healthy')->count();
    $failedProxies = $proxies->where('last_status', 'failed')->count();
@endphp

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Proxy Management</h1>
        <p class="text-muted-ui small mb-0">Configure authorized proxy endpoints for scraping workers. Credentials are encrypted at rest.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.scraping-jobs') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-cpu"></i>
            <span>Scraping Jobs</span>
        </a>
        <a href="{{ route('admin.settings') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-sliders"></i>
            <span>System Settings</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Total Proxies</span>
                <i class="bi bi-hdd-network"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($totalProxies) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Configured endpoints</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Enabled</span>
                <i class="bi bi-toggle-on"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($activeProxies) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Available for rotation</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Healthy</span>
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($healthyProxies) }}</div>
            <div class="text-accent fw-medium" style="font-size: 0.74rem;">&#9650; Verified connection</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Failed</span>
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($failedProxies) }}</div>
            <div style="color: var(--ui-accent-red); font-size: 0.74rem;" class="fw-medium">Needs attention</div>
        </div>
    </div>
</div>

{{-- Two-Column Proxy Management --}}
<div class="row g-4" x-data="{ editingProxy: null }">
    <div class="col-lg-4">
        <div class="shadcn-card p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom" style="border-color: var(--ui-border) !important;">
                <div>
                    <div class="fw-semibold text-navy">Add Proxy</div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">Credentials are encrypted &amp; never shown again</div>
                </div>
                <i class="bi bi-shield-lock text-accent"></i>
            </div>

            <form method="POST" action="{{ route('admin.proxies.store') }}" class="small">
                @csrf
                <div class="mb-2">
                    <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">PROXY NAME*</label>
                    <input type="text" name="name" class="form-control form-control-sm" style="border-color: var(--ui-border);" placeholder="e.g. US East Gateway" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-8">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">HOST*</label>
                        <input type="text" name="host" class="form-control form-control-sm" style="border-color: var(--ui-border);" placeholder="192.0.2.10" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">PORT*</label>
                        <input type="number" name="port" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" placeholder="8080" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">PROTOCOL*</label>
                    <select name="protocol" class="form-select form-select-sm" style="border-color: var(--ui-border);">
                        <option value="http">HTTP</option>
                        <option value="https">HTTPS</option>
                        <option value="socks5">SOCKS5</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">USERNAME (OPTIONAL)</label>
                    <input type="text" name="username" class="form-control form-control-sm" style="border-color: var(--ui-border);">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">PASSWORD (ENCRYPTED AT REST)</label>
                    <input type="password" name="password" class="form-control form-control-sm" style="border-color: var(--ui-border);" placeholder="Leave blank if no auth">
                </div>
                <button type="submit" class="btn shadcn-btn-dark w-100">Save Proxy</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="shadcn-card overflow-hidden">
            <div class="px-3 px-md-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--ui-border) !important;">
                <div>
                    <div class="fw-semibold text-navy">Configured Proxies</div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">Test connectivity or update proxy configuration</div>
                </div>
                <span class="small text-muted-ui tabular-nums">{{ $totalProxies }} configured</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr>
                            <th class="ps-4 py-2 fw-medium">Name</th>
                            <th class="py-2 fw-medium">Endpoint</th>
                            <th class="py-2 fw-medium">State</th>
                            <th class="py-2 fw-medium">Health</th>
                            <th class="py-2 fw-medium text-end">Success / Fail</th>
                            <th class="pe-4 py-2 fw-medium text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="tabular-nums">
                        @forelse ($proxies as $proxy)
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-semibold text-navy">{{ $proxy->name }}</div>
                                    @if ($proxy->last_error)
                                        <div class="text-danger text-truncate" style="font-size: 0.7rem; max-width: 180px;" title="{{ $proxy->last_error }}">{{ $proxy->last_error }}</div>
                                    @else
                                        <div class="text-muted-ui" style="font-size: 0.72rem;">{{ $proxy->last_tested_at ? 'Tested ' . $proxy->last_tested_at->diffForHumans() : 'Not tested yet' }}</div>
                                    @endif
                                </td>
                                <td class="text-muted-ui">{{ strtoupper($proxy->protocol) }}://{{ $proxy->host }}:{{ $proxy->port }}</td>
                                <td>
                                    <span class="badge rounded-1 fw-medium" style="background: {{ $proxy->is_active ? 'var(--ui-accent-soft)' : 'var(--ui-muted)' }}; color: {{ $proxy->is_active ? 'var(--ui-accent)' : 'var(--ui-text-muted)' }};">
                                        {{ $proxy->is_active ? 'Enabled' : 'Disabled' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                        <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $proxy->last_status === 'healthy' ? '#27815C' : ($proxy->last_status === 'failed' ? '#DC2626' : '#64748B') }};"></span>
                                        {{ ucfirst($proxy->last_status) }}
                                    </span>
                                </td>
                                <td class="text-end fw-medium text-navy">{{ $proxy->success_count }} / {{ $proxy->failure_count }}</td>
                                <td class="pe-4 text-end">
                                    <div class="d-inline-flex gap-1">
                                        <form method="POST" action="{{ route('admin.proxies.test', $proxy) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn shadcn-btn-outline btn-sm py-1 px-2">Test</button>
                                        </form>
                                        <button type="button"
                                                class="btn shadcn-btn-outline btn-sm py-1 px-2"
                                                @click="editingProxy = {{ Js::from([
                                                    'id' => $proxy->id,
                                                    'name' => $proxy->name,
                                                    'host' => $proxy->host,
                                                    'port' => $proxy->port,
                                                    'protocol' => $proxy->protocol,
                                                    'username' => $proxy->username,
                                                    'is_active' => (bool) $proxy->is_active,
                                                    'update_url' => route('admin.proxies.update', $proxy),
                                                ]) }}">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.proxies.destroy', $proxy) }}" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-2">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted-ui py-5">
                                    <i class="bi bi-hdd-network fs-3 d-block mb-2"></i>
                                    No proxies configured. Direct server requests will be used.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Edit Proxy Modal --}}
    <div x-show="editingProxy" x-cloak :class="editingProxy ? 'd-flex' : 'd-none'" class="position-fixed top-0 start-0 w-100 h-100 align-items-center justify-content-center p-3" style="z-index: 1090; background: rgba(23, 37, 54, 0.48);" @click.self="editingProxy = null">
        <div class="shadcn-card w-100 p-4 shadow-lg" style="max-width: 480px;" x-show="editingProxy">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom" style="border-color: var(--ui-border) !important;">
                <h2 class="h6 fw-bold text-navy mb-0">Edit Proxy: <span x-text="editingProxy?.name"></span></h2>
                <button type="button" class="btn btn-sm shadcn-btn-outline" @click="editingProxy = null"><i class="bi bi-x-lg"></i></button>
            </div>

            <form method="POST" :action="editingProxy?.update_url" class="small">
                @csrf
                @method('PUT')
                <div class="mb-2"><label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">PROXY NAME</label><input type="text" name="name" class="form-control form-control-sm" :value="editingProxy?.name" required></div>
                <div class="row g-2 mb-2">
                    <div class="col-8"><label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">HOST</label><input type="text" name="host" class="form-control form-control-sm" :value="editingProxy?.host" required></div>
                    <div class="col-4"><label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">PORT</label><input type="number" name="port" class="form-control form-control-sm tabular-nums" :value="editingProxy?.port" required></div>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">PROTOCOL</label>
                    <select name="protocol" class="form-select form-select-sm" :value="editingProxy?.protocol">
                        <option value="http">HTTP</option>
                        <option value="https">HTTPS</option>
                        <option value="socks5">SOCKS5</option>
                    </select>
                </div>
                <div class="mb-2"><label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">USERNAME</label><input type="text" name="username" class="form-control form-control-sm" :value="editingProxy?.username"></div>
                <div class="mb-3"><label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">NEW PASSWORD (LEAVE BLANK TO KEEP CURRENT)</label><input type="password" name="password" class="form-control form-control-sm" placeholder="••••••••"></div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editProxyActive" :checked="editingProxy?.is_active">
                    <label class="form-check-label text-navy" for="editProxyActive">Proxy Enabled</label>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn shadcn-btn-outline btn-sm" @click="editingProxy = null">Cancel</button>
                    <button type="submit" class="btn shadcn-btn-dark btn-sm">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
