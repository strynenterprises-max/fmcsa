@props([
    'name',
    'description',
    'monthlyPrice' => null,
    'annualPrice' => null,
    'features' => [],
    'featured' => false,
    'ctaHref' => '#',
])

<div class="col-lg-4 gsap-card">
    <div class="h-100 bento-card d-flex flex-column {{ $featured ? 'border-2' : '' }}" @if($featured) style="border-color: var(--bg-dark) !important;" @endif>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h3 class="h5 fw-bold mb-0">{{ $name }}</h3>
            @if ($featured)
                <span class="badge rounded-pill px-3 py-1" style="background-color: #EAF5F0; color: #1F694B; font-weight: 600;">Popular</span>
            @endif
        </div>
        <p class="text-muted-ink small mb-3">{{ $description }}</p>

        <div class="py-3 border-top border-bottom border-hairline mb-3">
            @if ($monthlyPrice !== null)
                <div class="h3 fw-bold text-ink mb-0" x-show="!annual">${{ number_format($monthlyPrice, 0) }} <span class="fs-6 fw-normal text-muted-ink">/ month</span></div>
                <div class="h3 fw-bold text-ink mb-0" x-show="annual" x-cloak>${{ number_format($annualPrice ?? ($monthlyPrice * 10), 0) }} <span class="fs-6 fw-normal text-muted-ink">/ year</span></div>
            @else
                <div class="h4 fw-bold text-ink mb-0">Configurable</div>
            @endif
            <div class="small text-muted-ink">Per company workspace</div>
        </div>

        <ul class="list-unstyled small d-grid gap-2 mb-4 flex-grow-1 text-muted-ink">
            @foreach ($features as $feature)
                <li class="d-flex align-items-start gap-2">
                    <i class="fa-solid fa-check text-accent mt-1"></i>
                    <span>{{ $feature }}</span>
                </li>
            @endforeach
        </ul>

        <x-landing.button href="{{ $ctaHref }}" :variant="$featured ? 'primary' : 'outline'" class="w-100 text-center">
            Get Started
        </x-landing.button>
    </div>
</div>
