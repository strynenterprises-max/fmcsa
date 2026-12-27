@extends('layouts.public')
@section('title', 'SAFERIntel | Carrier Checks Made Simple for Dispatch Teams')
@section('meta_description', 'Look up FMCSA carrier records by USDOT or MC number, save carrier profiles, and export clean Excel reports for your dispatch and brokerage team.')

@push('styles')
<style>
    /* 0% to 100% Animated Preloader */
    #page-preloader {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background-color: #172536;
        color: #FFFFFF;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .preloader-counter {
        font-size: clamp(2.5rem, 5vw, 3.75rem);
        font-weight: 700;
        letter-spacing: -0.04em;
        font-variant-numeric: tabular-nums;
        line-height: 1;
    }

    .preloader-track {
        width: min(280px, 80vw);
        height: 3px;
        background-color: rgba(255, 255, 255, 0.14);
        border-radius: 999px;
        overflow: hidden;
        margin-top: 1.25rem;
    }

    .preloader-fill {
        width: 0%;
        height: 100%;
        background-color: #27815C;
        border-radius: 999px;
    }

    /* Full-Viewport Hero */
    .hero-fullviewport {
        min-height: calc(100vh - 68px);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        background-color: #FFFFFF;
        padding-top: 3rem;
        padding-bottom: 4.5rem;
        overflow: hidden;
    }

    .hero-grid-subtle {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(to right, rgba(23, 37, 54, 0.035) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(23, 37, 54, 0.035) 1px, transparent 1px);
        background-size: 56px 56px;
        mask-image: radial-gradient(ellipse 75% 70% at 50% 45%, #000 40%, transparent 100%);
        -webkit-mask-image: radial-gradient(ellipse 75% 70% at 50% 45%, #000 40%, transparent 100%);
        pointer-events: none;
    }

    .scroll-cue {
        position: absolute;
        bottom: 1.75rem;
        left: 50%;
        transform: translateX(-50%);
        color: var(--text-secondary);
        font-size: 0.78rem;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        gap: 0.35rem;
        transition: color 0.15s ease;
    }

    .scroll-cue:hover {
        color: var(--text-primary);
    }

    .bento-card {
        background-color: #FFFFFF;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 1.75rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .bento-card:hover {
        border-color: #CBD5E1;
        box-shadow: 0 14px 30px -12px rgba(23, 37, 54, 0.12);
        transform: translateY(-3px);
    }

    .bento-card .pro-icon-box {
        transition: background-color 0.25s ease, color 0.25s ease, transform 0.25s ease;
    }

    .bento-card:hover .pro-icon-box {
        background-color: var(--bg-dark);
        color: #FFFFFF;
        transform: scale(1.04);
    }

    .step-badge {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background-color: var(--bg-dark);
        color: #FFFFFF;
        font-weight: 700;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .comparison-card {
        border-radius: 10px;
        padding: 2rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .coverage-pill {
        background-color: #FFFFFF;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 0.95rem 1.15rem;
    }

    .coverage-pill:hover {
        border-color: var(--accent-green);
        background-color: #FAFCFB;
    }
</style>
@endpush

@section('content')
{{-- 0% to 100% Animated Preloader --}}
<div id="page-preloader" aria-hidden="true">
    <div class="small text-uppercase fw-semibold mb-3" style="letter-spacing: 0.14em; color: #6EE7B7;">SAFERIntel</div>
    <div class="preloader-counter"><span id="loader-percent">0</span>%</div>
    <div class="preloader-track">
        <div class="preloader-fill" id="loader-bar"></div>
    </div>
    <div class="small mt-3" style="color: #94A3B8;">Dispatch Carrier Intelligence</div>
</div>

{{-- Hero Section (Full Viewport, Clean & Simple) --}}
<section class="hero-fullviewport border-bottom border-hairline">
    <div class="hero-grid-subtle" aria-hidden="true"></div>
    <div class="container position-relative">
        <div class="text-center mx-auto" style="max-width: 760px;">
            <div class="section-kicker mb-3 hero-stagger">Built for Dispatchers and Brokers</div>
            <h1 class="editorial-display mb-4 hero-stagger">
                Carrier Checks. Without the Manual Work.
            </h1>
            <p class="text-muted-ink fs-5 mb-4 mx-auto hero-stagger" style="max-width: 54ch;">
                Look up any carrier by USDOT or MC number, check authority and safety details in seconds, and export clean carrier lists for your dispatch desk.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3 mb-4 hero-stagger">
                <x-landing.button href="{{ route('register') }}" variant="primary" size="lg">
                    Get Started <i class="fa-solid fa-arrow-right ms-2"></i>
                </x-landing.button>
                <x-landing.button href="#features" variant="outline" size="lg">
                    Explore Features
                </x-landing.button>
            </div>
            <p class="text-muted-ink small mb-0 hero-stagger">
                Trusted workflow for freight brokers, dispatch teams, and trucking companies.
            </p>
        </div>
    </div>

    <a href="#before-after" class="scroll-cue hero-stagger">
        <span>Scroll to explore</span>
        <i class="fa-solid fa-chevron-down"></i>
    </a>
</section>

{{-- Section 2: Before vs After (Different Approach for Dispatch Operations) --}}
<section id="before-after" class="section-space bg-light-surface border-bottom border-hairline gsap-section">
    <div class="container">
        <div class="text-center mx-auto mb-5 gsap-header" style="max-width: 640px;">
            <div class="section-kicker mb-2">Why Dispatch Teams Switch</div>
            <h2 class="editorial-h2 mb-2">Stop wasting dispatch time on manual carrier checks.</h2>
            <p class="text-muted-ink mb-0">Replace slow browser tabs and copy pasting with one clean workspace built for daily load booking.</p>
        </div>

        <div class="row g-4 align-items-stretch">
            {{-- Left: Old Way --}}
            <div class="col-lg-6 gsap-card">
                <div class="bento-card">
                    <div>
                        <div class="d-flex align-items-center justify-content-between pb-3 mb-4 border-bottom border-hairline">
                            <div class="d-flex align-items-center gap-2">
                                <span class="pro-icon-box" style="width: 36px; height: 36px; font-size: 0.9rem;"><i class="fa-solid fa-clock"></i></span>
                                <span class="fw-bold text-ink">Manual SAFER Checks</span>
                            </div>
                            <span class="badge bg-light text-muted-ink border border-hairline">Old Way</span>
                        </div>
                        <ul class="list-unstyled d-grid gap-3 mb-4 small text-muted-ink">
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-xmark text-danger mt-1"></i>
                                <span>Opening SAFER and typing USDOT or MC numbers again for every new carrier</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-xmark text-danger mt-1"></i>
                                <span>Copying truck counts, phone numbers, and authority status into messy sheets</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-xmark text-danger mt-1"></i>
                                <span>No easy way for another dispatcher to see if a carrier was already checked</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-xmark text-danger mt-1"></i>
                                <span>Hard to track when a carrier changed trucks, drivers, or safety status</span>
                            </li>
                        </ul>
                    </div>
                    <div class="pt-3 border-top border-hairline small text-muted-ink">
                        Slows down load booking and creates duplicate work across your team.
                    </div>
                </div>
            </div>

            {{-- Right: New Way --}}
            <div class="col-lg-6 gsap-card">
                <div class="bento-card">
                    <div>
                        <div class="d-flex align-items-center justify-content-between pb-3 mb-4 border-bottom border-hairline">
                            <div class="d-flex align-items-center gap-2">
                                <span class="pro-icon-box" style="width: 36px; height: 36px; font-size: 0.9rem; background-color: #EAF5F0; color: #1F694B;"><i class="fa-solid fa-bolt"></i></span>
                                <span class="fw-bold text-ink">SAFERIntel Dispatch Desk</span>
                            </div>
                            <span class="badge" style="background-color: #EAF5F0; color: #1F694B;">Organized</span>
                        </div>
                        <ul class="list-unstyled d-grid gap-3 mb-4 small text-muted-ink">
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-accent mt-1"></i>
                                <span>Search USDOT or MC numbers and get a clean carrier profile right away</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-accent mt-1"></i>
                                <span>Save approved carriers to custom lists with notes for your whole team</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-accent mt-1"></i>
                                <span>Refresh any carrier in one click while keeping old snapshots for reference</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-accent mt-1"></i>
                                <span>Download clean Excel or CSV carrier sheets whenever your team needs them</span>
                            </li>
                        </ul>
                    </div>
                    <div class="pt-3 border-top border-hairline">
                        <a href="{{ route('register') }}" class="text-accent text-decoration-none fw-semibold small">
                            Set up your dispatch workspace <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section 3: Core Features (6 Balanced Cards, Simple Dispatch Copy) --}}
<section id="features" class="section-space bg-white border-bottom border-hairline gsap-section">
    <div class="container">
        <div class="row align-items-end g-4 mb-5 gsap-header">
            <div class="col-lg-7">
                <div class="section-kicker mb-2">Core Features</div>
                <h2 class="editorial-h2 mb-0">Built for daily carrier vetting and dispatch work.</h2>
            </div>
            <div class="col-lg-5 text-lg-end">
                <p class="text-muted-ink small mb-0">Everything your team needs to check carriers, save records, and export lists.</p>
            </div>
        </div>

        <div class="row g-4">
            @foreach ([
                ['fa-magnifying-glass', 'USDOT and MC Lookup', 'Search any carrier by USDOT or MC/MX number and pull their current SAFER snapshot.'],
                ['fa-id-card', 'Clean Carrier Profiles', 'See legal name, phone, trucks, drivers, authority status, and safety rating in one place.'],
                ['fa-shield-halved', 'Inspection and Crash View', 'Check US and Canadian inspection totals, out of service rates, and crash counts before booking.'],
                ['fa-folder-open', 'Saved Carrier Lists', 'Group reliable carriers into your own lists and add quick notes for your dispatchers.'],
                ['fa-file-excel', 'Excel and CSV Exports', 'Export one carrier or your entire filtered carrier list to XLSX or CSV in seconds.'],
                ['fa-clock-rotate-left', 'Refresh and History', 'Update any carrier record anytime while keeping past snapshots so nothing is lost.'],
            ] as [$icon, $title, $desc])
                <div class="col-md-6 col-lg-4 gsap-card">
                    <div class="bento-card">
                        <div class="pro-icon-box mb-3"><i class="fa-solid {{ $icon }}"></i></div>
                        <h3 class="h6 fw-bold text-ink mb-2">{{ $title }}</h3>
                        <p class="text-muted-ink small mb-0">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Section 4: How It Works (Clean 3-Step Cards) --}}
