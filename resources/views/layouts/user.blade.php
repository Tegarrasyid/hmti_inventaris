
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') - Inventaris HMTI UMP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #082b63;
            --blue: #1765c1;
            --light-blue: #edf5ff;
            --text: #26364b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f9fc;
            color: var(--text);
            margin: 0;
        }

        /* =====================================
           NAVBAR
        ===================================== */

        .user-navbar {
            background: white;
            border-bottom: 1px solid #e8edf5;
            padding: 13px 0;
        }

        .navbar-container {
            padding-left: 4%;
            padding-right: 4%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--navy);
            font-weight: 700;
            flex-shrink: 0;
        }

        .brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .brand small {
            display: block;
            color: #64748b;
            font-size: 10px;
            font-weight: 400;
        }

        .navbar-nav .nav-link {
            color: #475569;
            font-size: 14px;
            font-weight: 600;
            margin: 0 5px;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--blue);
        }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
        }

        .btn-primary:hover {
            background: var(--navy);
            border-color: var(--navy);
        }

        /* Menu tengah */

        .navbar-collapse {
            position: relative;
        }

        .main-nav {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .main-nav .nav-link {
            white-space: nowrap;
        }

        /* Bagian kanan navbar */

        .navbar-actions {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Notifikasi */

        .notification-link {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            color: #26364b !important;
            font-size: 23px !important;
            margin-right: 12px !important;
            text-decoration: none;
        }

        .notification-link:hover {
            color: var(--blue) !important;
        }

        .notification-badge {
            position: absolute;
            top: -3px;
            right: -2px;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50px;
            background: #dc3545;
            color: white;
            font-size: 10px;
            font-weight: 700;
            border: 2px solid white;
        }

        /* Dropdown profil */

        .profile-dropdown .dropdown-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #eef2f7;
            color: #64748b;
            font-size: 25px;
            text-decoration: none;
            border: none;
            padding: 0;
        }

        .profile-dropdown .dropdown-toggle:hover {
            background: #e0ebfa;
            color: var(--blue);
        }

        .profile-dropdown .dropdown-toggle::after {
            display: none;
        }

        .profile-dropdown .dropdown-menu {
            min-width: 190px;
            padding: 8px 0;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .12);
            margin-top: 12px !important;
        }

        .profile-dropdown .dropdown-item {
            padding: 10px 16px;
            font-size: 14px;
            color: #334155;
        }

        .profile-dropdown .dropdown-item:hover {
            background: #f1f5f9;
            color: var(--blue);
        }

        .profile-dropdown .dropdown-item i {
            margin-right: 8px;
        }

        .navbar-actions form {
            margin: 0;
        }

        /* =====================================
           KONTEN UTAMA
        ===================================== */

        .page-content {
            min-height: 70vh;
            padding: 30px 4% 55px;
            width: 100%;
        }

        .page-content > .container-fluid {
            padding: 0;
        }

        /* =====================================
           FOOTER
        ===================================== */

        .user-footer {
            background: var(--navy);
            color: white;
            padding: 30px 4%;
        }

        .user-footer p,
        .user-footer a {
            color: #d6e2f5;
            font-size: 13px;
            text-decoration: none;
        }

        .user-footer a:hover {
            color: white;
            text-decoration: underline;
        }

        .footer-logo {
            width: 50px;
            height: 50px;
            object-fit: contain;
            padding: 4px;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 991px) {

            .main-nav {
                position: static;
                transform: none;
                margin-left: 0 !important;
                align-items: flex-start !important;
                width: 100%;
                padding-top: 12px;
            }

            .navbar-actions {
                margin-left: 0;
                width: 100%;
                justify-content: flex-start;
                padding-top: 10px;
                flex-wrap: wrap;
            }

            .notification-link {
                justify-content: flex-start;
                width: auto;
                margin: 5px 0 !important;
            }

            .notification-badge {
                position: static;
                margin-left: 8px;
            }

            .profile-dropdown .dropdown-menu {
                margin-top: 5px !important;
            }
        }

        @media (max-width: 768px) {

            .navbar-container {
                padding-left: 18px;
                padding-right: 18px;
            }

            .page-content {
                padding: 20px 18px 40px;
            }

            .user-footer {
                padding: 25px 18px;
            }

            .navbar-nav {
                padding-top: 12px;
            }
        }

        @media (min-width: 1600px) {
            .page-content {
                padding-left: 5%;
                padding-right: 5%;
            }

            .navbar-container {
                padding-left: 5%;
                padding-right: 5%;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

{{-- =====================================
     NAVBAR
===================================== --}}

<nav class="navbar navbar-expand-lg user-navbar sticky-top">
    <div class="container-fluid navbar-container">

        {{-- LOGO DAN BRAND --}}

        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/HMTI.png') }}" alt="Logo HMTI">

            <span>
                HMTI UMP
                <small>Sistem Inventaris dan Peminjaman Barang</small>
            </span>
        </a>

        {{-- TOGGLE MOBILE --}}

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#userNavbar"
                aria-controls="userNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="userNavbar">

            {{-- MENU TENGAH --}}

            <ul class="navbar-nav main-nav align-items-lg-center">

                {{-- BERANDA --}}

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home', 'user.dashboard') ? 'active' : '' }}"
                       href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                {{-- DAFTAR BARANG --}}

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.barang.*') ? 'active' : '' }}"
                       href="{{ route('user.barang.index') }}">
                        Daftar Barang
                    </a>
                </li>

                {{-- MENU KHUSUS USER --}}

                @auth
                    @if(auth()->user()->role === 'user')

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('user.peminjaman.*') ? 'active' : '' }}"
                               href="{{ route('user.peminjaman.index') }}">
                                Riwayat Peminjaman
                            </a>
                        </li>

                    @endif
                @endauth

            </ul>


            {{-- BAGIAN KANAN --}}

            <div class="navbar-actions">

                @auth

                    {{-- =====================================
                         JIKA LOGIN SEBAGAI USER
                    ====================================== --}}

                    @if(auth()->user()->role === 'user')

                        {{-- NOTIFIKASI --}}

                        <a href="{{ route('user.notifikasi.index') }}"
                           class="notification-link"
                           title="Notifikasi">

                            <i class="bi bi-bell-fill"></i>

                            @php
                                $jumlahNotifikasi = auth()->user()
                                    ->unreadNotifications()
                                    ->count();
                            @endphp

                            @if($jumlahNotifikasi > 0)
                                <span class="notification-badge">
                                    {{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}
                                </span>
                            @endif

                        </a>


                        {{-- DROPDOWN PROFIL USER --}}

                        <div class="nav-item dropdown profile-dropdown">

                            <a class="dropdown-toggle"
                               href="#"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-expanded="false"
                               title="Akun Saya">

                                <i class="bi bi-person-circle"></i>

                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">

                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('user.profil.index') }}">

                                        <i class="bi bi-person"></i>
                                        Edit Profil

                                    </a>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf

                                        <button type="submit"
                                                class="dropdown-item text-danger">

                                            <i class="bi bi-box-arrow-right"></i>
                                            Logout

                                        </button>
                                    </form>
                                </li>

                            </ul>

                        </div>


                    {{-- =====================================
                         JIKA LOGIN SEBAGAI ADMIN
                    ====================================== --}}

                    @elseif(auth()->user()->role === 'admin')

                        <a href="{{ route('admin.dashboard') }}"
                           class="btn btn-primary btn-sm px-3">

                            <i class="bi bi-speedometer2 me-1"></i>
                            Dashboard Admin

                        </a>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                    class="btn btn-outline-danger btn-sm px-3">

                                <i class="bi bi-box-arrow-right me-1"></i>
                                Logout

                            </button>
                        </form>

                    @endif


                {{-- =====================================
                     JIKA BELUM LOGIN / GUEST
                ====================================== --}}

                @else

                    <a href="{{ route('login') }}"
                       class="btn btn-outline-primary btn-sm px-3">

                        <i class="bi bi-box-arrow-in-right me-1"></i>
                        Masuk

                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-primary btn-sm px-3">

                        <i class="bi bi-person-plus me-1"></i>
                        Daftar

                    </a>

                @endauth

            </div>

        </div>
    </div>
