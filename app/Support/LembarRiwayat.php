<?php

namespace App\Support;

use App\Models\AlatUkur;
use App\Models\RiwayatKalibrasi;
use Illuminate\Support\Collection;

/** Membagi riwayat beberapa alat ke lembar A4 (DESIGN 6.7). */
class LembarRiwayat
{
    // Satuannya tinggi satu baris tabel. Judul alat dan judul kolomnya memakan dua baris.
    private const TINGGI_LEMBAR = 12;

    private const TINGGI_JUDUL = 2;

    /**
     * Judul alat tidak pernah berdiri sendiri di bawah lembar. Alat dengan riwayat panjang
     * dilanjutkan di lembar berikutnya, dan nomor urutnya tetap berlanjut.
     *
     * @param  Collection<int, AlatUkur>  $daftarAlat  Dengan relasi riwayat yang sudah dimuat.
     * @return Collection<int, list<array{alat: AlatUkur, lanjutan: bool, baris: Collection<int, RiwayatKalibrasi>}>>
     */
    public static function bagi(Collection $daftarAlat): Collection
    {
        $lembar = [];
        $sisa = 0;

        foreach ($daftarAlat as $alat) {
            $baris = $alat->riwayat;
            $lanjutan = false;

            do {
                if ($sisa <= self::TINGGI_JUDUL) {
                    $lembar[] = [];
                    $sisa = self::TINGGI_LEMBAR;
                }

                // slice mempertahankan kunci, yang dipakai sebagai nomor urut.
                $muat = $baris->slice(0, $sisa - self::TINGGI_JUDUL);
                $lembar[array_key_last($lembar)][] = ['alat' => $alat, 'lanjutan' => $lanjutan, 'baris' => $muat];

                $baris = $baris->slice($muat->count());
                $sisa -= self::TINGGI_JUDUL + max(1, $muat->count());
                $lanjutan = true;
            } while ($baris->isNotEmpty());
        }

        return collect($lembar);
    }
}
