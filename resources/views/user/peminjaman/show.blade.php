
@extends('layouts.user')

@section('title', 'Detail Peminjaman')

@section('content')

@php
    $statusInfo = [
        'pending' => [
            'label' => 'Menunggu Persetujuan',
            'color' => 'warning',
            'icon' => 'clock-history',
            'description' => 'Pengajuan kamu sedang menunggu pemeriksaan admin.'
        ],
        'approved' => [
            'label' => 'Disetujui',
            'color' => 'success',
            'icon' => 'check-circle',
            'description' => 'Pengajuan telah disetujui admin. Silakan gunakan barang sesuai ketentuan.'
        ],
        'rejected' => [
            'label' => 'Ditolak',
            'color' => 'danger',
            'icon' => 'x-circle',
            'description' => 'Pengajuan peminjaman belum dapat disetujui.'
        ],
        'returned' => [
            'label' => 'Selesai',
            'color' => 'primary',
            'icon' => 'clipboard-check',
            'description' => 'Proses peminjaman dan pengembalian telah selesai.'
        ],
        'cancelled' => [
            'label' => 'Dibatalkan',
            'color' => 'secondary',
            'icon' => 'slash-circle',
            'description' => 'Pengajuan ini telah dibatalkan.'
        ],
    ];

    $status = $statusInfo[$item->status] ?? [
        'label' => ucfirst($item->status),
        'color' => 'secondary',
        'icon' => 'info-circle',
        'description' => 'Status pengajuan.'
    ];
@endphp

<div class="mb-4">
    <a href="{{ route('user.peminjaman.index') }}"
       class="text-secondary text-decoration-none">
        <i class="bi bi-arrow-left"></i> Kembali ke Riwayat Peminjaman
    </a>
</div>

{{-- JUDUL DAN STATUS --}}
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Detail Peminjaman</h3>
        <p class="text-secondary mb-0">
            Nomor Pengajuan:
            <strong>#PMJ-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</strong>
        </p>
    </div>

    <span class="badge text-bg-{{ $status['color'] }} px-3 py-2 fs-6">
        <i class="bi bi-{{ $status['icon'] }}"></i>
        {{ $status['label'] }}
    </span>
</div>

{{-- INFORMASI STATUS --}}
<div class="alert alert-{{ $status['color'] }} border-0 shadow-sm mb-4">
    <div class="d-flex gap-3 align-items-center">
        <i class="bi bi-{{ $status['icon'] }} fs-3"></i>
        <div>
            <strong>{{ $status['label'] }}</strong>
            <div>{{ $status['description'] }}</div>
        </div>
    </div>
</div>

