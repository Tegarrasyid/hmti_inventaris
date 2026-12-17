<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Notifications\PeminjamanNotification;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan form pengajuan peminjaman.
     */
    public function create(Request $request)
    {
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
                'kategori.nama as kategori'
            )
            ->orderBy('barang.nama')
            ->get();

        $barangTerpilih = $request->query('barang_id');

        return view('user.peminjaman.create', compact(
            'barang',
            'barangTerpilih'
        ));
    }

    /**
     * Menyimpan pengajuan peminjaman.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_ids' => ['required', 'array', 'min:1'],
            'barang_ids.*' => ['required', 'integer', 'distinct'],
            'jumlah' => ['required', 'array'],
            'jumlah.*' => ['required', 'integer', 'min:1'],
            'nama_penanggung_jawab' => ['required', 'string', 'max:255'],
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_rencana_kembali' => [
                'required',
                'date',
                'after:tanggal_pinjam',
            ],
            'surat' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'barang_ids.required' => 'Pilih minimal satu barang.',
            'barang_ids.min' => 'Pilih minimal satu barang.',
            'barang_ids.*.distinct' => 'Barang yang sama tidak boleh dipilih dua kali.',
            'nama_penanggung_jawab.required' => 'Nama penanggung jawab wajib diisi.',
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam tidak boleh sebelum hari ini.',
            'tanggal_rencana_kembali.after' => 'Tanggal kembali harus setelah tanggal pinjam.',
            'surat.required' => 'Surat peminjaman wajib diunggah.',
            'surat.mimes' => 'Surat harus berformat PDF, JPG, JPEG, atau PNG.',
            'surat.max' => 'Ukuran surat maksimal 5 MB.',
        ]);

        // Pastikan setiap barang yang dipilih memiliki jumlah yang valid.
        foreach ($validated['barang_ids'] as $barangId) {
            $jumlah = $request->input("jumlah.$barangId");

            if (!is_numeric($jumlah) || (int) $jumlah < 1) {
                throw ValidationException::withMessages([
                    "jumlah.$barangId" => 'Jumlah barang minimal 1.',
                ]);
            }
        }

        $suratPath = $request->file('surat')->store(
            'surat-peminjaman',
            'public'
        );

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $suratPath
            ) {
                $barangIds = collect($validated['barang_ids'])
                    ->map(fn ($id) => (int) $id)
                    ->sort()
                    ->values();

                // Kunci data barang selama pemeriksaan.
                $daftarBarang = DB::table('barang')
                    ->whereIn('id', $barangIds)
                    ->whereNull('deleted_at')
                    ->where('aktif', true)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                if ($daftarBarang->count() !== $barangIds->count()) {
                    throw ValidationException::withMessages([
                        'barang_ids' => 'Ada barang yang sudah tidak tersedia.',
                    ]);
                }

                foreach ($barangIds as $barangId) {
                    $item = $daftarBarang->get($barangId);
                    $jumlah = (int) $request->input("jumlah.$barangId");

                    if ($jumlah > $item->stok_tersedia) {
                        throw ValidationException::withMessages([
                            "jumlah.$barangId" =>
                                "Stok {$item->nama} saat ini hanya {$item->stok_tersedia}.",
                        ]);
                    }
                }

                // Simpan data utama peminjaman.
                $peminjamanId = DB::table('peminjaman')->insertGetId([
                    'user_id' => auth()->id(),
                    'nama_penanggung_jawab' => $validated['nama_penanggung_jawab'],
                    'tanggal_pinjam' => $validated['tanggal_pinjam'],
                    'tanggal_rencana_kembali' => $validated['tanggal_rencana_kembali'],
                    'surat_path' => $suratPath,
                    'status' => 'pending',
                    'disetujui_oleh' => null,
                    'tanggal_disetujui' => null,
                    'alasan_penolakan' => null,
                    'catatan' => $validated['catatan'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Simpan detail barang yang dipinjam.
                foreach ($barangIds as $barangId) {
                    DB::table('detail_peminjaman')->insert([
                        'peminjaman_id' => $peminjamanId,
                        'barang_id' => $barangId,
                        'jumlah' => (int) $request->input("jumlah.$barangId"),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }, 3);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($suratPath);

            throw $e;
        }

        // KIRIM NOTIFIKASI KE ADMIN
        User::where('role', 'admin')
            ->where('is_active', true)
            ->get()
            ->each(function ($admin) {
                $admin->notify(new PeminjamanNotification(
                    'Pengajuan Peminjaman Baru',
                    'Ada anggota yang mengajukan peminjaman barang. Silakan periksa pengajuan tersebut.',
                    route('admin.peminjaman.index'),
                    'info'
                ));
            });
            
        // KIRIM NOTIFIKASI KE ANGGOTA 
        auth()->user()->notify(
            new PeminjamanNotification(
                'Pengajuan Berhasil Dikirim',
                'Pengajuan peminjaman kamu berhasil dikirim dan sedang menunggu persetujuan admin.',
                route('user.peminjaman.index'),
                'info'
            )
        );

        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim. Silakan tunggu persetujuan admin.');


    }


    /**
     * Menampilkan riwayat peminjaman anggota.
     */
    public function index(Request $request)
    {
        $query = DB::table('peminjaman')
            ->where('user_id', auth()->id());

        // Filter berdasarkan status.
        $statusValid = [
            'pending',
            'approved',
            'rejected',
            'returned',
            'cancelled',
        ];

        if (
            $request->filled('status') &&
            in_array($request->status, $statusValid)
        ) {
            $query->where('status', $request->status);
        }

        $peminjaman = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan status milik anggota yang sedang login.
        $ringkasan = DB::table('peminjaman')
            ->where('user_id', auth()->id())
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as menunggu")
            ->selectRaw("SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as disetujui")
            ->selectRaw("SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as ditolak")
            ->selectRaw("SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) as selesai")
            ->first();

        return view('user.peminjaman.index', compact(
            'peminjaman',
            'ringkasan'
        ));
    }

    /**
     * Menampilkan detail satu transaksi milik anggota.
     */
    public function show($id)
    {
        // Pastikan transaksi benar-benar milik anggota yang login.
        $item = DB::table('peminjaman')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->where('peminjaman.id', $id)
            ->where('peminjaman.user_id', auth()->id())
            ->select(
                'peminjaman.*',
                'users.name as nama_peminjam',
                'users.email as email_peminjam'
            )
            ->first();

        if (!$item) {
            abort(404, 'Data peminjaman tidak ditemukan.');
        }

        // Daftar barang dalam transaksi.
        $detailBarang = DB::table('detail_peminjaman')
            ->join('barang', 'detail_peminjaman.barang_id', '=', 'barang.id')
            ->where('detail_peminjaman.peminjaman_id', $id)
            ->select(
                'detail_peminjaman.id as detail_id',
                'detail_peminjaman.jumlah',
                'barang.kode',
                'barang.nama',
                'barang.foto',
                'barang.kondisi',
                'barang.lokasi'
            )
            ->get();

        // Informasi pengembalian jika sudah dibuat.
        $pengembalian = DB::table('pengembalian')
            ->where('peminjaman_id', $id)
            ->first();

        $detailPengembalian = collect();

        if ($pengembalian) {
            $detailPengembalian = DB::table('detail_pengembalian')
                ->join(
                    'detail_peminjaman',
                    'detail_pengembalian.detail_peminjaman_id',
                    '=',
                    'detail_peminjaman.id'
                )
                ->join(
                    'barang',
                    'detail_peminjaman.barang_id',
                    '=',
                    'barang.id'
                )
                ->where('detail_pengembalian.pengembalian_id', $pengembalian->id)
                ->select(
                    'detail_pengembalian.*',
                    'barang.nama as nama_barang',
                    'barang.kode'
                )
                ->get();
        }

        return view('user.peminjaman.show', compact(
            'item',
            'detailBarang',
            'pengembalian',
            'detailPengembalian'
        ));
    }

}
