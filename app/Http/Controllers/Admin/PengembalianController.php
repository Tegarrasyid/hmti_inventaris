<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use App\Models\User;
use App\Notifications\PeminjamanNotification;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('pengembalian')
            ->join('peminjaman', 'pengembalian.peminjaman_id', '=', 'peminjaman.id')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->select(
                'pengembalian.*',
                'peminjaman.id as kode_peminjaman',
                'peminjaman.nama_penanggung_jawab',
                'peminjaman.tanggal_rencana_kembali',
                'users.name as nama_peminjam'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('peminjaman.nama_penanggung_jawab', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('pengembalian.status', $request->status);
        }

        $pengembalian = $query
            ->orderByDesc('pengembalian.created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    public function show(string $id)
    {
        $item = DB::table('pengembalian')
            ->join('peminjaman', 'pengembalian.peminjaman_id', '=', 'peminjaman.id')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->where('pengembalian.id', $id)
            ->select(
                'pengembalian.*',
                'peminjaman.nama_penanggung_jawab',
                'peminjaman.tanggal_pinjam',
                'peminjaman.tanggal_rencana_kembali',
                'peminjaman.status as status_peminjaman',
                'users.name as nama_peminjam',
                'users.email'
            )
            ->first();

        abort_if(!$item, 404);

        $detail = DB::table('detail_pengembalian')
            ->join('detail_peminjaman', 'detail_pengembalian.detail_peminjaman_id', '=', 'detail_peminjaman.id')
            ->join('barang', 'detail_peminjaman.barang_id', '=', 'barang.id')
            ->where('detail_pengembalian.pengembalian_id', $id)
            ->select(
                'detail_pengembalian.*',
                'detail_peminjaman.jumlah as jumlah_dipinjam',
                'barang.kode',
                'barang.nama as nama_barang'
            )
            ->get();

        $admin = null;

        if ($item->diterima_oleh) {
            $admin = DB::table('users')
                ->where('id', $item->diterima_oleh)
                ->value('name');
        }

        return view('admin.pengembalian.show', compact('item', 'detail', 'admin'));
    }


/**
 * Menyimpan hasil pemeriksaan admin.
 */
public function update(Request $request, string $id)
{
    $validated = $request->validate([
        'detail' => ['required', 'array', 'min:1'],
        'detail.*.jumlah_baik' => ['required', 'integer', 'min:0'],
        'detail.*.jumlah_rusak' => ['required', 'integer', 'min:0'],
        'detail.*.jumlah_hilang' => ['required', 'integer', 'min:0'],
        'detail.*.catatan' => ['nullable', 'string', 'max:500'],
    ]);

    DB::transaction(function () use ($id, $validated) {
        $pengembalian = DB::table('pengembalian')
            ->where('id', $id)
            ->lockForUpdate()
            ->first();

        if (!$pengembalian) {
            abort(404, 'Data pengembalian tidak ditemukan.');
        }

        if ($pengembalian->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => 'Pemeriksaan tidak dapat diubah karena pengembalian sudah dikonfirmasi.',
            ]);
        }

        $detail = DB::table('detail_pengembalian')
            ->join(
                'detail_peminjaman',
                'detail_pengembalian.detail_peminjaman_id',
                '=',
                'detail_peminjaman.id'
            )
            ->where('detail_pengembalian.pengembalian_id', $id)
            ->select(
                'detail_pengembalian.id',
                'detail_pengembalian.detail_peminjaman_id',
                'detail_peminjaman.jumlah as jumlah_dipinjam'
            )
            ->orderBy('detail_pengembalian.id')
            ->lockForUpdate()
            ->get();

        if ($detail->isEmpty()) {
            throw ValidationException::withMessages([
                'detail' => 'Detail pengembalian tidak ditemukan.',
            ]);
        }

        if (count($validated['detail']) !== $detail->count()) {
            throw ValidationException::withMessages([
                'detail' => 'Semua barang harus diperiksa.',
            ]);
        }

        foreach ($detail as $baris) {
            $input = $validated['detail'][$baris->id] ?? null;

            if (!$input) {
                throw ValidationException::withMessages([
                    'detail' => 'Data pemeriksaan salah satu barang belum lengkap.',
                ]);
            }

            $jumlahKembali =
                (int) $input['jumlah_baik'] +
                (int) $input['jumlah_rusak'] +
                (int) $input['jumlah_hilang'];

            if ($jumlahKembali !== (int) $baris->jumlah_dipinjam) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Total jumlah baik, rusak, dan hilang harus sama dengan jumlah barang yang dipinjam.',
                ]);
            }

            DB::table('detail_pengembalian')
                ->where('id', $baris->id)
                ->where('pengembalian_id', $id)
                ->update([
                    'jumlah_baik' => $input['jumlah_baik'],
                    'jumlah_rusak' => $input['jumlah_rusak'],
                    'jumlah_hilang' => $input['jumlah_hilang'],
                    'catatan' => $input['catatan'] ?? null,
                    'updated_at' => now(),
                ]);
        }
    }, 3);

    return redirect()
        ->route('admin.pengembalian.show', $id)
        ->with('success', 'Hasil pemeriksaan pengembalian berhasil disimpan.');
}


    public function confirm(string $id)
    {
        DB::transaction(function () use ($id) {
            $pengembalian = DB::table('pengembalian')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$pengembalian) {
                abort(404, 'Data pengembalian tidak ditemukan.');
            }

            if ($pengembalian->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Pengembalian ini sudah dikonfirmasi sebelumnya.',
                ]);
            }

            $peminjaman = DB::table('peminjaman')
                ->where('id', $pengembalian->peminjaman_id)
                ->lockForUpdate()
                ->first();

            if (!$peminjaman || $peminjaman->status !== 'approved') {
                throw ValidationException::withMessages([
                    'status' => 'Peminjaman tidak dalam status yang dapat dikembalikan.',
                ]);
            }

            $detail = DB::table('detail_pengembalian')
                ->join(
                    'detail_peminjaman',
                    'detail_pengembalian.detail_peminjaman_id',
                    '=',
                    'detail_peminjaman.id'
                )
                ->join('barang', 'detail_peminjaman.barang_id', '=', 'barang.id')
                ->where('detail_pengembalian.pengembalian_id', $id)
                ->select(
                    'detail_pengembalian.*',
                    'detail_peminjaman.barang_id',
                    'detail_peminjaman.jumlah as jumlah_dipinjam',
                    'barang.nama as nama_barang'
                )
                ->orderBy('detail_peminjaman.barang_id')
                ->get();

            if ($detail->isEmpty()) {
                throw ValidationException::withMessages([
                    'detail' => 'Detail pengembalian belum tersedia.',
                ]);
            }

            $jumlahDetailPinjaman = DB::table('detail_peminjaman')
                ->where('peminjaman_id', $peminjaman->id)
                ->count();

            if ($detail->count() !== $jumlahDetailPinjaman) {
                throw ValidationException::withMessages([
                    'detail' => 'Data pengembalian belum mencakup seluruh barang yang dipinjam.',
                ]);
            }

            $barangDiperbarui = [];

            foreach ($detail as $baris) {
                $jumlahKembali =
                    (int) $baris->jumlah_baik +
                    (int) $baris->jumlah_rusak +
                    (int) $baris->jumlah_hilang;

                if ($jumlahKembali !== (int) $baris->jumlah_dipinjam) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Jumlah pengembalian {$baris->nama_barang} tidak sesuai dengan jumlah yang dipinjam.",
                    ]);
                }

                $barang = DB::table('barang')
                    ->where('id', $baris->barang_id)
                    ->lockForUpdate()
                    ->first();

                if (!$barang) {
                    throw ValidationException::withMessages([
                        'barang' => 'Salah satu data barang tidak ditemukan.',
                    ]);
                }

                $barangDiperbarui[] = [
                    'id' => $barang->id,
                    'baik' => (int) $baris->jumlah_baik,
                    'rusak' => (int) $baris->jumlah_rusak,
                    'hilang' => (int) $baris->jumlah_hilang,
                ];
            }

            foreach ($barangDiperbarui as $baris) {
                DB::table('barang')
                    ->where('id', $baris['id'])
                    ->increment('stok_tersedia', $baris['baik']);

                DB::table('barang')
                    ->where('id', $baris['id'])
                    ->increment('stok_rusak', $baris['rusak']);

                DB::table('barang')
                    ->where('id', $baris['id'])
                    ->increment('stok_hilang', $baris['hilang']);
            }

            $tanggalKembali = Carbon::parse($pengembalian->tanggal_kembali_aktual);
            $tanggalRencana = Carbon::parse($peminjaman->tanggal_rencana_kembali);

            $hariTerlambat = $tanggalKembali->gt($tanggalRencana)
                ? (int) $tanggalRencana->diffInDays($tanggalKembali)
                : 0;

            DB::table('pengembalian')
                ->where('id', $id)
                ->update([
                    'status' => 'confirmed',
                    'diterima_oleh' => auth()->id(),
                    'hari_terlambat' => $hariTerlambat,
                    'tanggal_dikonfirmasi' => now(),
                    'updated_at' => now(),
                ]);

            DB::table('peminjaman')
                ->where('id', $peminjaman->id)
                ->update([
                    'status' => 'returned',
                    'updated_at' => now(),
                ]);
        }, 3);

        $pengembalian = DB::table('pengembalian')
            ->where('id', $id)
            ->first();

        if ($pengembalian) {
            $peminjaman = DB::table('peminjaman')
                ->where('id', $pengembalian->peminjaman_id)
                ->first();

            if ($peminjaman) {
                $anggota = User::find($peminjaman->user_id);

                if ($anggota) {
                    $anggota->notify(
                        new PeminjamanNotification(
                            'Pengembalian Dikonfirmasi',
                            'Pengembalian barang untuk peminjaman #' .
                                str_pad($peminjaman->id, 4, '0', STR_PAD_LEFT) .
                                ' telah dikonfirmasi oleh admin.',
                            route('user.peminjaman.show', $peminjaman->id),
                            'success'
                        )
                    );
                }
            }
        }

        return redirect()
            ->route('admin.pengembalian.show', $id)
            ->with('success', 'Pengembalian berhasil dikonfirmasi dan stok barang telah diperbarui.');
    }
}