<section id="how-it-works" class="section-space bg-light-surface border-bottom border-hairline gsap-section">
    <div class="container">
        <div class="mb-5 gsap-header" style="max-width: 560px;">
            <div class="section-kicker mb-2">How It Works</div>
            <h2 class="editorial-h2 mb-0">Three simple steps for your team.</h2>
        </div>

        <div class="row g-4">
            @foreach ([
                ['01', 'Search', 'Type a USDOT or MC number.', 'Pick your search option, enter the carrier number, and run the check from your dashboard.'],
                ['02', 'Review', 'Check authority, trucks, and safety.', 'Read the carrier profile with clear contact info, fleet size, cargo types, and inspection data.'],
                ['03', 'Save and Export', 'Keep it in your list or download.', 'Save the carrier for your dispatch team or export a clean Excel file in one click.'],
            ] as [$num, $label, $title, $desc])
                <div class="col-md-4 gsap-card">
                    <div class="bento-card">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <span class="step-badge">{{ $num }}</span>
                                <span class="small fw-semibold text-accent text-uppercase" style="letter-spacing: 0.06em;">{{ $label }}</span>
                            </div>
                            <h3 class="h5 fw-bold mb-2">{{ $title }}</h3>
                            <p class="text-muted-ink small mb-0">{{ $desc }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Section 5: Data Coverage (Interactive Category Filter) --}}
