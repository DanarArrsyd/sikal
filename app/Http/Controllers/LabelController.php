<?php

namespace App\Http\Controllers;

use App\Models\AlatUkur;
use App\Support\QrAlat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LabelController extends Controller
{
    /** Tanpa parameter alat berarti semua alat. */
    public function __invoke(Request $request): View
    {
        $dipilih = $request->has('alat');
        $id = array_filter((array) $request->query('alat'), fn ($nilai) => is_string($nilai) && ctype_digit($nilai));

        return view('label.index', [
            'daftarAlat' => AlatUkur::query()
                ->when($dipilih, fn ($query) => $query->whereKey($id))
                ->orderBy('kode')
                ->get(),
            'dipilih' => $dipilih,
            'hanyaLokal' => QrAlat::hanyaLokal(),
        ]);
    }
}
