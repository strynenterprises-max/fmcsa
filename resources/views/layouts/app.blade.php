<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Workspace') — SAFERIntel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        :root {
            --ui-bg: #FFFFFF;
            --ui-sidebar: #F3F5F6;
            --ui-muted: #F3F5F6;
            --ui-border: #E2E7EB;
            --ui-text: #172536;
            --ui-text-muted: #526274;
            --ui-primary: #172536;
            --ui-accent: #27815C;
            --ui-accent-soft: #EAF5F0;
            --ui-accent-red: #DC2626;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #FFFFFF;
            color: var(--ui-text);
            font-size: 0.875rem;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        .shadcn-sidebar {
            width: 252px;
            min-height: 100vh;
            background-color: var(--ui-sidebar);
            border-right: 1px solid var(--ui-border);
        }

        .shadcn-search {
            background-color: #FFFFFF;
            border: 1px solid var(--ui-border);
            border-radius: 8px;
            padding: 0.42rem 0.65rem;
            font-size: 0.82rem;
            color: var(--ui-text-muted);
            cursor: pointer;
            transition: border-color 0.15s ease;
        }

        .shadcn-search:hover {
            border-color: var(--ui-primary);
        }

        .shadcn-kbd {
            background-color: var(--ui-muted);
            border: 1px solid var(--ui-border);
            border-radius: 4px;
            padding: 0.05rem 0.35rem;
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--ui-text-muted);
        }

        .shadcn-nav-label {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--ui-text-muted);
            padding: 0.9rem 0.75rem 0.35rem;
        }

        .shadcn-nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--ui-text-muted);
            text-decoration: none;
            padding: 0.48rem 0.75rem;
            border-radius: 7px;
            font-size: 0.84rem;
            font-weight: 500;
            margin-bottom: 2px;
            transition: background-color 0.12s ease, color 0.12s ease;
        }

        .shadcn-nav-link:hover {
            background-color: #E7ECEF;
            color: var(--ui-text);
        }

        .shadcn-nav-link.active {
            background-color: #FFFFFF;
            color: var(--ui-primary);
            font-weight: 600;
            border: 1px solid var(--ui-border);
            box-shadow: 0 1px 2px rgba(23, 37, 54, 0.04);
        }

        .shadcn-card {
            background-color: #FFFFFF;
            border: 1px solid var(--ui-border);
            border-radius: 12px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .shadcn-card-interactive:hover {
            border-color: #CBD5E1;
            box-shadow: 0 8px 20px -12px rgba(23, 37, 54, 0.14);
        }

        .shadcn-btn-dark {
            background-color: var(--ui-primary);
            border: 1px solid var(--ui-primary);
            color: #FFFFFF;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.82rem;
            padding: 0.42rem 0.85rem;
        }

        .shadcn-btn-dark:hover {
            background-color: #21344B;
            border-color: #21344B;
            color: #FFFFFF;
        }

        .shadcn-btn-accent {
            background-color: var(--ui-accent);
            border: 1px solid var(--ui-accent);
            color: #FFFFFF;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.82rem;
            padding: 0.42rem 0.85rem;
        }

        .shadcn-btn-accent:hover {
            background-color: #1F694B;
            border-color: #1F694B;
            color: #FFFFFF;
        }

        .shadcn-btn-outline {
            background-color: #FFFFFF;
            border: 1px solid var(--ui-border);
            color: var(--ui-text);
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.82rem;
            padding: 0.42rem 0.85rem;
        }

        .shadcn-btn-outline:hover {
            background-color: var(--ui-muted);
            color: var(--ui-text);
        }

        .tabular-nums { font-variant-numeric: tabular-nums; }
        .text-muted-ui { color: var(--ui-text-muted) !important; }
        .text-navy { color: var(--ui-primary) !important; }
        .text-accent { color: var(--ui-accent) !important; }
        [x-cloak] { display: none !important; }
    </style>
</head>
@php
    $activeCompany = request()->attributes->get('company');
    $currentUser = auth()->user();
    $initials = collect(explode(' ', trim($currentUser->name)))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
    $isCompanyAdmin = $activeCompany && $currentUser->isCompanyAdmin($activeCompany);
    $systemNotification = \App\Models\PlatformSetting::getValue('system_notification');
    $recentCompanyJobs = $activeCompany
        ? $activeCompany->scrapingJobs()->with('carrier')->latest()->limit(5)->get()
        : collect();
    $sidebarCarriersCount = $activeCompany
        ? $activeCompany->savedCarriers()->wherePivot('is_saved', true)->count()
        : 0;
    $sidebarCarriers = $activeCompany
        ? $activeCompany->savedCarriers()
            ->wherePivot('is_saved', true)
            ->orderByDesc('carriers.last_snapshot_at')
            ->limit(25)
            ->get(['carriers.id', 'carriers.legal_name', 'carriers.usdot_number', 'carriers.usdot_status'])
        : collect();
    $activeCarrierId = optional(request()->route('carrier'))->id;
@endphp
<body x-data="{
    sidebarOpen: true,
    mobileNav: false,
    cmdOpen: false,
    cmdQuery: '',
    cmdItems: [
        { label: 'Workspace Dashboard', group: 'Intelligence', icon: 'bi-grid', url: '{{ route('company.dashboard') }}' },
        { label: 'Search Carrier (SAFER)', group: 'Intelligence', icon: 'bi-search', url: '{{ route('company.search') }}' },
        { label: 'Carrier Database', group: 'Intelligence', icon: 'bi-database', url: '{{ route('company.carriers.index') }}' },
        { label: 'Saved Lists', group: 'Intelligence', icon: 'bi-folder2-open', url: '{{ route('company.lists.index') }}' },
        { label: 'Excel & CSV Exports', group: 'Operations', icon: 'bi-file-earmark-excel', url: '{{ route('company.exports.index') }}' },
        { label: 'Scraping History', group: 'Operations', icon: 'bi-clock-history', url: '{{ route('company.scraping-history') }}' },
        @if ($isCompanyAdmin)
        { label: 'Team Management', group: 'Admin', icon: 'bi-people', url: '{{ route('company.team.index') }}' },
        { label: 'Subscription & Billing', group: 'Admin', icon: 'bi-credit-card', url: '{{ route('company.subscription.index') }}' },
        { label: 'Company Settings', group: 'Admin', icon: 'bi-gear', url: '{{ route('company.settings') }}' },
        @endif
        { label: 'My Profile', group: 'Account', icon: 'bi-person-circle', url: '{{ route('company.profile') }}' },
        @foreach ($sidebarCarriers as $sc)
        { label: @js(($sc->legal_name ?? 'Carrier') . ' (USDOT ' . ($sc->usdot_number ?? 'N/A') . ')'), group: 'Saved Carriers', icon: 'bi-truck', url: '{{ route('company.carriers.show', $sc) }}' },
        @endforeach
    ],
    get filteredCmd() {
        if (!this.cmdQuery.trim()) return this.cmdItems;
        const q = this.cmdQuery.toLowerCase();
        return this.cmdItems.filter(i => i.label.toLowerCase().includes(q) || i.group.toLowerCase().includes(q));
    }
}"
@keydown.window="if (($event.metaKey || $event.ctrlKey) && $event.key.toLowerCase() === 'k') { $event.preventDefault(); cmdOpen = !cmdOpen; $nextTick(() => $refs.cmdInput?.focus()); }"
@keydown.escape.window="cmdOpen = false; mobileNav = false">

    <div class="d-flex min-vh-100">
        {{-- Left Sidebar (Super Admin Enterprise Pattern) --}}
        <aside class="shadcn-sidebar d-none flex-column flex-shrink-0 p-3" :class="sidebarOpen ? 'd-lg-flex' : 'd-lg-none'">
            <a href="{{ route('company.dashboard') }}" class="d-flex align-items-center gap-2 px-1 mb-2 text-decoration-none">
                <span class="d-inline-flex align-items-center justify-content-center rounded-2 text-white" style="width: 30px; height: 30px; background-color: var(--ui-primary);">
                    <i class="fa-solid fa-truck-fast fa-xs" style="color: #6EE7B7;"></i>
                </span>
                <span class="fw-bold fs-6 text-navy" style="letter-spacing: -0.02em;">SAFER<span class="text-accent">Intel</span></span>
            </a>

            @if ($activeCompany)
                <div class="px-2 py-1 mb-2 rounded-2 bg-white border small text-truncate text-navy fw-medium" style="border-color: var(--ui-border) !important; font-size: 0.76rem;">
                    <i class="bi bi-building me-1 text-muted-ui"></i>{{ $activeCompany->name }}
                </div>
            @endif

            <button type="button" class="shadcn-search d-flex align-items-center justify-content-between mb-2 w-100 text-start" @click="cmdOpen = true; $nextTick(() => $refs.cmdInput?.focus())">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-search"></i>
                    <span>Search...</span>
                </span>
                <span class="shadcn-kbd">⌘K</span>
            </button>

            <nav class="flex-grow-1 overflow-auto">
                <div class="shadcn-nav-label">Intelligence</div>
                <a class="shadcn-nav-link {{ request()->routeIs('company.dashboard') ? 'active' : '' }}" href="{{ route('company.dashboard') }}">
                    <span><i class="bi bi-grid me-2"></i>Overview</span>
                </a>
                <a class="shadcn-nav-link {{ request()->routeIs('company.search*') ? 'active' : '' }}" href="{{ route('company.search') }}">
                    <span><i class="bi bi-search me-2"></i>Search Carrier</span>
                    <span class="badge rounded-pill" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.65rem;">SAFER</span>
                </a>
                <div x-data="{ carriersOpen: {{ request()->routeIs('company.carriers.*') ? 'true' : 'false' }} }">
                    <button type="button"
                            class="shadcn-nav-link w-100 border-0 bg-transparent text-start {{ request()->routeIs('company.carriers.*') ? 'active' : '' }}"
                            @click="carriersOpen = !carriersOpen">
                        <span class="d-flex align-items-center">
                            <i class="bi bi-database me-2"></i>
                            <span>Carriers</span>
                        </span>
                        <span class="d-flex align-items-center gap-1">
                            @if ($sidebarCarriersCount > 0)
                                <span class="badge rounded-pill tabular-nums" style="background: var(--ui-muted); color: var(--ui-text-muted); font-size: 0.65rem; border: 1px solid var(--ui-border);">{{ $sidebarCarriersCount }}</span>
                            @endif
                            <i class="bi small" :class="carriersOpen ? 'bi-chevron-down' : 'bi-chevron-right'" style="font-size: 0.68rem;"></i>
                        </span>
                    </button>

                    <div x-show="carriersOpen" x-cloak class="ps-2 ms-2 border-start mb-1" style="border-color: var(--ui-border) !important;">
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.carriers.index') ? 'active' : '' }}"
                           href="{{ route('company.carriers.index') }}"
                           style="font-size: 0.78rem;">
                            <span><i class="bi bi-table me-2"></i>All Saved Carriers</span>
                        </a>
                        <div style="max-height: 210px; overflow-y: auto;">
                            @forelse ($sidebarCarriers as $sc)
                                @php
                                    $scActive = str_starts_with(strtoupper((string) ($sc->usdot_status ?? '')), 'ACTIVE');
                                @endphp
                                <a class="shadcn-nav-link py-1 {{ $activeCarrierId === $sc->id ? 'active' : '' }}"
                                   href="{{ route('company.carriers.show', $sc) }}"
                                   title="{{ $sc->legal_name }} (USDOT {{ $sc->usdot_number }})"
                                   style="font-size: 0.77rem;">
                                    <span class="d-flex align-items-center gap-2 min-w-0">
                                        <span class="rounded-circle flex-shrink-0" style="width: 6px; height: 6px; background: {{ $scActive ? '#27815C' : '#94A3B8' }};"></span>
                                        <span class="text-truncate">{{ $sc->legal_name ?? 'USDOT #' . $sc->usdot_number }}</span>
                                    </span>
                                    <span class="text-muted-ui tabular-nums ms-1 flex-shrink-0" style="font-size: 0.66rem;">{{ $sc->usdot_number }}</span>
                                </a>
                            @empty
                                <div class="px-2 py-1 text-muted-ui" style="font-size: 0.73rem;">No saved carriers yet.</div>
                            @endforelse
                        </div>
                        @if ($sidebarCarriersCount > 25)
                            <a href="{{ route('company.carriers.index') }}" class="d-block px-2 py-1 text-accent text-decoration-none fw-medium" style="font-size: 0.72rem;">
                                View all {{ $sidebarCarriersCount }} carriers &rarr;
                            </a>
                        @endif
                    </div>
                </div>
                <a class="shadcn-nav-link {{ request()->routeIs('company.lists.*') ? 'active' : '' }}" href="{{ route('company.lists.index') }}">
                    <span><i class="bi bi-folder2-open me-2"></i>Saved Lists</span>
                </a>

                <div class="shadcn-nav-label">Operations</div>
                <a class="shadcn-nav-link {{ request()->routeIs('company.exports.*') ? 'active' : '' }}" href="{{ route('company.exports.index') }}">
                    <span><i class="bi bi-file-earmark-excel me-2"></i>Export History</span>
                </a>
                <a class="shadcn-nav-link {{ request()->routeIs('company.scraping-history') ? 'active' : '' }}" href="{{ route('company.scraping-history') }}">
                    <span><i class="bi bi-clock-history me-2"></i>Scraping History</span>
                </a>

                @if ($isCompanyAdmin)
                    <div class="shadcn-nav-label">Administration</div>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.team.*') ? 'active' : '' }}" href="{{ route('company.team.index') }}">
                        <span><i class="bi bi-people me-2"></i>Team Management</span>
                    </a>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.subscription.*') ? 'active' : '' }}" href="{{ route('company.subscription.index') }}">
                        <span><i class="bi bi-credit-card me-2"></i>Subscription</span>
                    </a>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.settings') ? 'active' : '' }}" href="{{ route('company.settings') }}">
                        <span><i class="bi bi-gear me-2"></i>Company Settings</span>
                    </a>
                @endif
            </nav>

            {{-- Professional Workspace Profile Card --}}
            <div class="shadcn-card p-3 mt-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="position-relative flex-shrink-0">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-semibold" style="width: 34px; height: 34px; font-size: 0.74rem; background-color: var(--ui-primary);">
                            {{ $initials }}
                        </span>
                        <span class="position-absolute bottom-0 end-0 rounded-circle border border-white" style="width: 9px; height: 9px; background-color: var(--ui-accent);"></span>
                    </div>
                    <div class="min-w-0 flex-grow-1">
                        <div class="fw-semibold small text-navy text-truncate">{{ $currentUser->name }}</div>
                        <div class="text-muted-ui text-truncate" style="font-size: 0.7rem;">{{ $currentUser->email }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom" style="border-color: var(--ui-border) !important;">
                    <span class="badge rounded-1 fw-semibold" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.68rem;">
                        {{ $isCompanyAdmin ? 'Company Admin' : 'Team Member' }}
                    </span>
                    <a href="{{ route('company.profile') }}" class="text-muted-ui text-decoration-none" style="font-size: 0.72rem;">Profile</a>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn shadcn-btn-dark w-100 btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Sign Out
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile Sidebar Drawer --}}
        <div x-show="mobileNav" x-cloak :class="mobileNav ? 'd-block' : 'd-none'" class="position-fixed top-0 start-0 w-100 h-100 d-lg-none" style="z-index: 1060; background: rgba(23, 37, 54, 0.48);" @click.self="mobileNav = false">
            <aside class="shadcn-sidebar h-100 p-3 d-flex flex-column" style="width: 268px;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <a href="{{ route('company.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-2 text-white" style="width: 28px; height: 28px; background-color: var(--ui-primary);">
                            <i class="fa-solid fa-truck-fast fa-xs" style="color: #6EE7B7;"></i>
                        </span>
                        <span class="fw-bold fs-6 text-navy">SAFER<span class="text-accent">Intel</span></span>
                    </a>
                    <button type="button" class="btn btn-sm shadcn-btn-outline" @click="mobileNav = false"><i class="bi bi-x-lg"></i></button>
                </div>

                @if ($activeCompany)
                    <div class="px-2 py-1 mb-2 rounded-2 bg-white border small text-truncate text-navy fw-medium" style="border-color: var(--ui-border) !important; font-size: 0.76rem;">
                        {{ $activeCompany->name }}
                    </div>
                @endif

                <nav class="flex-grow-1 overflow-auto">
                    <a class="shadcn-nav-link {{ request()->routeIs('company.dashboard') ? 'active' : '' }}" href="{{ route('company.dashboard') }}"><span><i class="bi bi-grid me-2"></i>Overview</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.search*') ? 'active' : '' }}" href="{{ route('company.search') }}"><span><i class="bi bi-search me-2"></i>Search Carrier</span></a>
                    <div x-data="{ carriersOpen: {{ request()->routeIs('company.carriers.*') ? 'true' : 'false' }} }">
                        <button type="button" class="shadcn-nav-link w-100 border-0 bg-transparent text-start {{ request()->routeIs('company.carriers.*') ? 'active' : '' }}" @click="carriersOpen = !carriersOpen">
                            <span><i class="bi bi-database me-2"></i>Carriers ({{ $sidebarCarriersCount }})</span>
                            <i class="bi small" :class="carriersOpen ? 'bi-chevron-down' : 'bi-chevron-right'" style="font-size: 0.68rem;"></i>
                        </button>
                        <div x-show="carriersOpen" x-cloak class="ps-2 ms-2 border-start mb-1" style="border-color: var(--ui-border) !important;">
                            <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.carriers.index') ? 'active' : '' }}" href="{{ route('company.carriers.index') }}" style="font-size: 0.78rem;"><span>All Saved Carriers</span></a>
                            @foreach ($sidebarCarriers->take(12) as $sc)
                                <a class="shadcn-nav-link py-1 {{ $activeCarrierId === $sc->id ? 'active' : '' }}" href="{{ route('company.carriers.show', $sc) }}" style="font-size: 0.77rem;">
                                    <span class="text-truncate">{{ $sc->legal_name ?? 'USDOT #' . $sc->usdot_number }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.lists.*') ? 'active' : '' }}" href="{{ route('company.lists.index') }}"><span><i class="bi bi-folder2-open me-2"></i>Saved Lists</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.exports.*') ? 'active' : '' }}" href="{{ route('company.exports.index') }}"><span><i class="bi bi-file-earmark-excel me-2"></i>Export History</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.scraping-history') ? 'active' : '' }}" href="{{ route('company.scraping-history') }}"><span><i class="bi bi-clock-history me-2"></i>Scraping History</span></a>
                    @if ($isCompanyAdmin)
                        <a class="shadcn-nav-link {{ request()->routeIs('company.team.*') ? 'active' : '' }}" href="{{ route('company.team.index') }}"><span><i class="bi bi-people me-2"></i>Team Management</span></a>
                        <a class="shadcn-nav-link {{ request()->routeIs('company.subscription.*') ? 'active' : '' }}" href="{{ route('company.subscription.index') }}"><span><i class="bi bi-credit-card me-2"></i>Subscription</span></a>
                        <a class="shadcn-nav-link {{ request()->routeIs('company.settings') ? 'active' : '' }}" href="{{ route('company.settings') }}"><span><i class="bi bi-gear me-2"></i>Company Settings</span></a>
                    @endif
                </nav>

                <div class="shadcn-card p-3 mt-3">
                    <div class="fw-semibold small text-navy text-truncate">{{ $currentUser->name }}</div>
                    <div class="text-muted-ui text-truncate mb-2" style="font-size: 0.72rem;">{{ $currentUser->email }}</div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn shadcn-btn-dark w-100 btn-sm">Sign Out</button>
                    </form>
                </div>
            </aside>
        </div>

        {{-- Main Content Shell --}}
        <div class="flex-grow-1 d-flex flex-column min-vh-100" style="min-width: 0;">
            <header class="bg-white border-bottom px-3 px-lg-4 py-2 d-flex justify-content-between align-items-center" style="height: 54px; border-color: var(--ui-border) !important;">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn shadcn-btn-outline btn-sm d-lg-none" @click="mobileNav = true" aria-label="Open navigation">
                        <i class="bi bi-list"></i>
                    </button>
                    <button type="button" class="btn btn-sm p-0 border-0 text-muted-ui d-none d-lg-inline-flex align-items-center" @click="sidebarOpen = !sidebarOpen" title="Toggle sidebar">
                        <i class="bi bi-layout-sidebar"></i>
                    </button>
                    <span class="small fw-semibold text-navy d-none d-sm-inline">@yield('page_title', 'Workspace Overview')</span>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('company.search') }}" class="btn shadcn-btn-accent btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-search"></i>
                        <span class="d-none d-sm-inline">Search Carrier</span>
                    </a>

                    {{-- Dynamic Workspace Activity Bell --}}
                    <div class="dropdown">
                        <button class="btn btn-sm p-1 border-0 position-relative text-muted-ui" type="button" data-bs-toggle="dropdown" aria-label="Notifications">
                            <i class="bi bi-bell fs-6"></i>
                            @if ($recentCompanyJobs->isNotEmpty())
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: var(--ui-accent); font-size: 0.6rem;">
                                    {{ $recentCompanyJobs->count() }}
                                </span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow-sm border p-0 overflow-hidden" style="width: min(320px, 92vw); border-color: var(--ui-border) !important;">
                            <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center" style="background: var(--ui-muted); border-color: var(--ui-border) !important;">
                                <span class="fw-semibold small text-navy">Recent Lookups</span>
                                <a href="{{ route('company.scraping-history') }}" class="text-accent text-decoration-none" style="font-size: 0.74rem;">View history</a>
                            </div>
                            <div style="max-height: 280px; overflow-y: auto;">
                                @forelse ($recentCompanyJobs as $rj)
                                    <a href="{{ $rj->carrier ? route('company.carriers.show', $rj->carrier) : route('company.scraping-history') }}" class="dropdown-item px-3 py-2 border-bottom text-wrap" style="border-color: var(--ui-border) !important;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-semibold text-navy" style="font-size: 0.76rem;">{{ strtoupper($rj->search_type) }}: {{ $rj->search_query }}</span>
                                            <span class="text-muted-ui" style="font-size: 0.68rem;">{{ $rj->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="text-muted-ui text-truncate" style="font-size: 0.72rem;">
                                            {{ $rj->carrier?->legal_name ?? ucfirst($rj->status) }}
                                        </div>
                                    </a>
                                @empty
                                    <div class="px-3 py-4 text-center text-muted-ui small">No recent searches yet.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Header Profile Dropdown --}}
                    <div class="dropdown">
                        <button class="btn btn-sm p-0 border-0 d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-label="Account menu">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-semibold" style="width: 30px; height: 30px; font-size: 0.72rem; background-color: var(--ui-primary);">
                                {{ $initials }}
                            </span>
                            <span class="d-none d-md-inline small fw-medium text-navy">{{ $currentUser->name }}</span>
                            <i class="bi bi-chevron-down small text-muted-ui d-none d-md-inline" style="font-size: 0.65rem;"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow-sm border p-2" style="min-width: 230px; border-color: var(--ui-border) !important;">
                            <div class="px-2 py-2 border-bottom mb-1" style="border-color: var(--ui-border) !important;">
                                <div class="fw-semibold small text-navy text-truncate">{{ $currentUser->name }}</div>
                                <div class="text-muted-ui text-truncate" style="font-size: 0.72rem;">{{ $currentUser->email }}</div>
                            </div>
                            <a class="dropdown-item rounded-2 small py-1" href="{{ route('company.profile') }}"><i class="bi bi-person me-2"></i>My Profile</a>
                            @if ($isCompanyAdmin)
                                <a class="dropdown-item rounded-2 small py-1" href="{{ route('company.subscription.index') }}"><i class="bi bi-credit-card me-2"></i>Subscription</a>
                                <a class="dropdown-item rounded-2 small py-1" href="{{ route('company.settings') }}"><i class="bi bi-gear me-2"></i>Company Settings</a>
                            @endif
                            <div class="dropdown-divider my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-2 small py-1 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            @if ($systemNotification)
                <div class="bg-warning-subtle text-warning-emphasis px-4 py-2 border-bottom small">
                    <i class="bi bi-megaphone me-2"></i>{{ $systemNotification }}
                </div>
            @endif

            <main class="p-3 p-lg-4 flex-grow-1 bg-white">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Command Palette Modal (⌘K) --}}
    <div x-show="cmdOpen" x-cloak :class="cmdOpen ? 'd-flex' : 'd-none'" class="position-fixed top-0 start-0 w-100 h-100 align-items-start justify-content-center pt-5 px-3" style="z-index: 1090; background: rgba(23, 37, 54, 0.45);" @click.self="cmdOpen = false">
        <div class="shadcn-card w-100 shadow-lg overflow-hidden" style="max-width: 520px; margin-top: 6vh;">
            <div class="d-flex align-items-center gap-2 px-3 py-2 border-bottom" style="border-color: var(--ui-border) !important;">
                <i class="bi bi-search text-muted-ui"></i>
                <input type="text" x-ref="cmdInput" x-model="cmdQuery" class="form-control border-0 shadow-none small" placeholder="Jump to any workspace module...">
                <button type="button" class="btn btn-sm p-0 border-0 text-muted-ui" @click="cmdOpen = false" aria-label="Close search">
                    <span class="shadcn-kbd">ESC</span>
                </button>
            </div>
            <div class="p-2" style="max-height: 340px; overflow-y: auto;">
                <template x-for="item in filteredCmd" :key="item.url">
                    <a :href="item.url" class="shadcn-nav-link">
                        <span><i class="bi me-2 text-muted-ui" :class="item.icon"></i><span x-text="item.label"></span></span>
                        <span class="text-muted-ui" style="font-size: 0.72rem;" x-text="item.group"></span>
                    </a>
                </template>
                <div x-show="filteredCmd.length === 0" class="text-center text-muted-ui small py-4">No matching module found.</div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
