
    @extends('layouts.user')

    @section('title', 'Beranda')

    @section('content')

    {{-- ==========================================
        HERO / BANNER UTAMA
    ========================================== --}}
    <div class="hero-user mb-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="hero-label">
                    <i class="bi bi-box-seam"></i> INVENTARIS HMTI UMP
                </span>

                <h2 class="fw-bold mt-3">
                    Sistem Inventaris<br>
                    Peminjaman Barang
                    <span>HMTI UMP</span>
                </h2>

                <p class="text-secondary mt-3">
                    Temukan barang yang kamu butuhkan dan ajukan peminjaman
                    dengan mudah melalui sistem inventaris HMTI.
                </p>

                <div class="d-flex gap-2 flex-wrap mt-4">
                    <a href="{{ route('user.barang.index') }}"
                    class="btn btn-primary px-4">
                        <i class="bi bi-search"></i>
                        Lihat Daftar Barang
                    </a>

                    @auth
                        <a href="{{ route('user.peminjaman.index') }}"
                        class="btn btn-outline-primary px-4">
                            Lihat Peminjaman
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                        class="btn btn-outline-primary px-4">
                            Login untuk Meminjam
                        </a>
                    @endauth
                </div>
            </div>

            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <div class="hero-illustration">
                    <i class="bi bi-laptop"></i>
                    <i class="bi bi-box-seam box-icon"></i>
                    <i class="bi bi-clipboard-check clipboard-icon"></i>
                </div>
            </div>
        </div>
    </div>


    {{-- ==========================================
        SAPAAN PENGGUNA
    ========================================== --}}
    <div class="mb-4">
        @auth
            <h4 class="fw-bold mb-1">
                Halo, {{ auth()->user()->name }}! 👋
            </h4>
            <p class="text-secondary mb-0">
                Selamat datang kembali di sistem inventaris HMTI UMP.
                Berikut informasi inventaris yang tersedia.
            </p>
        @else
            <h4 class="fw-bold mb-1">
                Selamat Datang di Inventaris HMTI UMP! 👋
            </h4>
            <p class="text-secondary mb-0">
                Silakan jelajahi barang inventaris HMTI UMP.
                Login terlebih dahulu untuk mengajukan peminjaman.
            </p>
        @endauth
    </div>


    {{-- ==========================================
        STATISTIK PEMINJAMAN
    ========================================== --}}
    @auth
        @if(auth()->user()->role === 'user')

            {{-- STATISTIK PEMINJAMAN --}}
            <div class="row g-3 mb-5">

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <div>
                            <small>Total Peminjaman</small>
                            <h3>{{ $totalPeminjaman }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div>
                            <small>Menunggu</small>
                            <h3>{{ $menunggu }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <small>Disetujui</small>
                            <h3>{{ $disetujui }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon purple">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                        <div>
                            <small>Selesai</small>
                            <h3>{{ $selesai }}</h3>
                        </div>
                    </div>
                </div>

            </div>

        @endif
    @endauth


    {{-- ==========================================
        BARANG TERSEDIA
    ========================================== --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1">Barang Tersedia</h5>
            <p class="text-secondary small mb-0">
                Beberapa barang inventaris HMTI yang dapat dipinjam.
            </p>
        </div>

        <a href="{{ route('user.barang.index') }}"
        class="text-primary text-decoration-none small fw-bold">
            Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row g-3 mb-5">
        @forelse($barang as $item)
            <div class="col-6 col-md-3">
                <div class="item-card h-100">

                    <div class="item-image">
                        @if($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}"
                                alt="{{ $item->nama }}">
                        @else
                            <i class="bi bi-box-seam"></i>
                        @endif
                    </div>

                    <div class="p-3">
                        <span class="category-label">
                            {{ $item->kategori ?? 'Tanpa Kategori' }}
                        </span>

                        <h6 class="fw-bold mt-2 mb-1">
                            {{ $item->nama }}
                        </h6>

                        <small class="text-secondary">
                            Kode: {{ $item->kode }}
                        </small>

                        <div class="mt-2 small">
                            Stok tersedia:
                            <strong class="text-primary">
                                {{ $item->stok_tersedia }}
                            </strong>
                        </div>

                        <div class="mt-3">
                            <a href="{{ route('user.barang.show', $item->id) }}"
                            class="btn btn-outline-primary btn-sm w-100">
                                Lihat Detail
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center">
                    Belum ada barang yang tersedia.
                </div>
            </div>
        @endforelse
    </div>


    {{-- ==========================================
        PANDUAN PENGGUNAAN
    ========================================== --}}
    <div class="guide-section mb-4" id="panduan-penggunaan">

        <div class="mb-3">
            <h5 class="fw-bold mb-1">Panduan Penggunaan</h5>
            <p class="text-secondary small mb-0">
                Pelajari cara menggunakan sistem peminjaman barang.
            </p>
        </div>

        <div class="row align-items-center g-3">

            {{-- Ilustrasi --}}
            <div class="col-lg-4">
                <div class="guide-illustration">
                    <div class="guide-circle"></div>

                    <i class="bi bi-clipboard-check guide-main-icon"></i>
                    <i class="bi bi-check-circle-fill guide-check-icon"></i>
                    <i class="bi bi-info-circle-fill guide-info-icon"></i>
                </div>
            </div>

            {{-- Langkah Penggunaan --}}
            <div class="col-lg-8">
                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="guide-card">
                            <div class="guide-number">1</div>
                            <div>
                                <h6>Daftar atau Login</h6>
                                <p>Masuk ke akun Anda terlebih dahulu.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="guide-card">
                            <div class="guide-number">2</div>
                            <div>
                                <h6>Ajukan Peminjaman</h6>
                                <p>Pilih barang dan isi formulir peminjaman.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="guide-card">
                            <div class="guide-number">3</div>
                            <div>
                                <h6>Tunggu Persetujuan</h6>
                                <p>Admin akan memproses permintaan Anda.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="guide-card">
                            <div class="guide-number">4</div>
                            <div>
                                <h6>Gunakan & Kembalikan</h6>
                                <p>Gunakan barang sesuai keperluan dan kembalikan tepat waktu.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>


    {{-- ==========================================
        TENTANG HMTI UMP
    ========================================== --}}
    <div class="about-section">
        <div class="row align-items-center g-4">

            {{-- Deskripsi --}}
            <div class="col-lg-6">
                <h5 class="fw-bold mb-2">Tentang HMTI UMP</h5>

                <p class="about-highlight">
                    Kenali lebih dekat Himpunan Mahasiswa Teknik Informatika
                    Universitas Muhammadiyah Purwokerto.
                </p>

                <p class="about-description">
                    HMTI UMP merupakan wadah bagi mahasiswa Teknik Informatika
                    untuk mengembangkan potensi, berkolaborasi, dan berkontribusi
                    dalam bidang akademik maupun organisasi.
                </p>

                <a href="https://ump.ac.id"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-right-circle-fill me-1"></i>
                    Pelajari Lebih Lanjut
                </a>
            </div>

            {{-- Foto Gedung UMP --}}
            <div class="col-lg-6">
                <div class="about-image">
                    <img src="{{ asset('images/gedung-ump.jpg') }}"
                        alt="Gedung Universitas Muhammadiyah Purwokerto">

                    <div class="about-image-overlay"></div>
                </div>
            </div>

        </div>
    </div>

    @endsection


    {{-- ==========================================
        CSS DASHBOARD USER
    ========================================== --}}
    @push('styles')
    <style>

    /* ========================================
    HERO
    ======================================== */

    .hero-user {
        background: linear-gradient(115deg, #eaf3ff, #f8fbff);
        border-radius: 18px;
        padding: 40px;
        overflow: hidden;
        border: 1px solid #e0ebfa;
    }

    .hero-label {
        background: #d8eaff;
        color: #1257a6;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        letter-spacing: .5px;
    }

    .hero-user h2 {
        color: #082b63;
        font-size: 34px;
        line-height: 1.3;
    }

    .hero-user h2 span {
        color: #1765c1;
    }

    .hero-illustration {
        position: relative;
        min-height: 190px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #1765c1;
        background: radial-gradient(circle, #d5e8ff, transparent 70%);
    }

    .hero-illustration > .bi-laptop {
        font-size: 145px;
    }

    .box-icon {
        position: absolute;
        font-size: 48px;
        right: 12%;
        top: 15%;
        color: #0a3678;
    }

    .clipboard-icon {
        position: absolute;
        font-size: 42px;
        left: 12%;
        bottom: 15%;
        color: #3987dc;
    }


    /* ========================================
    STATISTIK
    ======================================== */

    .stat-card {
        background: white;
        padding: 20px 15px;
        border-radius: 13px;
        border: 1px solid #edf0f5;
        box-shadow: 0 3px 12px rgba(0,0,0,.035);
        display: flex;
        align-items: center;
        gap: 12px;
        height: 100%;
    }

    .stat-card small {
        color: #64748b;
        font-size: 11px;
    }

    .stat-card h3 {
        font-weight: bold;
        color: #082b63;
        margin: 3px 0 0;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        min-width: 43px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .stat-icon.blue {
        background: #e6f1ff;
        color: #1765c1;
    }

    .stat-icon.orange {
        background: #fff2df;
        color: #e49a23;
    }

    .stat-icon.green {
        background: #e1f7eb;
        color: #15945b;
    }

    .stat-icon.purple {
        background: #f0eaff;
        color: #7954c8;
    }


    /* ========================================
    BARANG TERSEDIA
    ======================================== */

    .item-card {
        background: white;
        border: 1px solid #e9eef5;
        border-radius: 13px;
        overflow: hidden;
        transition: .2s;
    }

    .item-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(8,43,99,.09);
    }

    .item-image {
        height: 150px;
        background: #f0f5fc;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 12px;
    }

    .item-image > i {
        font-size: 55px;
        color: #9ab6d8;
    }

    .category-label {
        color: #1765c1;
        background: #eaf3ff;
        padding: 4px 8px;
        border-radius: 20px;
        font-size: 10px;
    }



    /* ========================================
    PANDUAN PENGGUNAAN
    ======================================== */

    .guide-section {
        background: transparent;
        border: none;
        border-radius: 0;
        padding: 10px 0 25px;
        margin-bottom: 15px;
    }

    .guide-section h5,
    .about-section h5 {
        color: #17345d;
        font-size: 19px;
        font-weight: 700;
    }

    .guide-illustration {
        position: relative;
        min-height: 170px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: linear-gradient(135deg, #f1f7ff, #e2efff);
        border-radius: 12px;
    }

    .guide-circle {
        position: absolute;
        width: 145px;
        height: 145px;
        border-radius: 50%;
        background: #d4e8ff;
    }

    .guide-main-icon {
        position: relative;
        z-index: 1;
        font-size: 105px;
        color: #1765c1;
        transform: rotate(-7deg);
        filter: drop-shadow(5px 8px 5px rgba(23, 101, 193, .15));
    }

    .guide-check-icon {
        position: absolute;
        z-index: 2;
        top: 22px;
        right: 24%;
        font-size: 28px;
        color: #2583df;
        background: white;
        border-radius: 50%;
    }

    .guide-info-icon {
        position: absolute;
        z-index: 2;
        bottom: 25px;
        right: 18%;
        font-size: 36px;
        color: #1765c1;
        background: white;
        border-radius: 50%;
    }

    .guide-card {
        height: 100%;
        min-height: 72px;
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 12px;
        background: #f1f6ff;
        border: none;
        border-radius: 9px;
        transition: .2s;
    }

    .guide-card:hover {
        background: #e8f2ff;
        transform: translateY(-2px);
    }

    .guide-number {
        width: 25px;
        height: 25px;
        min-width: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #1765c1;
        color: white;
        border-radius: 50%;
        font-size: 12px;
        font-weight: bold;
    }

    .guide-card h6 {
        color: #17345d;
        font-size: 13px;
        font-weight: 700;
        margin: 1px 0 4px;
    }

    .guide-card p {
        color: #64748b;
        font-size: 11px;
        line-height: 1.5;
        margin: 0;
    }


    /* ========================================
    TENTANG HMTI UMP
    ======================================== */

    .about-section {
        background: transparent;
        border: none;
        border-radius: 0;
        padding: 10px 0 0;
        overflow: hidden;
    }

    .about-highlight {
        color: #263b59;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 12px;
    }

    .about-description {
        color: #64748b;
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 14px;
    }

    .about-image {
        position: relative;
        height: 190px;
        overflow: hidden;
        border-radius: 10px;
        background: #eaf3ff;
    }

    .about-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .about-image-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            90deg,
            rgba(255,255,255,.05),
            transparent 50%
        );
        pointer-events: none;
    }


    /* ========================================
    RESPONSIVE
    ======================================== */

    @media (max-width: 991px) {
        .guide-illustration {
            min-height: 150px;
        }

        .guide-main-icon {
            font-size: 90px;
        }

        .about-image {
            height: 210px;
        }
    }

    @media (max-width: 576px) {
        .guide-section {
            padding-bottom: 20px;
        }

        .guide-illustration {
            min-height: 130px;
        }

        .guide-main-icon {
            font-size: 80px;
        }

        .guide-card {
            min-height: 75px;
            padding: 10px;
        }

        .about-image {
            height: 170px;
        }
    }


    </style>
    @endpush
