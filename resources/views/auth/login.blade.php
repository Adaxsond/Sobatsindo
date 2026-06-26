<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SOBATSINDO Enterprise</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --yellow:       #F5C400;
            --yellow-light: #FFF4B2;
            --yellow-dark:  #C89B00;
            --black:        #111111;
            --black-soft:   #1C1C1C;
            --white:        #FFFFFF;
            --gray-bg:      #F7F7F5;
            --gray-border:  #E4E4E0;
            --gray-text:    #6B7280;
            --gray-hint:    #B0B0A8;
            --radius-input: 10px;
            --radius-card:  20px;
            --shadow-card:  0 2px 8px rgba(0,0,0,0.06), 0 12px 40px rgba(0,0,0,0.09);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--gray-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Dot pattern background */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: radial-gradient(circle, #CFCFCA 1px, transparent 1px);
            background-size: 26px 26px;
            opacity: 0.5;
            pointer-events: none;
        }

        /* Subtle yellow glow top-right */
        body::after {
            content: '';
            position: fixed;
            top: -100px; right: -100px;
            width: 420px; height: 420px;
            background: radial-gradient(circle, rgba(245,196,0,0.13) 0%, transparent 65%);
            border-radius: 50%;
            pointer-events: none;
        }

        /* ── Card wrapper ── */
        .login-wrapper {
            position: relative; z-index: 10;
            width: 100%; max-width: 440px;
            padding: 20px;
            animation: fadeUp .6s cubic-bezier(.22,1,.36,1) both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-card {
            background: var(--white);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.05);
        }

        /* ── Header ── */
        .card-header {
            background: var(--black);
            padding: 28px 36px 26px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* Yellow top stripe */
        .card-header::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: var(--yellow);
        }

        /* Subtle yellow radial glow inside header */
        .card-header::after {
            content: '';
            position: absolute;
            bottom: -60px; left: 50%;
            transform: translateX(-50%);
            width: 300px; height: 160px;
            background: radial-gradient(ellipse, rgba(245,196,0,0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        /* Logo row */
        .logo-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin-bottom: 22px;
            position: relative; z-index: 1;
        }

        .logo-img {
            width: 52px; height: 52px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .logo-divider {
            width: 1px; height: 38px;
            background: rgba(255,255,255,0.15);
            flex-shrink: 0;
        }

        .logo-text { text-align: left; }

        .logo-uni {
            font-size: 11px; font-weight: 700;
            color: var(--yellow);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            line-height: 1.3;
        }

        .logo-est {
            font-size: 9px; font-weight: 400;
            color: rgba(255,255,255,0.35);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-top: 3px;
        }

        /* Brand */
        .brand-row { position: relative; z-index: 1; }

        .brand-name {
            font-size: 32px; font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--white);
            line-height: 1;
        }
        .brand-name span { color: var(--yellow); }

        .brand-tagline-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }
        .brand-tagline-row::before,
        .brand-tagline-row::after {
            content: '';
            height: 1px; flex: 1; max-width: 36px;
            background: rgba(255,255,255,0.14);
        }
        .brand-tagline {
            font-size: 9.5px; font-weight: 400;
            color: rgba(255,255,255,0.38);
            letter-spacing: 0.11em;
            text-transform: uppercase;
        }

        /* ── Body ── */
        .card-body { padding: 30px 36px 26px; }

        .section-title {
            font-size: 15px; font-weight: 600;
            color: var(--black);
            text-align: center;
            margin-bottom: 24px;
        }

        /* Alert */
        .alert-danger {
            background: #FFF0F0;
            border: 1px solid #FECACA;
            border-left: 3.5px solid #EF4444;
            border-radius: var(--radius-input);
            color: #B91C1C;
            font-size: 12px; font-weight: 500;
            padding: 10px 14px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 8px;
        }

        /* Form group */
        .form-group { margin-bottom: 16px; }

        .form-label {
            display: block;
            font-size: 10.5px; font-weight: 600;
            color: var(--gray-text);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        /* Input field */
        .field-wrap {
            display: flex; align-items: stretch;
            background: var(--gray-bg);
            border: 1.5px solid var(--gray-border);
            border-radius: var(--radius-input);
            overflow: hidden;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        .field-wrap:focus-within {
            background: var(--white);
            border-color: var(--yellow);
            box-shadow: 0 0 0 4px rgba(245,196,0,0.13);
        }

        .field-icon {
            width: 46px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 15px;
            color: var(--gray-hint);
            transition: color .2s;
        }
        .field-wrap:focus-within .field-icon { color: var(--yellow-dark); }
        .field-icon .bi-whatsapp { color: #25D366; }
        .field-wrap:focus-within .field-icon .bi-whatsapp { color: #16A34A; }

        .field-sep {
            width: 1px;
            background: var(--gray-border);
            flex-shrink: 0; margin: 9px 0;
            transition: background .2s;
        }
        .field-wrap:focus-within .field-sep { background: #F0D878; }

        .form-control {
            flex: 1; min-width: 0;
            background: transparent; border: none; outline: none;
            font-family: 'Poppins', sans-serif;
            font-size: 13px; font-weight: 400;
            color: var(--black);
            padding: 13px 12px;
        }
        .form-control::placeholder { color: var(--gray-hint); }

        .btn-eye {
            background: transparent; border: none; cursor: pointer;
            width: 44px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            color: var(--gray-hint); font-size: 15px;
            transition: color .2s;
        }
        .btn-eye:hover { color: var(--gray-text); }

        /* Remember me */
        .remember-row {
            display: flex; align-items: center;
            gap: 9px; margin: 8px 0 24px;
        }

        .custom-check {
            position: relative; width: 17px; height: 17px;
            flex-shrink: 0; cursor: pointer;
        }
        .custom-check input[type="checkbox"] {
            position: absolute; inset: 0; opacity: 0;
            cursor: pointer; width: 100%; height: 100%; margin: 0;
        }
        .check-box {
            position: absolute; inset: 0;
            border: 1.5px solid var(--gray-border);
            border-radius: 5px; background: var(--gray-bg);
            transition: all .18s ease; pointer-events: none;
        }
        .custom-check input:checked ~ .check-box {
            background: var(--yellow); border-color: var(--yellow-dark);
        }
        .check-box::after {
            content: ''; position: absolute;
            left: 4px; top: 1.5px;
            width: 5px; height: 9px;
            border: 2px solid var(--black);
            border-top: none; border-left: none;
            transform: rotate(45deg) scaleY(0);
            transform-origin: bottom; transition: transform .15s ease;
        }
        .custom-check input:checked ~ .check-box::after { transform: rotate(45deg) scaleY(1); }

        .remember-label {
            font-size: 12px; font-weight: 500;
            color: var(--gray-text); cursor: pointer; user-select: none;
        }

        /* Submit button */
        .btn-submit {
            width: 100%;
            display: flex; align-items: center; justify-content: center; gap: 9px;
            background: var(--black);
            color: var(--white);
            border: none; border-radius: var(--radius-input);
            padding: 14px 20px;
            font-family: 'Poppins', sans-serif;
            font-size: 12.5px; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease;
            position: relative; overflow: hidden;
        }

        /* Yellow shimmer overlay */
        .btn-submit::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(120deg, transparent 30%, rgba(245,196,0,0.18) 50%, transparent 70%);
            pointer-events: none;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.22);
        }
        .btn-submit:active { transform: translateY(0); }

        .btn-icon {
            background: rgba(245,196,0,0.18);
            border: 1px solid rgba(245,196,0,0.3);
            width: 24px; height: 24px; border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; color: var(--yellow);
            flex-shrink: 0;
        }

        /* Footer */
        .card-footer {
            padding: 13px 36px 15px;
            background: #FAFAF8;
            border-top: 1px solid var(--gray-border);
            text-align: center;
        }
        .card-footer small {
            font-size: 10.5px; font-weight: 400;
            color: var(--gray-hint);
            letter-spacing: 0.03em;
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">

            <!-- ── Header ── -->
            <div class="card-header">

                <!-- Logo + University name -->
                <div class="logo-row">
                    <img src="{{ asset('images/Logousindo.png') }}"
                         alt="Logo Universitas Sehati Indonesia"
                         class="logo-img">

                    <div class="logo-divider"></div>

                    <div class="logo-text">
                        <div class="logo-uni">Universitas Sehati Indonesia</div>
                        <div class="logo-est">Est. 2026</div>
                    </div>
                </div>

                <!-- App brand -->
                <div class="brand-row">
                    <div class="brand-name">SOBAT<span>SINDO</span></div>
                    <div class="brand-tagline-row">
                        <span class="brand-tagline">Sistem HRIS &amp; Penggajian Universitas</span>
                    </div>
                </div>

            </div>

            <!-- ── Body ── -->
            <div class="card-body">
                <div class="section-title">Masuk ke Akun Anda</div>

                @if($errors->any())
                    <div class="alert-danger">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <!-- WhatsApp -->
                    <div class="form-group">
                        <label class="form-label">Nomor WhatsApp</label>
                        <div class="field-wrap">
                            <div class="field-icon"><i class="bi bi-whatsapp"></i></div>
                            <div class="field-sep"></div>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone') }}"
                                   placeholder="Contoh: 081111111111"
                                   required autofocus>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="field-wrap">
                            <div class="field-icon"><i class="bi bi-lock-fill"></i></div>
                            <div class="field-sep"></div>
                            <input type="password" name="password" id="login_password" class="form-control"
                                   placeholder="Masukkan password Anda" required>
                            <button class="btn-eye" type="button" onclick="toggleLoginPassword()">
                                <i class="bi bi-eye-slash" id="icon_login_password"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember me -->
                    <div class="remember-row">
                        <label class="custom-check">
                            <input type="checkbox" name="remember" id="remember">
                            <span class="check-box"></span>
                        </label>
                        <label class="remember-label" for="remember">Ingat Saya</label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-submit">
                        Masuk Sistem
                        <span class="btn-icon"><i class="bi bi-arrow-right"></i></span>
                    </button>

                </form>
            </div>

            <!-- ── Footer ── -->
            <div class="card-footer">
                <small>&copy; 2026 Universitas Sehati Indonesia. All rights reserved.</small>
            </div>

        </div>
    </div>

    <script>
        function toggleLoginPassword() {
            const input = document.getElementById('login_password');
            const icon  = document.getElementById('icon_login_password');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            }
        }
    </script>
</body>
</html>