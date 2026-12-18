<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat_ukur', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('nama', 100);
            // Daftar ditulis langsung (bukan AlatUkur::TIPE) supaya migration tidak ikut berubah bila model diubah.
            $table->enum('tipe', ['Jangka Sorong', 'Mikrometer', 'Dial Gauge', 'Height Gauge', 'Pin Gauge', 'Lainnya'])->index();
            $table->string('merek', 50)->nullable();
            $table->string('rentang_ukur', 50);
            $table->string('lokasi', 50);
            $table->date('tgl_kalibrasi_terakhir');
            $table->unsignedTinyInteger('interval_bulan');
            // Diisi model saat saving (ADR-004), dipakai filter status.
            $table->date('jatuh_tempo')->index();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat_ukur');
    }
};
