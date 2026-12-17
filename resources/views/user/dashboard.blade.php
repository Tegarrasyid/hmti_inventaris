
@extends('layouts.user')

@section('title', 'Beranda')

@section('content')

{{-- HERO --}}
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
                <a href="{{ url('/user/barang') }}" class="btn btn-primary px-4">
                    <i class="bi bi-search"></i> Lihat Daftar Barang
                </a>

                <a href="{{ url('/user/peminjaman') }}" class="btn btn-outline-primary px-4">
                    Riwayat Peminjaman
                </a>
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

{{-- SAPAAN --}}
<div class="mb-4">
    <h4 class="fw-bold mb-1">
        Halo, {{ auth()->user()->name }}! 👋
    </h4>
    <p class="text-secondary mb-0">
        Selamat datang di sistem inventaris HMTI UMP.
        Berikut ringkasan aktivitas peminjamanmu.
    </p>
</div>

{{-- STATISTIK --}}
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

{{-- BARANG POPULER --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-1">Barang Tersedia</h5>
        <p class="text-secondary small mb-0">
            Beberapa barang inventaris HMTI yang dapat dipinjam.
        </p>
    </div>

    <a href="{{ url('/user/barang') }}" class="text-primary text-decoration-none small fw-bold">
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

                    <h6 class="fw-bold mt-2 mb-1">{{ $item->nama }}</h6>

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
                        <a href="{{ url('/user/barang/' . $item->id) }}"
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

{{-- RIWAYAT TERBARU --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Riwayat Peminjaman</h5>
                <p class="text-secondary small mb-0">
                    Aktivitas peminjaman barang terbaru.
                </p>
            </div>

            <a href="{{ url('/user/peminjaman') }}"
               class="text-primary text-decoration-none small fw-bold">
                Lihat Semua
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Tanggal Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($riwayat as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->format('d/m/Y') }}</td>
                            <td>
                                @php
                                    $statusClass = [
                                        'pending' => 'warning',
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        'returned' => 'primary',
                                        'cancelled' => 'secondary',
                                    ][$item->status] ?? 'secondary';

                                    $statusLabel = [
                                        'pending' => 'Menunggu',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                        'returned' => 'Selesai',
                                        'cancelled' => 'Dibatalkan',
                                    ][$item->status] ?? ucfirst($item->status);
                                @endphp

                                <span class="badge text-bg-{{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-4">
                                Kamu belum memiliki riwayat peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection

@push('styles')
<style>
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

    .stat-icon.blue { background: #e6f1ff; color: #1765c1; }
    .stat-icon.orange { background: #fff2df; color: #e49a23; }
    .stat-icon.green { background: #e1f7eb; color: #15945b; }
    .stat-icon.purple { background: #f0eaff; color: #7954c8; }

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

    @media(max-width: 576px) {
        .hero-user {
            padding: 25px 20px;
        }

        .hero-user h2 {
            font-size: 26px;
        }

        .hero-illustration {
            min-height: 140px;
        }

        .hero-illustration > .bi-laptop {
            font-size: 110px;
        }

        .stat-card {
            padding: 13px 10px;
            gap: 8px;
        }

        .stat-icon {
            width: 35px;
            height: 35px;
            min-width: 35px;
            font-size: 17px;
        }
    }
</style>
@endpush
