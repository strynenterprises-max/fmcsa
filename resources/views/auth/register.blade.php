<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account | SAFERIntel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,600;6..72,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            min-height: 100vh;
            background-color: #FFFFFF;
            color: #172536;
            -webkit-font-smoothing: antialiased;
        }

        .split-left {
            background-color: #0D1726;
            color: #FFFFFF;
            min-height: 100vh;
        }

        @media (max-width: 991.98px) {
            .split-left {
                min-height: auto;
            }
        }

        .editorial-serif {
            font-family: 'Newsreader', Georgia, serif;
            font-size: clamp(2.1rem, 3.2vw, 2.75rem);
            line-height: 1.12;
            letter-spacing: -0.02em;
            font-weight: 600;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background-color: #FFFFFF;
            color: #0D1726;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
        }

        .auth-label {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #172536;
            margin-bottom: 0.35rem;
        }

        .auth-input, .auth-select {
            height: 42px;
            border-radius: 8px;
            border: 1px solid #DCE3EA;
            font-size: 0.88rem;
            color: #172536;
        }

        .auth-input:focus, .auth-select:focus {
            border-color: #172536;
            box-shadow: 0 0 0 3px rgba(23, 37, 54, 0.08);
        }

        .btn-create-account {
            height: 46px;
            background-color: #0D1726;
            border: none;
            border-radius: 8px;
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.92rem;
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        .btn-create-account:hover {
            background-color: #172536;
            color: #FFFFFF;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100">
            {{-- Left Dark Navy Panel --}}
            <div class="col-lg-5 split-left p-4 p-md-5 d-flex flex-column justify-content-between">
                <div>
                    <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                        <span class="brand-icon"><i class="fa-solid fa-truck-fast" style="color: #27815C;"></i></span>
                        <span class="fw-bold fs-5 text-white">SAFER<span style="color: #6EE7B7;">Intel</span></span>
                    </a>
                </div>

                <div class="my-5 py-lg-4" style="max-width: 420px;">
                    <h1 class="editorial-serif text-white mb-3">
                        Carrier checks without the manual guesswork.
                    </h1>
                    <p class="mb-4" style="color: #94A3B8; font-size: 0.95rem;">
                        Verify USDOT and MC numbers in seconds, save carrier records, and keep your dispatch desk moving.
                    </p>

                    <div class="pt-4 border-top d-grid gap-3 small" style="border-color: rgba(255,255,255,0.12) !important; color: #E2E8F0;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-check" style="color: #27815C;"></i>
                            <span>Fast USDOT and MC/MX snapshot lookups</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-check" style="color: #27815C;"></i>
                            <span>Organized carrier lists and inspection history</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-check" style="color: #27815C;"></i>
                            <span>Clean Excel and CSV exports for your team</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-top" style="border-color: rgba(255,255,255,0.12) !important;">
                    <div class="small fw-semibold text-uppercase" style="letter-spacing: 0.08em; color: #CBD5E1; font-size: 0.72rem;">
                        SAFERIntel by Stryn Enterprises
                    </div>
                </div>
            </div>

            {{-- Right White Registration Form --}}
            <div class="col-lg-7 bg-white p-4 p-md-5 d-flex align-items-center justify-content-center">
                <div class="w-100" style="max-width: 520px;">
                    <h2 class="h3 fw-bold mb-1" style="color: #0D1726;">Create your account</h2>
                    <p class="small mb-4" style="color: #64748B;">Please provide your company and account details to get started. You will verify your email next.</p>

                    @if ($registrationMode === 'invite_only')
                        <div class="alert alert-warning small">Registration is currently invite only. Please contact an administrator.</div>
                    @else
                        @if ($registrationMode === 'approval_required')
                            <div class="alert alert-info small">New registrations require administrator approval after email verification.</div>
                        @endif

                        @include('partials.alerts')

                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label auth-label">FULL NAME*</label>
                                    <input type="text" id="name" name="name" class="form-control auth-input" value="{{ old('name') }}" placeholder="Marcus Vance" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="company_name" class="form-label auth-label">COMPANY NAME*</label>
                                    <input type="text" id="company_name" name="company_name" class="form-control auth-input" value="{{ old('company_name') }}" placeholder="Vance Transport LLC" required>
                                </div>

                                <div class="col-12">
                                    <label for="email" class="form-label auth-label">BUSINESS EMAIL*</label>
                                    <input type="email" id="email" name="email" class="form-control auth-input" value="{{ old('email') }}" placeholder="marcus@vancetransport.com" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label auth-label">PHONE NUMBER*</label>
                                    <input type="text" id="phone" name="phone" class="form-control auth-input" value="{{ old('phone') }}" placeholder="+1 (555) 014-8820" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="country" class="form-label auth-label">COUNTRY*</label>
                                    <input type="text" id="country" name="country" class="form-control auth-input" value="{{ old('country', 'United States') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="company_size" class="form-label auth-label">COMPANY SIZE</label>
                                    <select id="company_size" name="company_size" class="form-select auth-select">
                                        <option value="">Select size (optional)</option>
                                        <option value="1-10" @selected(old('company_size') === '1-10')>1 to 10 employees</option>
                                        <option value="11-50" @selected(old('company_size') === '11-50')>11 to 50 employees</option>
                                        <option value="51-200" @selected(old('company_size') === '51-200')>51 to 200 employees</option>
                                        <option value="200+" @selected(old('company_size') === '200+')>200+ employees</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="plan_slug" class="form-label auth-label">STARTING PLAN</label>
                                    <select id="plan_slug" name="plan_slug" class="form-select auth-select">
                                        @foreach ($plans as $plan)
                                            <option value="{{ $plan->slug }}" @selected(old('plan_slug', $selectedPlan) === $plan->slug)>
                                                {{ $plan->name }} (${{ number_format($plan->monthly_price, 0) }}/mo)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="password" class="form-label auth-label">PASSWORD*</label>
                                    <input type="password" id="password" name="password" class="form-control auth-input" placeholder="Min. 8 characters" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label auth-label">CONFIRM PASSWORD*</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control auth-input" placeholder="Repeat password" required>
                                </div>

                                <div class="col-12 mt-3">
                                    <div class="small mb-2" style="color: #64748B;">
                                        To learn more about how we handle your information, review our
                                        <a href="{{ route('terms') }}" target="_blank" class="fw-medium text-decoration-none" style="color: #27815C;">Terms of Service</a> and
                                        <a href="{{ route('privacy') }}" target="_blank" class="fw-medium text-decoration-none" style="color: #27815C;">Privacy Policy</a>.
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" name="terms" value="1" class="form-check-input" id="terms" required>
                                        <label class="form-check-label small" for="terms" style="color: #334155;">
                                            I have read and agree to the Terms of Service and Privacy Policy*
                                        </label>
                                    </div>
                                </div>

                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-create-account w-100">
                                        Create Account <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif

                    <div class="text-center mt-4 small" style="color: #64748B;">
                        <div class="mb-1">Already have an account? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: #0D1726;">Sign In</a></div>
                        <div class="mb-2">Need help? <a href="{{ route('contact') }}" class="fw-semibold text-decoration-none" style="color: #0D1726;">Contact support</a></div>
                        <div style="font-size: 0.75rem; color: #94A3B8;">&copy; {{ date('Y') }} SAFERIntel by Stryn Enterprises. All rights reserved.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
