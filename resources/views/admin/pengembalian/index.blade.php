
@extends('layouts.admin')

@section('title', 'Manajemen Pengembalian')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Pengembalian</h4>
            <p class="text-muted mb-0">Kelola dan periksa pengembalian barang.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="GET" action="{{ route('admin.pengembalian.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari nama peminjam..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(request('status') == 'pending')>
                            Menunggu Konfirmasi
                        </option>
                        <option value="confirmed" @selected(request('status') == 'confirmed')>
                            Dikonfirmasi
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <button class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('admin.pengembalian.index') }}"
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
                            <th>Peminjam</th>
                            <th>Penanggung Jawab</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengembalian as $index => $item)
                            <tr>
                                <td>{{ $pengembalian->firstItem() + $index }}</td>

                                <td>
                                    <div class="fw-semibold">{{ $item->nama_peminjam }}</div>
                                    <small class="text-muted">
                                        Peminjaman #{{ $item->kode_peminjaman }}
                                    </small>
                                </td>

                                <td>{{ $item->nama_penanggung_jawab }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_kembali_aktual)->format('d-m-Y') }}
                                </td>

                                <td>
                                    @if($item->status == 'pending')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu Konfirmasi
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            Dikonfirmasi
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.pengembalian.show', $item->id) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data pengembalian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $pengembalian->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
