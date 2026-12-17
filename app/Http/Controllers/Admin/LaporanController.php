<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    private function getReportData(string $jenis, Request $request): array
    {
        $q = trim($request->query('q', ''));
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');

        $columns = [];
        $rows = collect();

        if ($jenis === 'barang') {
            $columns = [
                'kode' => 'Kode Barang',
                'nama' => 'Nama Barang',
                'kategori' => 'Kategori',
                'stok_total' => 'Stok Total',
                'stok_tersedia' => 'Stok Tersedia',
                'stok_rusak' => 'Stok Rusak',
                'stok_hilang' => 'Stok Hilang',
                'lokasi' => 'Lokasi',
            ];

            $query = DB::table('barang')
                ->leftJoin('kategori', 'barang.kategori_id', '=', 'kategori.id')
                ->whereNull('barang.deleted_at')
                ->select(
                    'barang.kode',
                    'barang.nama',
                    'kategori.nama as kategori',
                    'barang.stok_total',
                    'barang.stok_tersedia',
                    'barang.stok_rusak',
                    'barang.stok_hilang',
                    'barang.lokasi'
                );

            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('barang.kode', 'like', "%{$q}%")
                        ->orWhere('barang.nama', 'like', "%{$q}%")
                        ->orWhere('kategori.nama', 'like', "%{$q}%");
                });
            }

            $rows = $query->orderBy('barang.nama')->get();
        }

        elseif ($jenis === 'peminjaman') {
            $columns = [
                'id' => 'ID Peminjaman',
                'peminjam' => 'Nama Peminjam',
                'email' => 'Email',
                'penanggung_jawab' => 'Penanggung Jawab',
                'tanggal_pinjam' => 'Tanggal Pinjam',
                'tanggal_rencana_kembali' => 'Rencana Kembali',
                'status' => 'Status',
                'alasan_penolakan' => 'Alasan Penolakan',
            ];

            $query = DB::table('peminjaman')
                ->join('users', 'peminjaman.user_id', '=', 'users.id')
                ->select(
                    'peminjaman.id',
                    'users.name as peminjam',
                    'users.email',
                    'peminjaman.nama_penanggung_jawab as penanggung_jawab',
                    'peminjaman.tanggal_pinjam',
                    'peminjaman.tanggal_rencana_kembali',
                    'peminjaman.status',
                    'peminjaman.alasan_penolakan'
                );

            if ($dari) {
                $query->whereDate('peminjaman.tanggal_pinjam', '>=', $dari);
            }

            if ($sampai) {
                $query->whereDate('peminjaman.tanggal_pinjam', '<=', $sampai);
            }

            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('users.name', 'like', "%{$q}%")
                        ->orWhere('users.email', 'like', "%{$q}%")
                        ->orWhere('peminjaman.nama_penanggung_jawab', 'like', "%{$q}%");
                });
            }

            $rows = $query->orderByDesc('peminjaman.tanggal_pinjam')->get();
        }

        elseif ($jenis === 'pengembalian') {
            $columns = [
                'id' => 'ID Pengembalian',
                'peminjam' => 'Nama Peminjam',
                'tanggal_kembali_aktual' => 'Tanggal Kembali',
                'total_baik' => 'Jumlah Baik',
                'total_rusak' => 'Jumlah Rusak',
                'total_hilang' => 'Jumlah Hilang',
                'status' => 'Status Pengembalian',
            ];

            $rekapDetail = DB::table('detail_pengembalian')
                ->select('pengembalian_id')
                ->selectRaw('SUM(jumlah_baik) as total_baik')
                ->selectRaw('SUM(jumlah_rusak) as total_rusak')
                ->selectRaw('SUM(jumlah_hilang) as total_hilang')
                ->groupBy('pengembalian_id');

            $query = DB::table('pengembalian')
                ->join('peminjaman', 'pengembalian.peminjaman_id', '=', 'peminjaman.id')
                ->join('users', 'peminjaman.user_id', '=', 'users.id')
                ->leftJoinSub($rekapDetail, 'rekap', function ($join) {
                    $join->on('pengembalian.id', '=', 'rekap.pengembalian_id');
                })
                ->select(
                    'pengembalian.id',
                    'users.name as peminjam',
                    'pengembalian.tanggal_kembali_aktual',
                    'rekap.total_baik',
                    'rekap.total_rusak',
                    'rekap.total_hilang',
                    'pengembalian.status'
                );

            if ($dari) {
                $query->whereDate('pengembalian.tanggal_kembali_aktual', '>=', $dari);
            }

            if ($sampai) {
                $query->whereDate('pengembalian.tanggal_kembali_aktual', '<=', $sampai);
            }

            if ($q !== '') {
                $query->where('users.name', 'like', "%{$q}%");
            }

            $rows = $query->orderByDesc('pengembalian.tanggal_kembali_aktual')->get();
        }

        else {
            $jenis = 'kondisi';

            $columns = [
                'kode' => 'Kode Barang',
                'nama' => 'Nama Barang',
                'kategori' => 'Kategori',
                'stok_total' => 'Stok Total',
                'stok_rusak' => 'Stok Rusak',
                'stok_hilang' => 'Stok Hilang',
                'lokasi' => 'Lokasi',
            ];

            $query = DB::table('barang')
                ->leftJoin('kategori', 'barang.kategori_id', '=', 'kategori.id')
                ->whereNull('barang.deleted_at')
                ->where(function ($sub) {
                    $sub->where('barang.stok_rusak', '>', 0)
                        ->orWhere('barang.stok_hilang', '>', 0);
                })
                ->select(
                    'barang.kode',
                    'barang.nama',
                    'kategori.nama as kategori',
                    'barang.stok_total',
                    'barang.stok_rusak',
                    'barang.stok_hilang',
                    'barang.lokasi'
                );

            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('barang.kode', 'like', "%{$q}%")
                        ->orWhere('barang.nama', 'like', "%{$q}%");
                });
            }

            $rows = $query->orderBy('barang.nama')->get();
        }

        return [
            'jenis' => $jenis,
            'columns' => $columns,
            'rows' => $rows,
        ];
    }

    public function index(Request $request)
    {
        $jenis = $request->query('jenis', 'barang');

        if (!in_array($jenis, ['barang', 'peminjaman', 'pengembalian', 'kondisi'])) {
            $jenis = 'barang';
        }

        $report = $this->getReportData($jenis, $request);

        return view('admin.laporan.index', [
            'jenis' => $report['jenis'],
            'columns' => $report['columns'],
            'rows' => $report['rows'],
        ]);
    }

    public function export(Request $request)
    {
        $jenis = $request->query('jenis', 'barang');

        if (!in_array($jenis, ['barang', 'peminjaman', 'pengembalian', 'kondisi'])) {
            $jenis = 'barang';
        }

        $report = $this->getReportData($jenis, $request);

        $filename = 'laporan-' . $jenis . '-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($report) {
            $output = fopen('php://output', 'w');

            // BOM agar karakter UTF-8 terbaca dengan baik oleh Excel.
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, array_values($report['columns']), ';');

            foreach ($report['rows'] as $row) {
                $values = [];

                foreach (array_keys($report['columns']) as $key) {
                    $values[] = $row->$key ?? '';
                }

                fputcsv($output, $values, ';');
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
