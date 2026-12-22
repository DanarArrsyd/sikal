<?php

namespace App\Http\Controllers;

use App\Models\AlatUkur;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $perluTindakan = AlatUkur::perluTindakan()->withCount('riwayat')->orderBy('kode')->get();

        return view('dashboard', [
            // Scope yang sama dengan filter di daftar alat, jadi angka ubin selalu cocok dengan hasil filter.
            'jumlah' => collect(AlatUkur::STATUS)
                ->mapWithKeys(fn (string $status) => [$status => AlatUkur::status($status)->count()]),
            'perluTindakan' => $perluTindakan,
            'terdekat' => $perluTindakan->isEmpty()
                ? AlatUkur::query()->orderBy('jatuh_tempo')->orderBy('kode')->first()
                : null,
        ]);
    }
}
