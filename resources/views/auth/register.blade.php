@extends('layouts.public')
@section('title', 'Register Company')
@section('content')
<div class="container py-5" style="max-width: 680px;">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2 class="h4 fw-bold mb-1">Create Company Workspace</h2>
            <p class="text-muted small mb-4">Self-service onboarding with isolated carrier database &amp; free trial.</p>

            @if ($registrationMode === 'invite_only')
                <div class="alert alert-warning mb-0">Registration is currently invite-only. Please contact an administrator.</div>
            @else
                @if ($registrationMode === 'approval_required')
                    <div class="alert alert-info small">Note: New company registrations require administrator approval before workspace activation.</div>
                @endif
                @include('partials.alerts')
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Company Name *</label>
                            <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Your Full Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Business Email *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number *</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Country *</label>
                            <input type="text" name="country" class="form-control" value="{{ old('country', 'United States') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Website (Optional)</label>
                            <input type="url" name="website" class="form-control" value="{{ old('website') }}" placeholder="https://example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company Size (Optional)</label>
                            <select name="company_size" class="form-select">
                                <option value="">Select...</option>
                                <option value="1-10" @selected(old('company_size') === '1-10')>1-10 employees</option>
                                <option value="11-50" @selected(old('company_size') === '11-50')>11-50 employees</option>
                                <option value="51-200" @selected(old('company_size') === '51-200')>51-200 employees</option>
                                <option value="200+" @selected(old('company_size') === '200+')>200+ employees</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Starting Plan</label>
                            <select name="plan_slug" class="form-select">
                                @foreach ($plans as $plan)
                                    <option value="{{ $plan->slug }}" @selected(old('plan_slug', $selectedPlan) === $plan->slug)>
                                        {{ $plan->name }} (${{ number_format($plan->monthly_price, 0) }}/mo - {{ $plan->trial_days }}d trial)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password *</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm Password *</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" name="terms" value="1" class="form-check-input" id="terms" required>
                                <label class="form-check-label small" for="terms">
                                    I agree to the <a href="{{ route('terms') }}" target="_blank">Terms of Service</a> and <a href="{{ route('privacy') }}" target="_blank">Privacy Policy</a>.
                                </label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary w-100">Create Company Workspace</button>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
