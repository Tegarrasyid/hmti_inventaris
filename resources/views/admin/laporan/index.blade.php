
@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">Laporan dan Rekapitulasi</h4>
            <p class="text-muted mb-0">Lihat dan unduh laporan inventaris HMTI.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.laporan.export', request()->query()) }}"
               class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i>
                Ekspor Excel
            </a>

            <button onclick="window.print()" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf"></i>
                Simpan PDF
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.laporan.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Jenis Laporan</label>
                        <select name="jenis" class="form-select">
                            <option value="barang" {{ $jenis === 'barang' ? 'selected' : '' }}>
                                Laporan Barang
                            </option>
                            <option value="peminjaman" {{ $jenis === 'peminjaman' ? 'selected' : '' }}>
                                Laporan Peminjaman
                            </option>
                            <option value="pengembalian" {{ $jenis === 'pengembalian' ? 'selected' : '' }}>
                                Laporan Pengembalian
                            </option>
                            <option value="kondisi" {{ $jenis === 'kondisi' ? 'selected' : '' }}>
                                Barang Rusak dan Hilang
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Pencarian</label>
                        <input type="text"
                               name="q"
                               class="form-control"
                               value="{{ request('q') }}"
                               placeholder="Cari data...">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date"
                               name="dari"
                               class="form-control"
                               value="{{ request('dari') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date"
                               name="sampai"
                               class="form-control"
                               value="{{ request('sampai') }}">
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search"></i> Tampilkan
                        </button>

                        <a href="{{ route('admin.laporan.index') }}"
                           class="btn btn-secondary">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                @switch($jenis)
                    @case('barang')
                        Laporan Data Barang
                        @break
                    @case('peminjaman')
                        Laporan Data Peminjaman
                        @break
                    @case('pengembalian')
                        Laporan Data Pengembalian
                        @break
                    @case('kondisi')
                        Laporan Barang Rusak dan Hilang
                        @break
                @endswitch
            </h5>
            <small class="text-muted">
                Total data: {{ $rows->count() }} baris
            </small>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No.</th>
                            @foreach($columns as $label)
                                <th>{{ $label }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rows as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                @foreach(array_keys($columns) as $key)
                                    <td>
                                        @if($key === 'status')
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($row->$key ?? '-') }}
                                            </span>
                                        @else
                                            {{ $row->$key ?? '-' }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($columns) + 1 }}"
                                    class="text-center text-muted py-4">
                                    Tidak ada data laporan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<style>
@media print {
    body {
        background: white !important;
    }

    .sidebar,
    .topbar,
    nav,
    form,
    button,
    .btn,
    .no-print {
        display: none !important;
    }

    .main-content,
    .content,
    .container-fluid {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
    }

    table {
        width: 100% !important;
        font-size: 10px;
    }

    th, td {
        padding: 6px !important;
    }
}
</style>
@endsection
