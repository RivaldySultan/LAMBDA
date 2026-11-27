<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAMBDA - BPS Kota Sukabumi</title>
    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; height: 100vh; background-color: #f1f5f9; overflow: hidden; }
        
        /* Sidebar Styling (Navy Slate Dark) */
        .sidebar {
            width: 260px;
            background-color: #1e293b;
            color: #cbd5e1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100vh;
            border-right: 1px solid #334155;
            flex-shrink: 0;
        }
        .sidebar-top { overflow-y: auto; flex: 1; }
        .sidebar-brand {
            padding: 24px;
            border-bottom: 1px solid #334155;
        }
        .sidebar-brand h2 { color: white; font-size: 1.4rem; font-weight: 700; letter-spacing: 1px; }
        .sidebar-brand p { color: #94a3b8; font-size: 0.75rem; margin-top: 4px; }
        
        .sidebar-menu { padding: 18px 0; }
        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .menu-item svg { width: 18px; height: 18px; flex-shrink: 0; }
        .menu-item:hover {
            background-color: #334155;
            color: white;
        }
        .menu-item.active {
            background-color: #334155;
            color: white;
            border-left-color: #3b82f6;
            font-weight: 600;
        }
        
        /* Footer Sidebar (Logo BPS) */
        .sidebar-footer {
            padding: 18px;
            border-top: 1px solid #334155;
            text-align: center;
        }
        .sidebar-footer img { width: 44px; height: auto; margin-bottom: 8px; display: inline-block; }
        .sidebar-footer p { font-size: 0.7rem; color: #94a3b8; font-weight: 600; line-height: 1.3; }

        /* Main Wrapper */
        .main-wrapper { flex: 1; display: flex; flex-direction: column; overflow: hidden; min-width: 0; }
        
        /* Header Styling */
        .header {
            height: 68px;
            background-color: #1e293b;
            border-bottom: 1px solid #334155;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            color: white;
            flex-shrink: 0;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .header-title { font-size: 1.15rem; font-weight: 600; letter-spacing: 0.3px; }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .user-tag {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            text-align: right;
        }
        .user-name { font-size: 0.88rem; font-weight: 600; color: #f8fafc; }
        .user-role { font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; }

        .btn-logout {
            background-color: #ef4444;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.82rem;
            cursor: pointer;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .btn-logout:hover { background-color: #dc2626; }
        .btn-logout svg { width: 15px; height: 15px; }
        
        .content { padding: 32px; overflow-y: auto; flex: 1; background-color: #f8fafc; }

        /* Flash Message Alerts */
        .alert-flash {
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 0.88rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .alert-flash-success {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }
        .alert-flash-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 1px solid #475569;
            border-radius: 8px;
            background: #334155;
            color: white;
            cursor: pointer;
        }
        .menu-toggle svg { width: 21px; height: 21px; }
        .sidebar-backdrop { display: none; }

        @media screen and (max-width: 760px) {
            body { height: 100vh; height: 100dvh; }

            .sidebar {
                position: fixed;
                z-index: 1100;
                top: 0;
                bottom: 0;
                left: 0;
                width: min(280px, 85vw);
                height: 100vh;
                height: 100dvh;
                transform: translateX(-100%);
                transition: transform 0.2s ease;
            }
            body.sidebar-open { overflow: hidden; }
            body.sidebar-open .sidebar { transform: translateX(0); }
            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                z-index: 1090;
                border: 0;
                background: rgba(15, 23, 42, 0.55);
            }
            body.sidebar-open .sidebar-backdrop { display: block; }

            .main-wrapper { width: 100%; }
            .header {
                min-height: 64px;
                height: auto;
                padding: 10px 14px;
                gap: 10px;
            }
            .header-left { gap: 9px; min-width: 0; }
            .menu-toggle { display: inline-flex; flex-shrink: 0; }
            .header-title { font-size: 0.95rem; }
            .header-right { gap: 10px; min-width: 0; }
            .user-tag { max-width: 34vw; }
            .user-name, .user-role {
                max-width: 100%;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
            .btn-logout { padding: 8px 10px; white-space: nowrap; }
            .content { padding: 20px 14px; }
            .content .top-cards { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
            .content .info-grid { grid-template-columns: 1fr !important; }
            .content table {
                display: block;
                width: 100%;
                max-width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .content th, .content td { white-space: nowrap; }
            .modal-backdrop { padding: 12px; }
            .modal-card { padding: 20px; }
            .content .form-grid-2 { grid-template-columns: 1fr; gap: 0; }
        }

        @media screen and (max-width: 420px) {
            .header { padding: 9px 10px; gap: 6px; }
            .header-left { gap: 7px; }
            .header-title { font-size: 0.82rem; }
            .header-right { gap: 7px; }
            .user-tag { max-width: 29vw; }
            .user-name { font-size: 0.76rem; }
            .user-role { font-size: 0.62rem; }
            .btn-logout { padding: 7px 8px; font-size: 0.72rem; }
            .content { padding: 16px 10px; }
            .content .top-cards { grid-template-columns: 1fr; }
            .modal-card { padding: 16px; }
        }

        @media screen and (max-width: 360px) {
            .header-title { font-size: 0.75rem; }
            .user-tag { max-width: 22vw; }
            .user-role { display: none; }
            .btn-logout { gap: 4px; padding: 7px; font-size: 0.68rem; }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="app-sidebar">
        <div class="sidebar-top">
            <div class="sidebar-brand">
                <h2>LAMBDA</h2>
                <p>Aplikasi Pelaporan Harian</p>
            </div>
            <nav class="sidebar-menu">
                <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('pengguna.index') }}" class="menu-item {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">Kelola Pengguna</a>
                    <a href="{{ route('teknis.index') }}" class="menu-item {{ request()->routeIs('teknis.*') ? 'active' : '' }}">Kelola Teknis</a>
                    <a href="{{ route('survei.index') }}" class="menu-item {{ request()->routeIs('survei.*') ? 'active' : '' }}">Kelola Survei</a>
                @endif
                <a href="{{ route('laporan.index') }}" class="menu-item {{ request()->routeIs('laporan.index') || request()->routeIs('pegawai.portal') ? 'active' : '' }}">Laporan</a>
                <a href="{{ route('cetak.index') }}" class="menu-item {{ request()->routeIs('cetak.index') || request()->routeIs('pegawai.cetak') ? 'active' : '' }}">Cetak</a>
                <a href="{{ route('info.index') }}" class="menu-item {{ request()->routeIs('info.index') ? 'active' : '' }}">Info BPS</a>
            </nav>
        </div>
        
        <div class="sidebar-footer">
            <img src="{{ asset('images/logo.webp') }}" alt="Logo BPS" onerror="this.src='{{ asset('images/logo-bps.png') }}'">
            <p>BADAN PUSAT STATISTIK<br>KOTA SUKABUMI</p>
        </div>
    </aside>
    <button type="button" class="sidebar-backdrop" aria-label="Tutup menu navigasi"></button>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <header class="header">
            <div class="header-left">
                <button type="button" class="menu-toggle" aria-label="Buka menu navigasi" aria-controls="app-sidebar" aria-expanded="false">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <div class="header-title">{{ Auth::user()->role === 'admin' ? 'Dashboard Admin' : 'LAMBDA Pegawai' }}</div>
            </div>
            
            <div class="header-right">
                <div class="user-tag">
                    <span class="user-name">{{ Auth::user()->name ?? 'Admin BPS' }}</span>
                    <span class="user-role">{{ Auth::user()->jabatan ?? 'Administrator' }}</span>
                </div>

                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout" title="Keluar dari sistem">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </header>
        
        <main class="content">
            @if(session('success'))
                <div class="alert-flash alert-flash-success">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-flash alert-flash-error">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-flash alert-flash-error">
                    <ul style="padding-left: 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        (() => {
            const menuToggle = document.querySelector('.menu-toggle');
            const sidebarBackdrop = document.querySelector('.sidebar-backdrop');

            function setSidebarOpen(isOpen) {
                document.body.classList.toggle('sidebar-open', isOpen);
                menuToggle.setAttribute('aria-expanded', String(isOpen));
                menuToggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            }

            menuToggle.addEventListener('click', () => {
                setSidebarOpen(!document.body.classList.contains('sidebar-open'));
            });
            sidebarBackdrop.addEventListener('click', () => setSidebarOpen(false));
            document.querySelectorAll('.sidebar .menu-item').forEach((item) => {
                item.addEventListener('click', () => setSidebarOpen(false));
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') setSidebarOpen(false);
            });
        })();
    </script>
</body>
</html>