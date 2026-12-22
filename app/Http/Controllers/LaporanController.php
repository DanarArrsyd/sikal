<?php

namespace App\Http\Controllers;

use App\Models\AlatUkur;
use Illuminate\View\View;

class LaporanController extends Controller
{
    // Muat di A4 bersama kop dan tanda tangan, walau semua nama alat memakan dua baris.
    private const BARIS_PER_LEMBAR = 11;

    // Tanpa paginasi: laporan dicetak utuh. Dibagi per lembar di sini karena Safari tidak
    // mengulang judul kolom dan tidak mendukung nomor halaman dari CSS.
    public function __invoke(): View
    {
        $daftarAlat = AlatUkur::perluTindakan()->orderBy('kode')->get();

        return view('laporan.index', [
            'daftarAlat' => $daftarAlat,
            'lembar' => $daftarAlat->chunk(self::BARIS_PER_LEMBAR),
            'jumlah' => $daftarAlat->countBy('status'),
            'terdaftar' => AlatUkur::count(),
            // Dari tanggal cetak dan tidak disimpan, jadi cetakan di hari yang sama bernomor sama.
            'nomor' => 'LAP-KAL/'.today()->toDateString(),
        ]);
    }
}
