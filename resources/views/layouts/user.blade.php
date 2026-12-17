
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

        body {
            font-family: Arial, sans-serif;
            background: #f7f9fc;
            color: var(--text);
        }

        .user-navbar {
            background: white;
            border-bottom: 1px solid #e8edf5;
            padding: 13px 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--navy);
            font-weight: 700;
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

        .page-content {
            min-height: 70vh;
            padding-top: 30px;
            padding-bottom: 55px;
        }

        .user-footer {
            background: var(--navy);
            color: white;
            padding: 30px 0;
        }

        .user-footer p,
        .user-footer a {
            color: #d6e2f5;
            font-size: 13px;
            text-decoration: none;
        }

        /* .user-footer a:hover {
            color: white;
        } */

        .footer-logo {
            width: 50px;
            height: 50px;
            object-fit: contain;
            padding: 4px;
        }

        /* Tombol profil */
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

.profile-dropdown .dropdown-toggle::after {
    display: none;
}

.profile-dropdown .dropdown-menu {
    min-width: 190px;
    padding: 8px 0;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    box-shadow: 0 5px 18px rgba(0, 0, 0, 0.12);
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

/* Ikon notifikasi */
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

@media (max-width: 991px) {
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

/* Navbar dengan menu di tengah */
.user-navbar .container {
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

/* Tampilan mobile */
@media (max-width: 991px) {
    .main-nav {
        position: static;
        transform: none;
        margin-left: 0 !important;
        align-items: flex-start !important;
        width: 100%;
    }

    .navbar-actions {
        margin-left: 0;
        width: 100%;
        justify-content: flex-start;
        padding-top: 10px;
    }
}

        @media (max-width: 768px) {
            .page-content {
                padding-top: 20px;
            }

            .navbar-nav {
                padding-top: 12px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg user-navbar sticky-top">
    <div class="container">

        <a href="{{ route('user.dashboard') }}" class="brand">
            <img src="{{ asset('images/HMTI.png') }}" alt="Logo HMTI">
            <span>
                HMTI UMP
                <small>Sistem Inventaris dan Peminjaman Barang</small>
            </span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#userNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        
<div class="collapse navbar-collapse" id="userNavbar">

    {{-- MENU TENGAH --}}
    <ul class="navbar-nav main-nav align-items-lg-center">

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"
               href="{{ route('user.dashboard') }}">
                Beranda
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.barang.*') ? 'active' : '' }}"
               href="{{ route('user.barang.index') }}">
                Daftar Barang
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.peminjaman.*') ? 'active' : '' }}"
               href="{{ route('user.peminjaman.index') }}">
                Riwayat Peminjaman
            </a>
        </li>

    </ul>

    {{-- BAGIAN KANAN --}}
    <div class="navbar-actions">

        {{-- NOTIFIKASI --}}
        <a class="nav-link notification-link {{ request()->routeIs('user.notifikasi.*') ? 'active' : '' }}"
           href="{{ route('user.notifikasi.index') }}"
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

        {{-- DROPDOWN PROFIL --}}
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

                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </button>
                    </form>
                </li>

            </ul>

        </div>

    </div>

</div>

    </div>
</nav>

<main class="page-content">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="user-footer">
    <div class="container">
        <div class="row g-4">

            <div class="col-md-5">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="{{ asset('images/TI.png') }}" class="footer-logo" alt="Logo HMTI">
                    <div>
                        <h6 class="fw-bold mb-0">HMTI UMP</h6>
                        <small>Universitas Muhammadiyah Purwokerto</small>
                    </div>
                </div>
                <p>
                    Sistem Informasi Inventaris dan Peminjaman Barang
                    Himpunan Mahasiswa Teknik Informatika.
                </p>
            </div>

            <div class="col-md-3">
                <h6 class="fw-bold">Navigasi</h6>
                <p><a href="{{ route('user.dashboard') }}">Beranda</a></p>
                <p><a href="{{ url('/user/barang') }}">Daftar Barang</a></p>
                <p><a href="{{ url('/user/peminjaman') }}">Peminjaman</a></p>
            </div>

            <div class="col-md-4">
                <h6 class="fw-bold">Informasi</h6>
                <p>Himpunan Mahasiswa Teknik Informatika</p>
                <p>Universitas Muhammadiyah Purwokerto</p>
            </div>

        </div>

        <hr class="border-light opacity-25">

        <div class="text-center">
            <small>© {{ date('Y') }} HMTI UMP. Seluruh hak cipta dilindungi.</small>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
