<?php

namespace App\Http\Controllers;

use App\Models\AlatUkur;
use Illuminate\View\View;

class CekAlatController extends Controller
{
    /** Dibuka dari scan QR tanpa login. Hanya baca, dan sengaja tanpa merek serta keterangan (ADR-008). */
    public function __invoke(AlatUkur $alat): View
    {
        return view('cek.show', ['alat' => $alat]);
    }
}
