<?php

namespace App\Http\Controllers;

use App\Models\AlatUkur;
use App\Support\LembarRiwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Tiga jenis laporan siap cetak dengan kop yang sama. Tanpa paginasi: laporan dicetak utuh.
 * Dibagi per lembar di sini karena Safari tidak mengulang judul kolom dan tidak mendukung
 * nomor halaman dari CSS.
 */
class LaporanController extends Controller
{
    /** Jenis => nama di pilihan. Yang pertama tampil bila jenis tidak diisi atau tidak dikenal. */
    public const JENIS = [
        'kalibrasi' => 'Perlu dikalibrasi',
        'riwayat' => 'Riwayat kalibrasi',
        'semua' => 'Semua alat',
    ];

    // Muat di A4 bersama kop dan tanda tangan, walau semua nama alat memakan dua baris.
    private const BARIS_PER_LEMBAR = 12;

    public function __invoke(Request $request): View
    {
        $jenis = $this->teks($request, 'jenis');

        // Nomor dari tanggal cetak dan tidak disimpan, jadi cetakan di hari yang sama bernomor sama.
        return match ($jenis) {
            'riwayat' => $this->riwayat($request),
            'semua' => $this->semua($request),
            default => $this->kalibrasi(),
        };
    }

    private function kalibrasi(): View
    {
        $daftarAlat = AlatUkur::perluTindakan()->orderBy('kode')->get();
        $jumlah = $daftarAlat->countBy('status');

        return $this->tampilkan('kalibrasi', 'LAP-KAL', [
            'daftarAlat' => $daftarAlat,
            'lembar' => $daftarAlat->chunk(self::BARIS_PER_LEMBAR),
            'judul' => 'LAPORAN JATUH TEMPO KALIBRASI ALAT UKUR',
            'info' => [
                'Alat terdaftar' => AlatUkur::count().' unit',
                'Overdue' => $jumlah->get('Overdue', 0).' unit',
                'Ditampilkan' => $daftarAlat->count().' unit',
                'Segera' => $jumlah->get('Segera', 0).' unit',
            ],
        ]);
    }

    private function riwayat(Request $request): View
    {
        $dipilih = $request->has('alat');
        $id = array_filter((array) $request->query('alat'), fn ($nilai) => is_string($nilai) && ctype_digit($nilai));
        [$dari, $sampai] = [$this->tanggal($request, 'dari'), $this->tanggal($request, 'sampai')];
        $terbalik = $dari && $sampai && $dari->gt($sampai);

        $daftarAlat = $terbalik ? collect() : AlatUkur::query()
            ->when($dipilih, fn ($query) => $query->whereKey($id))
            ->with(['riwayat' => fn ($query) => $query
                ->when($dari, fn ($q) => $q->whereDate('tanggal', '>=', $dari))
                ->when($sampai, fn ($q) => $q->whereDate('tanggal', '<=', $sampai))])
            ->orderBy('kode')
            ->get()
            // Alat yang dipilih sendiri tetap tampil walau kosong, supaya kekosongannya terlihat.
            ->when(! $dipilih, fn ($alat) => $alat->filter(fn (AlatUkur $satu) => $satu->riwayat->isNotEmpty())->values());

        $periode = match (true) {
            $dari && $sampai => $dari->translatedFormat('d M Y').' s.d. '.$sampai->translatedFormat('d M Y'),
            (bool) $dari => 'Sejak '.$dari->translatedFormat('d M Y'),
            (bool) $sampai => 'Sampai '.$sampai->translatedFormat('d M Y'),
            default => 'Semua periode',
        };

        return $this->tampilkan('riwayat', 'RWY-KAL', [
            'daftarAlat' => $daftarAlat,
            'lembar' => LembarRiwayat::bagi($daftarAlat),
            'judul' => 'LAPORAN RIWAYAT KALIBRASI ALAT UKUR',
            'info' => [
                'Periode' => $periode,
                'Jumlah alat' => $daftarAlat->count().' unit',
                'Jumlah kalibrasi' => $daftarAlat->sum(fn (AlatUkur $alat) => $alat->riwayat->count()).' kali',
            ],
            'pilihanAlat' => AlatUkur::query()->orderBy('kode')->get(['id', 'kode', 'nama']),
            'dipilih' => array_map(intval(...), $id),
            'dari' => $dari,
            'sampai' => $sampai,
            'terbalik' => $terbalik,
            'adaFilter' => $dipilih || $dari || $sampai,
        ]);
    }

    private function semua(Request $request): View
    {
        $status = $this->teks($request, 'status');
        $tipe = $this->teks($request, 'tipe');
        $status = in_array($status, AlatUkur::STATUS, true) ? $status : null;
        $tipe = in_array($tipe, AlatUkur::TIPE, true) ? $tipe : null;

        $daftarAlat = AlatUkur::query()->status($status)->tipe($tipe)->orderBy('kode')->get();

        return $this->tampilkan('semua', 'DFT-ALAT', [
            'daftarAlat' => $daftarAlat,
            'lembar' => $daftarAlat->chunk(self::BARIS_PER_LEMBAR),
            'judul' => 'LAPORAN DAFTAR INDUK ALAT UKUR',
            'info' => [
                'Alat terdaftar' => AlatUkur::count().' unit',
                'Status' => $status ?? 'Semua',
                'Ditampilkan' => $daftarAlat->count().' unit',
                'Tipe' => $tipe ?? 'Semua',
            ],
            'status' => $status,
            'tipe' => $tipe,
            'adaFilter' => $status || $tipe,
        ]);
    }

    /** @param  array<string, mixed>  $data */
    private function tampilkan(string $jenis, string $awalan, array $data): View
    {
        return view('laporan.index', ['jenis' => $jenis, 'nomor' => $awalan.'/'.today()->toDateString(), ...$data]);
    }

    private function teks(Request $request, string $nama): ?string
    {
        return is_string($request->query($nama)) ? $request->query($nama) : null;
    }

    /** Tanggal yang bukan Y-m-d atau tidak ada di kalender dianggap tidak diisi. */
    private function tanggal(Request $request, string $nama): ?Carbon
    {
        $nilai = $this->teks($request, $nama);
        $tanggal = $nilai !== null && Carbon::hasFormat($nilai, 'Y-m-d') ? Carbon::createFromFormat('!Y-m-d', $nilai) : null;

        // Carbon menggeser 31 Feb ke Maret, jadi hasilnya dicocokkan lagi dengan isian aslinya.
        return $tanggal?->toDateString() === $nilai ? $tanggal : null;
    }
}
