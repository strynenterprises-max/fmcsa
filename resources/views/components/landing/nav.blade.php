<header class="sticky-top bg-white border-bottom border-hairline" x-data="{ mobileOpen: false }" @keydown.escape.window="mobileOpen = false">
    <nav class="navbar navbar-expand-lg py-3" aria-label="Primary navigation">
        <div class="container">
            <a class="navbar-brand fw-bold text-ink fs-5 m-0 tracking-tight" href="{{ route('home') }}">
                SAFER<span class="text-accent">Intel</span>
            </a>

            <div class="d-none d-lg-flex align-items-center gap-4">
                <a class="text-muted-ink text-decoration-none fw-medium small" href="{{ route('home') }}#features">Features</a>
                <a class="text-muted-ink text-decoration-none fw-medium small" href="{{ route('home') }}#how-it-works">How It Works</a>
                <a class="text-muted-ink text-decoration-none fw-medium small" href="{{ route('home') }}#data-coverage">Data Coverage</a>
                <a class="text-muted-ink text-decoration-none fw-medium small" href="{{ route('home') }}#pricing">Pricing</a>
            </div>

            <div class="d-none d-lg-flex align-items-center gap-2">
                @auth
                    @if (auth()->user()->isSuperAdmin())
                        <x-landing.button href="{{ route('admin.dashboard') }}" variant="primary" size="sm">Super Admin</x-landing.button>
                    @else
                        <x-landing.button href="{{ route('company.dashboard') }}" variant="primary" size="sm">Workspace</x-landing.button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm text-muted-ink fw-medium px-3">Sign In</a>
                    <x-landing.button href="{{ route('register') }}" variant="primary" size="sm">Get Started</x-landing.button>
                @endauth
            </div>

            <button type="button"
                    class="btn btn-editorial-outline btn-sm d-lg-none px-3 py-2"
                    @click="mobileOpen = true; document.body.style.overflow = 'hidden'"
                    aria-label="Open menu">
                <i class="bi bi-list fs-5"></i>
            </button>
        </div>
    </nav>

    {{-- Full-Screen Mobile Navigation --}}
    <div x-show="mobileOpen"
         x-cloak
         class="position-fixed top-0 start-0 w-100 h-100 d-lg-none d-flex flex-column justify-content-between p-4 bg-white"
         style="z-index: 1080;">
        <div class="d-flex justify-content-between align-items-center pb-3 border-bottom border-hairline">
            <a class="fw-bold text-ink fs-5 text-decoration-none" href="{{ route('home') }}" @click="mobileOpen = false; document.body.style.overflow = ''">
                SAFER<span class="text-accent">Intel</span>
            </a>
            <button type="button"
                    class="btn btn-editorial-outline btn-sm px-2 py-1"
                    @click="mobileOpen = false; document.body.style.overflow = ''"
                    aria-label="Close menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="d-flex flex-column gap-2 my-auto py-4">
            <a href="{{ route('home') }}#features" @click="mobileOpen = false; document.body.style.overflow = ''" class="text-ink text-decoration-none fs-4 fw-semibold py-2 border-bottom border-hairline">Features</a>
            <a href="{{ route('home') }}#how-it-works" @click="mobileOpen = false; document.body.style.overflow = ''" class="text-ink text-decoration-none fs-4 fw-semibold py-2 border-bottom border-hairline">How It Works</a>
            <a href="{{ route('home') }}#data-coverage" @click="mobileOpen = false; document.body.style.overflow = ''" class="text-ink text-decoration-none fs-4 fw-semibold py-2 border-bottom border-hairline">Data Coverage</a>
            <a href="{{ route('home') }}#pricing" @click="mobileOpen = false; document.body.style.overflow = ''" class="text-ink text-decoration-none fs-4 fw-semibold py-2 border-bottom border-hairline">Pricing</a>
        </div>

        <div class="d-grid gap-2">
            @auth
                <a href="{{ auth()->user()->isSuperAdmin() ? route('admin.dashboard') : route('company.dashboard') }}" class="btn btn-editorial-primary py-2">Open Workspace</a>
            @else
                <a href="{{ route('register') }}" class="btn btn-editorial-primary py-2">Get Started</a>
                <a href="{{ route('login') }}" class="btn btn-editorial-outline py-2">Sign In</a>
            @endauth
        </div>
    </div>
</header>
