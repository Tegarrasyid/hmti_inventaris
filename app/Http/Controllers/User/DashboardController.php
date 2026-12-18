<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik hanya untuk pengguna yang sudah login.
        $totalPeminjaman = 0;
        $menunggu = 0;
        $disetujui = 0;
        $selesai = 0;
        $riwayat = collect();

        if (auth()->check() && auth()->user()->role === 'user') {
            $userId = auth()->id();

            $totalPeminjaman = DB::table('peminjaman')
                ->where('user_id', $userId)
                ->count();

            $menunggu = DB::table('peminjaman')
                ->where('user_id', $userId)
                ->where('status', 'pending')
                ->count();

            $disetujui = DB::table('peminjaman')
                ->where('user_id', $userId)
                ->where('status', 'approved')
                ->count();

            $selesai = DB::table('peminjaman')
                ->where('user_id', $userId)
                ->where('status', 'returned')
                ->count();

            $riwayat = DB::table('peminjaman')
                ->where('user_id', $userId)
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();
        }

        // Informasi barang dapat dilihat oleh semua pengunjung.
        $barang = DB::table('barang')
            ->leftJoin('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->whereNull('barang.deleted_at')
            ->where('barang.aktif', true)
            ->select(
                'barang.id',
                'barang.kode',
                'barang.nama',
                'barang.foto',
                'barang.stok_tersedia',
                'barang.kondisi',
                'kategori.nama as kategori'
            )
            ->orderByDesc('barang.stok_tersedia')
            ->limit(4)
            ->get();

        return view('user.dashboard', compact(
            'totalPeminjaman',
            'menunggu',
            'disetujui',
            'selesai',
            'barang',
            'riwayat'
        ));
    }
}