<section id="data-coverage" class="section-space bg-white border-bottom border-hairline gsap-section" x-data="{ filter: 'all' }">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5 gsap-header">
                <div class="section-kicker mb-2">Data Coverage</div>
                <h2 class="editorial-h2 mb-3">All the SAFER details your dispatchers check.</h2>
                <p class="text-muted-ink small mb-4">
                    We collect available source information from the FMCSA SAFER snapshot. Any field not published by SAFER is shown as unavailable instead of zero.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm" style="transition: none;" :class="filter === 'all' ? 'btn-editorial-dark' : 'btn-editorial-outline'" @click="filter = 'all'">All Data (10)</button>
                    <button type="button" class="btn btn-sm" style="transition: none;" :class="filter === 'company' ? 'btn-editorial-dark' : 'btn-editorial-outline'" @click="filter = 'company'">Company and Trucks</button>
                    <button type="button" class="btn btn-sm" style="transition: none;" :class="filter === 'safety' ? 'btn-editorial-dark' : 'btn-editorial-outline'" @click="filter = 'safety'">Safety and Crashes</button>
                </div>
            </div>

            <div class="col-lg-7 gsap-card">
                <div class="row g-3">
                    @foreach ([
                        ['company', 'fa-building', 'Company name and DBA'],
                        ['company', 'fa-stamp', 'Operating authority and MC/MX'],
                        ['company', 'fa-location-dot', 'Physical address and phone'],
                        ['company', 'fa-route', 'Interstate and intrastate status'],
                        ['company', 'fa-boxes-stacked', 'Cargo types carried'],
                        ['company', 'fa-truck', 'Power units and driver counts'],
                        ['safety', 'fa-clipboard-check', 'US inspection counts and OOS rates'],
                        ['safety', 'fa-shield-halved', 'Safety rating and review date'],
                        ['safety', 'fa-triangle-exclamation', 'US crash records'],
                        ['safety', 'fa-flag', 'Canadian inspections and crashes when listed'],
                    ] as [$group, $icon, $item])
                        <div class="col-md-6" x-show="filter === 'all' || filter === '{{ $group }}'">
                            <div class="coverage-pill d-flex align-items-center gap-3 small h-100">
                                <i class="fa-solid {{ $icon }} text-accent"></i>
                                <span class="text-ink fw-medium">{{ $item }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section 6: Built for Dispatch Teams (4 Equal Cards) --}}
