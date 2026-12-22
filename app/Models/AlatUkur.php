<?php

namespace App\Models;

use Closure;
use Database\Factories\AlatUkurFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Satu-satunya tempat logika status kalibrasi (PRD bagian 5, ARCHITECTURE bagian 3).
 *
 * @property Carbon $tgl_kalibrasi_terakhir
 * @property Carbon $jatuh_tempo
 * @property int $interval_bulan
 * @property-read string $status
 * @property-read int $sisa_hari
 */
class AlatUkur extends Model
{
    /** @use HasFactory<AlatUkurFactory> */
    use HasFactory;

    public const BATAS_SEGERA_HARI = 30;

    public const TIPE = [
        'Jangka Sorong', 'Mikrometer', 'Dial Gauge',
        'Height Gauge', 'Pin Gauge', 'Lainnya',
    ];

    public const STATUS_OVERDUE = 'Overdue';

    public const STATUS_SEGERA = 'Segera';

    public const STATUS_AMAN = 'Aman';

    public const STATUS = [self::STATUS_OVERDUE, self::STATUS_SEGERA, self::STATUS_AMAN];

    protected $table = 'alat_ukur';

    // jatuh_tempo sengaja tidak fillable: selalu dihitung dari dua kolom sumbernya.
    protected $fillable = [
        'kode', 'nama', 'tipe', 'merek', 'rentang_ukur', 'lokasi',
        'tgl_kalibrasi_terakhir', 'interval_bulan', 'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_kalibrasi_terakhir' => 'date',
            'jatuh_tempo' => 'date',
            'interval_bulan' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (AlatUkur $alat) {
            $alat->jatuh_tempo = $alat->jatuhTempoBila($alat->tgl_kalibrasi_terakhir);
        });

        static::created(function (AlatUkur $alat) {
            $alat->riwayat()->create(['tanggal' => $alat->tgl_kalibrasi_terakhir]);
        });

