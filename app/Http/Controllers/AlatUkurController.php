<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlatUkurRequest;
use App\Models\AlatUkur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlatUkurController extends Controller
{
    private const PER_HALAMAN = 10;

    public function index(Request $request): View|RedirectResponse
    {
        $filter = $this->filterDari($request);

        $tanpaStatus = AlatUkur::query()->cari($filter['q'])->tipe($filter['tipe']);

        $daftarAlat = $tanpaStatus->clone()->status($filter['status'])
            ->orderBy('jatuh_tempo')->orderBy('kode')
            ->paginate(self::PER_HALAMAN)->withQueryString();

        // Tanpa ini, ?page=99 tampil seolah-olah tidak ada data.
        if ($daftarAlat->currentPage() > $daftarAlat->lastPage()) {
            return redirect($daftarAlat->url($daftarAlat->lastPage()));
        }

        return view('alat.index', [
            'daftarAlat' => $daftarAlat,
            'filter' => $filter,
            // Mengikuti kata kunci dan tipe, jadi angka di tab sama dengan hasil setelah tab diklik.
            'jumlah' => collect(AlatUkur::STATUS)
                ->mapWithKeys(fn (string $status) => [$status => $tanpaStatus->clone()->status($status)->count()]),
            'adaFilter' => array_filter($filter, fn (?string $nilai) => $nilai !== null) !== [],
        ]);
    }

    /**
     * Nilai yang bukan teks atau di luar daftar dianggap tidak diisi.
     *
     * @return array{q: ?string, status: ?string, tipe: ?string}
     */
    private function filterDari(Request $request): array
    {
        [$q, $status, $tipe] = array_map(
            fn (string $nama) => is_string($request->query($nama)) ? $request->query($nama) : null,
            ['q', 'status', 'tipe'],
        );

        return [
            'q' => $q,
            'status' => in_array($status, AlatUkur::STATUS, true) ? $status : null,
            'tipe' => in_array($tipe, AlatUkur::TIPE, true) ? $tipe : null,
        ];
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
