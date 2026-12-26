<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Super Admin') — SAFERIntel</title>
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
            --ui-sidebar: #FAFAFA;
            --ui-muted: #F4F4F5;
            --ui-border: #E4E4E7;
            --ui-text: #09090B;
            --ui-text-muted: #71717A;
            --ui-primary: #09090B;
            --ui-accent-green: #16A34A;
            --ui-accent-red: #DC2626;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #FFFFFF;
            color: var(--ui-text);
            font-size: 0.875rem;
            -webkit-font-smoothing: antialiased;
        }

        .shadcn-sidebar {
            width: 248px;
            min-height: 100vh;
            background-color: var(--ui-sidebar);
            border-right: 1px solid var(--ui-border);
            transition: width 0.2s ease;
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
            border-color: #A1A1AA;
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
            font-size: 0.72rem;
            font-weight: 500;
            color: var(--ui-text-muted);
            padding: 0.85rem 0.75rem 0.35rem;
        }

        .shadcn-nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #3F3F46;
            text-decoration: none;
            padding: 0.46rem 0.75rem;
            border-radius: 7px;
            font-size: 0.84rem;
            font-weight: 500;
            margin-bottom: 2px;
            transition: background-color 0.12s ease, color 0.12s ease;
        }

        .shadcn-nav-link:hover {
            background-color: var(--ui-muted);
            color: var(--ui-text);
        }

        .shadcn-nav-link.active {
            background-color: #EFEFEF;
            color: var(--ui-text);
            font-weight: 600;
        }

        .shadcn-card {
            background-color: #FFFFFF;
            border: 1px solid var(--ui-border);
            border-radius: 12px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .shadcn-card-interactive:hover {
            border-color: #D4D4D8;
            box-shadow: 0 8px 20px -12px rgba(9, 9, 11, 0.12);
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
            background-color: #27272A;
            border-color: #27272A;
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
        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="{
    sidebarOpen: true,
    mobileNav: false,
    cmdOpen: false,
    cmdQuery: '',
    cmdItems: [
        { label: 'Overview Dashboard', group: 'Dashboards', icon: 'bi-grid', url: '{{ route('admin.dashboard') }}' },
        { label: 'Manage Companies', group: 'Tenants', icon: 'bi-buildings', url: '{{ route('admin.companies.index') }}' },
        { label: 'Platform Users', group: 'Tenants', icon: 'bi-people', url: '{{ route('admin.users.index') }}' },
        { label: 'Subscription Plans', group: 'Billing', icon: 'bi-layers', url: '{{ route('admin.plans.index') }}' },
        { label: 'Subscriptions & Invoices', group: 'Billing', icon: 'bi-receipt', url: '{{ route('admin.subscriptions.index') }}' },
        { label: 'Central Carrier Database', group: 'Data', icon: 'bi-truck', url: '{{ route('admin.carriers.index') }}' },
        { label: 'Scraping Jobs Monitor', group: 'Scraping', icon: 'bi-cpu', url: '{{ route('admin.scraping-jobs') }}' },
        { label: 'Scraping Logs', group: 'Scraping', icon: 'bi-journal-text', url: '{{ route('admin.scraping-logs') }}' },
        { label: 'Proxy Management', group: 'Scraping', icon: 'bi-hdd-network', url: '{{ route('admin.proxies.index') }}' },
        { label: 'System Settings', group: 'Platform', icon: 'bi-sliders', url: '{{ route('admin.settings') }}' },
        { label: 'Security Audit Logs', group: 'Platform', icon: 'bi-shield-check', url: '{{ route('admin.audit-logs') }}' },
        { label: 'Export Admin Report (CSV)', group: 'Actions', icon: 'bi-download', url: '{{ route('admin.export') }}' }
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
    @endphp

    <div class="d-flex min-vh-100">
        {{-- Left Sidebar (Exact Design + Enterprise Functionality) --}}
        <aside class="shadcn-sidebar d-none flex-column flex-shrink-0 p-3" :class="sidebarOpen ? 'd-lg-flex' : 'd-lg-none'">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 px-1 mb-3 text-decoration-none text-dark">
                <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-dark text-white" style="width: 28px; height: 28px;">
                    <i class="fa-solid fa-layer-group fa-xs"></i>
                </span>
                <span class="fw-bold fs-6" style="letter-spacing: -0.02em;">SAFERIntel</span>
            </a>

            <button type="button" class="shadcn-search d-flex align-items-center justify-content-between mb-2 w-100 text-start" @click="cmdOpen = true; $nextTick(() => $refs.cmdInput?.focus())">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-search"></i>
                    <span>Search...</span>
                </span>
                <span class="shadcn-kbd">⌘K</span>
            </button>

            <nav class="flex-grow-1 overflow-auto">
                <div class="shadcn-nav-label">Dashboards</div>
                <a class="shadcn-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <span><i class="bi bi-grid me-2"></i>Overview</span>
                </a>

                <div class="shadcn-nav-label">Tenants &amp; Billing</div>
                <a class="shadcn-nav-link {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}" href="{{ route('admin.companies.index') }}">
                    <span><i class="bi bi-buildings me-2"></i>Companies</span>
                    <i class="bi bi-chevron-right small text-muted-ui"></i>
                </a>
                <a class="shadcn-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <span><i class="bi bi-people me-2"></i>Users</span>
                </a>
                <a class="shadcn-nav-link {{ request()->routeIs('admin.plans.*') ? 'active' : '' }}" href="{{ route('admin.plans.index') }}">
                    <span><i class="bi bi-layers me-2"></i>Plans</span>
                </a>
                <a class="shadcn-nav-link {{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}" href="{{ route('admin.subscriptions.index') }}">
                    <span><i class="bi bi-receipt me-2"></i>Subscriptions</span>
                </a>

                <div class="shadcn-nav-label">Data &amp; Scraping</div>
                <a class="shadcn-nav-link {{ request()->routeIs('admin.carriers.*') ? 'active' : '' }}" href="{{ route('admin.carriers.index') }}">
                    <span><i class="bi bi-truck me-2"></i>Carrier Database</span>
                </a>
                <a class="shadcn-nav-link {{ request()->routeIs('admin.scraping-jobs') ? 'active' : '' }}" href="{{ route('admin.scraping-jobs') }}">
                    <span><i class="bi bi-cpu me-2"></i>Scraping Jobs</span>
                    <span class="badge rounded-pill" style="background: #DCFCE7; color: #15803D; font-size: 0.65rem;">Live</span>
                </a>
                <a class="shadcn-nav-link {{ request()->routeIs('admin.scraping-logs') ? 'active' : '' }}" href="{{ route('admin.scraping-logs') }}">
                    <span><i class="bi bi-journal-text me-2"></i>Scraping Logs</span>
                </a>
                <a class="shadcn-nav-link {{ request()->routeIs('admin.proxies.*') ? 'active' : '' }}" href="{{ route('admin.proxies.index') }}">
                    <span><i class="bi bi-hdd-network me-2"></i>Proxy Management</span>
                </a>

                <div class="shadcn-nav-label">Platform</div>
                <a class="shadcn-nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}">
                    <span><i class="bi bi-sliders me-2"></i>System Settings</span>
                </a>
                <a class="shadcn-nav-link {{ request()->routeIs('admin.audit-logs') ? 'active' : '' }}" href="{{ route('admin.audit-logs') }}">
                    <span><i class="bi bi-shield-check me-2"></i>Audit Logs</span>
                </a>
            </nav>

            {{-- Professional Super Admin Profile Card --}}
            <div class="shadcn-card p-3 mt-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-dark text-white fw-semibold flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.74rem;">
                        {{ $initials }}
                    </span>
                    <div class="min-w-0 flex-grow-1">
                        <div class="fw-semibold small text-truncate">{{ $adminUser->name }}</div>
                        <div class="text-muted-ui text-truncate" style="font-size: 0.7rem;">{{ $adminUser->email }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom" style="border-color: var(--ui-border) !important;">
                    <span class="badge rounded-1" style="background: #F4F4F5; color: #18181B; font-size: 0.68rem;">Super Admin</span>
                    <a href="{{ route('admin.settings') }}" class="text-muted-ui text-decoration-none" style="font-size: 0.72rem;">Settings</a>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn shadcn-btn-dark w-100 btn-sm">Sign Out</button>
                </form>
            </div>
        </aside>

        {{-- Mobile Sidebar Drawer --}}
        <div x-show="mobileNav" x-cloak class="position-fixed top-0 start-0 w-100 h-100 d-lg-none" style="z-index: 1060; background: rgba(9, 9, 11, 0.45);" @click.self="mobileNav = false">
            <aside class="shadcn-sidebar h-100 p-3 d-flex flex-column" style="width: 264px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold fs-6">SAFERIntel</span>
                    <button type="button" class="btn btn-sm shadcn-btn-outline" @click="mobileNav = false"><i class="bi bi-x-lg"></i></button>
                </div>
                <nav class="flex-grow-1 overflow-auto">
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span><i class="bi bi-grid me-2"></i>Overview</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}" href="{{ route('admin.companies.index') }}"><span><i class="bi bi-buildings me-2"></i>Companies</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><span><i class="bi bi-people me-2"></i>Users</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.plans.*') ? 'active' : '' }}" href="{{ route('admin.plans.index') }}"><span><i class="bi bi-layers me-2"></i>Plans</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}" href="{{ route('admin.subscriptions.index') }}"><span><i class="bi bi-receipt me-2"></i>Subscriptions</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.carriers.*') ? 'active' : '' }}" href="{{ route('admin.carriers.index') }}"><span><i class="bi bi-truck me-2"></i>Carrier Database</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.scraping-jobs') ? 'active' : '' }}" href="{{ route('admin.scraping-jobs') }}"><span><i class="bi bi-cpu me-2"></i>Scraping Jobs</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.scraping-logs') ? 'active' : '' }}" href="{{ route('admin.scraping-logs') }}"><span><i class="bi bi-journal-text me-2"></i>Scraping Logs</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.proxies.*') ? 'active' : '' }}" href="{{ route('admin.proxies.index') }}"><span><i class="bi bi-hdd-network me-2"></i>Proxy Management</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}"><span><i class="bi bi-sliders me-2"></i>System Settings</span></a>
                    <a class="shadcn-nav-link {{ request()->routeIs('admin.audit-logs') ? 'active' : '' }}" href="{{ route('admin.audit-logs') }}"><span><i class="bi bi-shield-check me-2"></i>Audit Logs</span></a>
                </nav>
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
                    <div class="dropdown">
                        <button class="btn btn-sm border-0 p-0 d-inline-flex align-items-center gap-2 small fw-medium dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <span class="d-inline-block rounded-circle" style="width: 10px; height: 10px; background: #16A34A;"></span>
                            <span>SAFERIntel Control</span>
                        </button>
                        <ul class="dropdown-menu shadow-sm border small">
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid me-2"></i>Platform Overview</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.companies.index') }}"><i class="bi bi-buildings me-2"></i>Manage Companies</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.settings') }}"><i class="bi bi-sliders me-2"></i>System Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right me-2"></i>Public Website</a></li>
                        </ul>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('home') }}" class="text-decoration-none small fw-medium d-none d-sm-inline" style="color: #7C3AED;">Public Site</a>
                    <a href="{{ route('admin.scraping-logs') }}" class="text-muted-ui text-decoration-none" title="Scraping Logs"><i class="bi bi-bell"></i></a>
                    <a href="{{ route('admin.settings') }}" class="text-muted-ui text-decoration-none" title="System Settings"><i class="bi bi-gear"></i></a>

                    {{-- Professional Header Profile Dropdown --}}
                    <div class="dropdown">
                        <button class="btn btn-sm p-0 border-0 d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-label="Account menu">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-dark text-white fw-semibold" style="width: 30px; height: 30px; font-size: 0.72rem;">
                                {{ $initials }}
                            </span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow-sm border p-2" style="min-width: 220px;">
                            <div class="px-2 py-2 border-bottom mb-1" style="border-color: var(--ui-border) !important;">
                                <div class="fw-semibold small">{{ $adminUser->name }}</div>
                                <div class="text-muted-ui" style="font-size: 0.74rem;">{{ $adminUser->email }}</div>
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
    <div x-show="cmdOpen" x-cloak :class="cmdOpen ? 'd-flex' : 'd-none'" class="position-fixed top-0 start-0 w-100 h-100 align-items-start justify-content-center pt-5 px-3" style="z-index: 1090; background: rgba(9, 9, 11, 0.45);" @click.self="cmdOpen = false">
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
