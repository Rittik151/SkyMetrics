<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <style>
            :root {
                --auth-bg-deep: #04152a;
                --auth-bg-mid: #0d2f53;
                --auth-accent-cyan: #22d3ee;
                --auth-accent-blue: #2563eb;
                --auth-accent-orange: #fb923c;
                --auth-text-main: #0f172a;
                --auth-text-muted: #475569;
                --auth-border: #cbd5e1;
            }

            body.auth-body {
                margin: 0;
                min-height: 100vh;
                font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                background: radial-gradient(1200px 700px at 15% 10%, rgba(56, 189, 248, 0.28), transparent 60%),
                            radial-gradient(1000px 600px at 85% 90%, rgba(249, 115, 22, 0.2), transparent 60%),
                            linear-gradient(135deg, var(--auth-bg-deep), var(--auth-bg-mid) 45%, #1f2937 100%);
                color: var(--auth-text-main);
                position: relative;
            }

            body.auth-body::after {
                content: "";
                position: fixed;
                inset: 0;
                pointer-events: none;
                background-image: radial-gradient(rgba(255, 255, 255, 0.08) 0.5px, transparent 0.5px);
                background-size: 3px 3px;
                opacity: 0.14;
            }

            .auth-shell {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                padding: 2rem 1rem;
                position: relative;
                overflow: hidden;
            }

            .auth-shell::before,
            .auth-shell::after {
                content: "";
                position: absolute;
                border-radius: 999px;
                filter: blur(22px);
                opacity: 0.7;
                z-index: 0;
                animation: authFloat 9s ease-in-out infinite;
            }

            .auth-shell::before {
                width: 240px;
                height: 240px;
                top: 10%;
                right: 12%;
                background: radial-gradient(circle at 40% 40%, rgba(34, 211, 238, 0.65), rgba(34, 211, 238, 0));
            }

            .auth-shell::after {
                width: 260px;
                height: 260px;
                bottom: 8%;
                left: 7%;
                background: radial-gradient(circle at 60% 60%, rgba(251, 146, 60, 0.55), rgba(251, 146, 60, 0));
                animation-delay: -3.5s;
            }

            @keyframes authFloat {
                0%, 100% {
                    transform: translateY(0);
                }
                50% {
                    transform: translateY(-12px);
                }
            }

            .auth-brand {
                position: relative;
                z-index: 1;
                margin-bottom: 1.25rem;
            }

            .auth-brand-link {
                display: inline-flex;
                align-items: center;
                gap: 0.7rem;
                text-decoration: none;
            }

            .auth-brand-link:hover .auth-brand-badge {
                transform: translateY(-1px);
                box-shadow: 0 14px 26px rgba(34, 211, 238, 0.34);
            }

            .auth-brand-badge {
                display: inline-flex;
                width: 48px;
                height: 48px;
                align-items: center;
                justify-content: center;
                border-radius: 14px;
                font-size: 1.45rem;
                font-weight: 700;
                color: #fff;
                background: linear-gradient(135deg, var(--auth-accent-cyan), var(--auth-accent-orange));
                box-shadow: 0 10px 22px rgba(34, 211, 238, 0.32);
            }

            .auth-brand-text {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                line-height: 1.2;
            }

            .auth-brand-title {
                color: #f8fafc;
                font-size: 1.55rem;
                font-weight: 700;
                letter-spacing: 0.01em;
                margin: 0;
                text-shadow: 0 2px 14px rgba(15, 23, 42, 0.45);
            }

            .auth-brand-subtitle {
                color: rgba(224, 242, 254, 0.9);
                font-size: 0.95rem;
                margin: 0.2rem 0 0;
                text-shadow: 0 2px 12px rgba(15, 23, 42, 0.35);
            }

            @media (max-width: 640px) {
                .auth-brand-title {
                    font-size: 1.35rem;
                }

                .auth-brand-subtitle {
                    font-size: 0.9rem;
                }
            }

            .auth-card {
                width: 100%;
                max-width: 500px;
                padding: 1.35rem;
                border-radius: 20px;
                background: linear-gradient(180deg, rgba(248, 250, 252, 0.96), rgba(241, 245, 249, 0.92));
                border: 1px solid rgba(255, 255, 255, 0.6);
                box-shadow: 0 24px 60px rgba(2, 6, 23, 0.35);
                backdrop-filter: blur(8px);
                position: relative;
                z-index: 1;
                animation: authCardIn 450ms ease;
            }

            .auth-card::before {
                content: "";
                position: absolute;
                left: 0.9rem;
                right: 0.9rem;
                top: 0.7rem;
                height: 3px;
                border-radius: 999px;
                background: linear-gradient(90deg, var(--auth-accent-cyan), var(--auth-accent-blue), var(--auth-accent-orange));
            }

            @keyframes authCardIn {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .auth-card h2 {
                margin: 0;
                font-size: 1.45rem;
                font-weight: 700;
                color: var(--auth-text-main);
            }

            .auth-card p {
                margin-top: 0.4rem;
                color: var(--auth-text-muted);
            }

            .auth-card label {
                color: #334155;
                font-weight: 600;
            }

            .auth-heading {
                margin-bottom: 1rem;
            }

            .auth-subtitle {
                font-size: 0.96rem;
            }

            .auth-form {
                display: grid;
                gap: 0.75rem;
            }

            .auth-field {
                display: grid;
                gap: 0.2rem;
            }

            .auth-actions {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 0.45rem;
                margin-top: 0.2rem;
            }

            .auth-links {
                display: grid;
                gap: 0.5rem;
                width: 100%;
                margin-top: 0;
            }

            .auth-link {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                min-height: 2.55rem;
                padding: 0.55rem 0.9rem;
                border-radius: 12px;
                color: #0f172a;
                text-decoration: none;
                font-weight: 600;
                background: rgba(255, 255, 255, 0.82);
                border: 1px solid rgba(37, 99, 235, 0.14);
                box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
                transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease, background 160ms ease, color 160ms ease;
            }

            .auth-link:hover {
                color: #082f49;
                background: rgba(255, 255, 255, 0.98);
                border-color: rgba(37, 99, 235, 0.24);
                box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1);
                transform: translateY(-1px);
            }

            .auth-remember {
                display: inline-flex;
                align-items: center;
                gap: 0.45rem;
                color: var(--auth-text-muted);
            }

            .auth-card input[type="text"],
            .auth-card input[type="email"],
            .auth-card input[type="password"],
            .auth-card select {
                border-radius: 12px;
                border: 1px solid var(--auth-border);
                background: #ffffff;
                box-shadow: none;
                transition: border-color 160ms ease, box-shadow 160ms ease;
            }

            .auth-card input:focus,
            .auth-card select:focus {
                border-color: #06b6d4;
                box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.16);
                outline: 0;
            }

            .auth-card button[type="submit"] {
                width: 100%;
                justify-content: center;
                border: 0;
                border-radius: 11px;
                padding: 0.62rem 1rem;
                background: linear-gradient(90deg, #06b6d4, #2563eb 55%, #1d4ed8);
                color: #fff;
                font-size: 0.95rem;
                font-weight: 700;
                text-transform: none;
                letter-spacing: 0.02em;
                position: relative;
                overflow: hidden;
            }

            .auth-card button[type="submit"]:hover {
                filter: brightness(1.05);
            }

            .auth-card button[type="submit"]::after {
                content: "";
                position: absolute;
                top: 0;
                bottom: 0;
                left: -140%;
                width: 52%;
                background: linear-gradient(90deg, rgba(255, 255, 255, 0), rgba(255, 255, 255, 0.35), rgba(255, 255, 255, 0));
                transition: left 320ms ease;
            }

            .auth-card button[type="submit"]:hover::after {
                left: 140%;
            }

            .auth-card a {
                color: #334155;
            }

            .auth-card a:hover {
                color: #0f172a;
            }

            @media (max-width: 640px) {
                .auth-card {
                    padding: 1.15rem;
                    border-radius: 16px;
                }

                .auth-heading {
                    margin-bottom: 0.9rem;
                }

                .auth-subtitle {
                    font-size: 0.92rem;
                }
            }
        </style>

        <!-- Styles -->
        @vite(['resources/css/app.css'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-slate-950 auth-body">
        <div class="relative min-h-screen flex flex-col justify-center items-center px-4 py-8 overflow-hidden auth-shell">
            <div class="pointer-events-none absolute -top-28 -left-24 h-80 w-80 rounded-full bg-cyan-400/25 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-28 -right-24 h-96 w-96 rounded-full bg-orange-400/20 blur-3xl"></div>

            <div class="relative z-10 text-center mb-6 auth-brand">
                <a href="/" class="auth-brand-link" aria-label="Go to homepage">
                    <span class="auth-brand-badge">SM</span>
                </a>
                <span class="auth-brand-text">
                    <span class="auth-brand-title">SkyMetrics</span>
                    <span class="auth-brand-subtitle">Live weather intelligence for farms</span>
                </span>
            </div>

            <div class="relative z-10 w-full sm:max-w-md px-7 py-7 bg-white/95 shadow-2xl shadow-slate-900/30 overflow-hidden rounded-2xl border border-white/50 backdrop-blur auth-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
