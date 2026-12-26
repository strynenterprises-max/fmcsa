@extends('layouts.admin')
@section('title', 'System Settings')
@section('page_title', 'Platform Settings')
@section('content')
@php
    $regMode = $settings->get('registration_mode')?->value ?? 'open';
    $reqEmail = ($settings->get('require_email_verification')?->value ?? '1') === '1';
    $timeout = $settings->get('safer_request_timeout')?->value ?? 20;
    $maxConcurrent = $settings->get('max_concurrent_scraping_tasks')?->value ?? 10;
    $retentionDays = $settings->get('data_retention_days')?->value ?? 365;
    $chargeRefresh = ($settings->get('charge_credit_on_refresh')?->value ?? '1') === '1';
    $chargeFailed = ($settings->get('charge_credit_on_failed')?->value ?? '0') === '1';
    $maintenanceMode = ($settings->get('maintenance_mode')?->value ?? '0') === '1';
    $notificationBanner = $settings->get('system_notification')?->value ?? '';
@endphp

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Platform Settings</h1>
        <p class="text-muted-ui small mb-0">Configure global registration rules, SAFER scraping limits, credit billing rules, and maintenance mode.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.audit-logs') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-shield-check"></i>
            <span>Audit Logs</span>
        </a>
        <a href="{{ route('admin.proxies.index') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-hdd-network"></i>
            <span>Proxies</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Registration</span>
                <i class="bi bi-person-plus"></i>
            </div>
            <div class="fs-5 fw-bold text-navy my-2">{{ ucwords(str_replace('_', ' ', $regMode)) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">{{ $reqEmail ? 'Email verification required' : 'Verification optional' }}</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>SAFER Timeout</span>
                <i class="bi bi-stopwatch"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ $timeout }}s</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">HTTP request limit</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Max Concurrency</span>
                <i class="bi bi-cpu"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ $maxConcurrent }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Parallel scraping tasks</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>System Status</span>
                <i class="bi bi-shield-check"></i>
            </div>
            <div class="fs-5 fw-bold my-2 {{ $maintenanceMode ? 'text-danger' : 'text-accent' }}">
                {{ $maintenanceMode ? 'Maintenance' : 'Operational' }}
            </div>
            <div class="text-muted-ui tabular-nums" style="font-size: 0.74rem;">Retention: {{ $retentionDays }} days</div>
        </div>
    </div>
</div>

{{-- Structured Settings Form --}}
<form method="POST" action="{{ route('admin.settings.update') }}" class="small">
    @csrf
    @method('PUT')

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="shadcn-card p-3 p-md-4 h-100">
                <div class="pb-3 mb-3 border-bottom" style="border-color: var(--ui-border) !important;">
                    <div class="fw-semibold text-navy">Registration &amp; Onboarding</div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">Control how new businesses register on the platform</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">REGISTRATION AVAILABILITY</label>
                    <select name="registration_mode" class="form-select form-select-sm" style="border-color: var(--ui-border);">
                        <option value="open" @selected($regMode === 'open')>Open (Self-Service)</option>
                        <option value="approval_required" @selected($regMode === 'approval_required')>Approval Required</option>
                        <option value="invite_only" @selected($regMode === 'invite_only')>Invite Only</option>
                    </select>
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="require_email_verification" value="1" id="reqEmail" @checked($reqEmail)>
                    <label class="form-check-label text-navy fw-medium" for="reqEmail">Require Email Verification</label>
                    <div class="text-muted-ui" style="font-size: 0.72rem;">Users must verify their business email before entering their company workspace.</div>
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">SYSTEM NOTIFICATION BANNER</label>
                    <input type="text" name="system_notification" class="form-control form-control-sm" style="border-color: var(--ui-border);" value="{{ $notificationBanner }}" placeholder="Optional announcement displayed across company dashboards">
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="shadcn-card p-3 p-md-4 h-100">
                <div class="pb-3 mb-3 border-bottom" style="border-color: var(--ui-border) !important;">
                    <div class="fw-semibold text-navy">Scraping, Quotas &amp; Retention</div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">Manage SAFER request behavior, credit rules, and maintenance mode</div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">TIMEOUT (SEC)</label>
                        <input type="number" name="safer_request_timeout" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" value="{{ $timeout }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">CONCURRENCY</label>
                        <input type="number" name="max_concurrent_scraping_tasks" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" value="{{ $maxConcurrent }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">RETENTION (DAYS)</label>
                        <input type="number" name="data_retention_days" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" value="{{ $retentionDays }}" required>
                    </div>
                </div>

                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="charge_credit_on_refresh" value="1" id="chgRefresh" @checked($chargeRefresh)>
                    <label class="form-check-label text-navy" for="chgRefresh">Consume search credit on carrier refresh</label>
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="charge_credit_on_failed" value="1" id="chgFailed" @checked($chargeFailed)>
                    <label class="form-check-label text-navy" for="chgFailed">Consume search credit on failed scraping attempt</label>
                </div>

                <div class="p-3 rounded-2 border" style="background: #FEF2F2; border-color: #FECACA !important;">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" name="maintenance_mode" value="1" id="maintMode" @checked($maintenanceMode)>
                        <label class="form-check-label text-danger fw-semibold" for="maintMode">Enable Maintenance Mode</label>
                        <div class="text-muted-ui" style="font-size: 0.72rem;">Temporarily blocks tenant access while keeping Super Admin access active.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 d-flex justify-content-end">
            <button type="submit" class="btn shadcn-btn-dark px-4 py-2">
                <i class="bi bi-check2-circle me-1"></i>Save Platform Settings
            </button>
        </div>
    </div>
</form>
@endsection