{{-- INFORMASI PENGAJUAN --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-file-text text-primary"></i>
            Informasi Pengajuan
        </h5>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="detail-field">
                    <small>Nama Peminjam</small>
                    <strong>{{ $item->nama_peminjam }}</strong>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-field">
                    <small>Email</small>
                    <strong>{{ $item->email_peminjam }}</strong>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-field">
                    <small>Nama Penanggung Jawab</small>
                    <strong>{{ $item->nama_penanggung_jawab }}</strong>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-field">
                    <small>Tanggal Pengajuan</small>
                    <strong>{{ \Carbon\Carbon::parse($item->created_at)->format('d F Y, H:i') }}</strong>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-field">
                    <small>Tanggal Peminjaman</small>
                    <strong>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d F Y') }}</strong>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-field">
                    <small>Rencana Pengembalian</small>
                    <strong>{{ \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->format('d F Y') }}</strong>
                </div>
            </div>
        </div>

        @if($item->catatan)
            <hr>
            <small class="text-secondary">Catatan Tambahan</small>
            <p class="mb-0 mt-1">{{ $item->catatan }}</p>
        @endif

        @if($item->surat_path)
            <hr>
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <strong><i class="bi bi-file-earmark-pdf text-danger"></i> Surat Peminjaman</strong>
                    <div class="small text-secondary">Dokumen yang diunggah saat pengajuan.</div>
                </div>

                <a href="{{ asset('storage/' . $item->surat_path) }}"
                   target="_blank"
                   rel="noopener"
                   class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-eye"></i> Lihat Surat
                </a>
            </div>
        @endif

    </div>
</div>

{{-- DAFTAR BARANG --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-box-seam text-primary"></i>
            Barang yang Diajukan
        </h5>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Barang</th>
                        <th>Kode</th>
                        <th>Jumlah</th>
                        <th>Kondisi Saat Ini</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($detailBarang as $index => $barang)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($barang->foto)
                                        <img
                                            src="{{ asset('storage/' . $barang->foto) }}"
                                            alt="{{ $barang->nama }}"
                                            style="width:48px;height:48px;object-fit:contain;background:#f0f5fc;border-radius:8px;"
                                        >
                                    @else
                                        <div class="bg-light rounded p-2">
                                            <i class="bi bi-box-seam"></i>
                                        </div>
                                    @endif

                                    <strong>{{ $barang->nama }}</strong>
                                </div>
                            </td>

                            <td>{{ $barang->kode }}</td>
                            <td>{{ $barang->jumlah }}</td>

                            <td>
                                @switch($barang->kondisi)
                                    @case('good')
                                        <span class="badge bg-success-subtle text-success">Baik</span>
                                        @break
                                    @case('damaged')
                                        <span class="badge bg-danger-subtle text-danger">Rusak</span>
                                        @break
                                    @case('maintenance')
                                        <span class="badge bg-warning-subtle text-warning">Perawatan</span>
                                        @break
                                    @default
                                        {{ ucfirst($barang->kondisi) }}
                                @endswitch
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary">
                                Tidak ada detail barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

{{-- ALASAN PENOLAKAN --}}
@if($item->status === 'rejected')
    <div class="card border border-danger shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold text-danger mb-2">
                <i class="bi bi-exclamation-circle"></i>
                Alasan Penolakan
            </h5>

            <p class="mb-0">
                {{ $item->alasan_penolakan ?: 'Admin belum memberikan keterangan.' }}
            </p>
        </div>
    </div>
@endif

{{-- INFORMASI PENGEMBALIAN --}}
@if($pengembalian)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-arrow-return-left text-primary"></i>
                Informasi Pengembalian
            </h5>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="detail-field">
                        <small>Tanggal Kembali Aktual</small>
                        <strong>
                            {{ $pengembalian->tanggal_kembali_aktual
                                ? \Carbon\Carbon::parse($pengembalian->tanggal_kembali_aktual)->format('d F Y')
                                : 'Belum dikembalikan' }}
                        </strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-field">
                        <small>Status Pengembalian</small>
                        <strong>
                            {{ $pengembalian->status === 'confirmed' ? 'Dikonfirmasi Admin' : 'Menunggu Konfirmasi' }}
                        </strong>
                    </div>
                </div>
            </div>

            @if($detailPengembalian->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Barang</th>
                                <th>Baik</th>
                                <th>Rusak</th>
                                <th>Hilang</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($detailPengembalian as $detail)
                                <tr>
                                    <td>{{ $detail->nama_barang }}</td>
                                    <td>{{ $detail->jumlah_baik }}</td>
                                    <td>{{ $detail->jumlah_rusak }}</td>
                                    <td>{{ $detail->jumlah_hilang }}</td>
                                    <td>{{ $detail->catatan ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if($pengembalian->catatan)
                <small class="text-secondary">Catatan Pengembalian</small>
                <p class="mb-0">{{ $pengembalian->catatan }}</p>
            @endif

        </div>
    </div>
@endif

<div class="d-flex justify-content-end flex-wrap gap-2">

    {{-- TOMBOL AJUKAN PENGEMBALIAN --}}
    @if ($item->status === 'approved' && !$pengembalian)
        <a href="{{ route('user.pengembalian.create', $item->id) }}"
           class="btn btn-primary px-4">
            <i class="bi bi-box-arrow-in-left me-1"></i>
            Ajukan Pengembalian
        </a>
    @endif

    {{-- TOMBOL KEMBALI --}}
    <a href="{{ route('user.peminjaman.index') }}"
       class="btn btn-outline-primary px-4">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Riwayat
    </a>

</div>

@endsection

@push('styles')
<style>
    .detail-field {
        height: 100%;
        padding: 14px;
        background: #f7f9fc;
        border-radius: 9px;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .detail-field small {
        color: #64748b;
        font-size: 12px;
    }

    .detail-field strong {
        color: #26364b;
        font-size: 14px;
        overflow-wrap: anywhere;
    }
</style>
@endpush
