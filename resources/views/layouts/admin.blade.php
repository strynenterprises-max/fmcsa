<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Super Admin') — CARRIERNEX</title>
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
    </style>
</head>
<body x-data="{
    sidebarOpen: localStorage.getItem('carriernex_admin_sidebar') !== 'false',
    toggleSidebar() {
        this.sidebarOpen = !this.sidebarOpen;
        localStorage.setItem('carriernex_admin_sidebar', this.sidebarOpen ? 'true' : 'false');
    },
    mobileNav: false,
    cmdOpen: false,
    cmdQuery: '',
    cmdItems: [
        { label: 'Dashboard', group: 'Overview', icon: 'bi-grid', url: '{{ route('admin.dashboard') }}' },
        { label: 'Analytics & Reports', group: 'Overview', icon: 'bi-bar-chart-line', url: '{{ route('admin.analytics') }}' },
        { label: 'Companies', group: 'Customers', icon: 'bi-buildings', url: '{{ route('admin.companies.index') }}' },
        { label: 'Users', group: 'Customers', icon: 'bi-people', url: '{{ route('admin.users.index') }}' },
        { label: 'Roles & Permissions', group: 'Customers', icon: 'bi-person-badge', url: '{{ route('admin.roles') }}' },
        { label: 'Carrier Database', group: 'Carrier Operations', icon: 'bi-truck', url: '{{ route('admin.carriers.index') }}' },
        { label: 'Data Collection Jobs', group: 'Carrier Operations', icon: 'bi-cpu', url: '{{ route('admin.scraping-jobs') }}' },
        { label: 'Collection Logs', group: 'Carrier Operations', icon: 'bi-journal-text', url: '{{ route('admin.scraping-logs') }}' },
        { label: 'Data Refresh Management', group: 'Carrier Operations', icon: 'bi-arrow-clockwise', url: '{{ route('admin.data-refresh') }}' },
        { label: 'Proxy Management', group: 'Carrier Operations', icon: 'bi-hdd-network', url: '{{ route('admin.proxies.index') }}' },
        { label: 'Billing Overview', group: 'Finance', icon: 'bi-cash-stack', url: '{{ route('admin.billing.index') }}' },
        { label: 'Usage Records', group: 'Finance', icon: 'bi-list-check', url: '{{ route('admin.billing.usage.index') }}' },
        { label: 'Invoices', group: 'Finance', icon: 'bi-receipt', url: '{{ route('admin.billing.invoices.index') }}' },
        { label: 'Payments', group: 'Finance', icon: 'bi-credit-card', url: '{{ route('admin.billing.payments.index') }}' },
        { label: 'Pricing Configuration', group: 'Finance', icon: 'bi-sliders', url: '{{ route('admin.billing.settings.index') }}' },
        { label: 'System Monitoring', group: 'System', icon: 'bi-activity', url: '{{ route('admin.monitoring') }}' },
        { label: 'Notifications', group: 'System', icon: 'bi-bell', url: '{{ route('admin.notifications') }}' },
        { label: 'Support Tickets', group: 'System', icon: 'bi-life-preserver', url: '{{ route('admin.support-tickets.index') }}' },
        { label: 'Audit Logs', group: 'System', icon: 'bi-shield-check', url: '{{ route('admin.audit-logs') }}' },
        { label: 'Platform Settings', group: 'System', icon: 'bi-gear', url: '{{ route('admin.settings') }}' }
    ],
    get filteredCmd() {
        if (!this.cmdQuery.trim()) return this.cmdItems;
        const q = this.cmdQuery.toLowerCase();
        return this.cmdItems.filter(i => i.label.toLowerCase().includes(q) || i.group.toLowerCase().includes(q));
    }
}"
@keydown.window="if (($event.metaKey || $event.ctrlKey) && $event.key.toLowerCase() === 'k') { $event.preventDefault(); cmdOpen = !cmdOpen; $nextTick(() => $refs.cmdInput?.focus()); }"
@keydown.escape.window="cmdOpen = false; mobileNav = false">
    @php
        $adminUser = auth()->user();
        $initials = collect(explode(' ', trim($adminUser->name)))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
        $liveNotifications = \App\Models\ScrapingLog::with('company')->latest('created_at')->limit(6)->get();
        $errorNotificationsCount = $liveNotifications->where('level', 'error')->count();
    @endphp

    <div class="d-flex min-vh-100">
        {{-- Left Collapsible Sidebar (Expanded Full View + Collapsed Icon Rail) --}}
        <aside class="shadcn-sidebar d-none d-lg-flex flex-column flex-shrink-0 p-3" :class="!sidebarOpen && 'is-collapsed'">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 px-1 mb-3 text-decoration-none" :class="!sidebarOpen && 'justify-content-center px-0'">
                <span class="d-inline-flex align-items-center justify-content-center rounded-2 text-white flex-shrink-0" style="width: 30px; height: 30px; background-color: var(--ui-primary);">
                    <i class="fa-solid fa-truck-fast fa-xs" style="color: #6EE7B7;"></i>
                </span>
                <span x-show="sidebarOpen" class="fw-bold fs-6 text-navy text-nowrap" style="letter-spacing: -0.02em;">CARRIER<span class="text-accent">NEX</span></span>
            </a>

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

            {{-- Expanded Navigation --}}
            <nav x-show="sidebarOpen" class="flex-grow-1 overflow-auto">
                {{-- OVERVIEW --}}
                <div x-data="{ open: true }">
                    <button type="button" class="shadcn-nav-link w-100 border-0 bg-transparent text-start" @click="open = !open">
                        <span><i class="bi bi-grid me-2"></i>Overview</span>
                        <i class="bi small text-muted-ui" :class="open ? 'bi-chevron-down' : 'bi-chevron-right'" style="font-size: 0.7rem;"></i>
                    </button>
                    <div x-show="open" x-cloak class="ps-2 ms-2 border-start mb-1" style="border-color: var(--ui-border) !important;">
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" style="font-size: 0.8rem;"><span>Dashboard</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.analytics') ? 'active' : '' }}" href="{{ route('admin.analytics') }}" style="font-size: 0.8rem;"><span>Analytics &amp; Reports</span></a>
                    </div>
                </div>

                {{-- CUSTOMERS --}}
                <div x-data="{ open: true }" class="mt-1">
                    <button type="button" class="shadcn-nav-link w-100 border-0 bg-transparent text-start" @click="open = !open">
                        <span><i class="bi bi-buildings me-2"></i>Customers</span>
                        <i class="bi small text-muted-ui" :class="open ? 'bi-chevron-down' : 'bi-chevron-right'" style="font-size: 0.7rem;"></i>
                    </button>
                    <div x-show="open" x-cloak class="ps-2 ms-2 border-start mb-1" style="border-color: var(--ui-border) !important;">
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}" href="{{ route('admin.companies.index') }}" style="font-size: 0.8rem;"><span>Companies</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}" style="font-size: 0.8rem;"><span>Users</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.roles') ? 'active' : '' }}" href="{{ route('admin.roles') }}" style="font-size: 0.8rem;"><span>Roles &amp; Permissions</span></a>
                    </div>
                </div>

                {{-- CARRIER OPERATIONS --}}
                <div x-data="{ open: true }" class="mt-1">
                    <button type="button" class="shadcn-nav-link w-100 border-0 bg-transparent text-start" @click="open = !open">
                        <span><i class="bi bi-cpu me-2"></i>Carrier Operations</span>
                        <i class="bi small text-muted-ui" :class="open ? 'bi-chevron-down' : 'bi-chevron-right'" style="font-size: 0.7rem;"></i>
                    </button>
                    <div x-show="open" x-cloak class="ps-2 ms-2 border-start mb-1" style="border-color: var(--ui-border) !important;">
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.carriers.*') ? 'active' : '' }}" href="{{ route('admin.carriers.index') }}" style="font-size: 0.8rem;"><span>Carrier Database</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.scraping-jobs') ? 'active' : '' }}" href="{{ route('admin.scraping-jobs') }}" style="font-size: 0.8rem;"><span>Data Collection Jobs</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.scraping-logs') ? 'active' : '' }}" href="{{ route('admin.scraping-logs') }}" style="font-size: 0.8rem;"><span>Collection Logs</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.data-refresh') ? 'active' : '' }}" href="{{ route('admin.data-refresh') }}" style="font-size: 0.8rem;"><span>Data Refresh Management</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.proxies.*') ? 'active' : '' }}" href="{{ route('admin.proxies.index') }}" style="font-size: 0.8rem;"><span>Proxy Management</span></a>
                    </div>
                </div>

                {{-- FINANCE --}}
                <div x-data="{ open: true }" class="mt-1">
                    <button type="button" class="shadcn-nav-link w-100 border-0 bg-transparent text-start" @click="open = !open">
                        <span><i class="bi bi-cash-stack me-2"></i>Finance</span>
                        <i class="bi small text-muted-ui" :class="open ? 'bi-chevron-down' : 'bi-chevron-right'" style="font-size: 0.7rem;"></i>
                    </button>
                    <div x-show="open" x-cloak class="ps-2 ms-2 border-start mb-1" style="border-color: var(--ui-border) !important;">
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.billing.index') || request()->routeIs('admin.billing.companies.*') ? 'active' : '' }}" href="{{ route('admin.billing.index') }}" style="font-size: 0.8rem;"><span>Billing Overview</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.billing.usage.*') ? 'active' : '' }}" href="{{ route('admin.billing.usage.index') }}" style="font-size: 0.8rem;"><span>Usage Records</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.billing.invoices.*') ? 'active' : '' }}" href="{{ route('admin.billing.invoices.index') }}" style="font-size: 0.8rem;"><span>Invoices</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.billing.payments.*') ? 'active' : '' }}" href="{{ route('admin.billing.payments.index') }}" style="font-size: 0.8rem;"><span>Payments</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.billing.settings.*') ? 'active' : '' }}" href="{{ route('admin.billing.settings.index') }}" style="font-size: 0.8rem;"><span>Pricing Configuration</span></a>
                    </div>
                </div>

                {{-- SYSTEM --}}
                <div x-data="{ open: true }" class="mt-1">
                    <button type="button" class="shadcn-nav-link w-100 border-0 bg-transparent text-start" @click="open = !open">
                        <span><i class="bi bi-sliders me-2"></i>System</span>
                        <i class="bi small text-muted-ui" :class="open ? 'bi-chevron-down' : 'bi-chevron-right'" style="font-size: 0.7rem;"></i>
                    </button>
                    <div x-show="open" x-cloak class="ps-2 ms-2 border-start mb-1" style="border-color: var(--ui-border) !important;">
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.monitoring') ? 'active' : '' }}" href="{{ route('admin.monitoring') }}" style="font-size: 0.8rem;"><span>System Monitoring</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.notifications') ? 'active' : '' }}" href="{{ route('admin.notifications') }}" style="font-size: 0.8rem;"><span>Notifications</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.support-tickets.*') ? 'active' : '' }}" href="{{ route('admin.support-tickets.index') }}" style="font-size: 0.8rem;"><span>Support Tickets</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.audit-logs') ? 'active' : '' }}" href="{{ route('admin.audit-logs') }}" style="font-size: 0.8rem;"><span>Audit Logs</span></a>
                        <a class="shadcn-nav-link py-1 {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}" style="font-size: 0.8rem;"><span>Platform Settings</span></a>
                    </div>
                </div>
            </nav>

            {{-- Collapsed Icon-Only Navigation Rail --}}
            <nav x-show="!sidebarOpen" x-cloak class="flex-grow-1 overflow-auto pt-1">
                <a class="rail-icon-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" title="Dashboard"><i class="bi bi-grid"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}" href="{{ route('admin.analytics') }}" title="Analytics & Reports"><i class="bi bi-bar-chart-line"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}" href="{{ route('admin.companies.index') }}" title="Companies"><i class="bi bi-buildings"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}" title="Users"><i class="bi bi-people"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.roles') ? 'active' : '' }}" href="{{ route('admin.roles') }}" title="Roles & Permissions"><i class="bi bi-person-badge"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.carriers.*') ? 'active' : '' }}" href="{{ route('admin.carriers.index') }}" title="Carrier Database"><i class="bi bi-truck"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.scraping-jobs') ? 'active' : '' }}" href="{{ route('admin.scraping-jobs') }}" title="Data Collection Jobs"><i class="bi bi-cpu"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.scraping-logs') ? 'active' : '' }}" href="{{ route('admin.scraping-logs') }}" title="Collection Logs"><i class="bi bi-journal-text"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.data-refresh') ? 'active' : '' }}" href="{{ route('admin.data-refresh') }}" title="Data Refresh Management"><i class="bi bi-arrow-clockwise"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.proxies.*') ? 'active' : '' }}" href="{{ route('admin.proxies.index') }}" title="Proxy Management"><i class="bi bi-hdd-network"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.billing.index') || request()->routeIs('admin.billing.companies.*') ? 'active' : '' }}" href="{{ route('admin.billing.index') }}" title="Billing Overview"><i class="bi bi-cash-stack"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.billing.usage.*') ? 'active' : '' }}" href="{{ route('admin.billing.usage.index') }}" title="Usage Records"><i class="bi bi-list-check"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.billing.invoices.*') ? 'active' : '' }}" href="{{ route('admin.billing.invoices.index') }}" title="Invoices"><i class="bi bi-receipt"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.billing.payments.*') ? 'active' : '' }}" href="{{ route('admin.billing.payments.index') }}" title="Payments"><i class="bi bi-credit-card"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.billing.settings.*') ? 'active' : '' }}" href="{{ route('admin.billing.settings.index') }}" title="Pricing Configuration"><i class="bi bi-sliders"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.monitoring') ? 'active' : '' }}" href="{{ route('admin.monitoring') }}" title="System Monitoring"><i class="bi bi-activity"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.notifications') ? 'active' : '' }}" href="{{ route('admin.notifications') }}" title="Notifications"><i class="bi bi-bell"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.support-tickets.*') ? 'active' : '' }}" href="{{ route('admin.support-tickets.index') }}" title="Support Tickets"><i class="bi bi-life-preserver"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.audit-logs') ? 'active' : '' }}" href="{{ route('admin.audit-logs') }}" title="Audit Logs"><i class="bi bi-shield-check"></i></a>
                <a class="rail-icon-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}" title="Platform Settings"><i class="bi bi-gear"></i></a>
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
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-2 text-white" style="width: 28px; height: 28px; background-color: var(--ui-primary);">
                            <i class="fa-solid fa-truck-fast fa-xs" style="color: #6EE7B7;"></i>
                        </span>
                        <span class="fw-bold fs-6 text-navy">CARRIER<span class="text-accent">NEX</span></span>
                    </a>
                    <button type="button" class="btn btn-sm shadcn-btn-outline" @click="mobileNav = false"><i class="bi bi-x-lg"></i></button>
                </div>

                <button type="button" class="shadcn-search d-flex align-items-center justify-content-between mb-2 w-100 text-start" @click="mobileNav = false; cmdOpen = true; $nextTick(() => $refs.cmdInput?.focus())">
                    <span class="d-flex align-items-center gap-2"><i class="bi bi-search"></i><span>Search modules...</span></span>
                </button>

                <nav class="flex-grow-1 overflow-auto">
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span>Dashboard</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}" href="{{ route('admin.analytics') }}"><span>Analytics &amp; Reports</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}" href="{{ route('admin.companies.index') }}"><span>Companies</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><span>Users</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.roles') ? 'active' : '' }}" href="{{ route('admin.roles') }}"><span>Roles &amp; Permissions</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.carriers.*') ? 'active' : '' }}" href="{{ route('admin.carriers.index') }}"><span>Carrier Database</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.scraping-jobs') ? 'active' : '' }}" href="{{ route('admin.scraping-jobs') }}"><span>Data Collection Jobs</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.scraping-logs') ? 'active' : '' }}" href="{{ route('admin.scraping-logs') }}"><span>Collection Logs</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.data-refresh') ? 'active' : '' }}" href="{{ route('admin.data-refresh') }}"><span>Data Refresh Management</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.proxies.*') ? 'active' : '' }}" href="{{ route('admin.proxies.index') }}"><span>Proxy Management</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.billing.index') ? 'active' : '' }}" href="{{ route('admin.billing.index') }}"><span>Billing Overview</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.billing.usage.*') ? 'active' : '' }}" href="{{ route('admin.billing.usage.index') }}"><span>Usage Records</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.billing.invoices.*') ? 'active' : '' }}" href="{{ route('admin.billing.invoices.index') }}"><span>Invoices</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.billing.payments.*') ? 'active' : '' }}" href="{{ route('admin.billing.payments.index') }}"><span>Payments</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.billing.settings.*') ? 'active' : '' }}" href="{{ route('admin.billing.settings.index') }}"><span>Pricing Configuration</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.monitoring') ? 'active' : '' }}" href="{{ route('admin.monitoring') }}"><span>System Monitoring</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.notifications') ? 'active' : '' }}" href="{{ route('admin.notifications') }}"><span>Notifications</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.support-tickets.*') ? 'active' : '' }}" href="{{ route('admin.support-tickets.index') }}"><span>Support Tickets</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.audit-logs') ? 'active' : '' }}" href="{{ route('admin.audit-logs') }}"><span>Audit Logs</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}"><span>Platform Settings</span></a>
                </nav>

                <div class="shadcn-card p-3 mt-3">
                    <div class="fw-semibold small text-navy text-truncate">{{ $adminUser->name }}</div>
                    <div class="text-muted-ui text-truncate mb-2" style="font-size: 0.72rem;">{{ $adminUser->email }}</div>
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
                    <span class="small fw-semibold text-navy d-none d-sm-inline">@yield('page_title', 'Super Admin')</span>
                </div>

                <div class="d-flex align-items-center gap-3">
                    {{-- Dynamic Notification Panel --}}
                    <div class="dropdown">
                        <button class="btn btn-sm p-1 border-0 position-relative text-muted-ui" type="button" data-bs-toggle="dropdown" aria-label="Notifications">
                            <i class="bi bi-bell fs-6"></i>
                            @if ($liveNotifications->isNotEmpty())
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: {{ $errorNotificationsCount > 0 ? 'var(--ui-accent-red)' : 'var(--ui-accent)' }}; font-size: 0.6rem;">
                                    {{ $liveNotifications->count() }}
                                </span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow-sm border p-0 overflow-hidden" style="width: min(340px, 92vw); border-color: var(--ui-border) !important;">
                            <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center" style="background: var(--ui-muted); border-color: var(--ui-border) !important;">
                                <span class="fw-semibold small text-navy">Platform Activity</span>
                                <a href="{{ route('admin.scraping-logs') }}" class="text-accent text-decoration-none" style="font-size: 0.74rem;">View all logs</a>
                            </div>
                            <div style="max-height: 300px; overflow-y: auto;">
                                @forelse ($liveNotifications as $notif)
                                    <a href="{{ route('admin.scraping-logs') }}" class="dropdown-item px-3 py-2 border-bottom text-wrap" style="border-color: var(--ui-border) !important;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-semibold text-navy" style="font-size: 0.76rem;">
                                                <span class="d-inline-block rounded-circle me-1" style="width: 6px; height: 6px; background: {{ $notif->level === 'error' ? '#DC2626' : ($notif->level === 'warning' ? '#F59E0B' : '#27815C') }};"></span>
                                                {{ $notif->event }}
                                            </span>
                                            <span class="text-muted-ui" style="font-size: 0.68rem;">{{ $notif->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="text-muted-ui text-truncate" style="font-size: 0.74rem;">
                                            {{ $notif->company?->name ? $notif->company->name . ': ' : '' }}{{ $notif->message }}
                                        </div>
                                    </a>
                                @empty
                                    <div class="px-3 py-4 text-center text-muted-ui small">No recent platform events.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('admin.settings') }}" class="text-muted-ui text-decoration-none" title="System Settings"><i class="bi bi-gear fs-6"></i></a>

                    {{-- Professional Header Profile Dropdown --}}
                    <div class="dropdown">
                        <button class="btn btn-sm p-0 border-0 d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-label="Account menu">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-semibold" style="width: 30px; height: 30px; font-size: 0.72rem; background-color: var(--ui-primary);">
                                {{ $initials }}
                            </span>
                            <span class="d-none d-md-inline small fw-medium text-navy">{{ $adminUser->name }}</span>
                            <i class="bi bi-chevron-down small text-muted-ui d-none d-md-inline" style="font-size: 0.65rem;"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow-sm border p-2" style="min-width: 240px; border-color: var(--ui-border) !important;">
                            <div class="px-2 py-2 border-bottom mb-1 d-flex align-items-center gap-2" style="border-color: var(--ui-border) !important;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-semibold flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.72rem; background-color: var(--ui-primary);">
                                    {{ $initials }}
                                </span>
                                <div class="min-w-0">
                                    <div class="fw-semibold small text-navy text-truncate">{{ $adminUser->name }}</div>
                                    <div class="text-muted-ui text-truncate" style="font-size: 0.72rem;">{{ $adminUser->email }}</div>
                                </div>
                            </div>
                            <a class="dropdown-item rounded-2 small py-1" href="{{ route('admin.settings') }}"><i class="bi bi-sliders me-2"></i>Platform Settings</a>
                            <a class="dropdown-item rounded-2 small py-1" href="{{ route('admin.audit-logs') }}"><i class="bi bi-shield-check me-2"></i>Audit Logs</a>
                            <div class="dropdown-divider my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-2 small py-1 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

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
                <input type="text" x-ref="cmdInput" x-model="cmdQuery" class="form-control border-0 shadow-none small" placeholder="Jump to any admin module or action...">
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