</nav>


{{-- =====================================
     KONTEN HALAMAN
===================================== --}}

<main class="page-content">

    <div class="container-fluid">

        {{-- NOTIFIKASI SUKSES --}}

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

    </div>

</main>


{{-- =====================================
     FOOTER
===================================== --}}

<footer class="user-footer">

    <div class="container-fluid p-0">

        <div class="row g-4">

            {{-- IDENTITAS --}}

            <div class="col-md-5">

                <div class="d-flex align-items-center gap-3 mb-3">

                    <img src="{{ asset('images/TI.png') }}"
                         class="footer-logo"
                         alt="Logo HMTI">

                    <div>
                        <h6 class="fw-bold mb-0">HMTI UMP</h6>
                        <small>Teknik Informatika</small>
                    </div>

                </div>

                <p>
                    Sistem Informasi Inventaris dan Peminjaman Barang
                    Himpunan Mahasiswa Teknik Informatika.
                </p>

            </div>


            {{-- NAVIGASI --}}

            <div class="col-md-3">

                <h6 class="fw-bold">Navigasi</h6>

                <p>
                    <a href="{{ route('home') }}">
                        Beranda
                    </a>
                </p>

                <p>
                    <a href="{{ route('user.barang.index') }}">
                        Daftar Barang
                    </a>
                </p>

                {{-- PEMINJAMAN HANYA UNTUK USER --}}

                @auth
                    @if(auth()->user()->role === 'user')

                        <p>
                            <a href="{{ route('user.peminjaman.index') }}">
                                Peminjaman
                            </a>
                        </p>

                    @endif
                @endauth

            </div>


            {{-- INFORMASI --}}

            <div class="col-md-4">

                <h6 class="fw-bold">Informasi</h6>

                <p>
                    Himpunan Mahasiswa Teknik Informatika
                </p>

                <p>
                    Universitas Muhammadiyah Purwokerto
                </p>

            </div>

        </div>

        <hr class="border-light opacity-25">

        <div class="text-center">
            <small>
                © {{ date('Y') }} HMTI UMP. Seluruh hak cipta dilindungi.
            </small>
        </div>

    </div>

</footer>


{{-- =====================================
     JAVASCRIPT
===================================== --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
