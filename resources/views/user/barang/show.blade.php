
@extends('layouts.user')

@section('title', 'Detail Barang')

@section('content')

<div class="mb-4">
    <a href="{{ route('user.barang.index') }}"
       class="text-decoration-none text-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Barang
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="row g-4 align-items-start">

            {{-- FOTO BARANG --}}
            <div class="col-lg-5">
                <div class="detail-image">
                    @if($item->foto)
                        <img
                            src="{{ asset('storage/' . $item->foto) }}"
                            alt="{{ $item->nama }}"
                        >
                    @else
                        <i class="bi bi-box-seam"></i>
                    @endif
                </div>
            </div>

            {{-- INFORMASI BARANG --}}
            <div class="col-lg-7">

                <span class="detail-category">
                    {{ $item->kategori ?? 'Tanpa Kategori' }}
                </span>

                <h3 class="fw-bold mt-3 mb-2">
                    {{ $item->nama }}
                </h3>

                <p class="text-secondary mb-3">
                    Kode Barang: {{ $item->kode }}
                </p>

                @if($item->stok_tersedia > 0)
                    <span class="badge bg-success-subtle text-success px-3 py-2">
                        <i class="bi bi-check-circle"></i> Barang Tersedia
                    </span>
                @else
                    <span class="badge bg-danger-subtle text-danger px-3 py-2">
                        <i class="bi bi-x-circle"></i> Stok Sedang Habis
                    </span>
                @endif

                <hr>

                <h6 class="fw-bold mb-3">Informasi Barang</h6>

                <div class="detail-info">
                    <div>
                        <span>Stok Total</span>
                        <strong>{{ $item->stok_total }}</strong>
                    </div>

                    <div>
                        <span>Stok Tersedia</span>
                        <strong class="text-success">
                            {{ $item->stok_tersedia }}
                        </strong>
                    </div>

                    <div>
                        <span>Stok Rusak</span>
                        <strong class="text-danger">
                            {{ $item->stok_rusak }}
                        </strong>
                    </div>

                    <div>
                        <span>Stok Hilang</span>
                        <strong class="text-danger">
                            {{ $item->stok_hilang }}
                        </strong>
                    </div>

                    <div>
                        <span>Kondisi Barang</span>
                        <strong>
                            @switch($item->kondisi)
                                @case('good')
                                    Baik
                                    @break
                                @case('damaged')
                                    Rusak
                                    @break
                                @case('maintenance')
                                    Dalam Perawatan
                                    @break
                                @default
                                    {{ ucfirst($item->kondisi) }}
                            @endswitch
                        </strong>
                    </div>

                    <div>
                        <span>Lokasi Penyimpanan</span>
                        <strong>{{ $item->lokasi ?: '-' }}</strong>
                    </div>
                </div>

                <hr>

                <h6 class="fw-bold mb-2">Deskripsi Barang</h6>

                <p class="text-secondary">
                    {{ $item->deskripsi ?: 'Belum ada deskripsi untuk barang ini.' }}
                </p>

                @if($item->stok_tersedia > 0)

                    @auth
                        @if(auth()->user()->role === 'user')
                            <a href="{{ route('user.peminjaman.create', ['barang_id' => $item->id]) }}"
                            class="btn btn-primary px-4 mt-2">
                                <i class="bi bi-clipboard-plus"></i>
                                Ajukan Peminjaman
                            </a>
                        @elseif(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                            class="btn btn-outline-primary px-4 mt-2">
                                <i class="bi bi-speedometer2"></i>
                                Kembali ke Dashboard Admin
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                        class="btn btn-primary px-4 mt-2">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Login untuk Meminjam
                        </a>
                    @endauth

                @else

                    <button class="btn btn-secondary px-4 mt-2" disabled>
                        <i class="bi bi-x-circle"></i>
                        Stok Tidak Tersedia
                    </button>

                @endif

            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .detail-image {
        width: 100%;
        height: 360px;
        background: #f0f5fc;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .detail-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 20px;
    }

    .detail-image > i {
        font-size: 100px;
        color: #9ab6d8;
    }

    .detail-category {
        background: #eaf3ff;
        color: #1765c1;
        border-radius: 20px;
        padding: 6px 12px;
        font-size: 12px;
    }

    .detail-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .detail-info div {
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding: 12px;
        background: #f7f9fc;
        border-radius: 9px;
    }

    .detail-info span {
        font-size: 12px;
        color: #64748b;
    }

    .detail-info strong {
        font-size: 14px;
        color: #26364b;
    }

    @media(max-width: 576px) {
        .detail-image {
            height: 250px;
        }

        .detail-info {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
