@extends('layouts.home')
@section('title', config('app.name', 'ultimatePOS'))

@section('content')
    <style>
        .cd-landing { position: relative; z-index: 1; }
        .cd-hero {
            padding: 54px 0 18px;
        }
        .cd-hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(320px, .95fr);
            gap: 42px;
            align-items: center;
        }
        .cd-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid rgba(88, 140, 230, .35);
            background: rgba(21, 114, 232, .12);
            color: #9ec2ff;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }
        .cd-eyebrow::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, .18);
        }
        .cd-hero-title {
            margin: 22px 0 0;
            font-size: clamp(42px, 5.4vw, 64px);
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1.02;
            color: #fff;
        }
        .cd-hero-tagline {
            margin: 10px 0 0;
            font-family: 'Sora', sans-serif;
            font-size: clamp(22px, 2.4vw, 30px);
            font-weight: 700;
            color: #5b8cff;
        }
        .cd-hero-sub {
            margin: 18px 0 0;
            max-width: 460px;
            color: #93a4c4;
            font-size: 16.5px;
            line-height: 1.7;
        }
        .cd-cta {
            margin-top: 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .cd-btn-primary { border-radius: 14px !important; padding: 14px 22px; }
        .cd-btn-ghost {
            border-radius: 14px !important;
            padding: 14px 20px;
            background: rgba(10, 22, 48, .55);
            border-color: rgba(120, 150, 200, .22);
        }

        /* Live panel */
        .cd-live {
            padding: 18px;
            border-radius: 22px;
            border: 1px solid rgba(110, 150, 220, .22);
            background: linear-gradient(180deg, rgba(18, 36, 74, .88), rgba(10, 22, 48, .92));
            box-shadow: 0 30px 60px -28px rgba(0, 0, 0, .7);
        }
        .cd-live-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
            color: #c5d4ee;
            font-size: 13px;
            font-weight: 600;
        }
        .cd-live-head i { color: #6ea8ff; margin-right: 6px; }
        .cd-live-dot {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 999px;
            background: rgba(16, 185, 129, .14);
            color: #34d399;
            font-size: 12px;
            font-weight: 700;
        }
        .cd-live-dot::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #34d399;
        }
        .cd-live-kpis {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .cd-kpi {
            padding: 16px 14px 14px;
            border-radius: 14px;
            background: rgba(8, 18, 40, .55);
            border: 1px solid rgba(110, 150, 220, .12);
        }
        .cd-kpi span {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #7d8db0;
            margin-bottom: 8px;
        }
        .cd-kpi b {
            display: block;
            font-family: 'Sora', sans-serif;
            font-size: 24px;
            color: #fff;
            letter-spacing: -.03em;
        }
        .cd-kpi em {
            display: block;
            margin-top: 4px;
            font-style: normal;
            font-size: 12px;
            color: #34d399;
            font-weight: 600;
        }
        .cd-kpi em.is-muted { color: #7d8db0; font-weight: 500; }
        .cd-live-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 12px;
            padding: 12px;
            border-radius: 14px;
            background: rgba(21, 114, 232, .16);
            border: 1px solid rgba(59, 130, 246, .18);
        }
        .cd-live-item-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #2563eb;
            color: #fff;
            flex: 0 0 auto;
        }
        .cd-live-item strong { display: block; color: #fff; font-size: 13.5px; }
        .cd-live-item small { color: #9fb0cc; font-size: 12.5px; }
        .cd-live-item .cd-live-price {
            margin-left: auto;
            color: #dbe7ff;
            font-weight: 700;
            font-size: 14px;
            white-space: nowrap;
        }

        /* Features */
        .cd-features { padding: 28px 0 22px; }
        .cd-features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }
        .cd-card {
            position: relative;
            padding: 22px 20px 20px;
            border-radius: 20px;
            border: 1px solid rgba(110, 150, 220, .16);
            background: linear-gradient(180deg, rgba(16, 32, 64, .72), rgba(10, 22, 46, .8));
            min-height: 210px;
        }
        .cd-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 18px;
        }
        .cd-card-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #fff;
            background: #2563eb;
        }
        .cd-card-tag {
            padding: 5px 9px;
            border-radius: 999px;
            background: rgba(37, 99, 235, .18);
            color: #93b8ff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .cd-card h3 {
            margin: 0 0 8px;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
        }
        .cd-card p {
            margin: 0;
            color: #8ea0bf;
            font-size: 14.5px;
            line-height: 1.55;
        }

        /* Coming soon */
        .cd-soon {
            display: flex;
            align-items: center;
            gap: 18px;
            margin: 8px 0 36px;
            padding: 18px 20px;
            border-radius: 20px;
            border: 1px solid rgba(110, 150, 220, .16);
            background: linear-gradient(90deg, rgba(16, 36, 78, .85), rgba(12, 24, 52, .78));
        }
        .cd-soon-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #2563eb;
            color: #fff;
            font-size: 18px;
            flex: 0 0 auto;
        }
        .cd-soon-kicker {
            margin: 0 0 4px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #7ea6ff;
        }
        .cd-soon-kicker .cd-pill {
            display: inline-block;
            margin-left: 8px;
            padding: 3px 8px;
            border-radius: 999px;
            background: rgba(37, 99, 235, .28);
            color: #c7d9ff;
            font-size: 10px;
            letter-spacing: .04em;
        }
        .cd-soon h3 {
            margin: 0 0 4px;
            font-size: 18px;
            color: #fff;
        }
        .cd-soon p { margin: 0; color: #8ea0bf; font-size: 14px; }
        .cd-soon .cd-btn { margin-left: auto; white-space: nowrap; }

        html { scroll-behavior: smooth; }
        .cd-plans { position: relative; z-index: 1; padding: 72px 0 88px; scroll-margin-top: 16px; }
        .cd-plans-head { text-align: center; margin: 0 auto 44px; max-width: 620px; }
        .cd-plans-kicker {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid rgba(56, 189, 248, .35);
            background: rgba(21, 114, 232, .12);
            color: #9cc7ff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }
        .cd-plans-head h2 {
            margin: 16px 0 0;
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 800;
            letter-spacing: -.03em;
            color: #fff;
        }
        .cd-plans-head p { margin: 12px 0 0; color: var(--cd-muted); font-size: 16px; line-height: 1.6; }
        @media (max-width: 720px) { .cd-plans { padding: 48px 0 60px; } }
        .cd-footer {
            border-top: 1px solid rgba(110, 150, 220, .12);
            padding: 22px 0 26px;
            color: #7d8db0;
            font-size: 13.5px;
        }
        .cd-footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .cd-footer-links { display: flex; gap: 18px; }
        .cd-footer-links a { color: #7d8db0; }
        .cd-footer-links a:hover { color: #fff; }
        .cd-footer-links a.is-strong { color: #dbe7ff; font-weight: 600; }

        @media (max-width: 980px) {
            .cd-hero-grid, .cd-features-grid { grid-template-columns: 1fr 1fr; }
            .cd-hero-grid { gap: 28px; }
            .cd-soon { flex-wrap: wrap; }
            .cd-soon .cd-btn { margin-left: 0; width: 100%; }
        }
        @media (max-width: 720px) {
            .cd-hero { padding-top: 28px; }
            .cd-hero-grid, .cd-features-grid, .cd-live-kpis { grid-template-columns: 1fr; }
            .cd-footer-inner { flex-direction: column; text-align: center; }
            .cd-cta .cd-btn { width: 100%; }
        }

        /* ===== Premium motion ===== */
        @keyframes cdFadeUp { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }
        @keyframes cdPulseRing {
            0%   { box-shadow: 0 0 0 0 rgba(59, 130, 246, .55); }
            70%  { box-shadow: 0 0 0 9px rgba(59, 130, 246, 0); }
            100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
        }
        @keyframes cdPulseGreen {
            0%   { box-shadow: 0 0 0 0 rgba(52, 211, 153, .6); }
            70%  { box-shadow: 0 0 0 8px rgba(52, 211, 153, 0); }
            100% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0); }
        }
        @keyframes cdHeartbeat {
            0%, 40%, 100% { transform: scale(1); }
            10% { transform: scale(1.12); }
            20% { transform: scale(.97); }
            30% { transform: scale(1.08); }
        }
        @keyframes cdShimmer { to { background-position: 200% center; } }
        @keyframes cdFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        @keyframes cdGlow {
            0%, 100% { box-shadow: 0 10px 30px -10px rgba(37, 99, 235, .55); }
            50%      { box-shadow: 0 14px 40px -8px rgba(59, 130, 246, .85); }
        }
        @keyframes cdSpin { to { transform: rotate(360deg); } }
        @keyframes cdIconHalo {
            0%, 100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0), 0 8px 20px -8px rgba(37, 99, 235, .6); }
            50%      { box-shadow: 0 0 0 6px rgba(37, 99, 235, .14), 0 8px 24px -6px rgba(59, 130, 246, .8); }
        }

        /* Hero entrance (staggered) */
        .cd-hero-grid > div > * { animation: cdFadeUp .8s cubic-bezier(.2, .7, .2, 1) both; }
        .cd-hero-grid > div > :nth-child(1) { animation-delay: .05s; }
        .cd-hero-grid > div > :nth-child(2) { animation-delay: .15s; }
        .cd-hero-grid > div > :nth-child(3) { animation-delay: .25s; }
        .cd-hero-grid > div > :nth-child(4) { animation-delay: .35s; }
        .cd-hero-grid > div > :nth-child(5) { animation-delay: .45s; }

        /* Status dots: heartbeat */
        .cd-eyebrow::before { animation: cdPulseRing 2s ease-out infinite; }
        .cd-live-dot::before { animation: cdPulseGreen 1.8s ease-out infinite; }

        /* Tagline shimmer */
        .cd-hero-tagline {
            background: linear-gradient(90deg, #5b8cff 0%, #9ec2ff 25%, #5b8cff 50%, #38bdf8 75%, #5b8cff 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: cdFadeUp .8s cubic-bezier(.2, .7, .2, 1) .25s both, cdShimmer 6s linear infinite;
        }

        /* Primary CTA: glow + shine sweep */
        .cd-cta .cd-btn-primary {
            position: relative;
            overflow: hidden;
            animation: cdGlow 2.8s ease-in-out infinite;
            transition: transform .25s ease;
        }
        .cd-cta .cd-btn-primary::after {
            content: "";
            position: absolute;
            top: 0; left: -60%;
            width: 40%; height: 100%;
            background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .35), transparent);
            transform: skewX(-20deg);
            transition: left .6s ease;
        }
        .cd-cta .cd-btn-primary:hover { transform: translateY(-2px); }
        .cd-cta .cd-btn-primary:hover::after { left: 120%; }
        .cd-cta .cd-btn-ghost { transition: transform .25s ease, border-color .25s ease; }
        .cd-cta .cd-btn-ghost:hover { transform: translateY(-2px); border-color: rgba(120, 170, 255, .5); }

        /* Live panel: entrance, float and rotating border light */
        .cd-live {
            position: relative;
            isolation: isolate;
            animation: cdFadeUp 1s cubic-bezier(.2, .7, .2, 1) .3s both, cdFloat 6s ease-in-out 1.3s infinite;
        }
        .cd-live::before {
            content: "";
            position: absolute;
            inset: -1px;
            border-radius: inherit;
            padding: 1px;
            background: conic-gradient(from var(--cd-angle, 0deg), transparent 0 70%, rgba(96, 165, 250, .9) 80%, transparent 90%);
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            z-index: -1;
        }
        @property --cd-angle { syntax: '<angle>'; initial-value: 0deg; inherits: false; }
        @keyframes cdAngle { to { --cd-angle: 360deg; } }
        .cd-live::before { animation: cdAngle 5s linear infinite; }
        .cd-kpi { transition: transform .25s ease, border-color .25s ease; }
        .cd-kpi:hover { transform: translateY(-3px); border-color: rgba(96, 165, 250, .35); }
        .cd-live-item-icon { animation: cdHeartbeat 2.6s ease-in-out infinite; }

        /* Feature cards: reveal, lift, spotlight, icon heartbeat */
        .cd-card {
            overflow: hidden;
            transition: transform .35s cubic-bezier(.2, .7, .2, 1), border-color .35s ease, box-shadow .35s ease;
        }
        .cd-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(260px circle at var(--mx, 50%) var(--my, 0%), rgba(59, 130, 246, .18), transparent 65%);
            opacity: 0;
            transition: opacity .35s ease;
            pointer-events: none;
        }
        .cd-card > * { position: relative; }
        .cd-card:hover {
            transform: translateY(-6px);
            border-color: rgba(96, 165, 250, .45);
            box-shadow: 0 24px 50px -24px rgba(37, 99, 235, .55);
        }
        .cd-card:hover::before { opacity: 1; }
        .cd-card-icon { animation: cdIconHalo 3s ease-in-out infinite; transition: transform .35s ease; }
        .cd-card:nth-child(2) .cd-card-icon { animation-delay: .75s; }
        .cd-card:nth-child(3) .cd-card-icon { animation-delay: 1.5s; }
        .cd-card:nth-child(4) .cd-card-icon { animation-delay: 2.25s; }
        .cd-card:hover .cd-card-icon { animation: cdHeartbeat 1.2s ease-in-out infinite; }

        /* Scroll reveal (only when JS is active, so content shows without it) */
        .cd-js .cd-reveal { opacity: 0; transform: translateY(26px); transition: opacity .7s ease, transform .7s cubic-bezier(.2, .7, .2, 1); }
        .cd-js .cd-reveal.is-in { opacity: 1; transform: none; }
        .cd-js .cd-reveal.is-in:hover { transform: translateY(-6px); }

        @media (prefers-reduced-motion: reduce) {
            .cd-btn { transition: none; }
            .cd-landing *, .cd-landing *::before, .cd-landing *::after {
                animation: none !important;
                transition: none !important;
            }
            .cd-js .cd-reveal { opacity: 1; transform: none; }
        }
    </style>

    <main class="cd-landing">
        <section class="cd-hero">
            <div class="cd-container cd-hero-grid">
                <div>
                    <span class="cd-eyebrow">Plataforma de gestión integral</span>
                    <h1 class="cd-hero-title">{{ config('app.name', 'ultimatePOS') }}</h1>
                    <p class="cd-hero-tagline">{{ env('APP_TITLE') ?: 'All in One place' }}</p>
                    <p class="cd-hero-sub">
                        Controla tus ventas, impulsa tu estrategia digital y analiza tus resultados en un solo lugar.
                        Una solución ágil, escalable y adaptada a tus necesidades.
                    </p>
                    <div class="cd-cta">
                        @auth
                            <a class="cd-btn cd-btn-primary" href="{{ route('home') }}">Ir al panel →</a>
                        @else
                            <a class="cd-btn cd-btn-primary" href="{{ route('login') }}">Ir al panel →</a>
                        @endauth
                        @if(Route::has('repair-status'))
                            <a class="cd-btn cd-btn-ghost" href="{{ route('repair-status') }}">Estado de reparación</a>
                        @endif
                    </div>
                </div>

                <aside class="cd-live" aria-label="Vista previa del panel">
                    <div class="cd-live-head">
                        <span><i class="fas fa-th-large"></i> Panel en vivo · Hoy</span>
                        <span class="cd-live-dot">Caja abierta</span>
                    </div>
                    <div class="cd-live-kpis">
                        <div class="cd-kpi">
                            <span>Ventas hoy</span>
                            <b>$455,700</b>
                            <em>+18% vs ayer</em>
                        </div>
                        <div class="cd-kpi">
                            <span>Comprobantes</span>
                            <b>64</b>
                            <em class="is-muted">POS activo</em>
                        </div>
                        <div class="cd-kpi">
                            <span>Reparaciones</span>
                            <b>12</b>
                            <em class="is-muted">4 listas</em>
                        </div>
                    </div>
                    <div class="cd-live-item">
                        <span class="cd-live-item-icon"><i class="fas fa-mobile-alt"></i></span>
                        <div>
                            <strong>ORD-4821 · iPhone 14 Pro</strong>
                            <small>Cambio de módulo · Listo para retirar</small>
                        </div>
                        <span class="cd-live-price">$85,000</span>
                    </div>
                </aside>
            </div>
        </section>

        <section class="cd-features" aria-label="Qué puedes hacer">
            <div class="cd-container">
                <div class="cd-features-grid">
                    <article class="cd-card">
                        <div class="cd-card-top">
                            <div class="cd-card-icon"><i class="fas fa-shopping-cart"></i></div>
                            <span class="cd-card-tag">24/7</span>
                        </div>
                        <h3>Web &amp; E-commerce</h3>
                        <p>Tu tienda online rápida, segura y lista para vender 24/7.</p>
                    </article>
                    <article class="cd-card">
                        <div class="cd-card-top">
                            <div class="cd-card-icon"><i class="fas fa-qrcode"></i></div>
                            <span class="cd-card-tag">QR</span>
                        </div>
                        <h3>Conversión QR</h3>
                        <p>Lleva clientes de tus puntos físicos directo a comprar en segundos.</p>
                    </article>
                    <article class="cd-card">
                        <div class="cd-card-top">
                            <div class="cd-card-icon"><i class="fas fa-chart-pie"></i></div>
                            <span class="cd-card-tag">En vivo</span>
                        </div>
                        <h3>Estadísticas</h3>
                        <p>Analítica en tiempo real para entender cómo navegan y compran tus usuarios.</p>
                    </article>
                    <article class="cd-card">
                        <div class="cd-card-top">
                            <div class="cd-card-icon"><i class="fas fa-chart-line"></i></div>
                            <span class="cd-card-tag">Métricas</span>
                        </div>
                        <h3>Reportes</h3>
                        <p>Métricas claras de rendimiento para tomar decisiones y escalar tus ventas.</p>
                    </article>
                </div>

                {{-- Facturación electrónica: oculto por ahora
                <div class="cd-soon">
                    <div class="cd-soon-icon"><i class="fas fa-cog"></i></div>
                    <div>
                        <p class="cd-soon-kicker">Próximamente · Facturación electrónica <span class="cd-pill">Nuevo módulo</span></p>
                        <h3>Emite facturas electrónicas autorizadas directo desde tu caja</h3>
                        <p>Sin sistemas externos ni doble carga: genera comprobantes fiscales al instante en cada venta.</p>
                    </div>
                    @auth
                        <a class="cd-btn cd-btn-ghost" href="{{ route('home') }}">Acceso anticipado</a>
                    @else
                        <a class="cd-btn cd-btn-ghost" href="{{ route('login') }}">Acceso anticipado</a>
                    @endauth
                </div>
                --}}
            </div>
        </section>

        @if(Route::has('pricing') && config('app.env') != 'demo')
            <section class="cd-plans" id="planes">
                <div class="cd-container">
                    <div class="cd-plans-head">
                        <span class="cd-plans-kicker">Planes</span>
                        <h2>Elige el plan para tu negocio</h2>
                        <p>Empieza hoy y cambia de plan cuando lo necesites.</p>
                    </div>
                    @include('superadmin::pricing.partials.plans')
                </div>
            </section>
        @endif

        <footer class="cd-footer">
            <div class="cd-container cd-footer-inner">
                <span>{{ config('app.name', 'ultimatePOS') }} · {{ env('APP_TITLE') ?: 'All in One place' }}</span>
                <nav class="cd-footer-links">
                    @if(Route::has('pricing') && config('app.env') != 'demo')
                        <a href="#planes">Planes</a>
                    @endif
                    @if(Route::has('repair-status'))
                        <a href="{{ route('repair-status') }}">Estado de reparación</a>
                    @endif
                    @auth
                        <a class="is-strong" href="{{ route('home') }}">Ir al panel</a>
                    @else
                        <a class="is-strong" href="{{ route('login') }}">Ir al panel</a>
                    @endauth
                </nav>
            </div>
        </footer>
    </main>

    <script>
        (function () {
            var cards = document.querySelectorAll('.cd-features .cd-card');
            if (!cards.length) return;
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if ('IntersectionObserver' in window && !reduce) {
                document.documentElement.classList.add('cd-js');
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (e) {
                        if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
                    });
                }, { threshold: 0.15 });
                cards.forEach(function (card, i) {
                    card.classList.add('cd-reveal');
                    card.style.transitionDelay = (i * 0.1) + 's';
                    card.addEventListener('transitionend', function clear(ev) {
                        if (ev.propertyName === 'opacity') { card.style.transitionDelay = ''; card.removeEventListener('transitionend', clear); }
                    });
                    io.observe(card);
                });
            }

            cards.forEach(function (card) {
                card.addEventListener('pointermove', function (e) {
                    var r = card.getBoundingClientRect();
                    card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                    card.style.setProperty('--my', (e.clientY - r.top) + 'px');
                });
            });
        })();
    </script>
@endsection
