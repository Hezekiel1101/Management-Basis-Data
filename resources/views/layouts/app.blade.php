<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Arsenio Jaya Abadi')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --navy: #072448;
            --blue: #1D70B8;
            --blue-lt: #4A9BE0;
            --accent: #EF9F27;
            --bg: #F4F6F9;
            --surface: #FFFFFF;
            --border: #E2E8F0;
            --text: #0F294A;
            --muted: #64748B;
            --shadow: 0 8px 24px rgba(7, 36, 72, 0.06);
        }
        body {
            display: flex;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
        }
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            width: 260px;
            min-width: 260px;
            height: 100vh;
            padding: 28px 16px;
            background: var(--navy);
        }
        .sidebar-brand {
            margin-bottom: 36px;
            padding: 0 12px;
        }
        .brand-name {
            color: #fff;
            font-family: 'Inter', sans-serif;
            font-size: 26px;
            font-weight: 700;
            line-height: 1.2;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 2px;
            padding: 12px 16px;
            border-left: 2px solid transparent;
            border-radius: 9px;
            color: rgba(255, 255, 255, 0.5);
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s;
        }
        .nav-item:hover {
            background: rgba(255, 255, 255, 0.07);
            color: rgba(255, 255, 255, 0.9);
        }
        .nav-item.active {
            border-left-color: var(--blue-lt);
            background: var(--blue);
            color: #fff;
        }
        .sidebar-footer {
            margin-top: auto;
        }
        .user-box {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            padding: 10px 12px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.06);
        }
        .user-avatar {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--blue-lt);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
        }
        .user-name {
            color: #fff;
            font-size: 14px;
            font-weight: 600;
        }
        .user-role {
            color: rgba(255, 255, 255, 0.45);
            font-size: 12px;
        }
        .btn-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            gap: 8px;
            padding: 10px 12px;
            border: 0;
            border-radius: 9px;
            background: rgba(239, 68, 68, 0.12);
            color: #FCA5A5;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            text-decoration: none;
            transition: all 0.15s;
        }
        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.22);
            color: #fff;
        }
        .main {
            flex: 1;
            min-width: 0;
            display: block;
            margin-left: 260px;
            padding: 36px 40px;
            overflow-y: auto;
        }
        .topbar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 32px;
        }
        .topbar-title h1 {
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.3px;
        }
        .topbar-title p {
            margin-top: 4px;
            color: var(--muted);
            font-size: 16px;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }
        .topbar-date {
            padding: 8px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
            color: var(--muted);
            font-size: 13px;
        }
        .clock-box {
            padding: 8px 12px;
            border-radius: 8px;
            background: var(--navy);
            color: #fff;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-variant-numeric: tabular-nums;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        @media (max-width: 768px) {
            body { display: block; }
            .sidebar { display: none; }
            .main { width: 100%; margin-left: 0; padding: 20px; }
            .topbar { flex-direction: column; }
            .topbar-right { align-items: flex-start; flex-wrap: wrap; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $namaPetugas = trim((string) session('nama_petugas', 'Petugas'));
        $namaPetugas = $namaPetugas !== '' ? $namaPetugas : 'Petugas';
        $inisialPetugas = mb_strtoupper(mb_substr($namaPetugas, 0, 1, 'UTF-8'), 'UTF-8');
        $jabatanPetugas = session('role', session('jabatan', 'Admin & Petugas'));
    @endphp

    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-name">Arsenio Jaya</div>
        </div>
        <nav aria-label="Navigasi utama">
            <a href="{{ url('/dashboard') }}" class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ url('/petugas') }}" class="nav-item {{ request()->is('petugas*') ? 'active' : '' }}">Petugas</a>
            <a href="{{ url('/supplier') }}" class="nav-item {{ request()->is('supplier*') ? 'active' : '' }}">Supplier</a>
            <a href="{{ url('/customer') }}" class="nav-item {{ request()->is('customer*') ? 'active' : '' }}">Customer</a>
            <a href="{{ url('/barang') }}" class="nav-item {{ request()->is('barang*') ? 'active' : '' }}">Barang</a>
            <a href="{{ route('nota.index') }}" class="nav-item {{ request()->is('nota*') ? 'active' : '' }}">Nota</a>
            <a href="{{ url('/invoice') }}" class="nav-item {{ request()->is('invoice*') ? 'active' : '' }}">Invoice</a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-box">
                <div class="user-avatar">{{ $inisialPetugas }}</div>
                <div>
                    <div class="user-name">{{ $namaPetugas }}</div>
                    <div class="user-role">{{ $jabatanPetugas }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="topbar-title">
                <h1>@yield('page_title', 'Dashboard')</h1>
                <p>@yield('page_description')</p>
            </div>
            <div class="topbar-right">
                <div class="topbar-date" id="clockDate">{{ now()->translatedFormat('l, d F Y') }}</div>
                <div class="clock-box" id="clockTime">{{ now()->format('H:i:s') }}</div>
            </div>
        </header>

        @yield('content')
    </main>

    <script>
        function updateClock() {
            const now = new Date();
            const pad = value => String(value).padStart(2, '0');
            document.getElementById('clockTime').textContent =
                pad(now.getHours()) + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds());
            document.getElementById('clockDate').textContent =
                now.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
        }

        updateClock();
        setInterval(updateClock, 1000);
    </script>
    @stack('scripts')
</body>
</html>
