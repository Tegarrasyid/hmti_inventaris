
@extends('layouts.user')

@section('title', 'Riwayat Peminjaman')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Riwayat Peminjaman</h3>
    <p class="text-secondary mb-0">
        Pantau seluruh pengajuan peminjaman barang yang pernah kamu lakukan.
    </p>
</div>

{{-- RINGKASAN --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-lg-3">
        <div class="history-stat">
            <div class="history-stat-icon blue">
                <i class="bi bi-journal-text"></i>
            </div>
            <div>
                <small>Total Pengajuan</small>
                <h4>{{ $ringkasan->total ?? 0 }}</h4>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="history-stat">
            <div class="history-stat-icon orange">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <small>Menunggu</small>
                <h4>{{ $ringkasan->menunggu ?? 0 }}</h4>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="history-stat">
            <div class="history-stat-icon green">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <small>Disetujui</small>
                <h4>{{ $ringkasan->disetujui ?? 0 }}</h4>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="history-stat">
            <div class="history-stat-icon purple">
                <i class="bi bi-flag"></i>
            </div>
            <div>
                <small>Selesai</small>
                <h4>{{ $ringkasan->selesai ?? 0 }}</h4>
            </div>
        </div>
    </div>

</div>

{{-- FILTER STATUS --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('user.peminjaman.index') }}" method="GET">
            <div class="row g-2 align-items-end">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filter Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                            Menunggu Persetujuan
                        </option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                            Disetujui
                        </option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                        <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>
                            Selesai
                        </option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                            Dibatalkan
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel"></i> Terapkan
                    </button>

                    <a href="{{ route('user.peminjaman.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- TABEL RIWAYAT --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Daftar Pengajuan</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle table-hover">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>ID Pengajuan</th>
                        <th>Tanggal Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($peminjaman as $index => $item)
                        @php
                            $status = [
                                'pending' => ['Menunggu', 'warning'],
                                'approved' => ['Disetujui', 'success'],
                                'rejected' => ['Ditolak', 'danger'],
                                'returned' => ['Selesai', 'primary'],
                                'cancelled' => ['Dibatalkan', 'secondary'],
                            ][$item->status] ?? [ucfirst($item->status), 'secondary'];
                        @endphp

                        <tr>
                            <td>{{ $peminjaman->firstItem() + $index }}</td>

                            <td>
                                <strong>#PMJ-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</strong>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                <span class="badge text-bg-{{ $status[1] }}">
                                    {{ $status[0] }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('user.peminjaman.show', $item->id) }}"
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-clipboard-x text-secondary"
                                   style="font-size: 42px;"></i>

                                <h6 class="fw-bold mt-3">
                                    Belum Ada Riwayat Peminjaman
                                </h6>

                                <p class="text-secondary small">
                                    Kamu belum pernah mengajukan peminjaman barang.
                                </p>

                                <a href="{{ route('user.barang.index') }}"
                                   class="btn btn-primary btn-sm">
                                    Lihat Daftar Barang
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $peminjaman->links() }}
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .history-stat {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        padding: 17px;
        display: flex;
        align-items: center;
        gap: 12px;
        height: 100%;
    }

    .history-stat-icon {
        width: 43px;
        height: 43px;
        min-width: 43px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 11px;
        font-size: 20px;
    }

    .history-stat-icon.blue { background: #e6f1ff; color: #1765c1; }
    .history-stat-icon.orange { background: #fff2df; color: #e49a23; }
    .history-stat-icon.green { background: #e1f7eb; color: #15945b; }
    .history-stat-icon.purple { background: #f0eaff; color: #7954c8; }

    .history-stat small {
        color: #64748b;
        font-size: 11px;
    }

    .history-stat h4 {
        color: #082b63;
        font-weight: bold;
        margin: 3px 0 0;
    }
</style>
@endpush
