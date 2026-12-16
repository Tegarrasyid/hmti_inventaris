<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('nama_penanggung_jawab', 150);
            $table->date('tanggal_pinjam');
            $table->date('tanggal_rencana_kembali');
            $table->string('surat_path')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'returned',
                'cancelled'
            ])->default('pending');

            $table->foreignId('disetujui_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('tanggal_disetujui')->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('tanggal_pinjam');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
