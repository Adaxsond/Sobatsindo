<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SobatSindo v3 - Enterprise</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-bg:     #0D0D0D;
            --sidebar-w:      265px;
            --yellow:         #F5C400;
            --yellow-hover:   #FFD84D;
            --yellow-dim:     rgba(245,196,0,0.12);
            --text-muted-s:   rgba(255,255,255,0.35);
            --text-nav:       rgba(255,255,255,0.55);
            --border-s:       rgba(255,255,255,0.07);
            --page-bg:        #F6F6F4;
            --card-bg:        #FFFFFF;
            --text-dark:      #111111;
            --text-secondary: #6B7280;
            --radius-nav:     10px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--page-bg);
            color: var(--text-dark);
            overflow-x: hidden;
            margin: 0;
        }

        /* ══════════════════════════════
           SIDEBAR
        ══════════════════════════════ */
        .sidebar {
            height: 100vh;
            width: var(--sidebar-w);
            position: fixed; top: 0; left: 0;
            background: var(--sidebar-bg);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s cubic-bezier(.4,0,.2,1);
            border-right: 1px solid var(--border-s);
        }
        .sidebar.hide-sidebar { transform: translateX(calc(var(--sidebar-w) * -1)); }

        /* Brand area */
        .sidebar-brand {
            padding: 16px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            flex-shrink: 0;
        }

        .brand-inner {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 45px;
            height: 45px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand-texts {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-name {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.3px;
        }
        .brand-name span { color: #FAC765; }

        .brand-sub {
            font-size: 11px;
            color: #aaa;
            margin-top: 2px;
            display: block;
        }

        /* Scrollable nav area */
        .sidebar-menu-container {
            flex: 1;
            overflow-y: auto; overflow-x: hidden;
            padding: 14px 12px;
        }
        .sidebar-menu-container::-webkit-scrollbar { width: 4px; }
        .sidebar-menu-container::-webkit-scrollbar-track { background: transparent; }
        .sidebar-menu-container::-webkit-scrollbar-thumb { background: #2a2a2a; border-radius: 10px; }
        .sidebar-menu-container::-webkit-scrollbar-thumb:hover { background: #3a3a3a; }

        /* Section label */
        .nav-section-label {
            font-size: 9.5px; font-weight: 700;
            color: var(--text-muted-s);
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 16px 10px 7px;
        }
        .nav-section-label:first-child { padding-top: 4px; }

        /* Nav link */
        .sidebar .nav-link {
            display: flex; align-items: center; gap: 10px;
            color: var(--text-nav);
            padding: 10px 12px;
            font-size: 13px; font-weight: 500;
            border-radius: var(--radius-nav);
            margin-bottom: 2px;
            transition: background 0.18s, color 0.18s, padding-left 0.18s;
            border: none;
            text-decoration: none;
        }
        .sidebar .nav-link i {
            font-size: 15px; width: 20px;
            text-align: center; flex-shrink: 0;
            opacity: 0.75; transition: opacity 0.18s;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.06);
        }
        .sidebar .nav-link:hover i { opacity: 1; }
        .sidebar .nav-link.active {
            color: #000 !important;
            background: var(--yellow) !important;
            font-weight: 600;
        }
        .sidebar .nav-link.active i { opacity: 1; color: #000 !important; }

        /* Logout area */
        .sidebar-footer {
            flex-shrink: 0;
            padding: 14px 16px;
            border-top: 1px solid var(--border-s);
        }
        .btn-logout {
            width: 100%;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 10px 16px;
            border-radius: var(--radius-nav);
            border: 1px solid rgba(255,255,255,0.12);
            background: transparent;
            color: rgba(255,255,255,0.55);
            font-family: 'Poppins', sans-serif;
            font-size: 12px; font-weight: 600;
            letter-spacing: 0.04em;
            cursor: pointer;
            transition: background 0.18s, color 0.18s, border-color 0.18s;
        }
        .btn-logout:hover {
            background: rgba(239,68,68,0.1);
            border-color: rgba(239,68,68,0.3);
            color: #FCA5A5;
        }
        .btn-logout i { font-size: 14px; }

        /* ══════════════════════════════
           OVERLAY (Mobile)
        ══════════════════════════════ */
        .sidebar-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.55);
            z-index: 999;
            transition: opacity 0.3s;
        }
        .sidebar-overlay.active { display: block; }

        /* ══════════════════════════════
           MAIN CONTENT
        ══════════════════════════════ */
        .main-content {
            margin-left: var(--sidebar-w);
            padding: 0;
            min-height: 100vh;
            transition: margin-left 0.3s cubic-bezier(.4,0,.2,1);
        }
        .main-content.expand-content { margin-left: 0; }

        /* Guest layout */
        .layout-tamu .main-content {
            margin-left: 0 !important;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            width: 100%;
        }

        /* Top bar */
        .topbar {
            position: sticky; top: 0;
            z-index: 100;
            background: rgba(246,246,244,0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid #E8E8E4;
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-left { display: flex; align-items: center; gap: 14px; }

        .btn-toggle-sidebar {
            width: 36px; height: 36px;
            border-radius: 9px;
            border: 1px solid #E4E4E0;
            background: #fff;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: var(--text-secondary);
            font-size: 18px;
            transition: background 0.15s, border-color 0.15s, color 0.15s;
            flex-shrink: 0;
        }
        .btn-toggle-sidebar:hover {
            background: var(--yellow);
            border-color: var(--yellow);
            color: #000;
        }

        .topbar-greeting {
            font-size: 14.5px; font-weight: 600;
            color: var(--text-dark);
        }
        .topbar-greeting span { color: #B8860B; }

        /* Page content wrapper */
        .page-body {
            padding: 28px 32px;
        }

        /* Card */
        .card {
            border: 1px solid #EAEBE6;
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 12px rgba(0,0,0,0.03);
            background: var(--card-bg);
        }

        /* ── Icon color helpers ── */
        .ic-warn  { color: #F59E0B; }
        .ic-green { color: #22C55E; }
        .ic-info  { color: #38BDF8; }

        /* ══════════════════════════════
           RESPONSIVE
        ══════════════════════════════ */
        @media (max-width: 992px) {
            .topbar { padding: 12px 20px; }
            .page-body { padding: 20px; }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(calc(var(--sidebar-w) * -1));
                z-index: 1050;
            }
            .sidebar.show-sidebar { transform: translateX(0); }
            .main-content { margin-left: 0 !important; }
            .main-content.expand-content { margin-left: 0 !important; }
            .topbar { padding: 10px 16px; }
            .topbar-greeting { font-size: 13px; }
            .page-body { padding: 14px 12px; }
        }

        @media (max-width: 480px) {
            :root { --sidebar-w: 240px; }
            .topbar-greeting { font-size: 12px; }
            .brand-name { font-size: 14px; }
            .brand-sub { font-size: 10px; }
        }
    </style>
</head>
<body class="@guest layout-tamu @endguest">

    @auth
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
    @endauth

    @auth
    <div class="sidebar" id="sidebar">

        {{-- Brand --}}
        <div class="sidebar-brand">
            <div class="brand-inner">
                <img src="{{ asset('images/logousindo.png') }}" class="brand-logo" alt="Logo USINDO">
                <div class="brand-texts">
                    <div class="brand-name">SOBAT<span>SINDO</span></div>
                    <span class="brand-sub">Enterprise Payroll System</span>
                </div>
            </div>
        </div>

        {{-- Scrollable menu --}}
        <div class="sidebar-menu-container">
            <nav class="nav flex-column">

                {{-- MENU PEGAWAI (Semua Role) --}}
                <div class="nav-section-label">Menu Pegawai</div>
                <a class="nav-link {{ request()->routeIs('employee.dashboard') || request()->is('dashboard') ? 'active' : '' }}"
                   href="{{ route('employee.dashboard') ?? '/dashboard' }}">
                    <i class="bi bi-house-door"></i> Dashboard Utama
                </a>
                <a class="nav-link {{ request()->routeIs('employee.history') ? 'active' : '' }}"
                   href="{{ route('employee.history') ?? '#' }}">
                    <i class="bi bi-clock-history"></i> Riwayat Pengajuan
                </a>
                <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}"
                   href="{{ route('profile') ?? '/profile' }}">
                    <i class="bi bi-person-circle"></i> Profil Saya
                </a>

                {{-- ── MENU HRD / KEPEGAWAIAN (Role 2 & 8) ── --}}
                @if(in_array(Auth::user()->role_id, [2, 8]))
                    <div class="nav-section-label">Admin Kepegawaian</div>
                    
                    <a class="nav-link {{ request()->routeIs('admin.employees*') ? 'active' : '' }}"
                       href="{{ route('admin.employees') }}">
                        <i class="bi bi-people-fill ic-warn"></i> 
                        <span>Manajemen Pegawai</span>
                    </a>

                    <a class="nav-link {{ request()->routeIs('admin.attendance') ? 'active' : '' }}"
                       href="{{ route('admin.attendance') }}">
                        <i class="bi bi-camera-video ic-warn"></i> Validasi Absensi
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.leave') ? 'active' : '' }}"
                       href="{{ route('admin.leave') }}">
                        <i class="bi bi-calendar-check ic-warn"></i> Validasi Cuti
                    </a>

                    <a class="nav-link {{ request()->routeIs('admin.matkul*') ? 'active' : '' }}" 
                       href="{{ route('admin.matkul') }}">
                        <i class="bi bi-journal-bookmark-fill ic-warn"></i> Data Mata Kuliah
                    </a>
                @endif

                {{-- ── MENU KEUANGAN & IT (Role 1 & 8) ── --}}
                @if(in_array(Auth::user()->role_id, [1, 8]))
                    <div class="nav-section-label">Admin Keuangan</div>

                    @if(Auth::user()->role_id == 1)
                    <a class="nav-link {{ request()->routeIs('admin.employees*') ? 'active' : '' }}"
                       href="{{ route('admin.employees') }}">
                        <i class="bi bi-person-badge ic-green"></i> Daftar Pegawai
                    </a>
                    @endif

                    <a class="nav-link {{ request()->routeIs('admin.komponen*') ? 'active' : '' }}" 
                        href="{{ route('admin.komponen') }}">
                         <i class="bi bi-cash-coin ic-green"></i> Tarif & Tunjangan
                     </a>

                    <a class="nav-link {{ request()->routeIs('admin.payroll*') ? 'active' : '' }}"
                       href="{{ route('admin.payroll') }}">
                        <i class="bi bi-calculator ic-green"></i> Mesin Penggajian
                    </a>
                    <a class="nav-link {{ request()->routeIs('export.csv*') ? 'active' : '' }}"
                       href="{{ route('export.csv') }}">
                        <i class="bi bi-bank ic-green"></i> Export Rekapan
                    </a>
                @endif

                {{-- MENU PIMPINAN (Role 3, 4, 8) --}}
                @if(in_array(Auth::user()->role_id, [3, 4, 8]))
                    <div class="nav-section-label">Menu Pimpinan</div>
                    <a class="nav-link {{ request()->routeIs('pimpinan.approval') ? 'active' : '' }}"
                       href="{{ route('pimpinan.approval') ?? '#' }}">
                        <i class="bi bi-check-square ic-info"></i> Persetujuan Pencairan
                    </a>
                @endif

                {{-- ── MENU ADMIN IT (Fitur Revisi, Misalnya Role 9 & 8) ── --}}
                @if(in_array(Auth::user()->role_id, [9, 8]))
                    <div class="nav-section-label">Admin IT</div>
                    <a class="nav-link {{ request()->routeIs('admin.it.settings*') ? 'active' : '' }}"
                       href="{{ route('admin.it.settings') ?? '#' }}">
                        <i class="bi bi-router-fill" style="color: #A78BFA;"></i> Pengaturan Jaringan
                    </a>
                @endif

            </nav>
        </div>

        {{-- Logout --}}
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-left"></i> Keluar Sistem
                </button>
            </form>
        </div>

    </div>
    @endauth

    <div class="main-content" id="mainContent">

        @auth
        <div class="topbar">
            <div class="topbar-left">
                <button class="btn-toggle-sidebar" onclick="toggleSidebar()" title="Sembunyikan/Tampilkan Menu">
                    <i class="bi bi-list"></i>
                </button>
                <div class="topbar-greeting">
                    Halo, <span>{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
        @endauth

        <div class="page-body">
            <div style="max-width: 1200px; width: 100%; margin: 0 auto;">
                @yield('content')
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function isMobile() {
            return window.innerWidth <= 768;
        }

        function toggleSidebar() {
            const sidebar  = document.getElementById('sidebar');
            const overlay  = document.getElementById('sidebarOverlay');
            const main     = document.getElementById('mainContent');

            if (isMobile()) {
                // Mobile: geser sidebar masuk/keluar + tampilkan overlay
                sidebar.classList.toggle('show-sidebar');
                overlay.classList.toggle('active');
            } else {
                // Desktop: geser sidebar & dorong konten
                sidebar.classList.toggle('hide-sidebar');
                main.classList.toggle('expand-content');
            }
        }

        function closeSidebar() {
            // Dipanggil saat overlay diklik (mobile only)
            document.getElementById('sidebar').classList.remove('show-sidebar');
            document.getElementById('sidebarOverlay').classList.remove('active');
        }

        // Saat resize dari mobile ke desktop, bersihkan class mobile agar sidebar normal
        window.addEventListener('resize', function () {
            if (!isMobile()) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                if (sidebar) {
                    sidebar.classList.remove('show-sidebar');
                    overlay.classList.remove('active');
                }
            }
        });
    </script>
</body>
</html>