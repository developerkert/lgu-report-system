<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'LGU Report System') }}</title>

    <style>
        :root{
            --blue-900:#0b1e5b;
            --blue-800:#143b8a;
            --blue-700:#1d4ed8;
            --cyan-500:#06b6d4;
            --cyan-400:#22d3ee;
            --slate-50:#f8fafc;
            --slate-100:#f1f5f9;
            --slate-200:#e2e8f0;
            --slate-300:#cbd5e1;
            --slate-500:#64748b;
            --slate-700:#334155;
            --slate-800:#1e293b;
            --white:#ffffff;
            --shadow-sm:0 1px 2px rgba(15,23,42,.07);
            --shadow-md:0 6px 24px rgba(2,6,23,.08);
            --shadow-lg:0 18px 40px rgba(2,6,23,.15);
            --radius:14px;
            --radius-lg:22px;
            --container:1180px;
        }

        *{box-sizing:border-box}
        html,body{margin:0;padding:0}
        body{
            font-family: Inter, Segoe UI, Arial, sans-serif;
            background: var(--slate-50);
            color: var(--slate-800);
            line-height: 1.5;
        }

        .container{
            width:100%;
            max-width: var(--container);
            margin:0 auto;
            padding:0 16px;
        }

        /* Top Nav */
        .topbar{
            position: sticky;
            top:0;
            z-index:50;
            background: rgba(255,255,255,.9);
            backdrop-filter: blur(8px);
            border-bottom:1px solid var(--slate-200);
        }

        .topbar-inner{
            min-height:64px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:10px;
            text-decoration:none;
            color:var(--slate-800);
            font-weight:700;
        }

        .brand-dot{
            width:30px;height:30px;border-radius:9px;
            background: linear-gradient(135deg, var(--blue-700), var(--cyan-500));
            display:inline-block;
        }

        .nav{
            display:flex;
            gap:8px;
            flex-wrap:wrap;
        }

        .btn{
            display:inline-block;
            text-decoration:none;
            border-radius:12px;
            padding:10px 16px;
            font-size:14px;
            font-weight:600;
            border:1px solid transparent;
            transition:.2s ease;
            cursor:pointer;
        }

        .btn-outline{
            background:#fff;
            color:var(--slate-800);
            border-color:var(--slate-300);
        }

        .btn-outline:hover{background:var(--slate-100)}

        .btn-gradient{
            color:#fff;
            background: linear-gradient(90deg, var(--blue-700), var(--cyan-500));
        }

        .btn-gradient:hover{filter:brightness(.95)}

        .btn-white{
            background:#fff;
            color:var(--blue-800);
        }

        .btn-white:hover{background:#f8fbff}

        .btn-ghost{
            color:#fff;
            border-color: rgba(255,255,255,.45);
            background: transparent;
        }

        .btn-ghost:hover{background: rgba(255,255,255,.12)}

        /* Hero */
        .hero{
            position:relative;
            overflow:hidden;
            color:#fff;
            background: linear-gradient(145deg, #06123f 0%, #1d4ed8 58%, #06b6d4 100%);
        }

        .hero-blob{
            position:absolute;
            border-radius:999px;
            filter: blur(30px);
            pointer-events:none;
        }
        .blob-left{
            width:300px;height:300px;left:-80px;top:-80px;
            background: rgba(147,197,253,.25);
        }
        .blob-right{
            width:320px;height:320px;right:-90px;bottom:-90px;
            background: rgba(165,243,252,.25);
        }

        .hero-inner{
            position:relative;
            padding:72px 0 84px;
            display:grid;
            grid-template-columns: 1.2fr 1fr;
            gap:36px;
            align-items:center;
        }

        .badge{
            display:inline-block;
            font-size:12px;
            letter-spacing:.08em;
            text-transform:uppercase;
            font-weight:700;
            background: rgba(255,255,255,.18);
            border:1px solid rgba(255,255,255,.25);
            border-radius:999px;
            padding:7px 12px;
        }

        .hero h1{
            margin:14px 0 0;
            font-size:46px;
            line-height:1.15;
            font-weight:800;
        }

        .hero h1 span{color:#b8f5ff}

        .hero p{
            margin-top:16px;
            color:#dbeafe;
            max-width:720px;
        }

        .hero-actions{
            margin-top:26px;
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .card-glass{
            border:1px solid rgba(255,255,255,.25);
            background: rgba(255,255,255,.12);
            border-radius: var(--radius-lg);
            padding:20px;
            box-shadow: var(--shadow-lg);
            backdrop-filter: blur(6px);
        }

        .card-glass h3{
            margin:0;
            font-size:20px;
        }

        .card-glass small{
            color:#dbeafe;
        }

        .stats-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:12px;
            margin-top:16px;
        }

        .stat{
            background: rgba(255,255,255,.14);
            border-radius: 12px;
            padding:14px;
        }

        .stat-label{
            font-size:12px;
            color:#dbeafe;
        }

        .stat-value{
            margin-top:4px;
            font-size:26px;
            font-weight:800;
        }

        .small-note{
            margin-top:12px;
            font-size:12px;
            color:#dbeafe;
        }

        /* Sections */
        section.block{padding:56px 0}
        .section-title{font-size:32px; margin:0; font-weight:800; color:#0f172a}
        .section-sub{margin:6px 0 0; color:var(--slate-500)}

        .grid-4{
            margin-top:18px;
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:12px;
        }

        .card{
            background:#fff;
            border:1px solid var(--slate-200);
            border-radius:16px;
            padding:16px;
            box-shadow: var(--shadow-sm);
        }

        .card:hover{box-shadow: var(--shadow-md)}
        .card h4{margin:0 0 6px}
        .muted{color:var(--slate-500); font-size:13px}

        .how-card-wrap{
            margin-top:18px;
            background:#fff;
            border:1px solid var(--slate-200);
            border-radius:24px;
            padding:24px;
            box-shadow:var(--shadow-sm);
        }

        .grid-3{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:14px;
            margin-top:14px;
        }

        .step{
            background:var(--slate-50);
            border:1px solid var(--slate-200);
            border-radius:16px;
            padding:16px;
        }

        .step .step-no{
            color:var(--blue-700);
            font-weight:700;
            font-size:13px;
            margin-bottom:6px;
        }

        .step h5{
            margin:0 0 8px;
            font-size:18px;
        }

        .cta{
            background: linear-gradient(100deg, var(--blue-800), var(--cyan-500));
            color:#fff;
            border-radius:26px;
            padding:28px;
            box-shadow:var(--shadow-lg);
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:16px;
            flex-wrap:wrap;
        }

        .cta h3{margin:0;font-size:30px}
        .cta p{margin:6px 0 0;color:#dbeafe}
        .cta-actions{display:flex;gap:10px;flex-wrap:wrap}

        footer{
            border-top:1px solid var(--slate-200);
            background:#fff;
        }

        .footer-inner{
            padding:20px 0;
            display:flex;
            justify-content:space-between;
            gap:10px;
            color:var(--slate-500);
            font-size:14px;
            flex-wrap:wrap;
        }

        /* Responsive */
        @media (max-width: 1100px){
            .hero-inner{grid-template-columns:1fr}
        }

        @media (max-width: 900px){
            .grid-4{grid-template-columns:repeat(2,1fr)}
            .grid-3{grid-template-columns:1fr}
            .hero h1{font-size:38px}
            .section-title{font-size:28px}
            .cta h3{font-size:24px}
        }

        @media (max-width: 560px){
            .topbar-inner{padding:8px 0}
            .hero-inner{padding:56px 0 64px}
            .hero h1{font-size:31px}
            .grid-4{grid-template-columns:1fr}
            .stats-grid{grid-template-columns:1fr 1fr}
            .btn{width:100%; text-align:center}
            .nav .btn{width:auto}
        }
    </style>
</head>
<body>

    <!-- Top Nav -->
    <header class="topbar">
        <div class="container topbar-inner">
            <a href="{{ route('landing') }}" class="brand">
                <span class="brand-dot"></span>
                <span>LGU General Report System</span>
            </a>

            <nav class="nav">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline">Dashboard</a>

                    @if(Route::has('citizen.reports.create'))
                        <a href="{{ route('citizen.reports.create') }}" class="btn btn-gradient">Report Now</a>
                    @endif
                @else
                    @if(Route::has('login'))
                        <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                    @endif

                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-gradient">Register</a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-blob blob-left"></div>
        <div class="hero-blob blob-right"></div>

        <div class="container hero-inner">
            <div>
                <div class="badge">Web-Based • SMS Notifications • Ticket Tracking</div>

                <h1>
                    Report local incidents faster.
                    <span>Track every ticket transparently.</span>
                </h1>

                <p>
                    Citizens can report issues like non-functional streetlights, garbage disposal concerns,
                    drainage problems, and more. LGU offices can triage, assign, resolve, and notify citizens
                    via SMS and web updates.
                </p>

                <div class="hero-actions">
                    @auth
                        @if(Route::has('citizen.reports.create'))
                            <a href="{{ route('citizen.reports.create') }}" class="btn btn-white">Create Report</a>
                        @endif
                        <a href="{{ route('dashboard') }}" class="btn btn-ghost">Open Dashboard</a>
                    @else
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-white">Get Started</a>
                        @endif
                        @if(Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-ghost">I Have an Account</a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="card-glass">
                <h3>Live Service Snapshot</h3>
                <small>Current report performance overview</small>

                <div class="stats-grid">
                    <div class="stat">
                        <div class="stat-label">Total Reports</div>
                        <div class="stat-value">{{ number_format($stats['total_reports'] ?? 0) }}</div>
                    </div>
                    <div class="stat">
                        <div class="stat-label">Open Tickets</div>
                        <div class="stat-value">{{ number_format($stats['open_reports'] ?? 0) }}</div>
                    </div>
                    <div class="stat">
                        <div class="stat-label">Resolved/Closed</div>
                        <div class="stat-value">{{ number_format($stats['resolved_reports'] ?? 0) }}</div>
                    </div>
                    <div class="stat">
                        <div class="stat-label">Today</div>
                        <div class="stat-value">{{ number_format($stats['today_reports'] ?? 0) }}</div>
                    </div>
                </div>

                <div class="small-note">
                    Need emergency help? Contact your LGU hotline immediately.
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="block">
        <div class="container">
            <h2 class="section-title">Common Report Categories</h2>
            <p class="section-sub">Quick incident types available in the system</p>

            <div class="grid-4">
                @forelse(($categories ?? collect()) as $cat)
                    <div class="card">
                        <h4>{{ $cat->name }}</h4>
                        <div class="muted">Default Priority: P{{ $cat->default_priority }}</div>
                    </div>
                @empty
                    <div class="card" style="grid-column:1/-1; background:#eff6ff; border-color:#bfdbfe; color:#1e3a8a;">
                        No categories yet. Add seed data for categories
                        (e.g., Streetlights, Garbage Disposal, Drainage).
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section class="block" style="padding-top:0;">
        <div class="container">
            <div class="how-card-wrap">
                <h2 class="section-title" style="font-size:28px;">How the system works</h2>

                <div class="grid-3">
                    <div class="step">
                        <div class="step-no">Step 1</div>
                        <h5>Citizen submits report</h5>
                        <div class="muted">Include location, photos, and incident details from web portal.</div>
                    </div>

                    <div class="step">
                        <div class="step-no">Step 2</div>
                        <h5>LGU triages & assigns</h5>
                        <div class="muted">Admin routes tickets to proper office and field responders.</div>
                    </div>

                    <div class="step">
                        <div class="step-no">Step 3</div>
                        <h5>Resolve + notify</h5>
                        <div class="muted">Citizen receives SMS updates until ticket is solved and closed.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="block" style="padding-top:0;">
        <div class="container">
            <div class="cta">
                <div>
                    <h3>Help improve your community today.</h3>
                    <p>Report incidents, monitor ticket status, and contribute to faster LGU action.</p>
                </div>

                <div class="cta-actions">
                    @auth
                        @if(Route::has('citizen.reports.create'))
                            <a href="{{ route('citizen.reports.create') }}" class="btn btn-white">Submit a Report</a>
                        @endif
                    @else
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-white">Create Account</a>
                        @endif
                        @if(Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-ghost">Login</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container footer-inner">
            <p>© {{ now()->year }} LGU General Report System</p>
            <p>Built with Laravel + Plain CSS + SMS Workflow</p>
        </div>
    </footer>
</body>
</html>
