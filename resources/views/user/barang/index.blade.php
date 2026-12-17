
@extends('layouts.user')

@section('title', 'Daftar Barang')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Daftar Barang</h3>
    <p class="text-secondary mb-0">
        Temukan barang inventaris HMTI yang ingin kamu pinjam.
    </p>
</div>

{{-- PENCARIAN DAN FILTER --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('user.barang.index') }}" method="GET">
            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Cari Barang</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            name="q"
                            class="form-control"
                            placeholder="Cari nama atau kode barang..."
                            value="{{ request('q') }}"
                        >
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>

                        @foreach($kategori as $kat)
                            <option
                                value="{{ $kat->id }}"
                                {{ request('kategori') == $kat->id ? 'selected' : '' }}
                            >
                                {{ $kat->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Ketersediaan</label>
                    <select name="ketersediaan" class="form-select">
                        <option value="">Semua</option>
                        <option value="tersedia"
                            {{ request('ketersediaan') === 'tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="habis"
                            {{ request('ketersediaan') === 'habis' ? 'selected' : '' }}>
                            Stok Habis
                        </option>
                    </select>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-search"></i> Cari Barang
                    </button>

                    <a href="{{ route('user.barang.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- INFORMASI JUMLAH BARANG --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-1">Barang Inventaris HMTI</h5>
        <small class="text-secondary">
            Menampilkan {{ $barang->firstItem() ?? 0 }}–{{ $barang->lastItem() ?? 0 }}
            dari {{ $barang->total() }} barang
        </small>
    </div>
</div>

{{-- KARTU BARANG --}}
<div class="row g-3">

    @forelse($barang as $item)
        <div class="col-6 col-md-4 col-lg-3">

            <div class="product-card h-100">

                <a href="{{ route('user.barang.show', $item->id) }}"
                   class="product-image text-decoration-none">

                    @if($item->foto)
                        <img
                            src="{{ asset('storage/' . $item->foto) }}"
                            alt="{{ $item->nama }}"
                        >
                    @else
                        <i class="bi bi-box-seam"></i>
                    @endif

                </a>

                <div class="product-body">

                    <span class="product-category">
                        {{ $item->kategori ?? 'Tanpa Kategori' }}
                    </span>

                    <h6 class="fw-bold mt-2 mb-1">
                        {{ $item->nama }}
                    </h6>

                    <small class="text-secondary">
                        Kode: {{ $item->kode }}
                    </small>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-secondary">Stok tersedia</small>

                        <strong class="{{ $item->stok_tersedia > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $item->stok_tersedia }}
                        </strong>
                    </div>

                    <div class="mt-2">
                        @if($item->stok_tersedia > 0)
                            <span class="badge bg-success-subtle text-success">
                                Tersedia
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger">
                                Stok Habis
                            </span>
                        @endif
                    </div>

                    <a href="{{ route('user.barang.show', $item->id) }}"
                       class="btn btn-primary btn-sm w-100 mt-3">
                        <i class="bi bi-eye"></i> Lihat Detail
                    </a>

                </div>
            </div>

        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-search text-secondary" style="font-size: 45px;"></i>
                    <h5 class="fw-bold mt-3">Barang Tidak Ditemukan</h5>
                    <p class="text-secondary mb-3">
                        Coba gunakan kata kunci atau kategori yang berbeda.
                    </p>
                    <a href="{{ route('user.barang.index') }}"
                       class="btn btn-outline-primary">
                        Tampilkan Semua Barang
                    </a>
                </div>
            </div>
        </div>
    @endforelse

</div>

{{-- PAGINATION --}}
@if($barang->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $barang->links() }}
    </div>
@endif

@endsection

@push('styles')
<style>
    .product-card {
        background: white;
        border: 1px solid #e8edf5;
        border-radius: 13px;
        overflow: hidden;
        transition: .2s;
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(8,43,99,.09);
    }

    .product-image {
        height: 165px;
        background: #f0f5fc;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 12px;
    }

    .product-image > i {
        font-size: 55px;
        color: #9ab6d8;
    }

    .product-body {
        padding: 14px;
    }

    .product-category {
        background: #eaf3ff;
        color: #1765c1;
        border-radius: 20px;
        padding: 4px 9px;
        font-size: 10px;
    }

    @media(max-width: 576px) {
        .product-image {
            height: 125px;
        }

        .product-body {
            padding: 10px;
        }
    }
</style>
@endpush
