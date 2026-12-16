<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pengembalian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengembalian_id')
                ->constrained('pengembalian')
                ->cascadeOnDelete();

            $table->foreignId('detail_peminjaman_id')
                ->constrained('detail_peminjaman')
                ->restrictOnDelete();

            $table->unsignedInteger('jumlah_baik')->default(0);
            $table->unsignedInteger('jumlah_rusak')->default(0);
            $table->unsignedInteger('jumlah_hilang')->default(0);

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->unique([
                'pengembalian_id',
                'detail_peminjaman_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pengembalian');
    }
};
