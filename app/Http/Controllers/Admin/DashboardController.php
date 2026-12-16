<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = DB::table('barang')->whereNull('deleted_at')->count();
        $totalStok = DB::table('barang')->whereNull('deleted_at')->sum('stok_total');
        $totalKategori = DB::table('kategori')->count();

        $totalAnggota = DB::table('users')
            ->where('role', 'user')
            ->count();

        $totalAdmin = DB::table('users')
            ->where('role', 'admin')
            ->count();

        $menungguPersetujuan = DB::table('peminjaman')
            ->where('status', 'pending')
            ->count();

        $peminjamanAktif = DB::table('peminjaman')
            ->whereIn('status', ['approved'])
            ->count();

        $barangRusak = DB::table('barang')
            ->whereNull('deleted_at')
            ->sum('stok_rusak');

        $barangHilang = DB::table('barang')
            ->whereNull('deleted_at')
            ->sum('stok_hilang');

        $grafikLabels = [];
        $grafikPeminjaman = [];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);

            $grafikLabels[] = $bulan->translatedFormat('M');

            $grafikPeminjaman[] = DB::table('peminjaman')
                ->whereYear('tanggal_pinjam', $bulan->year)
                ->whereMonth('tanggal_pinjam', $bulan->month)
                ->count();
        }

        $peminjamanTerbaru = DB::table('peminjaman')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->select(
                'peminjaman.id',
                'peminjaman.nama_penanggung_jawab',
                'peminjaman.tanggal_pinjam',
                'peminjaman.status',
                'users.name as nama_peminjam'
            )
            ->latest('peminjaman.created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBarang',
            'totalStok',
            'totalKategori',
            'totalAnggota',
            'totalAdmin',
            'menungguPersetujuan',
            'peminjamanAktif',
            'barangRusak',
            'barangHilang',
            'grafikLabels',
            'grafikPeminjaman',
            'peminjamanTerbaru'
        ));
    }
}
