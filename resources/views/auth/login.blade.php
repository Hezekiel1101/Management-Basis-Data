<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Arsenio Jaya Abadi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            background: #F4F6F9;
            color: #0F172A;
            font-family: 'Inter', sans-serif;
        }
        .login-card {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            width: min(920px, 100%);
            min-height: 540px;
            overflow: hidden;
            border: 1px solid #E2E8F0;
            border-radius: 24px;
            background: #fff;
            box-shadow: 0 25px 50px -12px rgba(7, 36, 72, .15);
        }
        .welcome-panel {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 52px 44px;
            background: radial-gradient(circle at 85% 100%, rgba(29, 112, 184, .42), transparent 60%), linear-gradient(145deg, #061A32, #072448 58%, #0A315A);
            color: #fff;
        }
        .brand { font: 700 22px 'Inter', sans-serif; }
        .tagline { margin-top: 6px; color: rgba(255,255,255,.55); font-size: 13px; }
        .clock { display: flex; align-items: center; gap: 12px; margin-top: 20px; color: rgba(255,255,255,.78); font-size: 13px; font-variant-numeric: tabular-nums; }
        .clock-divider { width: 1px; height: 16px; background: rgba(255,255,255,.28); }
        .features { padding: 0; list-style: none; }
        .features li { display: flex; align-items: center; gap: 12px; padding: 17px 0; border-top: 1px solid rgba(255,255,255,.13); color: rgba(255,255,255,.76); font-size: 14px; }
        .features li:last-child { border-bottom: 1px solid rgba(255,255,255,.13); }
        .features strong { color: #fff; font-weight: 600; }
        .feature-dot { flex: 0 0 9px; width: 9px; height: 9px; border-radius: 50%; box-shadow: 0 0 12px currentColor; }
        .feature-dot-green { background: #34D399; color: #34D399; }
        .feature-dot-orange { background: #FBBF24; color: #FBBF24; }
        .feature-dot-blue { background: #60A5FA; color: #60A5FA; }
        .welcome-home { color: rgba(255,255,255,.68); font-size: 13px; text-decoration: none; transition: color .2s; }
        .welcome-home:hover { color: #fff; }
        .welcome-home:focus-visible { outline: 2px solid rgba(255,255,255,.7); outline-offset: 4px; }
        .form-panel { display: flex; flex-direction: column; justify-content: center; padding: 52px 48px; }
        h1 { margin: 0; color: #072448; font: 700 25px 'Inter', sans-serif; }
        .intro { margin: 8px 0 28px; color: #64748B; font-size: 14px; font-style: italic; line-height: 1.6; }
        .alert { margin-bottom: 20px; padding: 12px 14px; border-radius: 10px; font-size: 13px; }
        .alert-error { border: 1px solid #FECACA; background: #FEF2F2; color: #B91C1C; }
        .alert-success { border: 1px solid #A7F3D0; background: #ECFDF5; color: #047857; }
        label { display: block; margin: 18px 0 8px; color: #072448; font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
        input { width: 100%; height: 48px; padding: 0 14px; border: 1px solid #E2E8F0; border-radius: 11px; background: #F8FAFC; color: #0F172A; font: inherit; outline: none; }
        input::placeholder { color: #94A3B8; }
        input:focus { border-color: #1D70B8; box-shadow: 0 0 0 4px rgba(29,112,184,.1); background: #fff; }
        .password-field { position: relative; }
        .password-field input { padding-right: 50px; }
        .password-toggle { position: absolute; top: 50%; right: 12px; display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; padding: 0; transform: translateY(-50%); border: 0; border-radius: 6px; background: transparent; color: #64748B; cursor: pointer; }
        .password-toggle:hover { background: #E2E8F0; color: #072448; }
        .password-toggle:focus-visible { outline: 2px solid #1D70B8; outline-offset: 2px; }
        .password-toggle svg { width: 18px; height: 18px; }
        .password-toggle .icon-hidden { display: none; }
        .submit { width: 100%; height: 48px; margin-top: 26px; border: 0; border-radius: 11px; background: #072448; color: #fff; font: 600 15px 'Inter', sans-serif; cursor: pointer; transition: background .2s; }
        .submit:hover { background: #0D3766; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #E2E8F0; color: #64748B; font-size: 11px; text-align: center; }
        @media (max-width: 700px) {
            body { padding: 16px; }
            .login-card { grid-template-columns: 1fr; max-width: 480px; min-height: auto; }
            .welcome-panel { min-height: 300px; padding: 32px 30px; }
            .form-panel { padding: 38px 30px; }
        }
    </style>
</head>
<body>
    <main class="login-card">
        <section class="welcome-panel">
            <div>
                <div class="brand">Arsenio Jaya Abadi</div>
                <div class="tagline">Sistem Integrasi Manajemen Internal</div>
                <div class="clock">
                    <span id="clockTime"></span>
                    <span class="clock-divider" aria-hidden="true"></span>
                    <span id="clockDate"></span>
                </div>
            </div>
            <ul class="features">
                <li><span class="feature-dot feature-dot-green" aria-hidden="true"></span><span>Otomatisasi <strong>Nota Penjualan</strong></span></li>
                <li><span class="feature-dot feature-dot-orange" aria-hidden="true"></span><span>Sinkronisasi <strong>Invoice &amp; Supplier</strong></span></li>
                <li><span class="feature-dot feature-dot-blue" aria-hidden="true"></span><span>Validasi Real-time <strong>Stok Barang</strong></span></li>
            </ul>
            <a class="welcome-home" href="{{ url('/') }}">← Kembali ke halaman utama</a>
        </section>

        <section class="form-panel">
            <h1>Selamat datang kembali</h1>
            <p class="intro">Gunakan kredensial petugas untuk mengamankan data enkripsi.</p>

            @if ($errors->any())
                <div class="alert alert-error" role="alert">{{ $errors->first() }}</div>
            @endif
            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" placeholder="Masukkan username petugas" autocomplete="username" required autofocus>

                <label for="password">Password</label>
                <div class="password-field">
                    <input id="password" name="password" type="password" placeholder="Masukkan password" autocomplete="current-password" required>
                    <button class="password-toggle" id="passwordToggle" type="button" aria-label="Tampilkan password" aria-pressed="false">
                        <svg class="password-icon" id="passwordIconShow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="password-icon icon-hidden" id="passwordIconHide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m3 3 18 18"></path>
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                            <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14.8 14.8 0 0 1-3.1 3.8"></path>
                            <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.5 10.5 0 0 0 4.1-.8"></path>
                        </svg>
                    </button>
                </div>

                <button class="submit" type="submit">Masuk &rarr;</button>
            </form>

            <div class="footer">&copy; 2026 PT. Arsenio Jaya Abadi. All Rights Reserved.</div>
        </section>
    </main>

    <script>
        function updateClock() {
            const now = new Date();
            document.getElementById('clockTime').textContent = new Intl.DateTimeFormat('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                hourCycle: 'h23',
            }).format(now);
            document.getElementById('clockDate').textContent = new Intl.DateTimeFormat('id-ID', {
                weekday: 'long',
                day: '2-digit',
                month: 'short',
                year: 'numeric',
            }).format(now);
        }
        updateClock();
        setInterval(updateClock, 1000);

        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordIconShow = document.getElementById('passwordIconShow');
        const passwordIconHide = document.getElementById('passwordIconHide');

        passwordToggle.addEventListener('click', function () {
            const isVisible = passwordInput.type === 'text';
            passwordInput.type = isVisible ? 'password' : 'text';
            passwordToggle.setAttribute('aria-pressed', String(!isVisible));
            passwordToggle.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
            passwordIconShow.classList.toggle('icon-hidden', !isVisible);
            passwordIconHide.classList.toggle('icon-hidden', isVisible);
        });
    </script>
</body>
</html>
