<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArsipBarangController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('barang')
            ->leftJoin('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->whereNotNull('barang.deleted_at')
            ->select(
                'barang.*',
                'kategori.nama as nama_kategori'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('barang.nama', 'like', "%{$search}%")
                    ->orWhere('barang.kode', 'like', "%{$search}%");
            });
        }

        $barang = $query
            ->orderByDesc('barang.deleted_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.arsip-barang.index', compact('barang'));
    }

    public function show(string $id)
    {
        $barang = DB::table('barang')
            ->leftJoin('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->where('barang.id', $id)
            ->whereNotNull('barang.deleted_at')
            ->select(
                'barang.*',
                'kategori.nama as nama_kategori'
            )
            ->first();

        abort_if(!$barang, 404);

        return view('admin.arsip-barang.show', compact('barang'));
    }

    public function restore(string $id)
    {
        $berhasil = DB::transaction(function () use ($id) {
            $barang = DB::table('barang')
                ->where('id', $id)
                ->whereNotNull('deleted_at')
                ->lockForUpdate()
                ->first();

            if (!$barang) {
                return false;
            }

            DB::table('barang')
                ->where('id', $id)
                ->update([
                    'deleted_at' => null,
                    'updated_at' => now(),
                ]);

            return true;
        });

        if (!$berhasil) {
            return back()->with('error', 'Barang tidak ditemukan atau sudah dipulihkan.');
        }

        return redirect()
            ->route('admin.arsip-barang.index')
            ->with('success', 'Barang berhasil dipulihkan ke inventaris aktif.');
    }

    public function destroy(string $id)
    {
        $berhasil = DB::transaction(function () use ($id) {
            $barang = DB::table('barang')
                ->where('id', $id)
                ->whereNotNull('deleted_at')
                ->lockForUpdate()
                ->first();

            if (!$barang) {
                return ['status' => 'not_found'];
            }

            // Periksa riwayat peminjaman.
            $pernahDipinjam = DB::table('detail_peminjaman')
                ->where('barang_id', $id)
                ->exists();

            // Periksa riwayat pengembalian.
            $pernahDikembalikan = DB::table('detail_pengembalian')
                ->join(
                    'detail_peminjaman',
                    'detail_pengembalian.detail_peminjaman_id',
                    '=',
                    'detail_peminjaman.id'
                )
                ->where('detail_peminjaman.barang_id', $id)
                ->exists();

            if ($pernahDipinjam || $pernahDikembalikan) {
                return ['status' => 'has_history'];
            }

            DB::table('barang')
                ->where('id', $id)
                ->delete();

            return [
                'status' => 'deleted',
                'foto' => $barang->foto,
            ];
        });

        if ($berhasil['status'] === 'not_found') {
            return back()->with('error', 'Barang tidak ditemukan di arsip.');
        }

        if ($berhasil['status'] === 'has_history') {
            return back()->with(
                'error',
                'Barang tidak dapat dihapus permanen karena masih memiliki riwayat transaksi.'
            );
        }

        // Hapus foto dari penyimpanan jika penghapusan database berhasil.
        if (!empty($berhasil['foto'])) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($berhasil['foto']);
        }

        return redirect()
            ->route('admin.arsip-barang.index')
            ->with('success', 'Barang berhasil dihapus permanen dari database.');
    }
}
