<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayrollPro | Modern Payroll OS</title>
    <meta name="description" content="Automate payroll, keep teams compliant, and give employees clarity with PayrollPro.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-50: #eff6ff;
            --primary-100: #dbeafe;
            --primary-200: #bfdbfe;
            --primary-500: #3b82f6;
            --primary-600: #2563eb;
            --primary-700: #1d4ed8;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-400: #94a3b8;
            --slate-600: #475569;
            --slate-700: #334155;
            --slate-800: #1e293b;
            --radius-sm: 10px;
            --radius-md: 14px;
            --radius-lg: 22px;
            --shadow-sm: 0 10px 30px rgba(15, 23, 42, 0.05);
            --shadow-md: 0 18px 45px rgba(15, 23, 42, 0.08);
            --shadow-lg: 0 30px 70px rgba(37, 99, 235, 0.18);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: radial-gradient(80% 80% at 20% 10%, rgba(59, 130, 246, 0.09), transparent),
                        radial-gradient(70% 70% at 85% 10%, rgba(37, 99, 235, 0.08), transparent),
                        linear-gradient(180deg, #f9fafb 0%, #eef2f7 100%);
            color: var(--slate-800);
            line-height: 1.6;
        }

        a { color: inherit; text-decoration: none; }

        .container {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .navbar {
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 10;
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.92);
            border-bottom: 1px solid var(--slate-100);
            transition: box-shadow 0.25s ease, border-color 0.25s ease, background 0.25s ease;
        }

        .navbar.scrolled {
            box-shadow: var(--shadow-md);
            border-color: rgba(59, 130, 246, 0.18);
            background: rgba(255, 255, 255, 0.98);
        }

        .nav-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.1rem 0;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            font-weight: 700;
            color: var(--primary-700);
            letter-spacing: -0.02em;
        }

        .brand-mark {
            width: 2.8rem;
            height: 2.8rem;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            border-radius: 14px;
            display: grid;
            place-items: center;
            color: white;
            font-weight: 700;
            box-shadow: 0 16px 30px rgba(37, 99, 235, 0.25);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.6rem;
            font-weight: 500;
            color: var(--slate-600);
        }

        .nav-link {
            position: relative;
            padding: 0.25rem 0;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -0.35rem;
            width: 0;
            height: 2px;
            background: var(--primary-500);
            transition: width 0.2s ease;
        }

        .nav-link:hover { color: var(--primary-700); }
        .nav-link:hover::after { width: 100%; }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.7rem 1.35rem;
            border-radius: var(--radius-md);
            font-weight: 600;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            color: white;
            box-shadow: var(--shadow-lg);
        }

        .btn-primary:hover { transform: translateY(-2px); }

        .btn-ghost {
            background: rgba(59, 130, 246, 0.08);
            color: var(--primary-700);
            border-color: rgba(37, 99, 235, 0.14);
        }

        .hero {
            padding: 7rem 0 5rem;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2.5rem;
            align-items: center;
        }

        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.8rem;
            border-radius: 999px;
            background: var(--primary-50);
            color: var(--primary-700);
            font-weight: 600;
            border: 1px solid var(--primary-100);
            margin-bottom: 1.6rem;
        }

        .hero-title {
            font-size: clamp(2.3rem, 3vw + 1rem, 3.8rem);
            line-height: 1.08;
            margin: 0 0 1rem;
            letter-spacing: -0.02em;
            background: linear-gradient(130deg, var(--slate-800), var(--primary-700));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            color: var(--slate-600);
            font-size: 1.08rem;
            max-width: 36rem;
            margin-bottom: 1.8rem;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .hero-pills {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .pill {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.75rem 0.9rem;
            border-radius: var(--radius-md);
            border: 1px solid var(--slate-200);
            background: white;
            box-shadow: var(--shadow-sm);
            color: var(--slate-700);
            font-weight: 600;
        }

        .pill-icon {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: rgba(59, 130, 246, 0.08);
            color: var(--primary-700);
            font-weight: 700;
        }

        .hero-card {
            position: relative;
            background: white;
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            border: 1px solid var(--slate-100);
        }

        .hero-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 10% 20%, rgba(59, 130, 246, 0.15), transparent 35%),
                        radial-gradient(circle at 90% 10%, rgba(37, 99, 235, 0.1), transparent 25%);
        }

        .card-inner {
            position: relative;
            background: linear-gradient(150deg, #0f172a, #0b1a34);
            border-radius: var(--radius-md);
            padding: 1.25rem;
            color: white;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 8px rgba(34, 197, 94, 0.15);
        }

        .metric-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1rem;
        }

        .metric {
            padding: 0.9rem 1rem;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .metric-label { color: rgba(255, 255, 255, 0.7); font-size: 0.9rem; }
        .metric-value { font-size: 1.4rem; font-weight: 700; margin-top: 0.25rem; }

        .timeline {
            margin-top: 1.25rem;
            display: grid;
            gap: 0.9rem;
        }

        .timeline-row {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 0.75rem;
            align-items: center;
        }

        .timeline-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.5);
            background: rgba(59, 130, 246, 0.8);
            box-shadow: 0 0 0 6px rgba(59, 130, 246, 0.14);
        }

        .timeline-card {
            background: white;
            border-radius: var(--radius-md);
            padding: 1rem;
            border: 1px solid var(--slate-100);
            box-shadow: var(--shadow-sm);
        }

        .stat-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-top: 2.5rem;
        }

        .stat {
            background: white;
            border-radius: var(--radius-md);
            padding: 1rem 1.2rem;
            border: 1px solid var(--slate-100);
            box-shadow: var(--shadow-sm);
        }

        .stat-label { color: var(--slate-600); font-weight: 600; font-size: 0.9rem; }
        .stat-value { font-size: 1.7rem; font-weight: 700; margin-top: 0.3rem; color: var(--primary-700); }

        .section {
            padding: 5rem 0;
        }

        .section-header {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 3rem;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 0.8rem;
            color: var(--slate-800);
            letter-spacing: -0.01em;
        }

        .section-subtitle {
            color: var(--slate-600);
            font-size: 1.05rem;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
        }

        .feature-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 1.6rem;
            border: 1px solid var(--slate-100);
            box-shadow: var(--shadow-sm);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
            border-color: rgba(37, 99, 235, 0.25);
        }

        .feature-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(59, 130, 246, 0.12);
            color: var(--primary-700);
            display: grid;
            place-items: center;
            font-weight: 700;
            margin-bottom: 0.9rem;
        }

        .feature-title { margin: 0 0 0.4rem; font-size: 1.15rem; color: var(--slate-800); }
        .feature-copy { margin: 0; color: var(--slate-600); }

        .panel {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.06), rgba(37, 99, 235, 0.04));
            border: 1px solid rgba(59, 130, 246, 0.18);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            display: grid;
            gap: 1rem;
        }

        .stepper {
            display: grid;
            gap: 1rem;
        }

        .step {
            display: grid;
            grid-template-columns: 40px 1fr;
            gap: 0.8rem;
            align-items: center;
            padding: 0.9rem;
            border-radius: var(--radius-md);
            background: white;
            border: 1px solid var(--slate-100);
            box-shadow: var(--shadow-sm);
        }

        .step-index {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-700);
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        .cta {
            margin-top: 4rem;
            background: linear-gradient(135deg, var(--primary-600), var(--primary-700));
            border-radius: 28px;
            padding: 2.8rem;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .cta::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 30% 20%, rgba(255, 255, 255, 0.12), transparent 35%),
                        radial-gradient(circle at 80% 0%, rgba(255, 255, 255, 0.14), transparent 30%);
        }

        .cta-content { position: relative; display: grid; gap: 1rem; max-width: 620px; }
        .cta-actions { display: flex; gap: 1rem; flex-wrap: wrap; }

        .footer {
            background: #0f172a;
            color: white;
            padding: 3rem 0 2rem;
            margin-top: 4rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
        }

        .footer-title { margin: 0 0 0.75rem; font-size: 1.1rem; }
        .footer-list { list-style: none; padding: 0; margin: 0; display: grid; gap: 0.5rem; }
        .footer-link { color: rgba(255, 255, 255, 0.78); }
        .footer-link:hover { color: white; }

        @media (max-width: 980px) {
            .nav-links { display: none; }
            .hero { padding-top: 6rem; }
        }

        @media (max-width: 640px) {
            .hero-actions { flex-direction: column; align-items: stretch; }
            .cta-actions { flex-direction: column; }
        }
    </style>
