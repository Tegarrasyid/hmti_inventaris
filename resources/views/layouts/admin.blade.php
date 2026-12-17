<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Inventaris HMTI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142f59;
            --navy-light: #1d4277;
            --blue: #2463d3;
            --background: #f4f7fc;
            --text: #26354d;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 235px;
            background: linear-gradient(180deg, var(--navy), #102849);
            color: white;
            padding: 22px 14px;
            z-index: 1000;
            transition: .25s;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 8px 25px;
            color: white;
            text-decoration: none;
        }

        .brand-logo img {
            width: 50px;
            height: 50px;
            /* object-fit: contain; */
            display: grid;
            place-items: center;
            border-radius: 10px;
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            /* background: #facc15;
            color: #17345e; */
            font-weight: bold;
            font-size: 16px;
        }

        .brand strong { display: block; font-size: 14px; }
        .brand small { color: #c6d4e9; font-size: 10px; }

        .menu-label {
            color: #91a9c9;
            font-size: 10px;
            text-transform: uppercase;
            margin: 12px 10px 8px;
            letter-spacing: 1px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #d7e2f1;
            padding: 11px 12px;
            border-radius: 7px;
            margin-bottom: 2px;
            font-size: 13px;
            text-decoration: none;
        }

        .sidebar .nav-link i { font-size: 16px; }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: var(--blue);
            color: white;
        }

        .sidebar-bottom {
            position: absolute;
            bottom: 18px;
            left: 14px;
            right: 14px;
        }

        .main {
            margin-left: 235px;
            min-height: 100vh;
            transition: .25s;
        }

        .topbar {
            height: 68px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            border-bottom: 1px solid #e9edf4;
        }

        .toggle-sidebar {
            border: 0;
            background: transparent;
            font-size: 21px;
            color: var(--navy);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .admin-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e5edff;
            color: var(--blue);
        }

        .content { padding: 28px; }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 23px;
        }

        .page-heading h4 {
            font-weight: 700;
            margin: 0 0 5px;
            font-size: 21px;
        }

        .page-heading p {
            margin: 0;
            color: #8491a5;
            font-size: 12px;
        }

        .stat-card, .panel {
            background: white;
            border: 1px solid #e9edf4;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(25, 50, 90, .04);
        }

        .stat-card {
            padding: 18px;
            height: 100%;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 19px;
        }

        .stat-card small { color: #8290a5; }
        .stat-card h3 { font-size: 25px; font-weight: 700; margin: 8px 0 4px; }
        .stat-card .trend { color: #16a36a; font-size: 11px; }

        .panel { padding: 20px; height: 100%; }
        .panel-title { font-weight: 700; font-size: 14px; margin-bottom: 18px; }

        .table { font-size: 12px; vertical-align: middle; }
        .table thead th {
            color: #718096;
            background: #f7f9fc;
            font-weight: 600;
            border-bottom: 0;
            white-space: nowrap;
        }
        .admin-notification {
    position: relative;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    font-size: 19px;
    text-decoration: none;
}

.admin-notification:hover {
    color: var(--blue);
}

.admin-notification-badge {
    position: absolute;
    top: 0;
    right: -2px;
    min-width: 18px;
    height: 18px;
    padding: 0 4px;
    border-radius: 20px;
    background: #dc3545;
    color: white;
    border: 2px solid white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 9px;
    font-weight: bold;
}

        .table td { padding-top: 13px; padding-bottom: 13px; }
        .badge-status { padding: 6px 9px; border-radius: 20px; font-size: 10px; }
        .status-pending { background: #fff1d6; color: #bd7900; }
        .status-approved { background: #d9f7e9; color: #138653; }
        .status-rejected { background: #ffe0e0; color: #d33c3c; }
        .status-returned { background: #e3eaff; color: #315ec4; }

        .btn-primary { background: var(--blue); border-color: var(--blue); }
        .btn-primary:hover { background: #174eaf; border-color: #174eaf; }

        .sidebar-overlay { display: none; }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main { margin-left: 0; }
            .content { padding: 18px; }
            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.35);
                z-index: 999;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<aside class="sidebar" id="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="brand">
        <div class="brand-logo"><img src="{{ asset('images/HMTI.png') }}" alt="Logo"></div>
        <div class="mt-3 mx-2">
            <strong>HMTI UMP</strong>
            <small>Inventaris & Peminjaman</small>
        </div>
    </a>

    <div class="menu-label">Menu Utama</div>

    <nav>
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>


        <a href="{{ url('/admin/kategori') }}"
           class="nav-link {{ request()->is('admin/kategori*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Kelola Kategori
        </a>

        <a href="{{ url('/admin/barang') }}"
           class="nav-link {{ request()->is('admin/barang*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Kelola Barang
        </a>

        <a href="{{ url('/admin/peminjaman') }}"
           class="nav-link {{ request()->is('admin/peminjaman*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i> Kelola Peminjaman
        </a>

        <a href="{{ url('/admin/pengembalian') }}"
           class="nav-link {{ request()->is('admin/pengembalian*') ? 'active' : '' }}">
            <i class="bi bi-arrow-return-left"></i> Kelola Pengembalian
        </a>

        <a href="{{ url('/admin/anggota') }}"
           class="nav-link {{ request()->is('admin/anggota*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Kelola Anggota
        </a>

        <a href="{{ url('/admin/admin') }}"
           class="nav-link {{ request()->is('admin/admin*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> Kelola Admin
        </a>

        <a href="{{ url('/admin/laporan') }}"
           class="nav-link {{ request()->is('admin/laporan*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan
        </a>

        <a href="{{ route('admin.arsip-barang.index') }}"
            class="nav-link {{ request()->routeIs('admin.arsip-barang.*') ? 'active' : '' }}">
                <i class="bi bi-archive"></i> Arsip Barang
            </a>
    </nav>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<main class="main">
    <header class="topbar">
        <button class="toggle-sidebar" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div class="topbar-right">
            @php
                $jumlahNotifikasiAdmin = auth()->user()
                    ->unreadNotifications()
                    ->count();
            @endphp

            <a href="{{ route('admin.notifikasi.index') }}"
            class="admin-notification"
            title="Notifikasi">

                <i class="bi bi-bell-fill"></i>

                @if($jumlahNotifikasiAdmin > 0)
                    <span class="admin-notification-badge">
                        {{ $jumlahNotifikasiAdmin > 99 ? '99+' : $jumlahNotifikasiAdmin }}
                    </span>
                @endif

            </a>

            <div class="d-flex align-items-center gap-2">
                <div class="admin-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <strong style="font-size:12px">{{ auth()->user()->name }}</strong>
                    <div class="text-secondary" style="font-size:10px">Administrator</div>
                </div>
            </div>
        </div>
    </header>

    <section class="content">
        @yield('content')
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    document.getElementById('toggleSidebar').addEventListener('click', () => {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    });
</script>

@stack('scripts')
</body>
</html>