<section class="section-space bg-light-surface border-bottom border-hairline gsap-section">
    <div class="container">
        <div class="row align-items-end g-4 mb-5 gsap-header">
            <div class="col-lg-7">
                <div class="section-kicker mb-2">Team Workspace</div>
                <h2 class="editorial-h2 mb-0">One private workspace for your whole company.</h2>
            </div>
            <div class="col-lg-5 text-lg-end">
                <p class="text-muted-ink small mb-0">Every company gets its own space so carrier lists, notes, and exports stay private.</p>
            </div>
        </div>

        <div class="row g-4">
            @foreach ([
                ['fa-building', 'Private Company Space', 'Your saved carriers, lists, and exports stay separate from every other company.'],
                ['fa-user-shield', 'Team Access Control', 'Add dispatchers and choose who can search, save carriers, or export files.'],
                ['fa-bookmark', 'Shared Carrier Notes', 'Leave notes on carriers so your whole team knows who is approved for loads.'],
                ['fa-file-export', 'Search and Export Logs', 'See every lookup and spreadsheet download made by your team in one log.'],
            ] as [$icon, $title, $desc])
                <div class="col-md-6 col-lg-3 gsap-card">
                    <div class="bento-card">
                        <div class="pro-icon-box mb-3"><i class="fa-solid {{ $icon }}"></i></div>
                        <h3 class="h6 fw-bold text-ink mb-2">{{ $title }}</h3>
                        <p class="text-muted-ink small mb-0">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Section 7: Pay-As-You-Go Usage Pricing --}}
