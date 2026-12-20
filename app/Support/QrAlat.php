<?php

namespace App\Support;

use App\Models\AlatUkur;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;

/** QR label alat. Isinya alamat halaman status, bukan data alat, supaya tidak basi (ADR-008). */
class QrAlat
{
    public static function alamat(AlatUkur $alat): string
    {
        return rtrim(config('sikal.qr_url'), '/').route('cek', $alat, absolute: false);
    }

    /** HP yang memindai tidak bisa membuka alamat komputer ini sendiri. */
    public static function hanyaLokal(): bool
    {
        $host = trim((string) parse_url(config('sikal.qr_url'), PHP_URL_HOST), '[]');

        return in_array($host, ['', 'localhost', '127.0.0.1', '::1', '0.0.0.0'], true) || str_ends_with($host, '.localhost');
    }

    /**
     * Modul QR sebagai satu path SVG, supaya tajam di ukuran cetak apa pun.
     *
     * @return array{ukuran: int, path: string}
     */
    public static function gambar(AlatUkur $alat): array
    {
        // Level M (15%) cukup untuk label yang tergores tanpa membuat modul terlalu kecil.
        $matriks = Encoder::encode(self::alamat($alat), ErrorCorrectionLevel::M())->getMatrix();
        $path = '';

        for ($y = 0; $y < $matriks->getHeight(); $y++) {
            for ($x = 0; $x < $matriks->getWidth(); $x++) {
                if ($matriks->get($x, $y) === 1) {
                    $path .= "M{$x} {$y}h1v1h-1z";
                }
            }
        }

        return ['ukuran' => $matriks->getWidth(), 'path' => $path];
    }
}
