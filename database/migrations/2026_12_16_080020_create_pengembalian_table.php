<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('peminjaman_id')
                ->unique()
                ->constrained('peminjaman')
                ->restrictOnDelete();

            $table->foreignId('diterima_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('tanggal_kembali_aktual')->nullable();
            $table->unsignedInteger('hari_terlambat')->default(0);

            $table->enum('status', [
                'pending',
                'confirmed'
            ])->default('pending');

            $table->text('catatan')->nullable();
            $table->timestamp('tanggal_dikonfirmasi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
