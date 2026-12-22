<?php

namespace App\Support;

use App\Models\AlatUkur;
use App\Models\RiwayatKalibrasi;
use Illuminate\Support\Collection;

/**
 * Membagi riwayat beberapa alat ke lembar A4 (DESIGN 6.7).
 *
 * @phpstan-type Blok array{alat: AlatUkur, lanjutan: bool, baris: Collection<int, RiwayatKalibrasi>}
 */
class LembarRiwayat
{
    // Satuannya tinggi satu baris tabel berisi dua baris teks.
    private const TINGGI_LEMBAR = 17;

    // Lembar terakhir juga memuat tanda tangan.
    private const TINGGI_LEMBAR_TERAKHIR = 13;

    // Data alat dan judul kolomnya.
    private const TINGGI_JUDUL = 3;

    /**
     * @param  Collection<int, AlatUkur>  $daftarAlat  Dengan relasi riwayat yang sudah dimuat.
     * @return Collection<int, list<Blok>>
     */
    public static function bagi(Collection $daftarAlat): Collection
    {
        $blok = $daftarAlat->map(fn (AlatUkur $alat) => ['alat' => $alat, 'lanjutan' => false, 'baris' => $alat->riwayat])->all();
        $lembar = self::susun($blok, self::TINGGI_LEMBAR);

        // Dibagi ulang hanya bila tanda tangan tidak muat.
        $terakhir = array_pop($lembar) ?? [];

        return collect([...$lembar, ...self::susun($terakhir, self::TINGGI_LEMBAR_TERAKHIR)]);
    }

    /**
     * Judul alat tidak pernah berdiri sendiri di bawah lembar. Riwayat yang tidak muat dilanjutkan
     * di lembar berikutnya, dan nomor urutnya tetap berlanjut.
     *
     * @param  list<Blok>  $daftarBlok
     * @return list<list<Blok>>
     */
    private static function susun(array $daftarBlok, int $tinggi): array
    {
        $lembar = [];
        $sisa = 0;

        foreach ($daftarBlok as ['alat' => $alat, 'lanjutan' => $lanjutan, 'baris' => $baris]) {
            do {
                if ($sisa <= self::TINGGI_JUDUL) {
                    $lembar[] = [];
                    $sisa = $tinggi;
                }

                // slice mempertahankan kunci, yang dipakai sebagai nomor urut.
                $muat = $baris->slice(0, $sisa - self::TINGGI_JUDUL);
                $lembar[array_key_last($lembar)][] = ['alat' => $alat, 'lanjutan' => $lanjutan, 'baris' => $muat];

                $baris = $baris->slice($muat->count());
                $sisa -= self::TINGGI_JUDUL + max(1, $muat->count());
                $lanjutan = true;
            } while ($baris->isNotEmpty());
        }

        return $lembar;
    }
}
