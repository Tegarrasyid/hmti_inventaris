
@extends('layouts.admin')

@section('title', 'Arsip Barang')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Arsip Barang</h4>
            <p class="text-muted mb-0">
                Kelola barang yang sudah dihapus dari inventaris aktif.
            </p>
        </div>

        <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Inventaris
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('admin.arsip-barang.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-6">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari kode atau nama barang..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('admin.arsip-barang.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Tanggal Dihapus</th>
                            <th width="150">Aksi</th>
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
                                             width="55"
                                             height="55"
                                             class="rounded"
                                             style="object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                             style="width:55px;height:55px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                </td>

                                <td>{{ $item->kode }}</td>
                                <td class="fw-semibold">{{ $item->nama }}</td>
                                <td>{{ $item->nama_kategori ?? '-' }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->deleted_at)->format('d-m-Y H:i') }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.arsip-barang.show', $item->id) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-archive fs-3 d-block mb-2"></i>
                                    Belum ada barang yang diarsipkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $barang->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
