<?php

namespace Database\Seeders;

use App\Models\AlatUkur;
use App\Models\RiwayatKalibrasi;
use Illuminate\Database\Seeder;

/**
 * 12 alat fiktif untuk demo: 4 Overdue, 3 Segera, 5 Aman (PRD 7.4).
 */
class AlatUkurSeeder extends Seeder
{
    /**
     * Kolom terakhir adalah target jatuh tempo dalam hari dari hari ini, supaya komposisi
     * status sama kapan pun seeder dijalankan. Di akhir bulan jatuh tempo bisa mundur
     * sampai 3 hari (addMonthsNoOverflow), jadi jangan pakai 0–2 atau 31–33.
     */
    private const ALAT = [
        // Overdue
        ['AU-001', 'Jangka Sorong Digital', 'Jangka Sorong', 'Merek A', '0–150 mm', 'Line A', 6, -42],
        ['AU-004', 'Mikrometer Luar', 'Mikrometer', 'Merek B', '0–25 mm', 'Line B', 6, -15],
        ['AU-008', 'Dial Gauge', 'Dial Gauge', 'Merek C', '0–10 mm', 'Line C', 12, -7],
        ['AU-011', 'Pin Gauge Set', 'Pin Gauge', null, '1,00–10,00 mm', 'QC Room', 12, -90],
        // Segera
        ['AU-002', 'Jangka Sorong Analog', 'Jangka Sorong', 'Merek B', '0–200 mm', 'Line B', 6, 6],
        ['AU-005', 'Mikrometer Dalam', 'Mikrometer', 'Merek A', '25–50 mm', 'QC Room', 6, 14],
        ['AU-009', 'Height Gauge Digital', 'Height Gauge', 'Merek C', '0–300 mm', 'QC Room', 12, 25],
        // Aman
        ['AU-003', 'Jangka Sorong Digital', 'Jangka Sorong', 'Merek A', '0–300 mm', 'Tool Room', 12, 60],
        ['AU-006', 'Mikrometer Luar', 'Mikrometer', 'Merek B', '50–75 mm', 'Line A', 6, 95],
        ['AU-007', 'Dial Gauge', 'Dial Gauge', null, '0–1 mm', 'Line A', 6, 120],
        ['AU-010', 'Height Gauge Analog', 'Height Gauge', 'Merek A', '0–600 mm', 'Tool Room', 12, 200],
        ['AU-012', 'Feeler Gauge', 'Lainnya', 'Merek C', '0,05–1,00 mm', 'Line C', 12, 300],
    ];

    /** Pelaksana fiktif, bergantian per catatan. */
    private const PELAKSANA = ['Lab Kalibrasi A', 'Internal QC', 'Lab Kalibrasi B'];

    public function run(): void
    {
        $riwayat = [];

        foreach (self::ALAT as $urutan => [$kode, $nama, $tipe, $merek, $rentang, $lokasi, $interval, $hari]) {
            $alat = AlatUkur::updateOrCreate(['kode' => $kode], [
                'nama' => $nama,
                'tipe' => $tipe,
                'merek' => $merek,
                'rentang_ukur' => $rentang,
                'lokasi' => $lokasi,
                'interval_bulan' => $interval,
                'tgl_kalibrasi_terakhir' => today()->addDays($hari)->subMonthsNoOverflow($interval),
                'keterangan' => null,
            ]);

            foreach (range(0, 1 + $urutan % 3) as $ke) {
                $riwayat[] = $this->catatan($alat, $ke, self::PELAKSANA[($urutan + $ke) % 3]);
            }
        }

        // Sekali insert, tanpa event: test menjalankan seeder ini ratusan kali.
        RiwayatKalibrasi::whereIn('alat_ukur_id', array_column($riwayat, 'alat_ukur_id'))->delete();
        RiwayatKalibrasi::insert($riwayat);
    }

    /**
     * Kalibrasi ke-n sebelum yang terakhir (0 = yang terakhir), mundur satu interval setiap kali.
     *
     * @return array<string, mixed>
     */
    private function catatan(AlatUkur $alat, int $ke, string $pelaksana): array
    {
        $tanggal = $alat->tgl_kalibrasi_terakhir->copy()->subMonthsNoOverflow($alat->interval_bulan * $ke);

        return [
            'alat_ukur_id' => $alat->id,
            'tanggal' => $tanggal,
            'pelaksana' => $pelaksana,
            'nomor_sertifikat' => $pelaksana === 'Internal QC' ? null : 'CAL-'.$tanggal->format('ymd').'-'.substr($alat->kode, 3),
            'catatan' => null,
            'jatuh_tempo' => $alat->jatuhTempoBila($tanggal),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
