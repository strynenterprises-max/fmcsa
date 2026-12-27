<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CARRIERNEX | FMCSA Carrier Intelligence Platform')</title>
    <meta name="description" content="@yield('meta_description', 'Search FMCSA carrier records, collect structured carrier information, and manage your research in one organized workspace.')">
    <meta name="author" content="Stryn Enterprises">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        :root {
            --bg-primary: #FFFFFF;
            --bg-secondary: #F3F5F6;
            --text-primary: #172536;
            --text-secondary: #526274;
            --bg-dark: #172536;
            --border-color: #E2E7EB;
            --accent-green: #27815C;
            --accent-green-hover: #1F694B;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            color: var(--text-primary);
            letter-spacing: -0.025em;
        }

        .editorial-display {
            font-size: clamp(2.25rem, 4.2vw, 3.35rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.035em;
            color: var(--text-primary);
        }

        .editorial-h2 {
            font-size: clamp(1.65rem, 2.6vw, 2.25rem);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.025em;
            color: var(--text-primary);
        }

        .section-kicker {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--accent-green);
        }

        .text-ink { color: var(--text-primary) !important; }
        .text-muted-ink { color: var(--text-secondary) !important; }
        .text-accent { color: var(--accent-green) !important; }
        .bg-light-surface { background-color: var(--bg-secondary) !important; }
        .bg-dark-editorial { background-color: var(--bg-dark) !important; }
        .border-hairline { border-color: var(--border-color) !important; }

        .btn-editorial-primary {
            background-color: var(--accent-green);
            border: 1px solid var(--accent-green);
            color: #FFFFFF;
            font-weight: 500;
            border-radius: 6px;
            transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
        }
        .btn-editorial-primary:hover {
            background-color: var(--accent-green-hover);
            border-color: var(--accent-green-hover);
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .btn-editorial-dark {
            background-color: var(--bg-dark);
            border: 1px solid var(--bg-dark);
            color: #FFFFFF;
            font-weight: 500;
            border-radius: 6px;
            transition: opacity 0.15s ease, transform 0.15s ease;
        }
        .btn-editorial-dark:hover {
            opacity: 0.92;
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .btn-editorial-outline {
            background-color: #FFFFFF;
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            font-weight: 500;
            border-radius: 6px;
            transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
        }
        .btn-editorial-outline:hover {
            background-color: var(--bg-secondary);
            border-color: #CBD5E1;
            color: var(--text-primary);
            transform: translateY(-1px);
        }

        .section-space {
            padding-top: 4.5rem;
            padding-bottom: 4.5rem;
        }

        @media (min-width: 992px) {
            .section-space {
                padding-top: 5.5rem;
                padding-bottom: 5.5rem;
            }
        }

        .pro-card {
            background-color: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        .pro-card:hover {
            border-color: #CBD5E1;
            box-shadow: 0 12px 28px -10px rgba(23, 37, 54, 0.1);
            transform: translateY(-2px);
        }

        .pro-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100" id="top">
    <x-landing.nav />

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <x-landing.footer />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
