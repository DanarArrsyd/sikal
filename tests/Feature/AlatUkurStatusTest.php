<?php

namespace Tests\Feature;

use App\Models\AlatUkur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Batas status kalibrasi (PRD bagian 5, TESTING.md bagian 3).
 * Setiap kasus diuji lewat accessor dan scope, karena keduanya harus selalu sepakat.
 */
class AlatUkurStatusTest extends TestCase
{
    use RefreshDatabase;

    private const HARI_INI = '2026-12-17';

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse(self::HARI_INI));
    }

    /** @return array<string, array{string, string, int, string}> jatuh tempo, tgl kalibrasi (interval 6 bulan), sisa hari, status */
    public static function batasStatus(): array
    {
        return [
            'kemarin' => ['2026-12-16', '2026-06-16', -1, 'Overdue'],
            'hari ini' => ['2026-12-17', '2026-06-17', 0, 'Segera'],
            '+30 hari' => ['2027-01-16', '2026-07-16', 30, 'Segera'],
            '+31 hari' => ['2027-01-17', '2026-07-17', 31, 'Aman'],
        ];
    }

    #[DataProvider('batasStatus')]
    public function test_status_tepat_di_hari_batas(string $jatuhTempo, string $tglKalibrasi, int $sisaHari, string $status): void
    {
        $alat = $this->buatAlat($tglKalibrasi, 6);

        $this->assertSame($jatuhTempo, $alat->jatuh_tempo->toDateString());
        $this->assertSame($sisaHari, $alat->sisa_hari);
        $this->assertStatus($status, $alat);
    }

    #[DataProvider('batasStatus')]
    public function test_status_tidak_berubah_sampai_hari_berakhir(string $jatuhTempo, string $tglKalibrasi, int $sisaHari, string $status): void
    {
        $alat = $this->buatAlat($tglKalibrasi, 6);

        $this->travelTo(Carbon::parse(self::HARI_INI.' 23:59:59'));

        $this->assertSame($sisaHari, $alat->sisa_hari);
        $this->assertStatus($status, $alat);
    }

    public function test_status_ikut_berubah_seiring_hari_tanpa_menyimpan_ulang(): void
    {
        $alat = $this->buatAlat('2026-07-17', 6);
        $this->assertStatus('Aman', $alat);

        $this->travelTo(Carbon::parse('2026-12-18'));
        $this->assertStatus('Segera', $alat);

        $this->travelTo(Carbon::parse('2027-01-18'));
        $this->assertStatus('Overdue', $alat);
    }

    /** @return array<string, array{string, int, string}> */
    public static function akhirBulan(): array
    {
        return [
            '31 Jan + 1 bulan' => ['2026-01-31', 1, '2026-02-28'],
            '31 Jan + 1 bulan, tahun kabisat' => ['2028-01-31', 1, '2028-02-29'],
            '31 Agu + 6 bulan' => ['2026-08-31', 6, '2027-02-28'],
        ];
    }

    #[DataProvider('akhirBulan')]
    public function test_jatuh_tempo_akhir_bulan_tidak_meluap_ke_bulan_berikutnya(string $tglKalibrasi, int $interval, string $jatuhTempo): void
    {
        $this->assertSame($jatuhTempo, $this->buatAlat($tglKalibrasi, $interval)->jatuh_tempo->toDateString());
    }

    private function buatAlat(string $tglKalibrasi, int $interval): AlatUkur
    {
        return AlatUkur::factory()->create([
            'tgl_kalibrasi_terakhir' => $tglKalibrasi,
            'interval_bulan' => $interval,
        ])->refresh();
    }

    /** Accessor memberi status ini, dan hanya scope status ini yang memuat alat tersebut. */
    private function assertStatus(string $status, AlatUkur $alat): void
    {
        $this->assertSame($status, $alat->status, 'accessor');

        foreach (AlatUkur::STATUS as $pilihan) {
            $this->assertSame(
                $pilihan === $status,
                AlatUkur::status($pilihan)->whereKey($alat->id)->exists(),
                "scope {$pilihan}",
            );
        }
    }
}
