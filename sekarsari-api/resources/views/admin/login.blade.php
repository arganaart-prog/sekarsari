<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sekarsari Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #AA617C;
            --primary-dark: #812940;
            --soft-primary: #fff1f4;
            --text-main: #2c1e21;
            --text-muted: #8c7a7e;
            --border: #f0e6e8;
            --bg: #faf7f8;
            --white: #ffffff;
            --success: #2e7d32;
            --danger: #c62828;
            --shadow: 0 24px 70px rgba(139, 58, 90, 0.06);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Outfit", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text-main);
            background:
                radial-gradient(circle at top left, rgba(170, 97, 124, 0.12), transparent 34%),
                radial-gradient(circle at bottom right, rgba(212, 175, 55, 0.08), transparent 30%),
                var(--bg);
        }

        .auth-page {
            min-height: 100vh;
            min-height: 100svh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(1rem, 3vw, 2.5rem);
        }

        .auth-shell {
            width: min(100%, 980px);
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            overflow: hidden;
            border: 1px solid rgba(229, 231, 235, 0.9);
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.86);
            box-shadow: var(--shadow);
            backdrop-filter: blur(14px);
        }

        .brand-panel {
            position: relative;
            min-height: 560px;
            padding: clamp(2rem, 4vw, 3rem);
            color: #ffffff;
            background:
                linear-gradient(135deg, rgba(170, 97, 124, 0.95), rgba(129, 41, 64, 0.95)),
                url("data:image/svg+xml,%3Csvg width='500' height='500' viewBox='0 0 500 500' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='rgba(255,255,255,.16)' stroke-width='1'%3E%3Cpath d='M0 80h500M0 160h500M0 240h500M0 320h500M0 400h500M80 0v500M160 0v500M240 0v500M320 0v500M400 0v500'/%3E%3C/g%3E%3C/svg%3E");
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand-panel::after {
            content: "";
            position: absolute;
            right: -90px;
            bottom: -90px;
            width: 260px;
            height: 260px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.10);
        }

        .brand-badge {
            width: fit-content;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.55rem 0.85rem;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            font-size: 0.88rem;
            font-weight: 600;
        }

        .brand-content {
            position: relative;
            z-index: 1;
            max-width: 420px;
        }

        .brand-icon {
            width: 64px;
            height: 64px;
            display: grid;
            place-items: center;
            margin-bottom: 1.25rem;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.16);
            font-size: 2rem;
        }

        .brand-title {
            margin: 0 0 1rem;
            font-size: clamp(2rem, 4vw, 3.2rem);
            line-height: 1.05;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .brand-desc {
            margin: 0;
            color: rgba(255, 255, 255, 0.78);
            font-size: 1rem;
            line-height: 1.7;
        }

        .brand-points {
            position: relative;
            z-index: 1;
            display: grid;
            gap: 0.75rem;
            margin-top: 2rem;
        }

        .brand-point {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.95rem;
        }

        .brand-point span {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            font-size: 0.8rem;
        }

        .login-panel {
            padding: clamp(1.5rem, 4vw, 3rem);
            display: flex;
            align-items: center;
            background: var(--white);
        }

        .login-inner {
            width: 100%;
            max-width: 430px;
            margin-inline: auto;
        }

        .mobile-brand {
            display: none;
            margin-bottom: 1.5rem;
        }

        .mobile-logo {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            margin-bottom: 0.75rem;
            border-radius: 18px;
            background: var(--soft-primary);
            color: var(--primary);
            font-size: 1.7rem;
        }

        .login-title {
            margin: 0;
            font-size: clamp(1.65rem, 4vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .login-subtitle {
            margin: 0.5rem 0 1.75rem;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .alert {
            border: 0;
            border-radius: 16px;
            padding: 0.95rem 1rem;
            font-size: 0.92rem;
        }

        .alert-danger {
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .alert-success {
            color: #065f46;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
        }

        .form-group {
            margin-bottom: 1.15rem;
        }

        .form-label {
            margin-bottom: 0.55rem;
            color: #374151;
            font-size: 0.92rem;
            font-weight: 700;
        }

        .form-control {
            min-height: 52px;
            padding: 0.85rem 1rem;
            border: 1px solid var(--border);
            border-radius: 16px;
            color: var(--text-main);
            background: #ffffff;
            box-shadow: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.10);
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap .form-control {
            padding-right: 5.2rem;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 0.7rem;
            transform: translateY(-50%);
            border: 0;
            border-radius: 999px;
            padding: 0.45rem 0.7rem;
            color: var(--primary);
            background: var(--soft-primary);
            font-size: 0.82rem;
            font-weight: 700;
        }

        .password-toggle:hover {
            background: #ebe4ff;
        }

        .form-check {
            margin: 1.25rem 0;
        }

        .form-check-input {
            border-color: #cbd5e1;
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-label {
            color: var(--text-muted);
            font-size: 0.94rem;
        }

        .btn-login {
            width: 100%;
            min-height: 54px;
            border: 0;
            border-radius: 16px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            font-weight: 800;
            box-shadow: 0 14px 30px rgba(124, 58, 237, 0.24);
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 36px rgba(124, 58, 237, 0.28);
        }

        .btn-login:disabled {
            opacity: 0.75;
            transform: none;
            cursor: not-allowed;
        }

        .login-footer {
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--border);
            color: var(--text-muted);
            font-size: 0.88rem;
            text-align: center;
        }

        @media (max-width: 900px) {
            .auth-shell {
                grid-template-columns: 1fr;
                max-width: 520px;
                border-radius: 24px;
            }

            .brand-panel {
                display: none;
            }

            .login-panel {
                padding: 2rem;
            }

            .mobile-brand {
                display: block;
            }
        }

        @media (max-width: 480px) {
            .auth-page {
                align-items: stretch;
                padding: 0.85rem;
            }

            .auth-shell {
                border-radius: 22px;
            }

            .login-panel {
                padding: 1.35rem;
            }

            .login-subtitle {
                margin-bottom: 1.35rem;
                font-size: 0.95rem;
            }

            .form-control,
            .btn-login {
                min-height: 50px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body>
    <main class="auth-page">
        <section class="auth-shell">
            <aside class="brand-panel">
                <div class="brand-badge">
                    <span>●</span>
                    Admin Area
                </div>

                <div class="brand-content">
                    <div class="brand-icon">✿</div>
                    <h1 class="brand-title">Sekarsari Florist</h1>
                    <p class="brand-desc">
                        Kelola produk, pesanan, kategori, dan konten toko dari satu halaman admin yang sederhana dan ringan.
                    </p>
                </div>

                <div class="brand-points">
                    <div class="brand-point">
                        <span>✓</span>
                        Tampilan ringan untuk kerja harian admin
                    </div>
                    <div class="brand-point">
                        <span>✓</span>
                        Responsive untuk laptop, tablet, dan mobile
                    </div>
                    <div class="brand-point">
                        <span>✓</span>
                        Fokus ke fungsi, bukan animasi berlebihan
                    </div>
                </div>
            </aside>

            <section class="login-panel">
                <div class="login-inner">
                    <div class="mobile-brand">
                        <div class="mobile-logo">✿</div>
                        <h1 class="login-title">Sekarsari Florist</h1>
                        <p class="login-subtitle">
                            Masuk ke dashboard admin untuk mengelola toko.
                        </p>
                    </div>

                    <div class="d-none d-lg-block">
                        <h2 class="login-title">Masuk Admin</h2>
                        <p class="login-subtitle">
                            Gunakan akun administrator untuk mengakses dashboard toko.
                        </p>
                    </div>

                    @if ($errors->has('login_error'))
                        <div class="alert alert-danger">
                            <strong>Login gagal.</strong><br>
                            {{ $errors->first('login_error') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            <strong>Berhasil.</strong><br>
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.submit') }}" id="loginForm">
                        @csrf

                        <div class="form-group">
                            <label class="form-label" for="email">Email Administrator</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                                placeholder="admin@sekarsariflorist.com"
                                required
                                value="{{ old('email') }}"
                                autocomplete="email"
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="passwordField">Password</label>
                            <div class="password-wrap">
                                <input
                                    type="password"
                                    name="password"
                                    id="passwordField"
                                    class="form-control"
                                    placeholder="Masukkan password"
                                    required
                                    autocomplete="current-password"
                                >
                                <button type="button" class="password-toggle" id="passwordToggle">
                                    Lihat
                                </button>
                            </div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">
                                Ingat saya di perangkat ini
                            </label>
                        </div>

                        <button type="submit" class="btn-login" id="loginButton">
                            Masuk ke Dashboard
                        </button>
                    </form>

                    <div class="login-footer">
                        Area terproteksi untuk pengelolaan toko.
                    </div>
                </div>
            </section>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordToggle = document.getElementById('passwordToggle');
            const passwordField = document.getElementById('passwordField');
            const loginForm = document.getElementById('loginForm');
            const loginButton = document.getElementById('loginButton');
            const emailField = document.getElementById('email');

            if (passwordToggle && passwordField) {
                passwordToggle.addEventListener('click', function () {
                    const isPassword = passwordField.type === 'password';
                    passwordField.type = isPassword ? 'text' : 'password';
                    passwordToggle.textContent = isPassword ? 'Tutup' : 'Lihat';
                });
            }

            if (loginForm && loginButton) {
                loginForm.addEventListener('submit', function () {
                    loginButton.disabled = true;
                    loginButton.textContent = 'Memproses...';
                });
            }

            if (emailField && !emailField.value) {
                emailField.focus();
            }
        });
    </script>
</body>
</html>