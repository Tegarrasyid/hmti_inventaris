<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Notifications\PeminjamanNotification;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('peminjaman')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->select(
                'peminjaman.*',
                'users.name as nama_peminjam',
                'users.email'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%")
                    ->orWhere('peminjaman.nama_penanggung_jawab', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('peminjaman.status', $request->status);
        }

        $peminjaman = $query
            ->orderByDesc('peminjaman.created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function show(string $id)
    {
        $item = DB::table('peminjaman')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->where('peminjaman.id', $id)
            ->select(
                'peminjaman.*',
                'users.name as nama_peminjam',
                'users.email'
            )
            ->first();

        abort_if(!$item, 404);

        $detail = DB::table('detail_peminjaman')
            ->join('barang', 'detail_peminjaman.barang_id', '=', 'barang.id')
            ->where('detail_peminjaman.peminjaman_id', $id)
            ->select(
                'detail_peminjaman.*',
                'barang.kode',
                'barang.nama as nama_barang',
                'barang.foto',
                'barang.stok_tersedia'
            )
            ->get();

        $admin = null;

        if ($item->disetujui_oleh) {
            $admin = DB::table('users')
                ->where('id', $item->disetujui_oleh)
                ->value('name');
        }

        return view('admin.peminjaman.show', compact(
            'item',
            'detail',
            'admin'
        ));
    }

    public function approve(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $peminjaman = DB::table('peminjaman')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                if (!$peminjaman) {
                    abort(404, 'Data peminjaman tidak ditemukan.');
                }

                if ($peminjaman->status !== 'pending') {
                    throw ValidationException::withMessages([
                        'status' => 'Peminjaman ini sudah diproses sebelumnya.',
                    ]);
                }

                $detail = DB::table('detail_peminjaman')
                    ->where('peminjaman_id', $id)
                    ->orderBy('barang_id')
                    ->get();

                if ($detail->isEmpty()) {
                    throw ValidationException::withMessages([
                        'barang' => 'Pengajuan ini tidak memiliki detail barang.',
                    ]);
                }

                // Periksa seluruh stok terlebih dahulu.
                // Barang dikunci berdasarkan ID agar proses lebih konsisten.
                $barangTerkunci = [];

                foreach ($detail as $baris) {
                    $barang = DB::table('barang')
                        ->where('id', $baris->barang_id)
                        ->whereNull('deleted_at')
                        ->lockForUpdate()
                        ->first();

                    if (!$barang || !$barang->aktif) {
                        throw ValidationException::withMessages([
                            'stok' => 'Salah satu barang sudah tidak aktif atau tidak ditemukan.',
                        ]);
                    }

                    if ($barang->stok_tersedia < $baris->jumlah) {
                        throw ValidationException::withMessages([
                            'stok' => "Stok {$barang->nama} tidak mencukupi. Tersedia: {$barang->stok_tersedia}, diminta: {$baris->jumlah}.",
                        ]);
                    }

                    $barangTerkunci[] = [
                        'id' => $barang->id,
                        'jumlah' => $baris->jumlah,
                    ];
                }

                // Kurangi stok setelah semua barang lolos pemeriksaan.
                foreach ($barangTerkunci as $baris) {
                    DB::table('barang')
                        ->where('id', $baris['id'])
                        ->decrement('stok_tersedia', $baris['jumlah']);
                }

                DB::table('peminjaman')
                    ->where('id', $id)
                    ->update([
                        'status' => 'approved',
                        'disetujui_oleh' => auth()->id(),
                        'tanggal_disetujui' => now(),
                        'alasan_penolakan' => null,
                        'updated_at' => now(),
                    ]);
            }, 3);



            $peminjaman = DB::table('peminjaman')
                ->where('id', $id)
                ->first();

            if ($peminjaman) {
                $anggota = User::find($peminjaman->user_id);

                if ($anggota) {
                    $anggota->notify(
                        new PeminjamanNotification(
                            'Peminjaman Disetujui',
                            'Pengajuan peminjaman kamu telah disetujui oleh admin. Silakan periksa detail peminjaman.',
                            route('user.peminjaman.show', $peminjaman->id),
                            'success'
                        )
                    );
                }
            }

            return redirect()
                ->route('admin.peminjaman.show', $id)
                ->with('success', 'Peminjaman berhasil disetujui dan stok telah diperbarui.');

        } catch (ValidationException $e) {
            throw $e;
        }
    }

    public function reject(Request $request, string $id)
    {
        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'max:1000'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.max' => 'Alasan maksimal 1000 karakter.',
        ]);

        $berhasil = DB::transaction(function () use ($id, $validated) {
            $peminjaman = DB::table('peminjaman')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$peminjaman, 404);

            if ($peminjaman->status !== 'pending') {
                return false;
            }

            DB::table('peminjaman')
                ->where('id', $id)
                ->update([
                    'status' => 'rejected',
                    'disetujui_oleh' => auth()->id(),
                    'tanggal_disetujui' => now(),
                    'alasan_penolakan' => $validated['alasan_penolakan'],
                    'updated_at' => now(),
                ]);

            return true;
        });

        if (!$berhasil) {
            return back()->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        $peminjaman = DB::table('peminjaman')
            ->where('id', $id)
            ->first();

        if ($peminjaman) {
            $anggota = User::find($peminjaman->user_id);

            if ($anggota) {
                $anggota->notify(
                    new PeminjamanNotification(
                        'Peminjaman Ditolak',
                        'Pengajuan peminjaman kamu ditolak. Alasan: ' .
                            ($peminjaman->alasan_penolakan ?: 'Tidak ada keterangan dari admin.'),
                        route('user.peminjaman.show', $peminjaman->id),
                        'danger'
                    )
                );
            }
        }

        return redirect()
            ->route('admin.peminjaman.show', $id)
            ->with('success', 'Pengajuan peminjaman berhasil ditolak.');
    }
}
