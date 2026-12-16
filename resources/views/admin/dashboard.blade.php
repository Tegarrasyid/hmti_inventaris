@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<div class="page-heading">
    <div>
        <h4>Dashboard Admin</h4>
        <p>Selamat datang di panel admin Inventaris HMTI UMP.</p>
    </div>

    <div class="text-secondary small">
        <i class="bi bi-calendar3 me-1"></i>
        {{ now()->translatedFormat('l, d F Y') }}
    </div>
</div>

<div class="row g-3 mb-4">

    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <small>Total Barang</small>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
            <h3>{{ number_format($totalBarang) }}</h3>
            <div class="trend">
                <i class="bi bi-boxes"></i>
                {{ number_format($totalStok) }} unit stok
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <small>Peminjaman Aktif</small>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-clipboard-check"></i>
                </div>
            </div>
            <h3>{{ number_format($peminjamanAktif) }}</h3>
            <div class="trend">Peminjaman disetujui</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <small>Menunggu Persetujuan</small>
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <h3>{{ number_format($menungguPersetujuan) }}</h3>
            <div class="text-warning small">Perlu ditindaklanjuti</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <small>Total Pengguna</small>
                <div class="stat-icon bg-info-subtle text-info">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <h3>{{ number_format($totalAnggota + $totalAdmin) }}</h3>
            <div class="trend">
                {{ $totalAnggota }} anggota · {{ $totalAdmin }} admin
            </div>
        </div>
    </div>

</div>

<div class="row g-3 mb-4">

    <div class="col-lg-8">
        <div class="panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="panel-title mb-0">Grafik Peminjaman 6 Bulan Terakhir</div>
                <span class="text-secondary small">Data bulanan</span>
            </div>

            <div style="height:270px">
                <canvas id="loanChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-title">Kondisi Inventaris</div>

            <div class="d-flex justify-content-center" style="height:210px">
                <canvas id="conditionChart"></canvas>
            </div>

            <div class="mt-3 small">
                <div class="d-flex justify-content-between mb-2">
                    <span><i class="bi bi-circle-fill text-success me-2"></i>Barang tersedia</span>
                    <strong>{{ $totalStok - $barangRusak - $barangHilang }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span><i class="bi bi-circle-fill text-warning me-2"></i>Barang rusak</span>
                    <strong>{{ $barangRusak }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span><i class="bi bi-circle-fill text-danger me-2"></i>Barang hilang</span>
                    <strong>{{ $barangHilang }}</strong>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row g-3">

    <div class="col-lg-8">
        <div class="panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="panel-title mb-0">Peminjaman Terbaru</div>
                <a href="{{ url('/admin/peminjaman') }}" class="small text-primary text-decoration-none">
                    Lihat semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Peminjam</th>
                            <th>Penanggung Jawab</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamanTerbaru as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $item->nama_peminjam }}</td>
                                <td>{{ $item->nama_penanggung_jawab }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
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
                                        <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">
                                    Belum ada data peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-title">Ringkasan Inventaris</div>

            <div class="d-flex justify-content-between border-bottom py-3">
                <span class="text-secondary">Total kategori</span>
                <strong>{{ $totalKategori }}</strong>
            </div>

            <div class="d-flex justify-content-between border-bottom py-3">
                <span class="text-secondary">Total anggota</span>
                <strong>{{ $totalAnggota }}</strong>
            </div>

            <div class="d-flex justify-content-between border-bottom py-3">
                <span class="text-secondary">Barang rusak</span>
                <strong class="text-warning">{{ $barangRusak }}</strong>
            </div>

            <div class="d-flex justify-content-between py-3">
                <span class="text-secondary">Barang hilang</span>
                <strong class="text-danger">{{ $barangHilang }}</strong>
            </div>

            <a href="{{ url('/admin/barang') }}" class="btn btn-primary w-100 mt-3">
                <i class="bi bi-box-seam me-1"></i> Kelola Inventaris
            </a>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('loanChart'), {
        type: 'line',
        data: {
            labels: @json($grafikLabels),
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: @json($grafikPeminjaman),
                borderColor: '#2463d3',
                backgroundColor: 'rgba(36, 99, 211, 0.12)',
                fill: true,
                tension: 0.35,
                borderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    new Chart(document.getElementById('conditionChart'), {
        type: 'doughnut',
        data: {
            labels: ['Tersedia', 'Rusak', 'Hilang'],
            datasets: [{
                data: [
                    {{ max(0, $totalStok - $barangRusak - $barangHilang) }},
                    {{ $barangRusak }},
                    {{ $barangHilang }}
                ],
                backgroundColor: ['#16a36a', '#f2a900', '#e34b4b'],
                borderWidth: 0
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endpush
