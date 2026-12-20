<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlatUkurRequest;
use App\Models\AlatUkur;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AlatUkurController extends Controller
{
    // Pencarian, filter, dan paginasi dikerjakan di T-09.
    public function index(): View
    {
        return view('alat.index', [
            'daftarAlat' => AlatUkur::query()->orderBy('jatuh_tempo')->orderBy('kode')->get(),
        ]);
    }

    public function create(): View
    {
        return view('alat.create', ['alat' => new AlatUkur]);
    }

    public function store(AlatUkurRequest $request): RedirectResponse
    {
        $alat = AlatUkur::create($request->validated());

        return redirect()->route('alat.index')
            ->with('success', "Alat {$alat->kode} berhasil ditambahkan.");
    }

    public function show(AlatUkur $alat): View
    {
        return view('alat.show', ['alat' => $alat]);
    }

    public function edit(AlatUkur $alat): View
    {
        return view('alat.edit', ['alat' => $alat]);
    }

    // Kembali ke detail supaya jatuh tempo dan status yang dihitung ulang langsung terlihat.
    public function update(AlatUkurRequest $request, AlatUkur $alat): RedirectResponse
    {
        $alat->update($request->validated());

        return redirect()->route('alat.show', $alat)
            ->with('success', "Alat {$alat->kode} berhasil diperbarui.");
    }

    public function destroy(AlatUkur $alat): RedirectResponse
    {
        $alat->delete();

        return redirect()->route('alat.index')
            ->with('success', "Alat {$alat->kode} berhasil dihapus.");
    }

    public function kalibrasi(AlatUkur $alat): RedirectResponse
    {
        $jatuhTempo = $alat->tandaiDikalibrasi()->jatuh_tempo->translatedFormat('d M Y');

        return back()->with(
            'success',
            "{$alat->kode} ditandai sudah dikalibrasi. Jatuh tempo berikutnya {$jatuhTempo}.",
        );
    }
}
