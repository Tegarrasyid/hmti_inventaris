
@extends('layouts.admin')

@section('title', 'Kelola Barang')

@section('content')
<div class="page-heading">
    <div>
        <h4>Kelola Barang</h4>
        <p>Kelola data barang inventaris HMTI UMP.</p>
    </div>
    <a href="{{ route('admin.barang.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Barang
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="panel">
    <form method="GET" action="{{ route('admin.barang.index') }}" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Cari kode atau nama barang...">
        </div>
        <div class="col-md-4">
            <select name="kategori_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $kat)
                    <option value="{{ $kat->id }}"
                        @selected(request('kategori_id') == $kat->id)>
                        {{ $kat->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button class="btn btn-primary flex-fill">
                <i class="bi bi-search"></i> Cari
            </button>
            <a href="{{ route('admin.barang.index') }}" class="btn btn-light border" title="Reset">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Gambar</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barang as $index => $item)
                    <tr>
                        <td>{{ $barang->firstItem() + $index }}</td>
                        <td>
                            @if($item->foto)
                                <img src="{{ asset('storage/'.$item->foto) }}"
                                     alt="{{ $item->nama }}"
                                     style="width:48px;height:42px;object-fit:cover;border-radius:7px">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                     style="width:48px;height:42px">
                                    <i class="bi bi-image text-secondary fs-5"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $item->nama }}</div>
                            <small class="text-secondary">{{ $item->kode }}</small>
                        </td>
                        <td>{{ $item->nama_kategori }}</td>
                        <td>
                            <strong>{{ $item->stok_tersedia }}</strong>
                            <small class="text-secondary">/ {{ $item->stok_total }}</small>
                        </td>
                        <td>
                            @if($item->kondisi === 'good')
                                <span class="badge bg-success-subtle text-success">Baik</span>
                            @elseif($item->kondisi === 'damaged')
                                <span class="badge bg-danger-subtle text-danger">Rusak</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning">Perawatan</span>
                            @endif
                        </td>
                        <td>
                            @if($item->aktif)
                                <span class="badge-status status-approved">Tersedia</span>
                            @else
                                <span class="badge-status status-rejected">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('admin.barang.show', $item->id) }}"
                                   class="btn btn-sm btn-info text-white" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.barang.edit', $item->id) }}"
                                   class="btn btn-sm btn-primary" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.barang.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus barang ini dari daftar aktif?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">
                            Data barang belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <small class="text-secondary">
            Menampilkan {{ $barang->firstItem() ?? 0 }}–{{ $barang->lastItem() ?? 0 }}
            dari {{ $barang->total() }} barang
        </small>
        {{ $barang->links() }}
    </div>
</div>
@endsection
