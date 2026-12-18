<?php

namespace Database\Factories;

use App\Models\AlatUkur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Data alat fiktif. Tidak memakai nama atau merek perusahaan asli.
 *
 * @extends Factory<AlatUkur>
 */
class AlatUkurFactory extends Factory
{
    private const CONTOH = [
        'Jangka Sorong' => ['Jangka Sorong Digital', ['0–150 mm', '0–200 mm', '0–300 mm']],
        'Mikrometer' => ['Mikrometer Luar', ['0–25 mm', '25–50 mm', '50–75 mm']],
        'Dial Gauge' => ['Dial Gauge', ['0–10 mm', '0–1 mm']],
        'Height Gauge' => ['Height Gauge Digital', ['0–300 mm', '0–600 mm']],
        'Pin Gauge' => ['Pin Gauge Set', ['1,00–10,00 mm']],
        'Lainnya' => ['Feeler Gauge', ['0,05–1,00 mm']],
    ];

    public function definition(): array
    {
        $tipe = fake()->randomElement(AlatUkur::TIPE);
        [$nama, $rentang] = self::CONTOH[$tipe];

        return [
            'kode' => 'AU-'.fake()->unique()->numerify('###'),
            'nama' => $nama,
            'tipe' => $tipe,
            'merek' => fake()->optional()->randomElement(['Merek A', 'Merek B', 'Merek C']),
            'rentang_ukur' => fake()->randomElement($rentang),
            'lokasi' => fake()->randomElement(['Line A', 'Line B', 'Line C', 'QC Room', 'Tool Room']),
            'tgl_kalibrasi_terakhir' => today()->subMonths(fake()->numberBetween(0, 5)),
            'interval_bulan' => 12,
            'keterangan' => null,
        ];
    }

    /*
     * State status dihitung mundur dari jatuh tempo yang diinginkan. addMonthsNoOverflow
     * bisa menggeser tanggal maju-mundur sampai 3 hari di akhir bulan, jadi rentang hari
     * diberi jarak aman dari batas status dan tgl kalibrasi tidak pernah di masa depan.
     */

    /** Jatuh tempo 5–90 hari yang lalu. */
    public function overdue(): static
    {
        return $this->jatuhTempoSekitar(-fake()->numberBetween(5, 90), 6);
    }

    /** Jatuh tempo 5–25 hari lagi. */
    public function segera(): static
    {
        return $this->jatuhTempoSekitar(fake()->numberBetween(5, 25), 6);
    }

    /** Jatuh tempo 45–300 hari lagi. */
    public function aman(): static
    {
        return $this->jatuhTempoSekitar(fake()->numberBetween(45, 300), 12);
    }

    private function jatuhTempoSekitar(int $hariDariSekarang, int $intervalBulan): static
    {
        return $this->state(fn () => [
            'interval_bulan' => $intervalBulan,
            'tgl_kalibrasi_terakhir' => today()->addDays($hariDariSekarang)->subMonthsNoOverflow($intervalBulan),
        ]);
    }
}