<section id="pricing" class="section-space bg-white gsap-section">
    <div class="container">
        <div class="row align-items-end g-4 mb-5 gsap-header">
            <div class="col-lg-8">
                <div class="section-kicker mb-2">Pricing</div>
                <h2 class="editorial-h2 mb-2">Pay only for what you collect.</h2>
                <p class="text-muted-ink small mb-0">${{ $rate }} {{ $billingSetting->currency }} per successful carrier collection. No monthly subscription, no upfront commitments, and no charges for unsuccessful searches.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('pricing') }}" class="btn btn-editorial-outline btn-sm">View Full Pricing &amp; FAQ</a>
            </div>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="p-4 p-md-5 rounded-3 border h-100 d-flex flex-column justify-content-between" style="border-color: #E2E7EB; background: #F8FAFC;">
                    <div>
                        <div class="small fw-semibold text-uppercase mb-2" style="color: #27815C; letter-spacing: 0.06em;">Monthly Postpaid</div>
                        <div class="display-4 fw-bold mb-2" style="color: #172536;">${{ $rate }} <span class="fs-6 fw-normal text-muted-ink">/ successful collection</span></div>
                        <p class="small text-muted-ink mb-4">Use CARRIERNEX whenever your team needs it. Receive one transparent itemized PDF invoice at month-end.</p>
                        <ul class="list-unstyled small d-grid gap-2 mb-4" style="color: #172536;">
                            <li><i class="bi bi-check2 text-success me-2"></i>No mandatory monthly subscription</li>
                            <li><i class="bi bi-check2 text-success me-2"></i>Failed &amp; invalid searches are free ($0.00)</li>
                            <li><i class="bi bi-check2 text-success me-2"></i>Saved profile views &amp; Excel exports are free</li>
                            <li><i class="bi bi-check2 text-success me-2"></i>Optional spending caps &amp; 80%/100% alerts</li>
                        </ul>
                    </div>
                    <a href="{{ route('register') }}" class="btn btn-editorial-dark w-100">Create Free Workspace</a>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="rounded-3 border overflow-hidden h-100 bg-white" style="border-color: #E2E7EB;">
                    <div class="px-4 py-3 border-bottom fw-semibold small" style="color: #172536; background: #F3F5F6;">Transparent Usage Estimates</div>
                    <table class="table align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th class="ps-4 py-3 text-muted-ink fw-medium">Monthly Collections</th>
                                <th class="pe-4 py-3 text-end text-muted-ink fw-medium">Estimated Month-End Bill</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ([100, 500, 1000, 5000, 10000, 25000] as $qty)
                                <tr>
                                    <td class="ps-4 py-3 fw-medium" style="color: #172536;">{{ number_format($qty) }} successful collections</td>
                                    <td class="pe-4 py-3 text-end fw-bold" style="color: #172536;">${{ number_format($qty * (float) $rate, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section 8: FAQ --}}
<x-landing.faq />

{{-- Section 9: Final CTA --}}
<section class="section-space bg-dark-editorial text-white gsap-section">
    <div class="container">
        <div class="row align-items-center g-4 gsap-header">
            <div class="col-lg-8">
                <h2 class="editorial-h2 text-white mb-2">Spend less time checking carriers. Book more loads.</h2>
                <p class="mb-0" style="color: #CBD5E1; max-width: 52ch;">
                    Bring your carrier lookups, saved lists, and Excel exports into one clean workspace.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <x-landing.button href="{{ route('register') }}" variant="primary" size="lg">
                    Get Started
                </x-landing.button>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        gsap.registerPlugin(ScrollTrigger);

        const preloader = document.getElementById('page-preloader');
        const percentEl = document.getElementById('loader-percent');
        const barEl = document.getElementById('loader-bar');

        const runHeroEntrance = () => {
            gsap.from('.hero-stagger', {
                y: 24,
                opacity: 0,
                duration: 0.7,
                stagger: 0.1,
                ease: 'power3.out',
                clearProps: 'transform'
            });
        };

        if (preloader && percentEl && barEl && !sessionStorage.getItem('safer_loader_complete')) {
            const counter = { val: 0 };
            const tl = gsap.timeline({
                onComplete: () => {
                    sessionStorage.setItem('safer_loader_complete', '1');
                    gsap.to(preloader, {
                        yPercent: -100,
                        duration: 0.65,
                        ease: 'power4.inOut',
                        onComplete: () => {
                            preloader.remove();
                            runHeroEntrance();
                        }
                    });
                }
            });

            tl.to(counter, {
                val: 100,
                duration: 1.15,
                ease: 'power2.out',
                onUpdate: () => {
                    const rounded = Math.round(counter.val);
                    percentEl.textContent = rounded;
                    barEl.style.width = rounded + '%';
                }
            });
        } else {
            if (preloader) preloader.remove();
            runHeroEntrance();
        }

        document.querySelectorAll('.gsap-section').forEach((section) => {
            const headers = section.querySelectorAll('.gsap-header');
            const cards = section.querySelectorAll('.gsap-card');
            const lines = section.querySelectorAll('.gsap-line');

            if (headers.length) {
                gsap.from(headers, {
                    y: 22,
                    opacity: 0,
                    duration: 0.65,
                    ease: 'power2.out',
                    clearProps: 'transform',
                    scrollTrigger: {
                        trigger: section,
                        start: 'top 82%',
                        once: true
                    }
                });
            }

            if (lines.length) {
                gsap.from(lines, {
                    scaleX: 0,
                    duration: 0.85,
                    ease: 'power2.out',
                    scrollTrigger: {
                        trigger: section,
                        start: 'top 78%',
                        once: true
                    }
                });
            }

            if (cards.length) {
                gsap.from(cards, {
                    y: 26,
                    opacity: 0,
                    duration: 0.6,
                    stagger: 0.08,
                    ease: 'power2.out',
                    clearProps: 'transform',
                    scrollTrigger: {
                        trigger: section,
                        start: 'top 78%',
                        once: true
                    }
                });
            }
        });
    });
</script>
@endpush
