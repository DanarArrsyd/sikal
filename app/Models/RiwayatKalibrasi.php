<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Satu kalibrasi yang lulus (ADR-011). Tambah, ubah, dan hapus lewat AlatUkur, supaya
 * tanggal di alat selalu sama dengan catatan terbaru.
 *
 * @property Carbon $tanggal
 * @property Carbon $jatuh_tempo
 * @property ?string $pelaksana
 */
class RiwayatKalibrasi extends Model
{
    protected $table = 'riwayat_kalibrasi';

    // jatuh_tempo sengaja tidak fillable: dihitung dari tanggal dan interval alat.
    protected $fillable = ['tanggal', 'pelaksana', 'nomor_sertifikat', 'catatan'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jatuh_tempo' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (RiwayatKalibrasi $catatan) {
            // Catatan lama tetap memakai interval saat dicatat, kecuali tanggalnya dikoreksi.
            if ($catatan->isDirty('tanggal')) {
                $catatan->jatuh_tempo = $catatan->alat->jatuhTempoBila($catatan->tanggal);
            }
        });
    }

    public function alat(): BelongsTo
    {
        return $this->belongsTo(AlatUkur::class, 'alat_ukur_id');
    }
}
