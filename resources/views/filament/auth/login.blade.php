@php
    $brandName = filament()->getBrandName() ?: 'BPMS';
    $brandLogo = filament()->getBrandLogo();
    $isMultiFactor = filled($this->userUndertakingMultiFactorAuthentication);
@endphp

<x-filament-panels::page.simple>
    <style>
        /* Neutralize Filament simple-page wrapper so this view owns the viewport */
        .fi-simple-layout { align-items: stretch !important; justify-content: stretch !important; padding: 0 !important; }
        .fi-simple-main-ctn { align-items: stretch !important; justify-content: stretch !important; padding: 0 !important; }
        .fi-simple-main,
        .fi-simple-page { width: 100% !important; max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
        .fi-simple-main { min-height: 100dvh; }
        .fi-simple-page section { gap: 0 !important; }
        .fi-simple-header { display: none !important; }
        .fi-simple-page-content { gap: 0 !important; }

        .bpms-login {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr);
            min-height: 100dvh;
            width: 100%;
            background: #07111f;
            overflow-x: hidden;
        }

        /* Left hero */
        .bpms-hero {
            position: relative;
            overflow: hidden;
            padding: 56px 56px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 32px;
            color: #e5eefb;
            min-width: 0;
            background:
                radial-gradient(1100px 520px at 8% 8%, rgba(59,130,246,.42), transparent 58%),
                radial-gradient(800px 420px at 88% 18%, rgba(34,211,238,.18), transparent 58%),
                radial-gradient(600px 300px at 50% 100%, rgba(99,102,241,.18), transparent 65%),
                linear-gradient(155deg, #08162b 0%, #0f2a4f 42%, #091a33 100%);
        }
        .bpms-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px);
            background-size: 38px 38px;
            mask-image: radial-gradient(ellipse at center, black 30%, transparent 100%);
            pointer-events: none;
        }
        .bpms-hero::after {
            content: '';
            position: absolute;
            width: 520px;
            height: 520px;
            right: -120px;
            bottom: -120px;
            border-radius: 50%;
            border: 1px solid rgba(147,197,253,.18);
            box-shadow: 0 0 0 40px rgba(147,197,253,.03), 0 0 0 90px rgba(147,197,253,.02);
            pointer-events: none;
        }
        .bpms-glow { position: absolute; border-radius: 999px; filter: blur(18px); pointer-events: none; }
        .bpms-glow-a { width: 260px; height: 260px; right: 10%; top: 10%; background: rgba(96,165,250,.20); }
        .bpms-glow-b { width: 180px; height: 180px; left: 10%; bottom: 18%; background: rgba(56,189,248,.14); }

        .bpms-brand { position: relative; z-index: 2; display: flex; align-items: center; gap: 16px; min-width: 0; }
        .bpms-brand-mark { flex: 0 0 auto; }
        .bpms-brand img {
            height: 72px; width: auto; display: block;
            border-radius: 16px; background: rgba(255,255,255,.10); padding: 8px;
            box-shadow: 0 12px 30px rgba(0,0,0,.22); border: 1px solid rgba(255,255,255,.10);
        }
        .bpms-brand-name { font-size: 1rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: #dbeafe; }
        .bpms-brand-sub { font-size: .9rem; color: #cbd5e1; margin-top: 4px; line-height: 1.4; }

        .bpms-hero-main { position: relative; z-index: 2; max-width: 720px; }
        .bpms-kicker {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 16px; border-radius: 999px;
            background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14);
            color: #dbeafe; font-size: .78rem; font-weight: 700; letter-spacing: .05em;
            backdrop-filter: blur(8px);
        }
        .bpms-title {
            margin: 24px 0 0;
            font-size: clamp(1.75rem, 3.2vw, 2.85rem);
            line-height: 1.12;
            font-weight: 800;
            letter-spacing: -0.035em;
            color: #f8fafc;
            max-width: 720px;
        }
        .bpms-title span { background: linear-gradient(90deg,#7dd3fc,#93c5fd); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .bpms-desc { margin: 20px 0 0; max-width: 620px; font-size: 1rem; line-height: 1.8; color: #cbd5e1; }

        .bpms-features { margin-top: 32px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; max-width: 700px; }
        .bpms-feature {
            padding: 18px 20px; border-radius: 18px;
            background: linear-gradient(180deg, rgba(255,255,255,.09), rgba(255,255,255,.04));
            border: 1px solid rgba(255,255,255,.12);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 24px rgba(0,0,0,.10);
        }
        .bpms-feature strong { display: block; color: #f8fafc; font-size: .95rem; margin-bottom: 5px; line-height: 1.4; }
        .bpms-feature span { color: #cbd5e1; font-size: .82rem; line-height: 1.65; }

        .bpms-hero-foot { position: relative; z-index: 2; display: flex; gap: 10px 24px; flex-wrap: wrap; color: #bfdbfe; font-size: .82rem; }
        .bpms-hero-foot span { display: inline-flex; align-items: center; gap: 8px; }

        /* Right panel */
        .bpms-panel {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 88px 28px 40px;
            min-width: 0;
            overflow-x: hidden;
            background:
                radial-gradient(800px 400px at 50% 0%, rgba(59,130,246,.10), transparent 65%),
                linear-gradient(180deg,#f8fbff 0%,#edf3fa 100%);
        }
        .bpms-mode-switch {
            position: absolute;
            top: 24px;
            right: 24px;
            z-index: 20;
            display: inline-flex;
            align-items: center;
            gap: 2px;
            background: rgba(255,255,255,.94);
            border: 1px solid #dbe5f1;
            border-radius: 12px;
            padding: 4px;
            box-shadow: 0 8px 24px rgba(15,23,42,.08);
            backdrop-filter: blur(8px);
        }
        .bpms-mode-btn {
            border: 0;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all .18s ease;
            line-height: 1.2;
            background: transparent;
            color: #475569;
        }
        .bpms-mode-btn.is-active {
            background: #0f172a;
            color: #fff;
            box-shadow: 0 2px 8px rgba(15,23,42,.18);
        }

        .bpms-card {
            width: 100%;
            max-width: 480px;
            background: rgba(255,255,255,.98);
            border: 1px solid #dbe7f5;
            border-radius: 28px;
            box-shadow: 0 24px 70px rgba(37,99,235,.16), 0 10px 28px rgba(37,99,235,.10), 0 2px 8px rgba(15,23,42,.04);
            padding: 36px 32px;
            position: relative;
            overflow: hidden;
        }
        .bpms-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg,#2563eb,#38bdf8,#60a5fa);
        }
        .bpms-card-badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 8px 14px; border-radius: 999px;
            background: #eff6ff; color: #1d4ed8;
            font-size: .75rem; font-weight: 800; letter-spacing: .04em;
            margin-bottom: 20px; border: 1px solid #dbeafe;
        }
        .bpms-card h2 {
            font-size: 1.9rem;
            line-height: 1.2;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.03em;
            margin: 0;
        }
        .bpms-card p { margin: 12px 0 0; color: #64748b; font-size: .94rem; line-height: 1.75; }
        .bpms-form { margin-top: 28px; }
        .bpms-card .fi-sc { gap: 1.1rem; }
        .bpms-card .fi-fo-field-wrp-label span { font-weight: 600; }
        .bpms-card .fi-input-wrp { border-radius: 14px; background: #fbfdff; }
        .bpms-card .fi-fo-field-wrp-error-message,
        .bpms-card .fi-fo-field-wrp-error-message * { color: #dc2626 !important; }
        .bpms-card .fi-input-wrp.fi-invalid { border-color: #ef4444 !important; }

        .bpms-submit {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 0;
            border-radius: 14px;
            background: #2563eb;
            padding: 12px 16px;
            min-height: 48px;
            font-size: .95rem;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(37,99,235,.20);
            transition: background-color .18s ease, box-shadow .18s ease;
        }
        .bpms-submit:hover { background: #1d4ed8; }
        .bpms-submit:disabled { opacity: .75; cursor: not-allowed; }

        .bpms-note {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #e5edf7;
            color: #64748b;
            font-size: .8rem;
            line-height: 1.75;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }
        .bpms-note strong { color: #334155; }
        .bpms-footer { margin-top: 18px; text-align: center; color: #94a3b8; font-size: .75rem; }
        .bpms-footer-bottom { position: absolute; left: 16px; right: 16px; bottom: 14px; margin-top: 0; z-index: 6; }
        .bpms-panel { padding-bottom: 72px; }

        /* Dark */
        .dark .bpms-panel {
            background: radial-gradient(800px 400px at 50% 0%, rgba(59,130,246,.12), transparent 65%), linear-gradient(180deg,#0f172a 0%, #111827 100%);
        }
        .dark .bpms-card { background: rgba(17,24,39,.96); border-color: rgba(71,85,105,.6); box-shadow: 0 24px 70px rgba(0,0,0,.35); }
        .dark .bpms-card h2 { color: #f8fafc; }
        .dark .bpms-card p, .dark .bpms-note { color: #94a3b8; }
        .dark .bpms-note { border-top-color: rgba(71,85,105,.6); }
        .dark .bpms-card-badge { background: rgba(59,130,246,.14); color: #93c5fd; border-color: rgba(59,130,246,.25); }
        .dark .bpms-mode-switch { background: rgba(30,41,59,.92); border-color: rgba(71,85,105,.8); }
        .dark .bpms-mode-btn { color: #cbd5e1; }
        .dark .bpms-mode-btn.is-active { background: #2563eb; color: #fff; }

        /* Classic mode */
        .bpms-login.mode-classic { grid-template-columns: 1fr; }
        .bpms-login.mode-classic .bpms-hero { display: none; }
        .bpms-login.mode-classic .bpms-panel {
            min-height: 100dvh;
            padding: 88px 20px 40px;
            background:
                radial-gradient(900px 420px at 15% 10%, rgba(37,99,235,.14), transparent 60%),
                radial-gradient(700px 360px at 85% 20%, rgba(96,165,250,.16), transparent 60%),
                radial-gradient(500px 260px at 50% 100%, rgba(2,62,138,.06), transparent 65%),
                linear-gradient(180deg,#EFF6FF 0%, #eaf2ff 45%, #f7faff 100%);
            overflow: hidden;
        }
        .bpms-login.mode-classic .bpms-panel::before,
        .bpms-login.mode-classic .bpms-panel::after {
            content: '';
            position: absolute;
            border-radius: 999px;
            pointer-events: none;
        }
        .bpms-login.mode-classic .bpms-panel::before {
            width: 420px; height: 420px; top: -120px; left: -100px;
            border: 1px solid rgba(37,99,235,.10);
            box-shadow: 0 0 0 40px rgba(37,99,235,.03), 0 0 0 90px rgba(37,99,235,.02);
        }
        .bpms-login.mode-classic .bpms-panel::after {
            width: 320px; height: 320px; right: -80px; bottom: 40px;
            background: radial-gradient(circle at 30% 30%, rgba(37,99,235,.10), rgba(37,99,235,.02));
            border: 1px solid rgba(37,99,235,.08);
        }
        .bpms-classic-decor { display: none; }
        .bpms-login.mode-classic .bpms-classic-decor {
            display: block;
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(37,99,235,.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(37,99,235,.035) 1px, transparent 1px);
            background-size: 34px 34px;
            mask-image: radial-gradient(ellipse at center, black 35%, transparent 100%);
        }
        .bpms-login.mode-classic .bpms-card {
            width: min(100%, 540px);
            max-width: 540px;
            border-radius: 20px;
            border: 1px solid #bfdbfe;
            box-shadow: 0 24px 60px rgba(37,99,235,.28), 0 10px 28px rgba(2,62,138,.18), 0 4px 12px rgba(37,99,235,.14);
            padding: 36px 34px 28px;
            background: #FFFFFF;
            position: relative;
            z-index: 5;
        }
        .bpms-login.mode-classic .bpms-card::before { display: none; }
        .bpms-classic-brand { display: none; }
        .bpms-login.mode-classic .bpms-classic-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 22px;
        }
        .bpms-classic-brand img {
            height: 96px; width: auto; max-width: 100%; display: block;
            border-radius: 16px; background: #fff; padding: 8px 12px;
            border: 1px solid #e6eef8;
            box-shadow: 0 8px 20px rgba(2,62,138,.08);
        }
        .bpms-app-id { margin-top: 14px; display: inline-flex; align-items: center; gap: 10px; }
        .bpms-app-icon {
            display: inline-flex; align-items: center; justify-content: center;
            width: 38px; height: 38px; border-radius: 12px;
            background: linear-gradient(180deg,#eff6ff,#dbeafe);
            border: 1px solid #bfdbfe;
            box-shadow: 0 4px 10px rgba(37,99,235,.10);
        }
        .bpms-classic-brand .app-name {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: .16em;
            color: #023E8A;
            text-transform: uppercase;
            line-height: 1;
        }
        .bpms-classic-brand .app-sub {
            margin-top: 8px;
            font-size: .92rem;
            color: #475569;
            font-weight: 600;
            line-height: 1.4;
        }
        .bpms-login.mode-classic .bpms-card-badge { display: none; }
        .bpms-login.mode-classic .bpms-card h2,
        .bpms-login.mode-classic .bpms-card > p { text-align: center; }
        .bpms-login.mode-classic .bpms-card h2 {
            font-size: 1.75rem; color: #0f172a;
            display: flex; align-items: center; justify-content: center; gap: 14px;
            width: 100%;
        }
        .bpms-login.mode-classic .bpms-card h2::before,
        .bpms-login.mode-classic .bpms-card h2::after {
            content: '';
            flex: 1 1 0;
            height: 2px;
            background: #60a5fa;
            border-radius: 2px;
            min-width: 24px;
            max-width: 120px;
        }
        .bpms-login.mode-classic .bpms-card > p { color: #64748b; }
        .bpms-login.mode-classic .bpms-submit { background: #2563EB; border-radius: 12px; min-height: 48px; box-shadow: 0 10px 20px rgba(37,99,235,.22); }
        .bpms-login.mode-classic .bpms-submit:hover { background: #1d4ed8; }
        .bpms-login.mode-classic .bpms-note { background: #f8fbff; border: 1px solid #e6eef8; border-radius: 12px; padding: 14px 14px; margin-top: 22px; }
        .bpms-login.mode-classic .bpms-footer { margin-top: 18px; color: #64748b; font-size: .76rem; line-height: 1.7; }
        .bpms-login.mode-classic .bpms-footer .slogan { display: block; margin-top: 6px; color: #2563EB; font-weight: 700; letter-spacing: .01em; }
        .bpms-footer .slogan { display: none; }
        .bpms-art-left, .bpms-art-right, .bpms-art-waves { display: none; pointer-events: none; }
        .bpms-login.mode-classic .bpms-art-left,
        .bpms-login.mode-classic .bpms-art-right,
        .bpms-login.mode-classic .bpms-art-waves { display: block; position: absolute; }
        .bpms-login.mode-classic .bpms-art-left {
            width: min(420px, 32vw);
            height: auto;
            left: max(-20px, 2vw);
            bottom: 40px;
            opacity: .9;
        }
        .bpms-login.mode-classic .bpms-art-right {
            width: min(420px, 32vw);
            height: auto;
            right: max(-20px, 2vw);
            bottom: 40px;
            opacity: .9;
        }
        .bpms-login.mode-classic .bpms-art-waves {
            left: 0; right: 0; bottom: 0;
            width: 100%; height: 140px;
        }
        .dark .bpms-login.mode-classic .bpms-art-left,
        .dark .bpms-login.mode-classic .bpms-art-right { opacity: .18; }
        .dark .bpms-login.mode-classic .bpms-art-waves { opacity: .35; }
        .dark .bpms-login.mode-classic .bpms-panel { background: radial-gradient(800px 400px at 50% 0%, rgba(59,130,246,.12), transparent 65%), linear-gradient(180deg,#0f172a 0%, #111827 100%); }
        .dark .bpms-login.mode-classic .bpms-classic-decor { background-image: linear-gradient(rgba(148,163,184,.06) 1px, transparent 1px), linear-gradient(90deg, rgba(148,163,184,.06) 1px, transparent 1px); }
        .dark .bpms-login.mode-classic .bpms-classic-brand .app-name { color: #bfdbfe; }
        .dark .bpms-login.mode-classic .bpms-classic-brand .app-sub { color: #94a3b8; }
        .dark .bpms-login.mode-classic .bpms-note { background: rgba(30,41,59,.6); border-color: rgba(71,85,105,.6); }

        @keyframes bpms-spin { to { transform: rotate(360deg); } }

        /* Responsive */
        @media (max-width: 1200px) {
            .bpms-hero { padding: 44px 36px 36px; }
            .bpms-panel { padding: 84px 24px 36px; }
        }
        @media (max-width: 1024px) {
            .bpms-login { grid-template-columns: 1fr; min-height: 100dvh; }
            .bpms-hero { display: none; }
            .bpms-panel { min-height: 100dvh; padding: 88px 20px 32px; }
            .bpms-card { max-width: 520px; }
        }
        @media (max-width: 640px) {
            .bpms-panel { padding: 84px 16px 24px; align-items: flex-start; }
            .bpms-mode-switch { top: 16px; right: 16px; }
            .bpms-card { padding: 28px 20px; border-radius: 22px; }
            .bpms-card h2 { font-size: 1.7rem; }
        }
        @media (max-width: 420px) {
            .bpms-panel { padding: 80px 12px 20px; }
            .bpms-card { padding: 24px 16px; }
            .bpms-mode-btn { padding: 8px 10px; }
        }
    </style>

    <div class="bpms-login" x-data="{ mode: localStorage.getItem('bpms_login_mode_v2') || 'classic' }" x-init="$watch('mode', v => localStorage.setItem('bpms_login_mode_v2', v))" :class="'mode-' + mode">
        <section class="bpms-hero" aria-label="BPMS overview">
            <div class="bpms-glow bpms-glow-a"></div>
            <div class="bpms-glow bpms-glow-b"></div>

            <div class="bpms-brand">
                @if($brandLogo)
                    <div class="bpms-brand-mark">
                        <img src="{{ $brandLogo }}" alt="{{ $brandName }} logo">
                    </div>
                @endif
                <div>
                    <div class="bpms-brand-name">{{ $brandName }}</div>
                    <div class="bpms-brand-sub">Branch Performance Management System</div>
                </div>
            </div>

            <div class="bpms-hero-main">
                <div class="bpms-kicker">
                    <x-filament::icon icon="heroicon-m-chart-bar-square" class="h-4 w-4" />
                    Secure Performance Platform
                </div>

                <h1 class="bpms-title">Drive branch performance with <span>clarity and control.</span></h1>

                <p class="bpms-desc">
                    Plan, track, and evaluate branch performance from one secure platform. BPMS helps teams monitor KPIs, follow targets, and make faster, data-driven decisions.
                </p>

                <div class="bpms-features">
                    <div class="bpms-feature">
                        <strong>Performance Planning</strong>
                        <span>Set annual plans, targets, and measurable KPIs by branch and district.</span>
                    </div>
                    <div class="bpms-feature">
                        <strong>Real-Time Visibility</strong>
                        <span>Monitor actual results against targets with clear operational insight.</span>
                    </div>
                    <div class="bpms-feature">
                        <strong>Structured Accountability</strong>
                        <span>Align branch activities with organizational goals and responsibilities.</span>
                    </div>
                    <div class="bpms-feature">
                        <strong>Management Reporting</strong>
                        <span>Support decisions with consistent, centralized performance reporting.</span>
                    </div>
                </div>
            </div>

            <div class="bpms-hero-foot">
                <span><x-filament::icon icon="heroicon-m-shield-check" class="h-4 w-4" /> Secure access</span>
                <span><x-filament::icon icon="heroicon-m-building-office-2" class="h-4 w-4" /> Branch &amp; district visibility</span>
                <span><x-filament::icon icon="heroicon-m-presentation-chart-line" class="h-4 w-4" /> Performance insights</span>
            </div>
        </section>

        <section class="bpms-panel" aria-label="Sign in">
            <div class="bpms-classic-decor" aria-hidden="true"></div>

            {{-- Left: subtle banking building --}}
            <svg class="bpms-art-left" aria-hidden="true" viewBox="0 0 420 420" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g opacity=".45">
                    <path d="M40 350h340" stroke="#93C5FD" stroke-width="1.5"/>
                    <rect x="85" y="150" width="250" height="200" rx="6" fill="#DBEAFE" fill-opacity=".45" stroke="#93C5FD" stroke-width="1.5"/>
                    <rect x="185" y="255" width="50" height="95" rx="4" fill="#EFF6FF" stroke="#93C5FD" stroke-width="1.5"/>
                    <path d="M70 150 L210 70 L350 150" stroke="#60A5FA" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M100 150h220" stroke="#60A5FA" stroke-width="2"/>
                    <rect x="110" y="180" width="34" height="34" rx="4" fill="#EFF6FF" stroke="#93C5FD"/>
                    <rect x="160" y="180" width="34" height="34" rx="4" fill="#EFF6FF" stroke="#93C5FD"/>
                    <rect x="226" y="180" width="34" height="34" rx="4" fill="#EFF6FF" stroke="#93C5FD"/>
                    <rect x="276" y="180" width="34" height="34" rx="4" fill="#EFF6FF" stroke="#93C5FD"/>
                    <rect x="110" y="235" width="34" height="34" rx="4" fill="#EFF6FF" stroke="#93C5FD"/>
                    <rect x="160" y="235" width="34" height="34" rx="4" fill="#EFF6FF" stroke="#93C5FD"/>
                    <rect x="226" y="235" width="34" height="34" rx="4" fill="#EFF6FF" stroke="#93C5FD"/>
                    <rect x="276" y="235" width="34" height="34" rx="4" fill="#EFF6FF" stroke="#93C5FD"/>
                    <circle cx="210" cy="120" r="16" fill="#BFDBFE" stroke="#60A5FA" stroke-width="1.5"/>
                    <path d="M210 112v10l6 4" stroke="#2563EB" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M30 350c40-30 80-30 120 0s80 30 120 0 80-30 120 0" stroke="#BFDBFE" stroke-width="1.5"/>
                </g>
            </svg>

            {{-- Right: ascending performance bars + growth arrow --}}
            <svg class="bpms-art-right" aria-hidden="true" viewBox="0 0 420 420" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g opacity=".5">
                    <path d="M40 340h340" stroke="#93C5FD" stroke-width="1.5"/>
                    <rect x="70" y="260" width="38" height="80" rx="8" fill="#BFDBFE"/>
                    <rect x="130" y="220" width="38" height="120" rx="8" fill="#93C5FD"/>
                    <rect x="190" y="175" width="38" height="165" rx="8" fill="#60A5FA"/>
                    <rect x="250" y="130" width="38" height="210" rx="8" fill="#3B82F6"/>
                    <rect x="310" y="85" width="38" height="255" rx="8" fill="#2563EB" fill-opacity=".75"/>
                    <path d="M75 240 L149 195 L209 150 L269 110 L340 60" stroke="#023E8A" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M320 58h24v24" stroke="#023E8A" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="149" cy="195" r="5" fill="#2563EB"/><circle cx="209" cy="150" r="5" fill="#2563EB"/>
                    <circle cx="269" cy="110" r="5" fill="#2563EB"/><circle cx="340" cy="60" r="6" fill="#023E8A"/>
                    <path d="M60 360c50-20 90-20 140 0s90 20 150 0" stroke="#BFDBFE" stroke-width="1.5"/>
                    <circle cx="360" cy="300" r="28" stroke="#93C5FD" stroke-width="1.5"/>
                    <circle cx="360" cy="300" r="4" fill="#93C5FD"/>
                </g>
            </svg>

            {{-- Footer waves --}}
            <svg class="bpms-art-waves" aria-hidden="true" viewBox="0 0 1440 140" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,90 C180,140 320,20 520,70 C720,120 860,130 1040,70 C1220,10 1340,40 1440,70 L1440,140 L0,140 Z" fill="#023E8A" fill-opacity=".16"/>
                <path d="M0,110 C200,150 360,60 560,95 C760,130 920,120 1100,85 C1260,55 1360,75 1440,95 L1440,140 L0,140 Z" fill="#2563EB" fill-opacity=".16"/>
            </svg>
            <div class="bpms-mode-switch" aria-label="Login view mode">
                <button type="button" class="bpms-mode-btn" :class="{ 'is-active': mode === 'modern' }" @click="mode='modern'">Modern</button>
                <button type="button" class="bpms-mode-btn" :class="{ 'is-active': mode === 'classic' }" @click="mode='classic'">Classic</button>
            </div>

            <div class="bpms-card">
                <div class="bpms-classic-brand">
                    @if($brandLogo)
                        <img src="{{ $brandLogo }}" alt="Dashen Bank logo">
                    @endif

                    <div class="app-sub">Branch Performance Management System</div>
                </div>

                <div class="bpms-card-badge">
                    <x-filament::icon icon="heroicon-m-lock-closed" class="h-4 w-4" />
                    {{ $isMultiFactor ? 'Verification Required' : 'Authorized Access' }}
                </div>

                <h2>{{ $isMultiFactor ? 'Verify your identity' : 'Welcome back' }}</h2>
                <p>
                    {{ $isMultiFactor
                        ? 'Complete the security verification to continue to BPMS.'
                        : 'Sign in to manage plans, KPIs, and branch performance.' }}
                </p>

                <div class="bpms-form">
                    <form wire:submit="authenticate" class="grid gap-y-6">
                        {{ $this->form }}

                        @if (filament()->hasPasswordReset())
                            <div style="margin-top:-6px;text-align:right;">
                                <a href="{{ filament()->getRequestPasswordResetUrl() }}" style="font-size:13px;font-weight:600;color:#2563EB;text-decoration:none;">Forgot password?</a>
                            </div>
                        @endif

                        <button type="submit" class="bpms-submit" wire:loading.attr="disabled" wire:target="authenticate">
                            <svg wire:loading wire:target="authenticate" style="width:18px;height:18px;animation:bpms-spin 1s linear infinite;" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".25" stroke-width="3"></circle>
                                <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>
                            </svg>
                            <span wire:loading.remove wire:target="authenticate">Sign in</span>
                            <span wire:loading wire:target="authenticate">Signing in...</span>
                        </button>
                    </form>
                </div>

                <div class="bpms-note">
                    <x-filament::icon icon="heroicon-m-information-circle" class="h-5 w-5" style="color:#3b82f6; flex:0 0 auto; margin-top:2px;" />
                    <div><strong>Need access?</strong> Contact your system administrator for account support or password assistance.</div>
                </div>
            </div>

            <div class="bpms-footer bpms-footer-bottom">
                <span>&copy; {{ date('Y') }} BPMS. All rights reserved.</span>
                <span class="slogan" style="display:block; margin-top:6px; color:#2563EB; font-weight:700; letter-spacing:.01em;">Drive Performance. Achieve More.</span>
            </div>
        </section>
    </div>
</x-filament-panels::page.simple>
