<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Workspace') — CARRIERNEX</title>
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
            width: 256px;
            min-height: 100vh;
            background-color: var(--ui-sidebar);
            border-right: 1px solid var(--ui-border);
            transition: width 0.2s cubic-bezier(0.4, 0, 0.2, 1), padding 0.2s ease;
        }

        .shadcn-sidebar.is-collapsed {
            width: 68px;
            padding-left: 0.55rem !important;
            padding-right: 0.55rem !important;
        }

        .rail-icon-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 38px;
            margin: 0 auto 4px;
            border-radius: 8px;
            color: var(--ui-text-muted);
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
        }

        .rail-icon-link:hover {
            background-color: #E7ECEF;
            color: var(--ui-primary);
            transform: translateY(-1px);
        }

        .rail-icon-link.active {
            background-color: #FFFFFF;
            color: var(--ui-primary);
            border: 1px solid var(--ui-border);
            box-shadow: 0 1px 2px rgba(23, 37, 54, 0.05);
        }

        .logout-btn-anim {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            width: 100%;
            padding: 0.52rem 0.75rem;
            border-radius: 8px;
            border: 1px solid var(--ui-border);
            background-color: #FFFFFF;
            color: var(--ui-text);
            font-size: 0.82rem;
            font-weight: 500;
            transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease;
        }

        .logout-btn-anim .logout-icon {
            display: inline-block;
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .logout-btn-anim:hover {
            background-color: #FEF2F2;
            border-color: #FECACA;
            color: #DC2626;
        }

        .logout-btn-anim:hover .logout-icon {
            transform: translateX(3px);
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

        .pagination {
            --bs-pagination-font-size: 0.8rem;
            --bs-pagination-color: var(--ui-text-muted);
            --bs-pagination-bg: #FFFFFF;
            --bs-pagination-border-color: var(--ui-border);
            --bs-pagination-border-radius: 7px;
            --bs-pagination-hover-color: var(--ui-primary);
            --bs-pagination-hover-bg: var(--ui-muted);
            --bs-pagination-hover-border-color: var(--ui-border);
            --bs-pagination-active-color: #FFFFFF;
            --bs-pagination-active-bg: var(--ui-primary);
            --bs-pagination-active-border-color: var(--ui-primary);
            --bs-pagination-disabled-color: #94A3B8;
            --bs-pagination-disabled-bg: #FFFFFF;
            --bs-pagination-disabled-border-color: var(--ui-border);
            gap: 4px;
            margin-bottom: 0;
        }
        .pagination .page-link {
            border-radius: 7px !important;
            padding: 0.32rem 0.65rem;
            font-weight: 500;
        }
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
@endphp
<body x-data="{
    sidebarOpen: localStorage.getItem('carriernex_company_sidebar') !== 'false',
    toggleSidebar() {
        this.sidebarOpen = !this.sidebarOpen;
        localStorage.setItem('carriernex_company_sidebar', this.sidebarOpen ? 'true' : 'false');
    },
    mobileNav: false,
    cmdOpen: false,
    cmdQuery: '',
    cmdItems: [
        { label: 'Dashboard', group: 'Workspace', icon: 'bi-grid', url: '{{ route('company.dashboard') }}' },
        { label: 'Carrier Search', group: 'Workspace', icon: 'bi-search', url: '{{ route('company.search') }}' },
        { label: 'Carrier Database', group: 'Workspace', icon: 'bi-database', url: '{{ route('company.carriers.index') }}' },
        { label: 'Saved Carriers & Lists', group: 'Workspace', icon: 'bi-folder2-open', url: '{{ route('company.lists.index') }}' },
        { label: 'Bulk Search', group: 'Workspace', icon: 'bi-stack', url: '{{ route('company.bulk-search') }}' },
        { label: 'Exports & Reports', group: 'Workspace', icon: 'bi-file-earmark-excel', url: '{{ route('company.exports.index') }}' },
        { label: 'Scraping History', group: 'Workspace', icon: 'bi-clock-history', url: '{{ route('company.scraping-history') }}' },
        @if ($isCompanyAdmin)
        { label: 'Usage & Billing', group: 'Account', icon: 'bi-credit-card', url: '{{ route('company.billing.index') }}' },
        { label: 'Monthly Invoices', group: 'Account', icon: 'bi-receipt', url: '{{ route('company.billing.invoices.index') }}' },
        { label: 'Usage Ledger', group: 'Account', icon: 'bi-list-check', url: '{{ route('company.billing.usage.index') }}' },
        { label: 'Team Management', group: 'Account', icon: 'bi-people', url: '{{ route('company.team.index') }}' },
        { label: 'Company Settings', group: 'Account', icon: 'bi-gear', url: '{{ route('company.settings') }}' },
        @endif
        { label: 'Notifications', group: 'Account', icon: 'bi-bell', url: '{{ route('company.notifications') }}' },
        { label: 'Activity Logs', group: 'Account', icon: 'bi-journal-text', url: '{{ route('company.activity-logs') }}' },
        { label: 'Support Tickets', group: 'Account', icon: 'bi-life-preserver', url: '{{ route('company.support-tickets.index') }}' },
        { label: 'My Profile', group: 'Account', icon: 'bi-person-circle', url: '{{ route('company.profile') }}' }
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
        {{-- Left Collapsible Sidebar (Expanded Full View + Collapsed Icon Rail) --}}
        <aside class="shadcn-sidebar d-none d-lg-flex flex-column flex-shrink-0 p-3" :class="!sidebarOpen && 'is-collapsed'">
            <a href="{{ route('company.dashboard') }}" class="d-flex align-items-center gap-2 px-1 mb-2 text-decoration-none" :class="!sidebarOpen && 'justify-content-center px-0'">
                <span class="d-inline-flex align-items-center justify-content-center rounded-2 text-white flex-shrink-0" style="width: 30px; height: 30px; background-color: var(--ui-primary);">
                    <i class="fa-solid fa-truck-fast fa-xs" style="color: #6EE7B7;"></i>
                </span>
                <span x-show="sidebarOpen" class="fw-bold fs-6 text-navy text-nowrap" style="letter-spacing: -0.02em;">CARRIER<span class="text-accent">NEX</span></span>
            </a>

            @if ($activeCompany)
                <div x-show="sidebarOpen" class="px-2 py-1 mb-2 rounded-2 bg-white border small text-truncate text-navy fw-medium" style="border-color: var(--ui-border) !important; font-size: 0.76rem;">
                    <i class="bi bi-building me-1 text-muted-ui"></i>{{ $activeCompany->name }}
                </div>
            @endif

            <button type="button"
                    class="shadcn-search d-flex align-items-center mb-2 w-100 text-start"
                    :class="sidebarOpen ? 'justify-content-between' : 'justify-content-center px-0'"
                    title="Quick Search (⌘K)"
                    @click="cmdOpen = true; $nextTick(() => $refs.cmdInput?.focus())">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-search"></i>
                    <span x-show="sidebarOpen">Search...</span>
                </span>
                <span x-show="sidebarOpen" class="shadcn-kbd">⌘K</span>
            </button>

            <nav x-show="sidebarOpen" class="flex-grow-1 overflow-auto">
                {{-- WORKSPACE --}}
                <div x-data="{ open: true }">
                    <button type="button" class="shadcn-nav-link w-100 border-0 bg-transparent text-start" @click="open = !open">
                        <span><i class="bi bi-grid me-2"></i>Workspace</span>
                        <i class="bi small text-muted-ui" :class="open ? 'bi-chevron-down' : 'bi-chevron-right'" style="font-size: 0.7rem;"></i>
                    </button>
                    <div x-show="open" x-cloak class="ps-2 ms-2 border-start mb-1" style="border-color: var(--ui-border) !important;">
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.dashboard') ? 'active' : '' }}" href="{{ route('company.dashboard') }}" style="font-size: 0.8rem;"><span>Dashboard</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.search') ? 'active' : '' }}" href="{{ route('company.search') }}" style="font-size: 0.8rem;"><span>Carrier Search</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.carriers.*') ? 'active' : '' }}" href="{{ route('company.carriers.index') }}" style="font-size: 0.8rem;"><span>Carrier Database</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.lists.*') ? 'active' : '' }}" href="{{ route('company.lists.index') }}" style="font-size: 0.8rem;"><span>Saved Carriers &amp; Lists</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.bulk-search') ? 'active' : '' }}" href="{{ route('company.bulk-search') }}" style="font-size: 0.8rem;"><span>Bulk Search</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.exports.*') ? 'active' : '' }}" href="{{ route('company.exports.index') }}" style="font-size: 0.8rem;"><span>Exports &amp; Reports</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.scraping-history') ? 'active' : '' }}" href="{{ route('company.scraping-history') }}" style="font-size: 0.8rem;"><span>Scraping History</span></a>
                    </div>
                </div>

                {{-- ACCOUNT --}}
                <div x-data="{ open: true }" class="mt-1">
                    <button type="button" class="shadcn-nav-link w-100 border-0 bg-transparent text-start" @click="open = !open">
                        <span><i class="bi bi-person-badge me-2"></i>Account</span>
                        <i class="bi small text-muted-ui" :class="open ? 'bi-chevron-down' : 'bi-chevron-right'" style="font-size: 0.7rem;"></i>
                    </button>
                    <div x-show="open" x-cloak class="ps-2 ms-2 border-start mb-1" style="border-color: var(--ui-border) !important;">
                        @if ($isCompanyAdmin)
                            <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.billing.index') ? 'active' : '' }}" href="{{ route('company.billing.index') }}" style="font-size: 0.8rem;"><span>Usage &amp; Billing</span></a>
                            <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.billing.invoices.*') ? 'active' : '' }}" href="{{ route('company.billing.invoices.index') }}" style="font-size: 0.8rem;"><span>Monthly Invoices</span></a>
                            <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.billing.usage.*') ? 'active' : '' }}" href="{{ route('company.billing.usage.index') }}" style="font-size: 0.8rem;"><span>Usage Ledger</span></a>
                            <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.team.*') ? 'active' : '' }}" href="{{ route('company.team.index') }}" style="font-size: 0.8rem;"><span>Team Management</span></a>
                        @endif
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.notifications') ? 'active' : '' }}" href="{{ route('company.notifications') }}" style="font-size: 0.8rem;"><span>Notifications</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.activity-logs') ? 'active' : '' }}" href="{{ route('company.activity-logs') }}" style="font-size: 0.8rem;"><span>Activity Logs</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.support-tickets.*') ? 'active' : '' }}" href="{{ route('company.support-tickets.index') }}" style="font-size: 0.8rem;"><span>Support Tickets</span></a>
                        @if ($isCompanyAdmin)
                            <a class="shadcn-nav-link py-1 {{ request()->routeIs('company.settings') ? 'active' : '' }}" href="{{ route('company.settings') }}" style="font-size: 0.8rem;"><span>Company Settings</span></a>
                        @endif
                    </div>
                </div>
            </nav>

            {{-- Collapsed Icon-Only Navigation Rail --}}
            <nav x-show="!sidebarOpen" x-cloak class="flex-grow-1 overflow-auto pt-1">
                <a class="rail-icon-link {{ request()->routeIs('company.dashboard') ? 'active' : '' }}" href="{{ route('company.dashboard') }}" title="Dashboard"><i class="bi bi-grid"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('company.search') ? 'active' : '' }}" href="{{ route('company.search') }}" title="Carrier Search"><i class="bi bi-search"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('company.carriers.*') ? 'active' : '' }}" href="{{ route('company.carriers.index') }}" title="Carrier Database"><i class="bi bi-database"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('company.lists.*') ? 'active' : '' }}" href="{{ route('company.lists.index') }}" title="Saved Carriers & Lists"><i class="bi bi-folder2-open"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('company.bulk-search') ? 'active' : '' }}" href="{{ route('company.bulk-search') }}" title="Bulk Search"><i class="bi bi-stack"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('company.exports.*') ? 'active' : '' }}" href="{{ route('company.exports.index') }}" title="Exports & Reports"><i class="bi bi-file-earmark-excel"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('company.scraping-history') ? 'active' : '' }}" href="{{ route('company.scraping-history') }}" title="Scraping History"><i class="bi bi-clock-history"></i></a>
                @if ($isCompanyAdmin)
                    <a class="rail-icon-link {{ request()->routeIs('company.billing.index') ? 'active' : '' }}" href="{{ route('company.billing.index') }}" title="Usage & Billing"><i class="bi bi-credit-card"></i></a>
                    <a class="rail-icon-link {{ request()->routeIs('company.billing.invoices.*') ? 'active' : '' }}" href="{{ route('company.billing.invoices.index') }}" title="Monthly Invoices"><i class="bi bi-receipt"></i></a>
                    <a class="rail-icon-link {{ request()->routeIs('company.billing.usage.*') ? 'active' : '' }}" href="{{ route('company.billing.usage.index') }}" title="Usage Ledger"><i class="bi bi-list-check"></i></a>
                    <a class="rail-icon-link {{ request()->routeIs('company.team.*') ? 'active' : '' }}" href="{{ route('company.team.index') }}" title="Team Management"><i class="bi bi-people"></i></a>
                @endif
                <a class="rail-icon-link {{ request()->routeIs('company.notifications') ? 'active' : '' }}" href="{{ route('company.notifications') }}" title="Notifications"><i class="bi bi-bell"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('company.activity-logs') ? 'active' : '' }}" href="{{ route('company.activity-logs') }}" title="Activity Logs"><i class="bi bi-journal-text"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('company.support-tickets.*') ? 'active' : '' }}" href="{{ route('company.support-tickets.index') }}" title="Support Tickets"><i class="bi bi-life-preserver"></i></a>
                @if ($isCompanyAdmin)
                    <a class="rail-icon-link {{ request()->routeIs('company.settings') ? 'active' : '' }}" href="{{ route('company.settings') }}" title="Company Settings"><i class="bi bi-gear"></i></a>
                @endif
            </nav>

            {{-- Compact Animated Logout Bar (No Footer Card) --}}
            <div class="pt-3 mt-2 border-top" style="border-color: var(--ui-border) !important;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn-anim" :class="!sidebarOpen && 'px-0'" title="Sign Out">
                        <i class="bi bi-box-arrow-right logout-icon"></i>
                        <span x-show="sidebarOpen">Sign Out</span>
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
                        <span class="fw-bold fs-6 text-navy">CARRIER<span class="text-accent">NEX</span></span>
                    </a>
                    <button type="button" class="btn btn-sm shadcn-btn-outline" @click="mobileNav = false"><i class="bi bi-x-lg"></i></button>
                </div>

                @if ($activeCompany)
                    <div class="px-2 py-1 mb-2 rounded-2 bg-white border small text-truncate text-navy fw-medium" style="border-color: var(--ui-border) !important; font-size: 0.76rem;">
                        {{ $activeCompany->name }}
                    </div>
                @endif

                <nav class="flex-grow-1 overflow-auto">
                    <a class="shadcn-nav-link {{ request()->routeIs('company.dashboard') ? 'active' : '' }}" href="{{ route('company.dashboard') }}"><span>Dashboard</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.search') ? 'active' : '' }}" href="{{ route('company.search') }}"><span>Carrier Search</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.carriers.*') ? 'active' : '' }}" href="{{ route('company.carriers.index') }}"><span>Carrier Database</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.lists.*') ? 'active' : '' }}" href="{{ route('company.lists.index') }}"><span>Saved Carriers &amp; Lists</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.bulk-search') ? 'active' : '' }}" href="{{ route('company.bulk-search') }}"><span>Bulk Search</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.exports.*') ? 'active' : '' }}" href="{{ route('company.exports.index') }}"><span>Exports &amp; Reports</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.scraping-history') ? 'active' : '' }}" href="{{ route('company.scraping-history') }}"><span>Scraping History</span></a>
                    @if ($isCompanyAdmin)
                        <a class="shadcn-nav-link {{ request()->routeIs('company.billing.*') ? 'active' : '' }}" href="{{ route('company.billing.index') }}"><span>Usage &amp; Billing</span></a>
                        <a class="shadcn-nav-link {{ request()->routeIs('company.team.*') ? 'active' : '' }}" href="{{ route('company.team.index') }}"><span>Team Management</span></a>
                    @endif
                    <a class="shadcn-nav-link {{ request()->routeIs('company.notifications') ? 'active' : '' }}" href="{{ route('company.notifications') }}"><span>Notifications</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.activity-logs') ? 'active' : '' }}" href="{{ route('company.activity-logs') }}"><span>Activity Logs</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('company.support-tickets.*') ? 'active' : '' }}" href="{{ route('company.support-tickets.index') }}"><span>Support Tickets</span></a>
                    @if ($isCompanyAdmin)
                        <a class="shadcn-nav-link {{ request()->routeIs('company.settings') ? 'active' : '' }}" href="{{ route('company.settings') }}"><span>Company Settings</span></a>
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
                    <button type="button" class="btn btn-sm p-0 border-0 text-muted-ui d-none d-lg-inline-flex align-items-center" @click="toggleSidebar()" title="Toggle sidebar">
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
                                <a class="dropdown-item rounded-2 small py-1" href="{{ route('company.billing.index') }}"><i class="bi bi-credit-card me-2"></i>Billing &amp; Usage</a>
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
