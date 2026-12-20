<?php

namespace App\Http\Controllers;

use App\Models\AlatUkur;
use Illuminate\View\View;

class LaporanController extends Controller
{
    // Tanpa paginasi: laporan dicetak utuh.
    public function __invoke(): View
    {
        $daftarAlat = AlatUkur::perluTindakan()->orderBy('kode')->get();

        return view('laporan.index', [
            'daftarAlat' => $daftarAlat,
            'jumlah' => $daftarAlat->countBy('status'),
        ]);
    }
}
