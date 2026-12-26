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
            --color-primary: #142B45;
            --color-secondary: #526274;
            --color-surface: #F5F7F9;
            --color-border: #E3E8EE;
            --color-accent: #23845B;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--color-surface);
            color: #17212F;
            font-size: 0.9rem;
            -webkit-font-smoothing: antialiased;
        }
        .sidebar { width: 260px; min-height: 100vh; background: #0E2034; color: #CBD5E1; }
        .sidebar .nav-link { color: #CBD5E1; padding: 0.5rem 0.9rem; border-radius: 6px; margin: 0.1rem 0.65rem; font-size: 0.86rem; font-weight: 500; }
        .sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,0.08); }
        .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,0.14); font-weight: 600; }
        .sidebar .nav-section { font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.08em; color: #94A3B8; padding: 0.85rem 1.25rem 0.25rem; font-weight: 600; }
        .enterprise-card { background: #FFFFFF; border: 1px solid var(--color-border); border-radius: 10px; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        .text-navy { color: var(--color-primary) !important; }
        .text-slate { color: var(--color-secondary) !important; }
        .text-accent { color: var(--color-accent) !important; }
    </style>
</head>
<body>
    <div class="d-flex">
        <aside class="sidebar d-none d-lg-flex flex-column flex-shrink-0">
            <div class="p-3 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
                <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fw-bold fs-5 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-white text-navy" style="width: 30px; height: 30px;">
                        <i class="fa-solid fa-shield-halved fa-xs"></i>
                    </span>
                    <span>Super<span style="color: #6EE7B7;">Admin</span></span>
                </a>
                <div class="small text-secondary mt-1">Stryn Enterprises &middot; SAFERIntel</div>
            </div>

            <nav class="nav flex-column mt-2 flex-grow-1">
                <div class="nav-section">Overview</div>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-grid-2 me-2 fa-fw"></i>Overview</a>

                <div class="nav-section">Tenants &amp; Billing</div>
                <a class="nav-link {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}" href="{{ route('admin.companies.index') }}"><i class="fa-solid fa-buildings me-2 fa-fw"></i>Companies</a>
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="fa-solid fa-users me-2 fa-fw"></i>Users</a>
                <a class="nav-link {{ request()->routeIs('admin.plans.*') ? 'active' : '' }}" href="{{ route('admin.plans.index') }}"><i class="fa-solid fa-layer-group me-2 fa-fw"></i>Plans</a>
                <a class="nav-link {{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}" href="{{ route('admin.subscriptions.index') }}"><i class="fa-solid fa-receipt me-2 fa-fw"></i>Subscriptions</a>

                <div class="nav-section">Data &amp; Scraping</div>
                <a class="nav-link {{ request()->routeIs('admin.carriers.*') ? 'active' : '' }}" href="{{ route('admin.carriers.index') }}"><i class="fa-solid fa-truck me-2 fa-fw"></i>Carrier Database</a>
                <a class="nav-link {{ request()->routeIs('admin.scraping-jobs') ? 'active' : '' }}" href="{{ route('admin.scraping-jobs') }}"><i class="fa-solid fa-microchip me-2 fa-fw"></i>Scraping Jobs</a>
                <a class="nav-link {{ request()->routeIs('admin.scraping-logs') ? 'active' : '' }}" href="{{ route('admin.scraping-logs') }}"><i class="fa-solid fa-list-ul me-2 fa-fw"></i>Scraping Logs</a>
                <a class="nav-link {{ request()->routeIs('admin.proxies.*') ? 'active' : '' }}" href="{{ route('admin.proxies.index') }}"><i class="fa-solid fa-server me-2 fa-fw"></i>Proxy Management</a>

                <div class="nav-section">Platform</div>
                <a class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}"><i class="fa-solid fa-sliders me-2 fa-fw"></i>System Settings</a>
                <a class="nav-link {{ request()->routeIs('admin.audit-logs') ? 'active' : '' }}" href="{{ route('admin.audit-logs') }}"><i class="fa-solid fa-shield-check me-2 fa-fw"></i>Audit Logs</a>
            </nav>

            <div class="p-3 border-top small" style="border-color: rgba(255,255,255,0.1) !important;">
                <div class="text-white fw-medium mb-2">{{ auth()->user()->name }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100 opacity-75">Sign Out</button>
                </form>
            </div>
        </aside>

        <div class="flex-grow-1 d-flex flex-column min-vh-100">
            <header class="bg-white border-bottom px-4 py-2 d-flex justify-content-between align-items-center" style="border-color: var(--color-border) !important;">
                <h1 class="h6 mb-0 fw-bold text-navy">@yield('page_title', 'Super Admin')</h1>
                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">Public Site</a>
            </header>

            <main class="p-4 flex-grow-1">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
