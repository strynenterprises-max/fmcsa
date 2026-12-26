<footer class="bg-white border-top border-hairline py-5">
    <div class="container">
        <div class="row g-4 align-items-start pb-4 border-bottom border-hairline">
            <div class="col-lg-5">
                <a href="{{ route('home') }}" class="fw-bold text-ink fs-5 text-decoration-none d-inline-block mb-2">
                    SAFER<span class="text-accent">Intel</span>
                </a>
                <p class="text-muted-ink small mb-0" style="max-width: 38ch;">
                    Enterprise FMCSA SAFER carrier intelligence and data collection workspace. Designed and developed by Stryn Enterprises.
                </p>
            </div>

            <div class="col-6 col-md-3 col-lg-2 offset-lg-1">
                <div class="small fw-semibold text-ink mb-2">Product</div>
                <ul class="list-unstyled small d-grid gap-2 mb-0">
                    <li><a href="{{ route('home') }}#features" class="text-muted-ink text-decoration-none">Features</a></li>
                    <li><a href="{{ route('home') }}#data-coverage" class="text-muted-ink text-decoration-none">Data Coverage</a></li>
                    <li><a href="{{ route('home') }}#pricing" class="text-muted-ink text-decoration-none">Pricing</a></li>
                    <li><a href="{{ route('home') }}#faq" class="text-muted-ink text-decoration-none">FAQ</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <div class="small fw-semibold text-ink mb-2">Workspace</div>
                <ul class="list-unstyled small d-grid gap-2 mb-0">
                    <li><a href="{{ route('login') }}" class="text-muted-ink text-decoration-none">Sign In</a></li>
                    <li><a href="{{ route('register') }}" class="text-muted-ink text-decoration-none">Get Started</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <div class="small fw-semibold text-ink mb-2">Legal</div>
                <ul class="list-unstyled small d-grid gap-2 mb-0">
                    <li><a href="{{ route('privacy') }}" class="text-muted-ink text-decoration-none">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="text-muted-ink text-decoration-none">Terms of Service</a></li>
                </ul>
            </div>
        </div>

        <div class="pt-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-muted-ink">
            <div>&copy; {{ date('Y') }} SAFERIntel by Stryn Enterprises. All rights reserved.</div>
            <div>Public data sourced from FMCSA SAFER Company Snapshot.</div>
        </div>
    </div>
</footer>
