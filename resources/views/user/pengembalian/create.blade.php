
@extends('layouts.user')

@section('title', 'Ajukan Pengembalian')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <a href="{{ route('user.peminjaman.show', $peminjaman->id) }}"
           class="text-decoration-none text-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Detail Peminjaman
        </a>

        <h3 class="fw-bold mt-3">Ajukan Pengembalian Barang</h3>
        <p class="text-secondary">
            Isi informasi pengembalian barang yang telah kamu pinjam.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Pengajuan belum dapat dikirim.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Informasi Peminjaman</h5>

            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-secondary">Kode Peminjaman</small>
                    <div class="fw-semibold">
                        PJM-{{ str_pad($peminjaman->id, 4, '0', STR_PAD_LEFT) }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary">Tanggal Pinjam</small>
                    <div class="fw-semibold">
                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary">Rencana Kembali</small>
                    <div class="fw-semibold">
                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_rencana_kembali)->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('user.pengembalian.store', $peminjaman->id) }}"
          method="POST">
        @csrf

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">Tanggal Pengembalian</h5>

                <label class="form-label">Tanggal Kembali Aktual</label>
                <input type="date"
                       name="tanggal_kembali_aktual"
                       class="form-control"
                       value="{{ old('tanggal_kembali_aktual', date('Y-m-d')) }}"
                       max="{{ date('Y-m-d') }}"
                       required>

                <div class="form-text">
                    Masukkan tanggal saat barang benar-benar dikembalikan.
                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-2">Kondisi Barang</h5>
                <p class="text-secondary small">
                    Laporkan kondisi seluruh barang yang kamu pinjam.
                    Admin akan memeriksa kembali kondisi fisiknya.
                </p>

                @foreach ($detail as $item)
                    <div class="border rounded-3 p-3 mb-3">

                        <div class="mb-3">
                            <div class="fw-bold">{{ $item->nama_barang }}</div>
                            <small class="text-secondary">
                                Kode: {{ $item->kode }} |
                                Jumlah dipinjam: {{ $item->jumlah }}
                            </small>
                        </div>

                        <input type="hidden"
                               name="detail[{{ $item->detail_peminjaman_id }}][jumlah_dipinjam]"
                               value="{{ $item->jumlah }}">

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label text-success">
                                    Jumlah Baik
                                </label>
                                <input type="number"
                                       name="detail[{{ $item->detail_peminjaman_id }}][jumlah_baik]"
                                       class="form-control"
                                       min="0"
                                       max="{{ $item->jumlah }}"
                                       value="{{ old('detail.'.$item->detail_peminjaman_id.'.jumlah_baik', $item->jumlah) }}"
                                       required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label text-warning">
                                    Jumlah Rusak
                                </label>
                                <input type="number"
                                       name="detail[{{ $item->detail_peminjaman_id }}][jumlah_rusak]"
                                       class="form-control"
                                       min="0"
                                       max="{{ $item->jumlah }}"
                                       value="{{ old('detail.'.$item->detail_peminjaman_id.'.jumlah_rusak', 0) }}"
                                       required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label text-danger">
                                    Jumlah Hilang
                                </label>
                                <input type="number"
                                       name="detail[{{ $item->detail_peminjaman_id }}][jumlah_hilang]"
                                       class="form-control"
                                       min="0"
                                       max="{{ $item->jumlah }}"
                                       value="{{ old('detail.'.$item->detail_peminjaman_id.'.jumlah_hilang', 0) }}"
                                       required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">
                                    Catatan Kondisi Barang
                                </label>
                                <textarea
                                    name="detail[{{ $item->detail_peminjaman_id }}][catatan]"
                                    class="form-control"
                                    rows="2"
                                    placeholder="Contoh: Barang masih berfungsi dengan baik.">{{ old('detail.'.$item->detail_peminjaman_id.'.catatan') }}</textarea>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="mt-3">
                    <label class="form-label">Catatan Pengembalian</label>
                    <textarea name="catatan"
                              class="form-control"
                              rows="3"
                              placeholder="Tambahkan catatan jika diperlukan...">{{ old('catatan') }}</textarea>
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('user.peminjaman.show', $peminjaman->id) }}"
               class="btn btn-light border px-4">
                Batal
            </a>

            <button type="submit"
                    class="btn btn-primary px-4"
                    onclick="return confirm('Apakah data pengembalian sudah benar dan ingin dikirim?')">
                <i class="bi bi-send me-1"></i>
                Kirim Pengajuan
            </button>
        </div>
    </form>

</div>
@endsection
