<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>SAFRECO - GSM | Connexion</title>
    <meta content="Système de gestion de stocks et de trésorerie - SAFRECO GSM" name="description">

    <!-- Favicons -->
    <link href="{{ asset('images/logo_gcm.jpeg') }}" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #0f172a;
            overflow: hidden;
        }

        /* ── LEFT PANEL ── */
        .login-left {
            position: fixed;
            left: 0;
            top: 0;
            width: 55%;
            height: 100vh;
            background: linear-gradient(135deg, #1e3a5f 0%, #0f172a 40%, #1a2744 70%, #0d2137 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Animated background orbs */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.25;
            animation: float 8s ease-in-out infinite;
        }

        .orb-1 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, #3b82f6, #1d4ed8);
            top: -100px;
            left: -80px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, #06b6d4, #0891b2);
            bottom: 60px;
            right: -60px;
            animation-delay: 3s;
        }

        .orb-3 {
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, #6366f1, #4338ca);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: 1.5s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) scale(1);
            }

            50% {
                transform: translateY(-30px) scale(1.05);
            }
        }

        .left-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 2rem;
        }

        .brand-logo {
            width: 100px;
            height: 100px;
            border-radius: 5px;
            object-fit: cover;
            border: 3px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.05);
            margin-bottom: 2rem;
        }

        .brand-title {
            font-size: 2.4rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
            margin-bottom: 0.5rem;
        }

        .brand-subtitle {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.55);
            font-weight: 400;
            max-width: 340px;
            line-height: 1.6;
            margin: 0 auto 2.5rem;
        }

        /* Stats badges */
        .stats-row {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .stat-badge {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 5px;
            padding: 0.8rem 1.4rem;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .stat-badge .stat-icon {
            font-size: 1.4rem;
            color: #60a5fa;
            display: block;
            margin-bottom: 0.3rem;
        }

        .stat-badge .stat-label {
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.5);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ── RIGHT PANEL ── */
        .login-right {
            position: fixed;
            right: 0;
            top: 0;
            width: 45%;
            height: 100vh;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
        }

        .login-form-wrapper {
            width: 100%;
            max-width: 400px;
            padding: 2.5rem 2rem;
        }

        .form-header {
            margin-bottom: 2rem;
        }

        .form-header .welcome-text {
            font-size: 0.85rem;
            font-weight: 600;
            color: #3b82f6;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 0.5rem;
        }

        .form-header h1 {
            font-size: 1.9rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin-bottom: 0.4rem;
        }

        .form-header p {
            color: #64748b;
            font-size: 0.9rem;
            font-weight: 400;
        }

        /* Form inputs */
        .form-floating-custom {
            position: relative;
            margin-bottom: 1.2rem;
        }

        .form-floating-custom label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.4rem;
            display: block;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1rem;
            pointer-events: none;
            transition: color 0.2s;
        }

        .input-with-icon input {
            width: 100%;
            padding: 0.85rem 1rem 0.85rem 2.8rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 5px;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            color: #1e293b;
            background: #ffffff;
            transition: all 0.2s ease;
            outline: none;
        }

        .input-with-icon input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .input-with-icon input:focus+.input-icon,
        .input-with-icon input:focus~.input-icon {
            color: #3b82f6;
        }

        /* Fix icon position for when it's before the input in DOM */
        .input-with-icon .input-icon {
            z-index: 2;
        }

        .input-with-icon input.is-invalid {
            border-color: #ef4444;
        }

        .input-with-icon input.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }

        /* Toggle password */
        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 0;
            font-size: 1rem;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: #3b82f6;
        }

        /* Remember me */
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .custom-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .custom-check input[type="checkbox"] {
            width: 17px;
            height: 17px;
            border-radius: 5px;
            border: 1.5px solid #cbd5e1;
            accent-color: #3b82f6;
            cursor: pointer;
        }

        .custom-check span {
            font-size: 0.85rem;
            color: #475569;
            font-weight: 500;
        }

        /* Submit button */
        .btn-login {
            width: 100%;
            padding: 0.9rem;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 0.95rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.35);
            letter-spacing: 0.2px;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.45);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Alerts */
        .alert-custom {
            border: none;
            border-radius: 5px;
            padding: 0.9rem 1rem;
            font-size: 0.85rem;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
        }

        .alert-custom.danger {
            background: #fef2f2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .alert-custom.success {
            background: #f0fdf4;
            color: #166534;
            border-left: 4px solid #22c55e;
        }

        .alert-custom .alert-icon {
            font-size: 1.1rem;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .alert-custom .btn-close-alert {
            margin-left: auto;
            background: none;
            border: none;
            font-size: 1rem;
            cursor: pointer;
            opacity: 0.5;
            padding: 0;
            color: inherit;
            flex-shrink: 0;
        }

        .alert-custom .btn-close-alert:hover {
            opacity: 1;
        }

        .invalid-text {
            font-size: 0.78rem;
            color: #ef4444;
            margin-top: 0.3rem;
            display: block;
        }

        /* Footer */
        .form-footer {
            margin-top: 2rem;
            text-align: center;
            color: #94a3b8;
            font-size: 0.8rem;
        }

        .form-footer a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin: 1.5rem 0;
            color: #cbd5e1;
            font-size: 0.78rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .login-left {
                display: none;
            }

            .login-right {
                width: 100%;
                background: linear-gradient(135deg, #0f172a, #1e3a5f);
            }

            .login-form-wrapper {
                background: white;
                border-radius: 5px;
                box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
                padding: 2.5rem;
                margin: 1.5rem;
            }
        }
    </style>
</head>

<body>

    <!-- LEFT PANEL -->
    <div class="login-left">
        <!-- Animated orbs -->
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>

        <div class="left-content">
            <img src="{{ asset('images/logo_gcm.jpeg') }}" alt="Logo SAFRECO" class="brand-logo">
            <div class="brand-title">SAFRECO GSM</div>
            <p class="brand-subtitle">
                Système intégré de gestion de stocks,<br>de ventes et de trésorerie
            </p>
            <div class="stats-row">
                <div class="stat-badge">
                    <i class="bi bi-box-seam stat-icon"></i>
                    <span class="stat-label">Stocks</span>
                </div>
                <div class="stat-badge">
                    <i class="bi bi-cart3 stat-icon"></i>
                    <span class="stat-label">Ventes</span>
                </div>
                <div class="stat-badge">
                    <i class="bi bi-wallet2 stat-icon"></i>
                    <span class="stat-label">Trésorerie</span>
                </div>
                <div class="stat-badge">
                    <i class="bi bi-graph-up-arrow stat-icon"></i>
                    <span class="stat-label">Rapports</span>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="login-right">
        <div class="login-form-wrapper">

            <div class="form-header">
                <div class="welcome-text">Bienvenue</div>
                <h1>Connexion</h1>
                <p>Accédez à votre espace de gestion</p>
            </div>

            {{-- Alerts --}}
            @if ($errors->any())
                <div class="alert-custom danger">
                    <i class="bi bi-exclamation-circle-fill alert-icon"></i>
                    <div>
                        <strong>Erreur !</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button class="btn-close-alert" onclick="this.closest('.alert-custom').remove()">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert-custom danger">
                    <i class="bi bi-exclamation-circle-fill alert-icon"></i>
                    <div><strong>Erreur !</strong> {{ session('error') }}</div>
                    <button class="btn-close-alert" onclick="this.closest('.alert-custom').remove()">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert-custom success">
                    <i class="bi bi-check-circle-fill alert-icon"></i>
                    <div><strong>Succès !</strong> {{ session('success') }}</div>
                    <button class="btn-close-alert" onclick="this.closest('.alert-custom').remove()">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            @endif

            <form method="POST" action="{{ route('login_admin') }}">
                @csrf

                {{-- Email --}}
                <div class="form-floating-custom">
                    <label for="email">Adresse e-mail</label>
                    <div class="input-with-icon">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="text" name="email" id="email" placeholder="exemple@email.com"
                            value="{{ old('email', 's-admin@gmail.com') }}" class="@error('email') is-invalid @enderror"
                            required autocomplete="email">
                    </div>
                    @error('email')
                        <span class="invalid-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-floating-custom">
                    <label for="password">Mot de passe</label>
                    <div class="input-with-icon" style="position:relative;">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" name="password" id="password" placeholder="••••••••" value="password"
                            class="@error('password') is-invalid @enderror" required autocomplete="current-password"
                            style="padding-right: 3rem;">
                        <button type="button" class="toggle-password" onclick="togglePassword()"
                            title="Afficher/Masquer">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="invalid-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                {{-- Remember me --}}
                <div class="remember-row">
                    <label class="custom-check">
                        <input type="checkbox" name="remember" value="true" id="rememberMe">
                        <span>Se souvenir de moi</span>
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Se connecter
                </button>

                <div class="divider">SAFRECO GSM &copy; {{ date('Y') }}</div>

                <div class="form-footer">
                    Développé par <a href="#">Safreco SARL</a>
                </div>

            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>

</body>

</html>
