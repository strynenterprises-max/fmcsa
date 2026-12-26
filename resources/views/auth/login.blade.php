<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In | SAFERIntel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(180deg, #FFFFFF 0%, #FFFFFF 50%, #0D1726 50%, #0D1726 100%);
            color: #172536;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        .auth-brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background-color: #0D1726;
            color: #27815C;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: #FFFFFF;
            border-radius: 14px;
            border: 1px solid #E2E7EB;
            box-shadow: 0 24px 50px -12px rgba(13, 23, 38, 0.28);
            padding: 2.5rem;
        }

        .auth-label {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #172536;
            margin-bottom: 0.45rem;
        }

        .auth-input {
            height: 44px;
            border-radius: 8px;
            border: 1px solid #DCE3EA;
            font-size: 0.9rem;
            padding: 0.55rem 0.9rem;
            color: #172536;
        }

        .auth-input:focus {
            border-color: #172536;
            box-shadow: 0 0 0 3px rgba(23, 37, 54, 0.08);
        }

        .btn-signin {
            height: 46px;
            background-color: #0D1726;
            border: none;
            border-radius: 8px;
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.92rem;
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        .btn-signin:hover {
            background-color: #172536;
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #8A96A3;
            cursor: pointer;
            padding: 0.25rem;
        }

        .password-toggle:hover {
            color: #172536;
        }

        .auth-footer {
            color: #94A3B8;
            font-size: 0.78rem;
        }

        .auth-footer a {
            color: #CBD5E1;
            text-decoration: none;
        }

        .auth-footer a:hover {
            color: #FFFFFF;
        }
    </style>
</head>
<body>
    {{-- Top Brand Header --}}
    <header class="container py-4">
        <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none">
            <span class="auth-brand-icon">
                <i class="fa-solid fa-truck-fast"></i>
            </span>
            <span class="fw-bold fs-5" style="color: #0D1726; letter-spacing: -0.02em;">SAFER<span style="color: #27815C;">Intel</span></span>
        </a>
    </header>

    {{-- Centered Sign In Card --}}
    <main class="container flex-grow-1 d-flex align-items-center justify-content-center py-3">
        <div class="auth-card" x-data="{ showPassword: false }">
            <h1 class="h3 fw-bold mb-1" style="color: #0D1726;">Sign In</h1>
            <p class="small mb-4" style="color: #64748B;">Enter your email and password to sign in!</p>

            @include('partials.alerts')

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label auth-label">EMAIL*</label>
                    <input type="email" id="email" name="email" class="form-control auth-input" value="{{ old('email') }}" placeholder="name@company.com" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label auth-label">PASSWORD*</label>
                    <div class="position-relative">
                        <input :type="showPassword ? 'text' : 'password'" id="password" name="password" class="form-control auth-input pe-5" placeholder="Min. 8 characters" required>
                        <button type="button" class="password-toggle" @click="showPassword = !showPassword" aria-label="Toggle password visibility">
                            <i class="fa-regular" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4 small">
                    <div class="form-check mb-0">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember" style="color: #334155;">Keep me logged in</label>
                    </div>
                    <a href="{{ route('contact') }}" class="fw-semibold text-decoration-none" style="color: #0D1726;">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-signin w-100 mb-3">Sign In</button>
            </form>

            <div class="text-center small" style="color: #64748B;">
                Not registered yet? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: #0D1726;">Create an Account</a>
            </div>
        </div>
    </main>

    {{-- Bottom Dark Footer --}}
    <footer class="container py-4 auth-footer">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div>&copy; {{ date('Y') }} SAFERIntel by Stryn Enterprises. All Rights Reserved.</div>
            <div class="d-flex flex-wrap justify-content-center gap-4">
                <a href="{{ route('privacy') }}">Privacy Policy</a>
                <a href="{{ route('terms') }}">Terms of Service</a>
                <a href="{{ route('features') }}">Features</a>
                <a href="{{ route('pricing') }}">Pricing</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