</head>
<body>
    <header class="navbar" id="navbar">
        <div class="container nav-content">
            <a href="/" class="brand">
                <span class="brand-mark">P</span>
                <span>PayrollPro</span>
            </a>

            <nav class="nav-links">
                <a class="nav-link" href="#features">Features</a>
                <a class="nav-link" href="#automation">Automation</a>
                <a class="nav-link" href="#insights">Insights</a>
                <a class="nav-link" href="#pricing">Pricing</a>
            </nav>

            <div class="nav-actions">
                <a class="btn btn-ghost" href="{{ route('login') }}">Sign In</a>
                <a class="btn btn-primary" href="{{ route('register') }}">Start Free</a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <div class="hero-kicker">
                        <span style="display:inline-flex;width:10px;height:10px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 8px rgba(34,197,94,0.15);"></span>
                        Live payroll health monitor
                    </div>
                    <h1 class="hero-title">A payroll OS built to keep teams compliant and confident.</h1>
                    <p class="hero-subtitle">
                        Close payroll in minutes, surface risk before it lands on your desk, and give employees a
                        transparent, self-service experience—all in one modern platform.
                    </p>

                    <div class="hero-actions">
                        <a class="btn btn-primary" href="{{ route('register') }}">Launch Payroll Workspace</a>
                        <a class="btn btn-ghost" href="#insights">View Live Insights</a>
                    </div>

                    <div class="hero-pills">
                        <div class="pill">
                            <div class="pill-icon">01</div>
                            Automated payroll runs
                        </div>
                        <div class="pill">
                            <div class="pill-icon">02</div>
                            Built-in tax and benefits
                        </div>
                        <div class="pill">
                            <div class="pill-icon">03</div>
                            Employee self-service portal
                        </div>
                    </div>
                </div>

                <div class="hero-card">
                    <div class="card-inner">
                        <div class="card-header">
                            <div style="display:flex;align-items:center;gap:0.5rem;">
                                <div class="status-dot"></div>
                                <div>
                                    <div style="font-weight:700;">Cycle: December</div>
                                    <div style="color:rgba(255,255,255,0.65);font-size:0.9rem;">Payroll automation is live</div>
                                </div>
                            </div>
                            <div style="padding:0.4rem 0.8rem;border-radius:12px;border:1px solid rgba(255,255,255,0.1);background:rgba(255,255,255,0.06);font-weight:600;font-size:0.9rem;">On track</div>
                        </div>

                        <div class="metric-grid">
                            <div class="metric">
                                <div class="metric-label">Net payroll</div>
                                <div class="metric-value">$184,240</div>
                            </div>
                            <div class="metric">
                                <div class="metric-label">Deductions accuracy</div>
                                <div class="metric-value">99.8%</div>
                            </div>
                        </div>

                        <div class="timeline">
                            <div class="timeline-row">
                                <div class="timeline-dot"></div>
                                <div class="timeline-card">
                                    <div style="display:flex;justify-content:space-between;align-items:center;">
                                        <strong>Cycle locked</strong>
                                        <span style="color:var(--slate-600);font-size:0.9rem;">Dec 12, 9:00 AM</span>
                                    </div>
                                    <p style="margin:0.3rem 0 0;color:var(--slate-600);">All time cards synced and approved.</p>
                                </div>
                            </div>
                            <div class="timeline-row">
                                <div class="timeline-dot"></div>
                                <div class="timeline-card">
                                    <div style="display:flex;justify-content:space-between;align-items:center;">
                                        <strong>Payments queued</strong>
                                        <span style="color:var(--slate-600);font-size:0.9rem;">Dec 13, 7:30 AM</span>
                                    </div>
                                    <p style="margin:0.3rem 0 0;color:var(--slate-600);">ACH files generated and sent to bank.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container stat-bar">
                <div class="stat">
                    <div class="stat-label">Implementation time</div>
                    <div class="stat-value">7 days</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Support</div>
                    <div class="stat-value">24/7</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Countries supported</div>
                    <div class="stat-value">18+</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Accuracy SLA</div>
                    <div class="stat-value">99.9%</div>
                </div>
            </div>
        </section>

        <section class="section" id="features">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Everything HR and finance need in one workspace.</h2>
                    <p class="section-subtitle">Automated runs, built-in compliance, employee self-service, and export-ready analytics.</p>
                </div>

                <div class="feature-grid">
                    <div class="feature-card">
                        <div class="feature-icon">A</div>
                        <h3 class="feature-title">Automated runs</h3>
                        <p class="feature-copy">Scheduled payroll cycles with approval flows, variance alerts, and audit-ready logs.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">C</div>
                        <h3 class="feature-title">Compliance guardrails</h3>
                        <p class="feature-copy">Up-to-date tax tables, statutory deductions, and automatic filings to keep every run compliant.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">E</div>
                        <h3 class="feature-title">Employee portal</h3>
                        <p class="feature-copy">Payslips, tax docs, and benefits in one place with single sign-on and granular role controls.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">I</div>
                        <h3 class="feature-title">Integrations</h3>
                        <p class="feature-copy">Sync time, HRIS, and accounting data via API or CSV templates built for finance teams.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">S</div>
                        <h3 class="feature-title">Security-first</h3>
                        <p class="feature-copy">Encryption in transit and at rest, audit trails, and least-privilege roles across the platform.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">R</div>
                        <h3 class="feature-title">Real-time insights</h3>
                        <p class="feature-copy">Unit economics, overtime exposure, and deduction trends ready for board decks.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="automation">
            <div class="container" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.8rem;align-items:start;">
                <div class="panel">
                    <div style="display:flex;align-items:center;gap:0.7rem;">
                        <div style="width:42px;height:42px;border-radius:12px;background:white;display:grid;place-items:center;font-weight:700;color:var(--primary-700);">Run</div>
                        <div>
                            <div style="font-weight:700;color:var(--slate-800);">Automation timeline</div>
                            <div style="color:var(--slate-600);font-size:0.95rem;">Know exactly what is shipped and when.</div>
                        </div>
                    </div>
                    <div class="stepper">
                        <div class="step">
                            <div class="step-index">01</div>
                            <div>
                                <div style="font-weight:700;">Ingest & validate time</div>
                                <div style="color:var(--slate-600);">Clock data pulled, exceptions surfaced automatically.</div>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-index">02</div>
                            <div>
                                <div style="font-weight:700;">Approval workflow</div>
                                <div style="color:var(--slate-600);">Managers sign off, finance reviews deltas before lock.</div>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-index">03</div>
                            <div>
                                <div style="font-weight:700;">Payments & filings</div>
                                <div style="color:var(--slate-600);">ACH files dispatched, taxes filed, and receipts archived.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel" id="insights" style="background: white;border-color: var(--slate-100);">
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <div style="font-weight:700;color:var(--slate-800);">Insights built for CFOs</div>
                            <div style="color:var(--slate-600);">Board-ready metrics every month.</div>
                        </div>
                        <div style="padding:0.35rem 0.75rem;border-radius:12px;background:var(--primary-50);color:var(--primary-700);font-weight:700;">Live</div>
                    </div>

                    <div style="display:grid;gap:1rem;margin-top:1.2rem;">
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:0.9rem 1rem;border-radius:var(--radius-md);border:1px solid var(--slate-100);background:var(--primary-50);color:var(--primary-700);font-weight:700;">
                            Payroll cost vs forecast
                            <span style="padding:0.25rem 0.75rem;border-radius:10px;background:white;border:1px solid var(--primary-200);">-3.2%</span>
                        </div>
                        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:0.8rem;">
                            <div class="stat">
                                <div class="stat-label">Overtime exposure</div>
                                <div class="stat-value">-14%</div>
                            </div>
                            <div class="stat">
                                <div class="stat-label">Benefits utilization</div>
                                <div class="stat-value">86%</div>
                            </div>
                            <div class="stat">
                                <div class="stat-label">Run accuracy</div>
                                <div class="stat-value">99.9%</div>
                            </div>
                        </div>
                        <div style="padding:1rem;border-radius:var(--radius-md);border:1px dashed var(--slate-200);display:flex;justify-content:space-between;align-items:center;">
                            <div>
                                <div style="font-weight:700;color:var(--slate-800);">Export-ready reports</div>
                                <div style="color:var(--slate-600);">Send to finance in CSV or Excel.</div>
                            </div>
                            <a class="btn btn-ghost" href="{{ route('login') }}">Open dashboard</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="pricing">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Choose how you roll out PayrollPro.</h2>
                    <p class="section-subtitle">Start lean with a pilot or roll out company-wide with white-glove onboarding.</p>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.4rem;">
                    <div class="feature-card">
                        <div class="feature-icon">P</div>
                        <h3 class="feature-title">Pilot</h3>
                        <p class="feature-copy">For up to 15 employees. Guided setup, sandbox runs, and dedicated launch support.</p>
                        <div style="margin-top:1rem;font-weight:700;font-size:1.2rem;color:var(--primary-700);">$0 for 30 days</div>
                    </div>
                    <div class="feature-card" style="border-width:2px;border-color:rgba(37,99,235,0.35);box-shadow:var(--shadow-md);">
                        <div class="feature-icon">G</div>
                        <h3 class="feature-title">Growth</h3>
                        <p class="feature-copy">Full automation, multi-entity support, and priority chat with our payroll specialists.</p>
                        <div style="margin-top:1rem;font-weight:700;font-size:1.2rem;color:var(--primary-700);">Custom pricing</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">E</div>
                        <h3 class="feature-title">Enterprise</h3>
                        <p class="feature-copy">Global compliance, SSO/SAML, audit exports, and an assigned success manager.</p>
                        <div style="margin-top:1rem;font-weight:700;font-size:1.2rem;color:var(--primary-700);">Let’s talk</div>
                    </div>
                </div>

                <div class="cta">
                    <div class="cta-content">
                        <div style="letter-spacing:0.08em;font-weight:700;text-transform:uppercase;font-size:0.85rem;color:rgba(255,255,255,0.75);">Ready to run payroll smarter?</div>
                        <h3 style="margin:0;font-size:2rem;letter-spacing:-0.01em;">See your first automated payroll run in under a week.</h3>
                        <p style="margin:0;color:rgba(255,255,255,0.85);max-width:520px;">We migrate your data, configure approvals, and train your team. You keep full visibility every step of the way.</p>
                        <div class="cta-actions">
                            <a class="btn btn-primary" style="background:white;color:var(--primary-700);" href="{{ route('register') }}">Start a pilot</a>
                            <a class="btn btn-ghost" style="background:rgba(255,255,255,0.12);border-color:rgba(255,255,255,0.25);color:white;" href="{{ route('login') }}">Sign in to dashboard</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container footer-grid">
            <div>
                <a class="brand" href="/" style="color:white;margin-bottom:0.6rem;display:inline-flex;">
                    <span class="brand-mark">P</span>
                    <span>PayrollPro</span>
                </a>
                <p style="color:rgba(255,255,255,0.75);max-width:260px;margin:0;">Modern payroll management with automation, compliance, and clarity built in.</p>
            </div>
            <div>
                <h4 class="footer-title">Product</h4>
                <ul class="footer-list">
                    <li><a class="footer-link" href="#features">Features</a></li>
                    <li><a class="footer-link" href="#automation">Automation</a></li>
                    <li><a class="footer-link" href="#insights">Insights</a></li>
                    <li><a class="footer-link" href="#pricing">Pricing</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Company</h4>
                <ul class="footer-list">
                    <li><span class="footer-link">About</span></li>
                    <li><span class="footer-link">Careers</span></li>
                    <li><span class="footer-link">Security</span></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Need help?</h4>
                <ul class="footer-list">
                    <li><a class="footer-link" href="{{ route('login') }}">Support</a></li>
                    <li><a class="footer-link" href="{{ route('register') }}">Talk to sales</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navbar = document.getElementById('navbar');
            const toggleNavbarState = () => {
                if (window.scrollY > 40) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            };
            toggleNavbarState();
            window.addEventListener('scroll', toggleNavbarState);

            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', event => {
                    const targetId = anchor.getAttribute('href');
                    if (!targetId || targetId === '#') return;
                    const target = document.querySelector(targetId);
                    if (target) {
                        event.preventDefault();
                        const offset = target.getBoundingClientRect().top + window.scrollY - 70;
                        window.scrollTo({ top: offset, behavior: 'smooth' });
                    }
                });
            });
        });
    </script>
</body>
</html>
