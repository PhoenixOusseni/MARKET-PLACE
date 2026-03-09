<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>SAFRECO - GSM | Connexion</title>
    <meta content="Système de gestion de stocks et de trésorerie - SAFRECO GSM" name="description">

    <!-- Favicon -->
    <link href="{{ asset('images/logo_gcm.jpeg') }}" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --blue-600: #2563eb;
            --blue-700: #1d4ed8;
            --blue-900: #1e3a8a;
            --slate-900: #0f172a;
            --slate-800: #1e293b;
            --slate-100: #f1f5f9;
            --white: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: var(--slate-900);
            display: flex;
            align-items: stretch;
            overflow: hidden;
        }

        /* ════════════════════════════════
           MESH / GRID BACKGROUND (LEFT)
        ════════════════════════════════ */
        .panel-left {
            flex: 0 0 52%;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #060b18;
        }

        /* Radial gradient base */
        .panel-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 20%, rgba(37,99,235,0.22) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 80%, rgba(99,102,241,0.18) 0%, transparent 55%),
                radial-gradient(ellipse 40% 40% at 55% 50%, rgba(6,182,212,0.10) 0%, transparent 60%);
            z-index: 0;
        }

        /* Dot grid overlay */
        .panel-left::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,0.07) 1px, transparent 1px);
            background-size: 28px 28px;
            z-index: 0;
        }

        /* Glow orbs */
        .glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(90px);
            z-index: 0;
            animation: pulse-glow 7s ease-in-out infinite;
        }
        .glow-1 { width: 380px; height: 380px; background: rgba(37,99,235,0.28); top: -80px; left: -60px; animation-delay: 0s; }
        .glow-2 { width: 280px; height: 280px; background: rgba(99,102,241,0.22); bottom: 40px; right: -40px; animation-delay: 3.5s; }
        .glow-3 { width: 180px; height: 180px; background: rgba(6,182,212,0.18); top: 55%; left: 55%; animation-delay: 1.8s; }

        @keyframes pulse-glow {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.7; transform: scale(1.08); }
        }

        /* ── Brand content ── */
        .brand-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 2rem;
            animation: fadeSlideUp 0.8s ease both;
        }

        .logo-ring {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .logo-ring::before {
            content: '';
            position: absolute;
            inset: -8px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(37,99,235,0.6), rgba(99,102,241,0.4), rgba(6,182,212,0.3));
            animation: spin-ring 8s linear infinite;
        }

        .logo-ring::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 18px;
            background: #060b18;
        }

        @keyframes spin-ring {
            0%   { transform: rotate(0deg);   }
            100% { transform: rotate(360deg); }
        }

        .brand-logo {
            width: 88px;
            height: 88px;
            border-radius: 14px;
            object-fit: cover;
            position: relative;
            z-index: 1;
            display: block;
        }

        .brand-name {
            font-size: 2.6rem;
            font-weight: 900;
            color: #fff;
            letter-spacing: -1px;
            line-height: 1;
            margin-bottom: 0.3rem;
        }

        .brand-name span {
            background: linear-gradient(90deg, #60a5fa, #a5b4fc, #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .brand-tagline {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.45);
            font-weight: 400;
            max-width: 320px;
            line-height: 1.65;
            margin: 0 auto 2.8rem;
        }

        /* Feature pills */
        .features {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            width: 100%;
            max-width: 320px;
            margin: 0 auto;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 0.75rem 1.1rem;
            backdrop-filter: blur(8px);
            transition: background 0.2s, border-color 0.2s;
        }

        .feature-item:hover {
            background: rgba(255,255,255,0.07);
            border-color: rgba(255,255,255,0.14);
        }

        .feature-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .fi-blue   { background: rgba(37,99,235,0.25);  color: #93c5fd; }
        .fi-indigo { background: rgba(99,102,241,0.25); color: #a5b4fc; }
        .fi-cyan   { background: rgba(6,182,212,0.25);  color: #67e8f9; }
        .fi-green  { background: rgba(16,185,129,0.25); color: #6ee7b7; }

        .feature-text {
            text-align: left;
        }

        .feature-text strong {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: rgba(255,255,255,0.85);
        }

        .feature-text small {
            font-size: 0.73rem;
            color: rgba(255,255,255,0.38);
        }

        /* ════════════════════════════════
           RIGHT PANEL — FORM
        ════════════════════════════════ */
        .panel-right {
            flex: 0 0 48%;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
            position: relative;
        }

        /* Subtle top-right gradient blob */
        .panel-right::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -80px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37,99,235,0.06), transparent 70%);
            pointer-events: none;
        }

        .form-container {
            width: 100%;
            max-width: 420px;
            padding: 2.5rem 2rem;
            animation: fadeSlideUp 0.7s 0.15s ease both;
        }

        /* ── Header ── */
        .form-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--blue-600);
            text-transform: uppercase;
            letter-spacing: 1.8px;
            background: rgba(37,99,235,0.08);
            border: 1px solid rgba(37,99,235,0.18);
            border-radius: 100px;
            padding: 0.3rem 0.85rem;
            margin-bottom: 1.1rem;
        }

        .form-title {
            font-size: 2rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.6px;
            line-height: 1.15;
            margin-bottom: 0.4rem;
        }

        .form-subtitle {
            font-size: 0.88rem;
            color: #64748b;
            font-weight: 400;
            margin-bottom: 2rem;
        }

        /* ── Separator ── */
        .sep {
            height: 1px;
            background: linear-gradient(90deg, transparent, #e2e8f0 30%, #e2e8f0 70%, transparent);
            margin-bottom: 1.8rem;
        }

        /* ── Field group ── */
        .field-group {
            margin-bottom: 1.25rem;
        }

        .field-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: #334155;
            letter-spacing: 0.3px;
            margin-bottom: 0.45rem;
            display: block;
        }

        .field-wrap {
            position: relative;
        }

        .field-wrap .f-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1rem;
            pointer-events: none;
            transition: color 0.2s;
            z-index: 1;
        }

        .field-wrap input {
            width: 100%;
            padding: 0.82rem 1rem 0.82rem 2.75rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.93rem;
            font-family: 'Inter', sans-serif;
            color: #0f172a;
            background: #fff;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .field-wrap input::placeholder { color: #c8d3e0; }

        .field-wrap input:focus {
            border-color: var(--blue-600);
            box-shadow: 0 0 0 3.5px rgba(37,99,235,0.12);
        }

        .field-wrap input:focus + .f-icon,
        .field-wrap input:focus ~ .f-icon {
            color: var(--blue-600);
        }

        .field-wrap input.is-invalid { border-color: #ef4444; }
        .field-wrap input.is-invalid:focus { box-shadow: 0 0 0 3.5px rgba(239,68,68,0.1); }

        .field-error {
            font-size: 0.76rem;
            color: #ef4444;
            margin-top: 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        /* toggle pw */
        .btn-toggle-pw {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 4px;
            border-radius: 6px;
            font-size: 1rem;
            transition: color 0.2s, background 0.2s;
            z-index: 2;
        }
        .btn-toggle-pw:hover { color: var(--blue-600); background: rgba(37,99,235,0.07); }

        /* ── Remember row ── */
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.6rem;
        }

        .check-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .check-label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--blue-600);
            border-radius: 4px;
            cursor: pointer;
        }

        .check-label span {
            font-size: 0.83rem;
            color: #475569;
            font-weight: 500;
        }

        /* ── Alerts ── */
        .alert-box {
            border-radius: 10px;
            padding: 0.85rem 1rem;
            font-size: 0.83rem;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            animation: fadeSlideUp 0.4s ease both;
        }

        .alert-box.is-error {
            background: #fff1f2;
            color: #9f1239;
            border: 1px solid #fecdd3;
        }

        .alert-box.is-success {
            background: #f0fdf4;
            color: #14532d;
            border: 1px solid #bbf7d0;
        }

        .alert-box .a-icon { font-size: 1.05rem; flex-shrink: 0; margin-top: 1px; }

        .alert-box .a-close {
            margin-left: auto;
            background: none;
            border: none;
            cursor: pointer;
            opacity: 0.5;
            color: inherit;
            padding: 0;
            font-size: 0.9rem;
            flex-shrink: 0;
            transition: opacity 0.2s;
        }
        .alert-box .a-close:hover { opacity: 1; }

        /* ── Submit button ── */
        .btn-submit {
            width: 100%;
            padding: 0.88rem 1rem;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 0.93rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            box-shadow: 0 4px 14px rgba(37,99,235,0.38), 0 1px 3px rgba(37,99,235,0.2);
            transition: all 0.22s ease;
            position: relative;
            overflow: hidden;
            letter-spacing: 0.15px;
        }

        .btn-submit::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.12), transparent);
            border-radius: inherit;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(37,99,235,0.45), 0 2px 6px rgba(37,99,235,0.25);
        }

        .btn-submit:active { transform: translateY(0); box-shadow: 0 2px 8px rgba(37,99,235,0.3); }

        .btn-submit.loading .btn-text { opacity: 0; }
        .btn-submit.loading .btn-spinner { display: flex; }

        .btn-spinner {
            display: none;
            position: absolute;
            align-items: center;
            gap: 0.5rem;
        }

        .spinner-ring {
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255,255,255,0.35);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── Divider ── */
        .divider-line {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.6rem 0 1rem;
        }
        .divider-line::before,
        .divider-line::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e8edf3;
        }
        .divider-line span {
            font-size: 0.73rem;
            color: #b0bec5;
            font-weight: 500;
            white-space: nowrap;
            letter-spacing: 0.4px;
        }

        /* ── Security badge ── */
        .security-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            font-size: 0.75rem;
            color: #94a3b8;
            margin-bottom: 0.8rem;
        }
        .security-badge i { color: #22c55e; }

        /* ── Footer ── */
        .form-footer {
            text-align: center;
            font-size: 0.76rem;
            color: #b0bec5;
        }
        .form-footer a { color: var(--blue-600); text-decoration: none; font-weight: 500; }
        .form-footer a:hover { text-decoration: underline; }

        /* ════════════════════════════════
           ANIMATIONS
        ════════════════════════════════ */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0);    }
        }

        /* ════════════════════════════════
           RESPONSIVE
        ════════════════════════════════ */
        @media (max-width: 900px) {
            body { overflow-y: auto; }
            .panel-left { display: none; }
            .panel-right {
                flex: 1;
                min-height: 100vh;
                background: linear-gradient(135deg, #060b18, #0f172a 50%, #1e3a8a);
            }
            .panel-right::before { display: none; }
            .form-container {
                background: #fff;
                border-radius: 20px;
                box-shadow: 0 30px 70px rgba(0,0,0,0.35);
                padding: 2.5rem 2rem;
                margin: 2rem 1rem;
            }
        }
    </style>
</head>

<body>

    <!-- ════ LEFT PANEL ════ -->
    <div class="panel-left">
        <div class="glow glow-1"></div>
        <div class="glow glow-2"></div>
        <div class="glow glow-3"></div>

        <div class="brand-content">
            <div class="logo-ring">
                <img src="{{ asset('images/logo_gcm.jpeg') }}" alt="SAFRECO" class="brand-logo">
            </div>

            <div class="brand-name">MARKET <span>PLACE</span></div>
            <p class="brand-tagline">
                Plateforme intégrée de gestion de stocks,<br>de ventes et de trésorerie
            </p>

            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon fi-blue"><i class="bi bi-box-seam-fill"></i></div>
                    <div class="feature-text">
                        <strong>Gestion des stocks</strong>
                        <small>Suivi en temps réel</small>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon fi-indigo"><i class="bi bi-cart-check-fill"></i></div>
                    <div class="feature-text">
                        <strong>Suivi des ventes</strong>
                        <small>Historique & rapports</small>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon fi-cyan"><i class="bi bi-wallet2"></i></div>
                    <div class="feature-text">
                        <strong>Trésorerie</strong>
                        <small>Flux & soldes</small>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon fi-green"><i class="bi bi-graph-up-arrow"></i></div>
                    <div class="feature-text">
                        <strong>Analyses & rapports</strong>
                        <small>Tableaux de bord</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ════ RIGHT PANEL ════ -->
    <div class="panel-right">
        <div class="form-container">

            <!-- Header -->
            <div class="form-eyebrow">
                <i class="bi bi-shield-lock-fill"></i> Espace sécurisé
            </div>
            <h1 class="form-title">Connexion<br>administrateur</h1>
            <p class="form-subtitle">Entrez vos identifiants pour accéder au tableau de bord.</p>

            <div class="sep"></div>

            {{-- ── Alerts ── --}}
            @if ($errors->any())
                <div class="alert-box is-error">
                    <i class="bi bi-exclamation-circle-fill a-icon"></i>
                    <div>
                        <strong>Identifiants incorrects</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button class="a-close" onclick="this.closest('.alert-box').remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert-box is-error">
                    <i class="bi bi-exclamation-circle-fill a-icon"></i>
                    <div><strong>Erreur : </strong>{{ session('error') }}</div>
                    <button class="a-close" onclick="this.closest('.alert-box').remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert-box is-success">
                    <i class="bi bi-check-circle-fill a-icon"></i>
                    <div><strong>Succès : </strong>{{ session('success') }}</div>
                    <button class="a-close" onclick="this.closest('.alert-box').remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            @endif

            <form method="POST" action="{{ route('login_admin') }}" id="loginForm">
                @csrf

                {{-- Email --}}
                <div class="field-group">
                    <label class="field-label" for="email">Adresse e-mail</label>
                    <div class="field-wrap">
                        <i class="bi bi-envelope f-icon"></i>
                        <input type="text" name="email" id="email"
                               placeholder="exemple@domaine.com"
                               value="{{ old('email', 's-admin@gmail.com') }}"
                               class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                               required autocomplete="email">
                    </div>
                    @error('email')
                        <span class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="field-group">
                    <label class="field-label" for="password">Mot de passe</label>
                    <div class="field-wrap">
                        <i class="bi bi-lock f-icon"></i>
                        <input type="password" name="password" id="password"
                               placeholder="••••••••" value="password"
                               class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                               required autocomplete="current-password"
                               style="padding-right:3rem;">
                        <button type="button" class="btn-toggle-pw" onclick="togglePw()" title="Afficher/Masquer">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                {{-- Remember me --}}
                <div class="remember-row">
                    <label class="check-label">
                        <input type="checkbox" name="remember" value="true" id="rememberMe">
                        <span>Se souvenir de moi</span>
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-submit" id="submitBtn">
                    <span class="btn-text">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Se connecter
                    </span>
                    <span class="btn-spinner">
                        <span class="spinner-ring"></span>
                        Connexion en cours…
                    </span>
                </button>

                <div class="divider-line">
                    <span>MARKET PLACE &copy; {{ date('Y') }}</span>
                </div>

                <div class="security-badge">
                    <i class="bi bi-shield-check"></i>
                    Connexion sécurisée — chiffrement SSL
                </div>

                <div class="form-footer">
                    Développé par <a href="#">Safreco SARL</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePw() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }

        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            btn.classList.add('loading');
            btn.disabled = true;
        });
    </script>

</body>

</html>
