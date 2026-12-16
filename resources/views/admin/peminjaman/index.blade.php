
@extends('layouts.admin')

@section('title', 'Kelola Peminjaman')

@section('content')
<div class="page-heading">
    <div>
        <h4>Kelola Peminjaman</h4>
        <p>Periksa dan kelola pengajuan peminjaman barang anggota.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="panel">
    <form method="GET" action="{{ route('admin.peminjaman.index') }}"
          class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control"
                   placeholder="Cari nama anggota atau penanggung jawab...">
        </div>

        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                <option value="returned" @selected(request('status') === 'returned')>Dikembalikan</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-1">
            <button class="btn btn-primary flex-fill">
                <i class="bi bi-search"></i> Cari
            </button>
            <a href="{{ route('admin.peminjaman.index') }}"
               class="btn btn-light border">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Peminjam</th>
                    <th>Penanggung Jawab</th>
                    <th>Tanggal Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $index => $item)
                    <tr>
                        <td>{{ $peminjaman->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $item->nama_peminjam }}</div>
                            <small class="text-secondary">{{ $item->email }}</small>
                        </td>
                        <td>{{ $item->nama_penanggung_jawab }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->format('d-m-Y') }}</td>
                        <td>
                            @if($item->status === 'pending')
                                <span class="badge-status status-pending">Menunggu</span>
                            @elseif($item->status === 'approved')
                                <span class="badge-status status-approved">Disetujui</span>
                            @elseif($item->status === 'rejected')
                                <span class="badge-status status-rejected">Ditolak</span>
                            @elseif($item->status === 'returned')
                                <span class="badge-status status-returned">Dikembalikan</span>
                            @else
                                <span class="badge bg-secondary">Dibatalkan</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.peminjaman.show', $item->id) }}"
                               class="btn btn-sm btn-info text-white">
                                <i class="bi bi-eye me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <small class="text-secondary">
            Menampilkan {{ $peminjaman->firstItem() ?? 0 }}–{{ $peminjaman->lastItem() ?? 0 }}
            dari {{ $peminjaman->total() }} pengajuan
        </small>
        {{ $peminjaman->links() }}
    </div>
</div>
@endsection
