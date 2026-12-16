
@extends('layouts.admin')

@section('title', 'Detail Barang')

@section('content')
<div class="page-heading">
    <div>
        <h4>Detail Barang</h4>
        <p>Informasi lengkap barang inventaris.</p>
    </div>
    <a href="{{ route('admin.barang.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="panel text-center">
            @if($item->foto)
                <img src="{{ asset('storage/'.$item->foto) }}"
                     alt="{{ $item->nama }}"
                     class="img-fluid rounded mb-3"
                     style="width:100%;max-height:280px;object-fit:contain">
            @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3"
                     style="height:250px">
                    <i class="bi bi-image text-secondary" style="font-size:65px"></i>
                </div>
            @endif

            <h5 class="fw-bold">{{ $item->nama }}</h5>
            <p class="text-secondary">{{ $item->kode }}</p>

            <a href="{{ route('admin.barang.edit', $item->id) }}"
               class="btn btn-primary w-100">
                <i class="bi bi-pencil-square me-1"></i> Edit Barang
            </a>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="panel">
            <h6 class="fw-bold mb-3">Informasi Barang</h6>

            <div class="table-responsive">
                <table class="table">
                    <tr>
                        <th width="35%">Kode Barang</th>
                        <td>{{ $item->kode }}</td>
                    </tr>
                    <tr>
                        <th>Nama Barang</th>
                        <td>{{ $item->nama }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $item->nama_kategori }}</td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>{{ $item->lokasi ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kondisi</th>
                        <td>
                            @if($item->kondisi === 'good')
                                Baik
                            @elseif($item->kondisi === 'damaged')
                                Rusak
                            @else
                                Dalam Perawatan
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $item->deskripsi ?: '-' }}</td>
                    </tr>
                </table>
            </div>

            <h6 class="fw-bold mt-4 mb-3">Informasi Stok</h6>

            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <small>Total</small>
                        <h3>{{ $item->stok_total }}</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <small>Tersedia</small>
                        <h3 class="text-success">{{ $item->stok_tersedia }}</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <small>Rusak</small>
                        <h3 class="text-warning">{{ $item->stok_rusak }}</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <small>Hilang</small>
                        <h3 class="text-danger">{{ $item->stok_hilang }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
