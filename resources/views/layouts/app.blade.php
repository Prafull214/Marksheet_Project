<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Class 10 Marksheet Portal')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/class10-logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-navy: #0f172a;
            --brand-indigo: #1e3a8a;
            --brand-royal: #1d4ed8;
            --brand-teal: #0f766e;
            --brand-gold: #d97706;
        }

        body {
            position: relative;
            overflow-x: hidden;
            background-color: #eef2f9;
            background-image:
                radial-gradient(at 12% 18%, rgba(30, 58, 138, 0.16) 0px, transparent 52%),
                radial-gradient(at 88% 12%, rgba(15, 118, 110, 0.12) 0px, transparent 48%),
                radial-gradient(at 78% 85%, rgba(217, 119, 6, 0.10) 0px, transparent 50%),
                radial-gradient(at 18% 82%, rgba(59, 130, 246, 0.12) 0px, transparent 50%),
                linear-gradient(180deg, #f8fafc 0%, #e8eef8 100%);
            background-attachment: fixed;
            color: #0f172a;
        }

        /* Subtle academic grid overlay */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background-image:
                linear-gradient(to right, rgba(30, 58, 138, 0.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(30, 58, 138, 0.035) 1px, transparent 1px);
            background-size: 44px 44px;
        }

        /* Continuous GIF-like falling math & academic symbols */
        .math-rain {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .math-symbol {
            position: absolute;
            top: -12vh;
            font-weight: 700;
            font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
            user-select: none;
            will-change: transform, opacity;
            animation-name: mathFall;
            animation-timing-function: linear;
            animation-iteration-count: infinite;
            text-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
        }

        @keyframes mathFall {
            0% {
                transform: translate3d(0, -12vh, 0) rotate(0deg) scale(0.95);
                opacity: 0;
            }
            10% {
                opacity: var(--sym-opacity, 0.22);
            }
            50% {
                transform: translate3d(var(--sym-sway, 18px), 52vh, 0) rotate(180deg) scale(1.05);
            }
            90% {
                opacity: var(--sym-opacity, 0.22);
            }
            100% {
                transform: translate3d(calc(var(--sym-sway, 18px) * -0.5), 115vh, 0) rotate(360deg) scale(0.95);
                opacity: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .math-symbol {
                animation: none;
                display: none;
            }
        }

        .portal-navbar {
            position: relative;
            z-index: 10;
            background: linear-gradient(90deg, #0f172a 0%, #1e293b 48%, #1e3a8a 100%) !important;
            border-bottom: 2px solid rgba(245, 158, 11, 0.65);
        }

        main, footer {
            position: relative;
            z-index: 2;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.93);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .marksheet-card {
            border: 2px solid #1e3a5f;
            background: #ffffff;
        }

        .marksheet-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 58%, #0f766e 100%);
            color: #ffffff;
        }

        .portal-footer {
            background-color: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        @media print {
            body {
                background: #ffffff !important;
            }
            body::before,
            .math-rain,
            .no-print {
                display: none !important;
            }
            .card {
                background-color: #ffffff !important;
                backdrop-filter: none !important;
            }
            .marksheet-card {
                box-shadow: none !important;
                border: 2px solid #000 !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    @php
        $fallingSymbols = [
            ['char' => '+',  'left' => '4%',  'size' => '2.0rem', 'dur' => '13s', 'delay' => '-2s',  'sway' => '18px',  'opacity' => '0.24', 'color' => '#1e3a8a'],
            ['char' => '−',  'left' => '9%',  'size' => '2.1rem', 'dur' => '16s', 'delay' => '-9s',  'sway' => '-16px', 'opacity' => '0.20', 'color' => '#0f766e'],
            ['char' => '×',  'left' => '14%', 'size' => '1.8rem', 'dur' => '12s', 'delay' => '-5s',  'sway' => '22px',  'opacity' => '0.24', 'color' => '#d97706'],
            ['char' => '÷',  'left' => '19%', 'size' => '2.2rem', 'dur' => '17s', 'delay' => '-12s', 'sway' => '-20px', 'opacity' => '0.22', 'color' => '#1d4ed8'],
            ['char' => '%',  'left' => '25%', 'size' => '1.9rem', 'dur' => '14s', 'delay' => '-3s',  'sway' => '15px',  'opacity' => '0.25', 'color' => '#0f766e'],
            ['char' => '=',  'left' => '31%', 'size' => '1.7rem', 'dur' => '15s', 'delay' => '-10s', 'sway' => '-14px', 'opacity' => '0.18', 'color' => '#334155'],
            ['char' => 'π',  'left' => '36%', 'size' => '2.0rem', 'dur' => '18s', 'delay' => '-6s',  'sway' => '20px',  'opacity' => '0.20', 'color' => '#4338ca'],
            ['char' => '+',  'left' => '42%', 'size' => '1.6rem', 'dur' => '11s', 'delay' => '-8s',  'sway' => '-18px', 'opacity' => '0.22', 'color' => '#d97706'],
            ['char' => '√',  'left' => '48%', 'size' => '2.0rem', 'dur' => '16s', 'delay' => '-1s',  'sway' => '16px',  'opacity' => '0.19', 'color' => '#1e3a8a'],
            ['char' => '÷',  'left' => '54%', 'size' => '1.9rem', 'dur' => '13s', 'delay' => '-7s',  'sway' => '-22px', 'opacity' => '0.23', 'color' => '#0f766e'],
            ['char' => '∑',  'left' => '60%', 'size' => '2.1rem', 'dur' => '19s', 'delay' => '-14s', 'sway' => '18px',  'opacity' => '0.18', 'color' => '#1d4ed8'],
            ['char' => '×',  'left' => '66%', 'size' => '2.0rem', 'dur' => '14s', 'delay' => '-4s',  'sway' => '-16px', 'opacity' => '0.24', 'color' => '#4338ca'],
            ['char' => '%',  'left' => '72%', 'size' => '2.1rem', 'dur' => '15s', 'delay' => '-11s', 'sway' => '24px',  'opacity' => '0.22', 'color' => '#d97706'],
            ['char' => '−',  'left' => '78%', 'size' => '1.8rem', 'dur' => '12s', 'delay' => '-2s',  'sway' => '-15px', 'opacity' => '0.21', 'color' => '#334155'],
            ['char' => '±',  'left' => '83%', 'size' => '1.9rem', 'dur' => '17s', 'delay' => '-9s',  'sway' => '14px',  'opacity' => '0.20', 'color' => '#0f766e'],
            ['char' => 'A+', 'left' => '88%', 'size' => '1.4rem', 'dur' => '15s', 'delay' => '-6s',  'sway' => '-18px', 'opacity' => '0.23', 'color' => '#b45309'],
            ['char' => '∞',  'left' => '93%', 'size' => '2.0rem', 'dur' => '16s', 'delay' => '-13s', 'sway' => '12px',  'opacity' => '0.19', 'color' => '#1e3a8a'],
            ['char' => '+',  'left' => '22%', 'size' => '1.5rem', 'dur' => '20s', 'delay' => '-15s', 'sway' => '20px',  'opacity' => '0.17', 'color' => '#1d4ed8'],
            ['char' => '×',  'left' => '50%', 'size' => '1.6rem', 'dur' => '18s', 'delay' => '-10s', 'sway' => '-14px', 'opacity' => '0.18', 'color' => '#0f766e'],
            ['char' => '%',  'left' => '96%', 'size' => '1.7rem', 'dur' => '14s', 'delay' => '-5s',  'sway' => '-20px', 'opacity' => '0.22', 'color' => '#4338ca'],
        ];
    @endphp

    <div class="math-rain no-print" aria-hidden="true">
        @foreach($fallingSymbols as $sym)
            <span class="math-symbol"
                  style="left: {{ $sym['left'] }}; font-size: {{ $sym['size'] }}; color: {{ $sym['color'] }}; animation-duration: {{ $sym['dur'] }}; animation-delay: {{ $sym['delay'] }}; --sym-sway: {{ $sym['sway'] }}; --sym-opacity: {{ $sym['opacity'] }};">
                {{ $sym['char'] }}
            </span>
        @endforeach
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark portal-navbar shadow-sm no-print">
        <div class="container">
            <a class="navbar-brand py-1" href="{{ route('home') }}">
                <span class="d-inline-flex align-items-center bg-white rounded-3 px-2 py-1 shadow-sm">
                    <img src="{{ asset('images/class10-logo.png') }}" alt="Class 10 Result Portal" height="36" class="d-block">
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="bi bi-search me-1"></i>Find Marksheet
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('results.index') ? 'active' : '' }}" href="{{ route('results.index') }}">
                            <i class="bi bi-trophy me-1"></i>All Class 10 Results
                        </a>
                    </li>
                </ul>
                <div class="d-flex gap-2">
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-sm fw-semibold">
                                <i class="bi bi-speedometer2 me-1"></i>Admin Panel
                            </a>
                        @endif
                    @else
                        <a href="{{ route('admin.login') }}" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-shield-lock me-1"></i>Admin Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 py-4">
        <div class="container">
            @include('partials.alerts')
            @yield('content')
        </div>
    </main>

    <footer class="portal-footer border-top py-3 text-center text-muted small no-print">
        <div class="container fw-medium">
            JKS FIRST AI INTEGRATED PROJECT @ 2026
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
