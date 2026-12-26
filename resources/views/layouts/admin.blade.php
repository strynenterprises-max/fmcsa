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
        }

        .shadcn-search {
            background-color: #FFFFFF;
            border: 1px solid var(--ui-border);
            border-radius: 8px;
            padding: 0.42rem 0.65rem;
            font-size: 0.82rem;
            color: var(--ui-text-muted);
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
<body x-data="{ mobileNav: false }">
    <div class="d-flex min-vh-100">
        {{-- Left Sidebar (Shadcn Style) --}}
        <aside class="shadcn-sidebar d-none d-lg-flex flex-column flex-shrink-0 p-3">
            <div class="d-flex align-items-center gap-2 px-1 mb-3">
                <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-dark text-white" style="width: 28px; height: 28px;">
                    <i class="fa-solid fa-layer-group fa-xs"></i>
                </span>
                <span class="fw-bold fs-6" style="letter-spacing: -0.02em;">SAFERIntel</span>
            </div>

            <div class="shadcn-search d-flex align-items-center justify-content-between mb-2">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-search"></i>
                    <span>Search...</span>
                </span>
                <span class="shadcn-kbd">⌘K</span>
            </div>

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

            {{-- Bottom Promo/Status Box --}}
            <div class="shadcn-card p-3 mt-3">
                <div class="fw-semibold small mb-1">SAFERIntel Admin</div>
                <div class="text-muted-ui mb-2" style="font-size: 0.74rem; line-height: 1.4;">
                    Signed in as {{ auth()->user()->name }}.
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn shadcn-btn-dark w-100 btn-sm">Sign Out</button>
                </form>
            </div>
        </aside>

        {{-- Main Content Shell --}}
        <div class="flex-grow-1 d-flex flex-column min-vh-100" style="min-width: 0;">
            <header class="bg-white border-bottom px-3 px-lg-4 py-2 d-flex justify-content-between align-items-center" style="height: 54px; border-color: var(--ui-border) !important;">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn shadcn-btn-outline btn-sm d-lg-none" @click="mobileNav = !mobileNav">
                        <i class="bi bi-list"></i>
                    </button>
                    <span class="d-inline-flex align-items-center gap-2 small fw-medium">
                        <i class="bi bi-layout-sidebar text-muted-ui"></i>
                        <span class="d-inline-block rounded-circle" style="width: 10px; height: 10px; background: #F59E0B;"></span>
                        <span>SAFERIntel Control</span>
                        <i class="bi bi-chevron-expand text-muted-ui" style="font-size: 0.72rem;"></i>
                    </span>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('home') }}" class="text-decoration-none small fw-medium" style="color: #7C3AED;">Public Site</a>
                    <a href="{{ route('admin.scraping-logs') }}" class="text-muted-ui text-decoration-none"><i class="bi bi-bell"></i></a>
                    <a href="{{ route('admin.settings') }}" class="text-muted-ui text-decoration-none"><i class="bi bi-gear"></i></a>
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-dark text-white fw-semibold" style="width: 28px; height: 28px; font-size: 0.72rem;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </span>
                </div>
            </header>

            <main class="p-3 p-lg-4 flex-grow-1 bg-white">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
