<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verify Email | CARRIERNEX</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(180deg, #FFFFFF 0%, #FFFFFF 50%, #0D1726 50%, #0D1726 100%);
            color: #172536;
            display: flex;
            flex-direction: column;
        }
        .auth-card {
            width: 100%;
            max-width: 460px;
            background: #FFFFFF;
            border-radius: 14px;
            border: 1px solid #E2E7EB;
            box-shadow: 0 24px 50px -12px rgba(13, 23, 38, 0.28);
            padding: 2.5rem;
        }
    </style>
</head>
<body>
    <header class="container py-4">
        <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none">
            <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 34px; height: 34px; background: #0D1726; color: #27815C;">
                <i class="fa-solid fa-truck-fast"></i>
            </span>
            <span class="fw-bold fs-5" style="color: #0D1726;">SAFER<span style="color: #27815C;">Intel</span></span>
        </a>
    </header>

    <main class="container flex-grow-1 d-flex align-items-center justify-content-center py-3">
        <div class="auth-card text-center">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 56px; height: 56px; background: #EAF5F0; color: #27815C;">
                <i class="fa-solid fa-envelope-open-text fs-4"></i>
            </div>
            <h1 class="h4 fw-bold mb-2" style="color: #0D1726;">Verify your email address</h1>
            <p class="small mb-4" style="color: #64748B;">
                Your account has been created. Please click the verification link we sent to <strong>{{ auth()->user()->email }}</strong> to activate your company workspace.
            </p>

            @if (session('status'))
                <div class="alert alert-success small">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}" class="mb-2">
                @csrf
                <button type="submit" class="btn w-100 text-white fw-semibold" style="height: 44px; background: #0D1726; border-radius: 8px;">
                    Resend Verification Email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link btn-sm text-decoration-none" style="color: #64748B;">Sign Out</button>
            </form>
        </div>
    </main>

    <footer class="container py-4 text-center small" style="color: #94A3B8;">
        &copy; {{ date('Y') }} CARRIERNEX by Stryn Enterprises. All Rights Reserved.
    </footer>
</body>
</html>
