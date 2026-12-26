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
            --color-primary: #142B45;
            --color-primary-dark: #0E2034;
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
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--color-primary);
            color: #CBD5E1;
        }
        .sidebar .nav-link {
            color: #CBD5E1;
            padding: 0.55rem 0.9rem;
            border-radius: 6px;
            margin: 0.1rem 0.65rem;
            font-weight: 500;
            font-size: 0.86rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .sidebar .nav-link:hover {
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.08);
        }
        .sidebar .nav-link.active {
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.14);
            font-weight: 600;
        }
        .sidebar .nav-section {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94A3B8;
            padding: 0.9rem 1.25rem 0.3rem;
            font-weight: 600;
        }
        .enterprise-card {
            background: #FFFFFF;
            border: 1px solid var(--color-border);
            border-radius: 10px;
        }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        .text-navy { color: var(--color-primary) !important; }
        .text-slate { color: var(--color-secondary) !important; }
        .text-accent { color: var(--color-accent) !important; }
        .btn-navy {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
            color: #FFFFFF;
            font-weight: 500;
        }
        .btn-navy:hover {
            background-color: var(--color-primary-dark);
            border-color: var(--color-primary-dark);
            color: #FFFFFF;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="{ mobileSidebar: false }">
    @php
        $activeCompany = request()->attributes->get('company');
        $systemNotification = \App\Models\PlatformSetting::getValue('system_notification');
    @endphp
    <div class="d-flex">
        {{-- Desktop Sidebar --}}
        <aside class="sidebar d-none d-lg-flex flex-column flex-shrink-0">
            <div class="p-3 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
                <a href="{{ route('company.dashboard') }}" class="text-white text-decoration-none fw-bold fs-5 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-white text-navy" style="width: 30px; height: 30px;">
                        <i class="fa-solid fa-truck-fast fa-xs"></i>
                    </span>
                    <span>SAFER<span style="color: #6EE7B7;">Intel</span></span>
                </a>
                @if ($activeCompany)
                    <div class="small mt-2 px-2 py-1 rounded-2 text-truncate" style="background: rgba(255,255,255,0.08); color: #E2E8F0; font-size: 0.78rem;">
                        <i class="fa-solid fa-building me-1 opacity-75"></i>{{ $activeCompany->name }}
                    </div>
                @endif
            </div>

            <nav class="nav flex-column mt-2 flex-grow-1">
                <div class="nav-section">Intelligence</div>
                <a class="nav-link {{ request()->routeIs('company.dashboard') ? 'active' : '' }}" href="{{ route('company.dashboard') }}"><i class="fa-solid fa-gauge-high me-2 fa-fw"></i>Dashboard</a>
                <a class="nav-link {{ request()->routeIs('company.search*') ? 'active' : '' }}" href="{{ route('company.search') }}"><i class="fa-solid fa-magnifying-glass me-2 fa-fw"></i>Search Carrier</a>
                <a class="nav-link {{ request()->routeIs('company.carriers.*') ? 'active' : '' }}" href="{{ route('company.carriers.index') }}"><i class="fa-solid fa-database me-2 fa-fw"></i>Carrier Database</a>
                <a class="nav-link {{ request()->routeIs('company.lists.*') ? 'active' : '' }}" href="{{ route('company.lists.index') }}"><i class="fa-solid fa-folder-open me-2 fa-fw"></i>Saved Lists</a>

                <div class="nav-section">Operations</div>
                <a class="nav-link {{ request()->routeIs('company.exports.*') ? 'active' : '' }}" href="{{ route('company.exports.index') }}"><i class="fa-solid fa-file-excel me-2 fa-fw"></i>Export History</a>
                <a class="nav-link {{ request()->routeIs('company.scraping-history') ? 'active' : '' }}" href="{{ route('company.scraping-history') }}"><i class="fa-solid fa-clock-rotate-left me-2 fa-fw"></i>Scraping History</a>

                @if ($activeCompany && auth()->user()->isCompanyAdmin($activeCompany))
                    <div class="nav-section">Administration</div>
                    <a class="nav-link {{ request()->routeIs('company.team.*') ? 'active' : '' }}" href="{{ route('company.team.index') }}"><i class="fa-solid fa-users me-2 fa-fw"></i>Team Management</a>
                    <a class="nav-link {{ request()->routeIs('company.subscription.*') ? 'active' : '' }}" href="{{ route('company.subscription.index') }}"><i class="fa-solid fa-credit-card me-2 fa-fw"></i>Subscription</a>
                    <a class="nav-link {{ request()->routeIs('company.settings') ? 'active' : '' }}" href="{{ route('company.settings') }}"><i class="fa-solid fa-gear me-2 fa-fw"></i>Company Settings</a>
                @endif
            </nav>

            <div class="p-3 border-top small" style="border-color: rgba(255,255,255,0.1) !important;">
                <a href="{{ route('company.profile') }}" class="text-white text-decoration-none d-flex align-items-center gap-2 mb-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white text-navy fw-bold" style="width: 28px; height: 28px; font-size: 0.72rem;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </span>
                    <span class="text-truncate">{{ auth()->user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100 opacity-75">Sign Out</button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-grow-1 d-flex flex-column min-vh-100">
            <header class="bg-white border-bottom px-3 px-lg-4 py-2 d-flex justify-content-between align-items-center" style="border-color: var(--color-border) !important;">
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" @click="mobileSidebar = !mobileSidebar">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h1 class="h6 mb-0 fw-bold text-navy">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('company.search') }}" class="btn btn-navy btn-sm px-3">
                        <i class="fa-solid fa-magnifying-glass me-1"></i>New Search
                    </a>
                </div>
            </header>

            @if ($systemNotification)
                <div class="bg-warning-subtle text-warning-emphasis px-4 py-2 border-bottom small">
                    <i class="fa-solid fa-bullhorn me-2"></i>{{ $systemNotification }}
                </div>
            @endif

            <main class="p-3 p-lg-4 flex-grow-1">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
