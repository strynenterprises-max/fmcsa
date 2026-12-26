@extends('layouts.public')
@section('title', 'Pricing')
@section('content')
<div class="container py-5" x-data="{ annual: false }">
    <div class="text-center mb-4">
        <h1 class="h2 fw-bold">Transparent SaaS Pricing</h1>
        <p class="text-muted">All plans include a 14-day free trial. Upgrade or change anytime.</p>
        <div class="btn-group mt-2">
            <button type="button" class="btn btn-sm" :class="!annual ? 'btn-primary' : 'btn-outline-primary'" @click="annual = false">Monthly</button>
            <button type="button" class="btn btn-sm" :class="annual ? 'btn-primary' : 'btn-outline-primary'" @click="annual = true">Annual (Save ~17%)</button>
        </div>
    </div>
    <div class="row g-4">
        @foreach ($plans as $plan)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="fw-bold">{{ $plan->name }}</h5>
                        <p class="text-muted small">{{ $plan->description }}</p>
                        <div class="fs-2 fw-bold mb-3">
                            <span x-show="!annual">${{ number_format($plan->monthly_price, 0) }}<span class="fs-6 text-muted fw-normal">/mo</span></span>
                            <span x-show="annual" x-cloak>${{ number_format($plan->annual_price, 0) }}<span class="fs-6 text-muted fw-normal">/yr</span></span>
                        </div>
                        <ul class="list-unstyled small d-grid gap-2 mb-4 flex-grow-1">
                            @foreach (($plan->features ?? []) as $feature)
                                <li><i class="bi bi-check2 text-success me-2"></i>{{ $feature }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ route('register', ['plan' => $plan->slug]) }}" class="btn btn-primary w-100">Start {{ $plan->trial_days }}-Day Trial</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
