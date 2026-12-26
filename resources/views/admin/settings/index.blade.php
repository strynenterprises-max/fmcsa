@extends('layouts.admin')
@section('title', 'System Settings')
@section('page_title', 'Platform Settings')
@section('content')
<div class="card border-0 shadow-sm" style="max-width: 720px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="small">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Registration Availability</label>
                @php $regMode = $settings->get('registration_mode')?->value ?? 'open'; @endphp
                <select name="registration_mode" class="form-select form-select-sm">
                    <option value="open" @selected($regMode === 'open')>Open (Self-Service)</option>
                    <option value="approval_required" @selected($regMode === 'approval_required')>Approval Required</option>
                    <option value="invite_only" @selected($regMode === 'invite_only')>Invite Only</option>
                </select>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="require_email_verification" value="1" id="reqEmail" @checked(($settings->get('require_email_verification')?->value ?? '1') === '1')>
                <label class="form-check-label" for="reqEmail">Require Email Verification</label>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-4"><label class="form-label">SAFER Timeout (sec)</label><input type="number" name="safer_request_timeout" class="form-control form-control-sm" value="{{ $settings->get('safer_request_timeout')?->value ?? 20 }}"></div>
                <div class="col-md-4"><label class="form-label">Max Concurrent Tasks</label><input type="number" name="max_concurrent_scraping_tasks" class="form-control form-control-sm" value="{{ $settings->get('max_concurrent_scraping_tasks')?->value ?? 10 }}"></div>
                <div class="col-md-4"><label class="form-label">Data Retention (days)</label><input type="number" name="data_retention_days" class="form-control form-control-sm" value="{{ $settings->get('data_retention_days')?->value ?? 365 }}"></div>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="charge_credit_on_refresh" value="1" id="chgRefresh" @checked(($settings->get('charge_credit_on_refresh')?->value ?? '1') === '1')>
                <label class="form-check-label" for="chgRefresh">Consume search credit on carrier refresh</label>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="charge_credit_on_failed" value="1" id="chgFailed" @checked(($settings->get('charge_credit_on_failed')?->value ?? '0') === '1')>
                <label class="form-check-label" for="chgFailed">Consume search credit on failed scraping attempt</label>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="maintenance_mode" value="1" id="maintMode" @checked(($settings->get('maintenance_mode')?->value ?? '0') === '1')>
                <label class="form-check-label text-danger fw-semibold" for="maintMode">Enable Maintenance Mode</label>
            </div>
            <div class="mb-3">
                <label class="form-label">System Notification Banner</label>
                <input type="text" name="system_notification" class="form-control form-control-sm" value="{{ $settings->get('system_notification')?->value ?? '' }}">
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Save Platform Settings</button>
        </form>
    </div>
</div>
@endsection
