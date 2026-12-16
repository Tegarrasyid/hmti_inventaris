
@extends('layouts.admin')

@section('title', 'Detail Pengembalian')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Pengembalian</h4>
            <p class="text-muted mb-0">
                Periksa kondisi barang sebelum mengonfirmasi.
            </p>
        </div>

        <a href="{{ route('admin.pengembalian.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Pengembalian belum dapat dikonfirmasi:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3">

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Informasi Pengembalian</h5>

                    <table class="table table-borderless">
                        <tr>
                            <td width="45%">Nama Peminjam</td>
                            <td class="fw-semibold">{{ $item->nama_peminjam }}</td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td>{{ $item->email }}</td>
                        </tr>
                        <tr>
                            <td>Penanggung Jawab</td>
                            <td>{{ $item->nama_penanggung_jawab }}</td>
                        </tr>
                        <tr>
                            <td>Tanggal Peminjaman</td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}
                            </td>
                        </tr>
                        <tr>
                            <td>Rencana Kembali</td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->format('d-m-Y') }}
                            </td>
                        </tr>
                        <tr>
                            <td>Aktual Kembali</td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_kembali_aktual)->format('d-m-Y') }}
                            </td>
                        </tr>
                        <tr>
                            <td>Status</td>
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
                        </tr>
                        <tr>
                            <td>Hari Terlambat</td>
                            <td>{{ $item->hari_terlambat ?? 0 }} hari</td>
                        </tr>
                        <tr>
                            <td>Catatan</td>
                            <td>{{ $item->catatan ?: '-' }}</td>
                        </tr>
                    </table>

                    @if($item->status == 'confirmed')
                        <hr>
                        <p class="mb-1 text-muted">Dikonfirmasi oleh:</p>
                        <strong>{{ $admin ?? 'Admin' }}</strong>

                        <p class="mb-1 mt-3 text-muted">Tanggal konfirmasi:</p>
                        <strong>
                            {{ $item->tanggal_dikonfirmasi
                                ? \Carbon\Carbon::parse($item->tanggal_dikonfirmasi)->format('d-m-Y H:i')
                                : '-' }}
                        </strong>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Rincian Barang Dikembalikan</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th>Dipinjam</th>
                                    <th>Baik</th>
                                    <th>Rusak</th>
                                    <th>Hilang</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($detail as $baris)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $baris->nama_barang }}</div>
                                            <small class="text-muted">{{ $baris->kode }}</small>
                                        </td>
                                        <td>{{ $baris->jumlah_dipinjam }}</td>
                                        <td class="text-success">{{ $baris->jumlah_baik }}</td>
                                        <td class="text-danger">{{ $baris->jumlah_rusak }}</td>
                                        <td class="text-danger">{{ $baris->jumlah_hilang }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            Belum ada rincian pengembalian.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($item->status == 'pending')
                        <div class="alert alert-warning mt-3">
                            Pastikan jumlah barang baik, rusak, dan hilang sudah sesuai
                            dengan jumlah barang yang dipinjam sebelum melakukan konfirmasi.
                        </div>

                        <form action="{{ route('admin.pengembalian.confirm', $item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin mengonfirmasi pengembalian ini? Stok barang akan diperbarui.');">
                            @csrf

                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-circle"></i>
                                Konfirmasi Pengembalian
                            </button>
                        </form>
                    @else
                        <div class="alert alert-success mt-3 mb-0">
                            Pengembalian ini sudah dikonfirmasi. Stok barang telah diperbarui.
                        </div>
                    @endif

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
