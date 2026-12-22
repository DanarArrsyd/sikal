<?php

namespace Tests\Feature;

use App\Models\AlatUkur;
use Database\Seeders\AlatUkurSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AlatUkurSeederTest extends TestCase
{
    use RefreshDatabase;

    /** Termasuk hari presentasi dan akhir bulan, tempat addMonthsNoOverflow menggeser tanggal. */
    public static function tanggalSeed(): array
    {
        return [
            'hari presentasi' => ['2027-01-04'],
            'akhir Desember' => ['2026-12-31'],
            'akhir Januari' => ['2027-01-31'],
            'akhir Februari' => ['2027-02-28'],
            'hari kabisat' => ['2028-02-29'],
            'akhir Agustus' => ['2027-08-31'],
        ];
    }

    #[DataProvider('tanggalSeed')]
    public function test_seeder_menghasilkan_komposisi_status_yang_tetap(string $tanggal): void
    {
        $this->travelTo(Carbon::parse($tanggal));

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(12, AlatUkur::count());
        $this->assertSame(4, AlatUkur::status(AlatUkur::STATUS_OVERDUE)->count());
        $this->assertSame(3, AlatUkur::status(AlatUkur::STATUS_SEGERA)->count());
        $this->assertSame(5, AlatUkur::status(AlatUkur::STATUS_AMAN)->count());
        $this->assertSame(0, AlatUkur::whereDate('tgl_kalibrasi_terakhir', '>', today())->count());
    }

    public function test_komposisi_tetap_di_setiap_hari_selama_setahun(): void
    {
        $this->travelTo(Carbon::parse('2026-12-20'));

        for ($i = 0; $i < 366; $i++) {
            $this->seed(AlatUkurSeeder::class);

            $jumlah = AlatUkur::all()->countBy('status')->sortKeys()->all();
            $this->assertSame(['Aman' => 5, 'Overdue' => 4, 'Segera' => 3], $jumlah, today()->toDateString());

            $this->travel(1)->days();
        }
    }

    public function test_seeder_mencakup_semua_tipe_dan_lokasi(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertEqualsCanonicalizing(AlatUkur::TIPE, AlatUkur::distinct()->pluck('tipe')->all());
        $this->assertEqualsCanonicalizing(
            ['Line A', 'Line B', 'Line C', 'QC Room', 'Tool Room'],
            AlatUkur::distinct()->pluck('lokasi')->all(),
        );
    }

    public function test_seeder_dijalankan_ulang_memulihkan_data_tanpa_menyentuh_alat_lain(): void
    {
        $this->seed(DatabaseSeeder::class);
        AlatUkur::where('kode', 'AU-001')->sole()->catatKalibrasi(['tanggal' => today(), 'pelaksana' => 'Internal QC']);
        AlatUkur::factory()->create(['kode' => 'AU-999', 'lokasi' => 'Line A']);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(13, AlatUkur::count());
        $this->assertSame(AlatUkur::STATUS_OVERDUE, AlatUkur::where('kode', 'AU-001')->sole()->status);
        $this->assertDatabaseHas('alat_ukur', ['kode' => 'AU-999', 'lokasi' => 'Line A']);
    }

    public function test_setiap_alat_contoh_punya_riwayat_yang_cocok_dan_tidak_menumpuk(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        foreach (AlatUkur::with('riwayat')->get() as $alat) {
            $this->assertContains($alat->riwayat->count(), [2, 3, 4], $alat->kode);
            $this->assertTrue($alat->riwayat->first()->tanggal->eq($alat->tgl_kalibrasi_terakhir), $alat->kode);
            $this->assertTrue($alat->riwayat->first()->jatuh_tempo->eq($alat->jatuh_tempo), $alat->kode);
            $this->assertNotNull($alat->riwayat->first()->pelaksana);
        }
    }
}
