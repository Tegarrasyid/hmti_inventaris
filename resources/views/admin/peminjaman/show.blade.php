
@extends('layouts.admin')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="page-heading">
    <div>
        <h4>Detail Peminjaman</h4>
        <p>Periksa informasi pengajuan dan barang yang dipinjam.</p>
    </div>
    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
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

<div class="row g-3">
    <div class="col-lg-8">
        <div class="panel mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Informasi Pengajuan</h6>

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
            </div>

            <div class="table-responsive">
                <table class="table">
                    <tr>
                        <th width="38%">Nama Peminjam</th>
                        <td>{{ $item->nama_peminjam }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $item->email }}</td>
                    </tr>
                    <tr>
                        <th>Penanggung Jawab</th>
                        <td>{{ $item->nama_penanggung_jawab }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Peminjaman</th>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Rencana Pengembalian</th>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Pengajuan</th>
                        <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d F Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Surat Peminjaman</th>
                        <td>
                            @if($item->surat_path)
                                <a href="{{ asset('storage/'.$item->surat_path) }}"
                                   target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-file-earmark-pdf me-1"></i>
                                    Lihat Surat
                                </a>
                            @else
                                <span class="text-secondary">Tidak ada surat</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $item->catatan ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="panel">
            <h6 class="fw-bold mb-3">Barang yang Diajukan</h6>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Barang</th>
                            <th>Jumlah Diminta</th>
                            <th>Stok Tersedia Saat Ini</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($detail as $index => $barang)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($barang->foto)
                                            <img src="{{ asset('storage/'.$barang->foto) }}"
                                                 style="width:42px;height:42px;object-fit:cover;border-radius:7px">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                 style="width:42px;height:42px">
                                                <i class="bi bi-image text-secondary"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold">{{ $barang->nama_barang }}</div>
                                            <small class="text-secondary">{{ $barang->kode }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $barang->jumlah }} unit</td>
                                <td>{{ $barang->stok_tersedia }} unit</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel">
            <h6 class="fw-bold mb-3">Keputusan Peminjaman</h6>

            @if($item->status === 'pending')
                <p class="text-secondary small">
                    Pastikan data anggota, tanggal, surat, dan ketersediaan barang sudah diperiksa.
                </p>

                <form action="{{ route('admin.peminjaman.approve', $item->id) }}"
                      method="POST"
                      onsubmit="return confirm('Setujui peminjaman ini? Stok barang akan dikurangi.')">
                    @csrf
                    <button class="btn btn-success w-100 mb-3">
                        <i class="bi bi-check-circle me-1"></i> Setujui Peminjaman
                    </button>
                </form>

                <hr>

                <form action="{{ route('admin.peminjaman.reject', $item->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menolak pengajuan ini?')">
                    @csrf

                    <label class="form-label fw-semibold">Alasan Penolakan</label>
                    <textarea name="alasan_penolakan" rows="4"
                              class="form-control mb-2"
                              placeholder="Tuliskan alasan penolakan..."
                              required>{{ old('alasan_penolakan') }}</textarea>

                    <button class="btn btn-danger w-100">
                        <i class="bi bi-x-circle me-1"></i> Tolak Peminjaman
                    </button>
                </form>
            @else
                <p class="text-secondary small">
                    Pengajuan ini sudah memiliki keputusan dan tidak dapat diproses kembali.
                </p>

                <div class="border rounded p-3">
                    <div class="text-secondary small mb-1">Diproses oleh</div>
                    <strong>{{ $admin ?: 'Admin tidak tersedia' }}</strong>

                    <div class="text-secondary small mt-3 mb-1">Tanggal keputusan</div>
                    <strong>
                        {{ $item->tanggal_disetujui
                            ? \Carbon\Carbon::parse($item->tanggal_disetujui)->format('d-m-Y H:i')
                            : '-' }}
                    </strong>
                </div>

                @if($item->status === 'rejected')
                    <div class="alert alert-danger mt-3 mb-0">
                        <strong>Alasan penolakan:</strong>
                        <p class="mb-0 mt-1">{{ $item->alasan_penolakan }}</p>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
