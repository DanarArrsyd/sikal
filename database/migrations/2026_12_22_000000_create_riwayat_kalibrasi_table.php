<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_kalibrasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alat_ukur_id')->constrained('alat_ukur')->cascadeOnDelete();
            $table->date('tanggal')->index();
            // Kosong hanya untuk catatan awal: pelaksananya memang tidak pernah dicatat.
            $table->string('pelaksana', 100)->nullable();
            $table->string('nomor_sertifikat', 50)->nullable();
            $table->text('catatan')->nullable();
            $table->date('jatuh_tempo');
            $table->timestamps();
            $table->unique(['alat_ukur_id', 'tanggal']);
        });

        // Alat yang sudah ada mendapat satu catatan awal, supaya riwayat dan tanggal di alat cocok (ADR-011).
        DB::table('riwayat_kalibrasi')->insertUsing(
            ['alat_ukur_id', 'tanggal', 'jatuh_tempo', 'created_at', 'updated_at'],
            DB::table('alat_ukur')->select('id', 'tgl_kalibrasi_terakhir', 'jatuh_tempo', 'updated_at', 'updated_at'),
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_kalibrasi');
    }
};
