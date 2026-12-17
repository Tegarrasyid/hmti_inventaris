<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\PeminjamanNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengembalianController extends Controller
{
    /**
     * Menampilkan form pengajuan pengembalian.
     */
    public function create(string $peminjamanId)
    {
        $peminjaman = DB::table('peminjaman')
            ->where('id', $peminjamanId)
            ->where('user_id', auth()->id())
            ->first();

        abort_if(!$peminjaman, 404);

        if ($peminjaman->status !== 'approved') {
            return redirect()
                ->route('user.peminjaman.show', $peminjamanId)
                ->with('error', 'Peminjaman ini belum dapat dikembalikan.');
        }

        $sudahMengajukan = DB::table('pengembalian')
            ->where('peminjaman_id', $peminjamanId)
            ->exists();

        if ($sudahMengajukan) {
            return redirect()
                ->route('user.peminjaman.show', $peminjamanId)
                ->with('error', 'Pengajuan pengembalian untuk peminjaman ini sudah tersedia.');
        }

        $detail = DB::table('detail_peminjaman')
            ->join('barang', 'detail_peminjaman.barang_id', '=', 'barang.id')
            ->where('detail_peminjaman.peminjaman_id', $peminjamanId)
            ->select(
                'detail_peminjaman.id as detail_peminjaman_id',
                'detail_peminjaman.jumlah',
                'barang.kode',
                'barang.nama as nama_barang'
            )
            ->get();

        return view('user.pengembalian.create', compact(
            'peminjaman',
            'detail'
        ));
    }

    /**
     * Menyimpan pengajuan pengembalian anggota.
     */
    public function store(Request $request, string $peminjamanId)
    {
        $validated = $request->validate([
            'tanggal_kembali_aktual' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'detail' => ['required', 'array', 'min:1'],
            'detail.*.jumlah_baik' => ['required', 'integer', 'min:0'],
            'detail.*.jumlah_rusak' => ['required', 'integer', 'min:0'],
            'detail.*.jumlah_hilang' => ['required', 'integer', 'min:0'],
            'detail.*.catatan' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use (
            $peminjamanId,
            $validated
        ) {
            $peminjaman = DB::table('peminjaman')
                ->where('id', $peminjamanId)
                ->where('user_id', auth()->id())
                ->lockForUpdate()
                ->first();

            if (!$peminjaman) {
                abort(404, 'Data peminjaman tidak ditemukan.');
            }

            if ($peminjaman->status !== 'approved') {
                throw ValidationException::withMessages([
                    'status' => 'Peminjaman ini tidak dapat diajukan untuk pengembalian.',
                ]);
            }

            $sudahAda = DB::table('pengembalian')
                ->where('peminjaman_id', $peminjamanId)
                ->exists();

            if ($sudahAda) {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan pengembalian sudah pernah dibuat.',
                ]);
            }

            $detailPinjaman = DB::table('detail_peminjaman')
                ->where('peminjaman_id', $peminjamanId)
                ->orderBy('id')
                ->get();

            if ($detailPinjaman->isEmpty()) {
                throw ValidationException::withMessages([
                    'detail' => 'Detail barang yang dipinjam tidak ditemukan.',
                ]);
            }

            if (count($validated['detail']) !== $detailPinjaman->count()) {
                throw ValidationException::withMessages([
                    'detail' => 'Data pengembalian harus mencakup seluruh barang yang dipinjam.',
                ]);
            }

            foreach ($detailPinjaman as $baris) {
                $input = $validated['detail'][$baris->id] ?? null;

                if (!$input) {
                    throw ValidationException::withMessages([
                        'detail' => 'Data salah satu barang belum diisi.',
                    ]);
                }

                $jumlahKembali =
                    (int) $input['jumlah_baik'] +
                    (int) $input['jumlah_rusak'] +
                    (int) $input['jumlah_hilang'];

                if ($jumlahKembali !== (int) $baris->jumlah) {
                    throw ValidationException::withMessages([
                        'detail' => "Jumlah pengembalian barang harus sama dengan jumlah yang dipinjam.",
                    ]);
                }
            }

            $pengembalianId = DB::table('pengembalian')->insertGetId([
                'peminjaman_id' => $peminjamanId,
                'tanggal_kembali_aktual' => $validated['tanggal_kembali_aktual'],
                'hari_terlambat' => 0,
                'status' => 'pending',
                'catatan' => $validated['catatan'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($detailPinjaman as $baris) {
                $input = $validated['detail'][$baris->id];

                DB::table('detail_pengembalian')->insert([
                    'pengembalian_id' => $pengembalianId,
                    'detail_peminjaman_id' => $baris->id,
                    'jumlah_baik' => $input['jumlah_baik'],
                    'jumlah_rusak' => $input['jumlah_rusak'],
                    'jumlah_hilang' => $input['jumlah_hilang'],
                    'catatan' => $input['catatan'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }, 3);

        // Kirim notifikasi setelah transaksi berhasil.
        $nomorPeminjaman = str_pad($peminjamanId, 4, '0', STR_PAD_LEFT);

        User::where('role', 'admin')
            ->where('is_active', true)
            ->get()
            ->each(function ($admin) use ($nomorPeminjaman) {
                $admin->notify(
                    new PeminjamanNotification(
                        'Pengajuan Pengembalian Baru',
                        'Ada anggota yang mengajukan pengembalian barang untuk peminjaman #' .
                            $nomorPeminjaman .
                            '. Silakan periksa pengajuan tersebut.',
                        route('admin.pengembalian.index'),
                        'info'
                    )
                );
            });

        return redirect()
            ->route('user.peminjaman.show', $peminjamanId)
            ->with('success', 'Pengajuan pengembalian berhasil dikirim. Silakan tunggu konfirmasi admin.');
    }
}
