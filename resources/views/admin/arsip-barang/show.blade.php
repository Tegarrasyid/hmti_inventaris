
@extends('layouts.admin')

@section('title', 'Detail Arsip Barang')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Arsip Barang</h4>
            <p class="text-muted mb-0">
                Informasi barang yang sudah dihapus dari inventaris.
            </p>
        </div>

        <a href="{{ route('admin.arsip-barang.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">

                    @if($barang->foto)
                        <img src="{{ asset('storage/'.$barang->foto) }}"
                             alt="{{ $barang->nama }}"
                             class="img-fluid rounded mb-3"
                             style="width:100%;max-height:300px;object-fit:contain;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3"
                             style="height:250px;">
                            <i class="bi bi-image fs-1 text-muted"></i>
                        </div>
                    @endif

                    <h5 class="fw-bold">{{ $barang->nama }}</h5>
                    <p class="text-muted mb-0">{{ $barang->kode }}</p>

                    <span class="badge bg-secondary mt-2">
                        Barang Diarsipkan
                    </span>

                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Informasi Barang</h5>

                    <table class="table table-bordered align-middle">
                        <tr>
                            <th width="35%">Kode Barang</th>
                            <td>{{ $barang->kode }}</td>
                        </tr>
                        <tr>
                            <th>Nama Barang</th>
                            <td>{{ $barang->nama }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $barang->nama_kategori ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $barang->deskripsi ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Stok Total</th>
                            <td>{{ $barang->stok_total }}</td>
                        </tr>
                        <tr>
                            <th>Stok Tersedia</th>
                            <td>{{ $barang->stok_tersedia }}</td>
                        </tr>
                        <tr>
                            <th>Stok Rusak</th>
                            <td>{{ $barang->stok_rusak }}</td>
                        </tr>
                        <tr>
                            <th>Stok Hilang</th>
                            <td>{{ $barang->stok_hilang }}</td>
                        </tr>
                        <tr>
                            <th>Kondisi</th>
                            <td>{{ ucfirst($barang->kondisi) }}</td>
                        </tr>
                        <tr>
                            <th>Lokasi</th>
                            <td>{{ $barang->lokasi ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status Aktif Sebelumnya</th>
                            <td>{{ $barang->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Diarsipkan</th>
                            <td>
                                {{ \Carbon\Carbon::parse($barang->deleted_at)->format('d-m-Y H:i') }}
                            </td>
                        </tr>
                    </table>

                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        Hapus permanen akan menghilangkan data barang dari database.
                        Tindakan ini tidak dapat dibatalkan.
                    </div>

                    <div class="d-flex flex-wrap gap-2">

                        <form action="{{ route('admin.arsip-barang.restore', $barang->id) }}"
                              method="POST"
                              onsubmit="return confirm('Pulihkan barang ini ke inventaris aktif?')">
                            @csrf

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                Pulihkan Barang
                            </button>
                        </form>

                        <form action="{{ route('admin.arsip-barang.destroy', $barang->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus barang ini secara permanen?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i>
                                Hapus Permanen
                            </button>
                        </form>

                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