        static::updated(function (AlatUkur $alat) {
            if ($alat->wasChanged('interval_bulan')) {
                $alat->samakanCatatanTerbaru();
            }
        });
    }

    /** Catatan kalibrasi, terbaru di atas. */
    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatKalibrasi::class)->orderByDesc('tanggal');
    }

    /** Jatuh tempo bila alat dikalibrasi pada tanggal ini. Satu-satunya rumus jatuh tempo. */
    public function jatuhTempoBila(Carbon $tanggalKalibrasi): Carbon
    {
        // NoOverflow: 31 Jan + 1 bulan = 28 Feb, bukan 3 Mar.
        return $tanggalKalibrasi->copy()->addMonthsNoOverflow($this->interval_bulan);
    }

    /**
     * Batas tanggal yang dipakai bersama oleh accessor status dan scope status,
     * supaya keduanya tidak pernah berbeda pendapat.
     *
     * @return array{0: Carbon, 1: Carbon} [hari ini, batas akhir Segera]
     */
    private static function batasStatus(): array
    {
        $hariIni = today();

        return [$hariIni, $hariIni->copy()->addDays(self::BATAS_SEGERA_HARI)];
    }

    /*
     * Accessor memakai gaya get...Attribute, bukan method status(): method bernama
     * status() akan bertabrakan dengan scopeStatus() saat dipanggil AlatUkur::status(...).
     */
    public function getStatusAttribute(): string
    {
        [$hariIni, $batas] = self::batasStatus();

        return match (true) {
            $this->jatuh_tempo->lt($hariIni) => self::STATUS_OVERDUE,
            $this->jatuh_tempo->lte($batas) => self::STATUS_SEGERA,
            default => self::STATUS_AMAN,
        };
    }

    /** Selisih hari dari hari ini ke jatuh tempo; negatif berarti sudah lewat. */
    public function getSisaHariAttribute(): int
    {
        return (int) today()->diffInDays($this->jatuh_tempo, false);
    }

    /** Cari berdasarkan kode atau nama. Kata kunci kosong tidak memfilter apa pun. */
    public function scopeCari(Builder $query, ?string $kataKunci): Builder
    {
        $kataKunci = trim((string) $kataKunci);

        if ($kataKunci === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($kataKunci) {
            $q->where('kode', 'like', "%{$kataKunci}%")
                ->orWhere('nama', 'like', "%{$kataKunci}%");
        });
    }

    /**
     * Filter status. Nilai kosong atau di luar AlatUkur::STATUS diabaikan.
     *
     * whereDate dipakai karena di SQLite (test) kolom date tersimpan sebagai
     * "Y-m-d 00:00:00"; perbandingan string langsung dengan "Y-m-d" meleset di hari batas.
     */
    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        [$hariIni, $batas] = self::batasStatus();

        return match ($status) {
            self::STATUS_OVERDUE => $query->whereDate('jatuh_tempo', '<', $hariIni),
            self::STATUS_SEGERA => $query->whereDate('jatuh_tempo', '>=', $hariIni)
                ->whereDate('jatuh_tempo', '<=', $batas),
            self::STATUS_AMAN => $query->whereDate('jatuh_tempo', '>', $batas),
            default => $query,
        };
    }

    /** Filter tipe. Nilai kosong atau di luar AlatUkur::TIPE diabaikan. */
    public function scopeTipe(Builder $query, ?string $tipe): Builder
    {
        return in_array($tipe, self::TIPE, true) ? $query->where('tipe', $tipe) : $query;
    }

    /** Alat Overdue dan Segera, jatuh tempo terdekat (paling lewat) di atas. */
    public function scopePerluTindakan(Builder $query): Builder
    {
        [, $batas] = self::batasStatus();

        return $query->whereDate('jatuh_tempo', '<=', $batas)->orderBy('jatuh_tempo');
    }

    /**
     * Catat satu kalibrasi. Yang lebih lama dari catatan terbaru masuk riwayat tanpa mengubah jatuh tempo.
     *
     * @param  array{tanggal: mixed, pelaksana: string, nomor_sertifikat?: ?string, catatan?: ?string}  $data
     */
    public function catatKalibrasi(array $data): RiwayatKalibrasi
    {
        return $this->ubahRiwayat(fn () => $this->riwayat()->create($data));
    }

    /** @param  array<string, mixed>  $data */
    public function ubahKalibrasi(RiwayatKalibrasi $catatan, array $data): void
    {
        $this->ubahRiwayat(fn () => $catatan->update($data));
    }

    /** Menolak (false) bila catatannya tinggal satu, karena alat selalu butuh tanggal kalibrasi terakhir. */
    public function hapusKalibrasi(RiwayatKalibrasi $catatan): bool
    {
        return $this->ubahRiwayat(fn () => $this->riwayat()->count() > 1 && $catatan->delete());
    }

    /**
     * Setiap perubahan riwayat lewat sini, supaya tanggal di alat tidak pernah berbeda dari catatan terbaru.
     *
     * @template T
     *
     * @param  Closure(): T  $aksi
     * @return T
     */
    private function ubahRiwayat(Closure $aksi): mixed
    {
        return DB::transaction(function () use ($aksi) {
            // Dikunci supaya dua penghapusan bersamaan tidak menghabiskan semua catatan.
            static::whereKey($this->getKey())->lockForUpdate()->first();
            $hasil = $aksi();

            $this->tgl_kalibrasi_terakhir = $this->riwayat()->firstOrFail()->tanggal;
            $this->save();
            $this->samakanCatatanTerbaru();
            $this->unsetRelation('riwayat');

            return $hasil;
        });
    }

    private function samakanCatatanTerbaru(): void
    {
        $this->riwayat()->firstOrFail()->forceFill(['jatuh_tempo' => $this->jatuh_tempo])->save();
    }
}
