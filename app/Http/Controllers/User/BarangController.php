<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('barang')
            ->leftJoin('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->whereNull('barang.deleted_at')
            ->where('barang.aktif', true)
            ->select(
                'barang.id',
                'barang.kode',
                'barang.nama',
                'barang.deskripsi',
                'barang.foto',
                'barang.stok_total',
                'barang.stok_tersedia',
                'barang.stok_rusak',
                'barang.stok_hilang',
                'barang.kondisi',
                'barang.lokasi',
                'kategori.nama as kategori'
            );

        // Pencarian nama atau kode barang.
        if ($request->filled('q')) {
            $q = trim($request->q);

            $query->where(function ($sub) use ($q) {
                $sub->where('barang.nama', 'like', "%{$q}%")
                    ->orWhere('barang.kode', 'like', "%{$q}%");
            });
        }

        // Filter kategori.
        if ($request->filled('kategori')) {
            $query->where('barang.kategori_id', $request->kategori);
        }

        // Filter ketersediaan.
        if ($request->ketersediaan === 'tersedia') {
            $query->where('barang.stok_tersedia', '>', 0);
        } elseif ($request->ketersediaan === 'habis') {
            $query->where('barang.stok_tersedia', 0);
        }

        $barang = $query
            ->orderBy('barang.nama')
            ->paginate(12)
            ->withQueryString();

        $kategori = DB::table('kategori')
            ->orderBy('nama')
            ->get();

        return view('user.barang.index', compact(
            'barang',
            'kategori'
        ));
    }

    public function show($id)
    {
        $item = DB::table('barang')
            ->leftJoin('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->where('barang.id', $id)
            ->whereNull('barang.deleted_at')
            ->where('barang.aktif', true)
            ->select(
                'barang.id',
                'barang.kode',
                'barang.nama',
                'barang.deskripsi',
                'barang.foto',
                'barang.stok_total',
                'barang.stok_tersedia',
                'barang.stok_rusak',
                'barang.stok_hilang',
                'barang.kondisi',
                'barang.lokasi',
                'kategori.nama as kategori'
            )
            ->first();

        if (!$item) {
            abort(404, 'Barang tidak ditemukan atau sudah tidak tersedia.');
        }

        return view('user.barang.show', compact('item'));
    }
}
