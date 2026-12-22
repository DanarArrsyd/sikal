<?php

namespace App\Http\Controllers;

use App\Http\Requests\KalibrasiRequest;
use App\Models\AlatUkur;
use App\Models\RiwayatKalibrasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class KalibrasiController extends Controller
{
    public function create(AlatUkur $alat): View
    {
        return view('kalibrasi.form', ['alat' => $alat, 'catatan' => new RiwayatKalibrasi(['tanggal' => today()])]);
    }

    public function store(KalibrasiRequest $request, AlatUkur $alat): RedirectResponse
    {
        $catatan = $alat->catatKalibrasi($request->validated());

        return $this->keDetail($alat, "Kalibrasi {$alat->kode} tanggal {$this->tanggal($catatan->tanggal)} tercatat.");
    }

    public function edit(AlatUkur $alat, RiwayatKalibrasi $riwayat): View
    {
        $this->pastikanMilik($alat, $riwayat);

        return view('kalibrasi.form', ['alat' => $alat, 'catatan' => $riwayat]);
    }

    public function update(KalibrasiRequest $request, AlatUkur $alat, RiwayatKalibrasi $riwayat): RedirectResponse
    {
        $this->pastikanMilik($alat, $riwayat);
        $alat->ubahKalibrasi($riwayat, $request->validated());

        return $this->keDetail($alat, "Catatan kalibrasi {$alat->kode} tanggal {$this->tanggal($riwayat->tanggal)} diperbarui.");
    }

    public function destroy(AlatUkur $alat, RiwayatKalibrasi $riwayat): RedirectResponse
    {
        $this->pastikanMilik($alat, $riwayat);

        if (! $alat->hapusKalibrasi($riwayat)) {
            return redirect()->route('alat.show', $alat)
                ->with('error', 'Catatan terakhir tidak bisa dihapus. Ubah isinya kalau ada yang salah.');
        }

        return $this->keDetail($alat, "Catatan kalibrasi {$alat->kode} tanggal {$this->tanggal($riwayat->tanggal)} dihapus.");
    }

    private function pastikanMilik(AlatUkur $alat, RiwayatKalibrasi $riwayat): void
    {
        abort_unless($riwayat->alat()->is($alat), 404);
    }

    private function keDetail(AlatUkur $alat, string $pesan): RedirectResponse
    {
        return redirect()->route('alat.show', $alat)
            ->with('success', "{$pesan} Jatuh tempo berikutnya {$this->tanggal($alat->jatuh_tempo)}.");
    }

    private function tanggal(Carbon $tanggal): string
    {
        return $tanggal->translatedFormat('d M Y');
    }
}
