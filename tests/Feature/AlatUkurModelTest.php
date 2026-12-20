<?php

namespace Tests\Feature;

use App\Models\AlatUkur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Perilaku model di luar tabel batas status. Tabel batas (kemarin, hari ini, +30, +31)
 * ada di AlatUkurStatusTest (T-06).
 */
class AlatUkurModelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-17'));
    }

    public function test_jatuh_tempo_dihitung_saat_disimpan(): void
    {
        $alat = AlatUkur::factory()->create([
            'tgl_kalibrasi_terakhir' => '2026-06-17',
            'interval_bulan' => 6,
        ]);

        $this->assertSame('2026-12-17', $alat->jatuh_tempo->toDateString());
    }

    public function test_jatuh_tempo_dihitung_ulang_saat_interval_diubah(): void
    {
        $alat = AlatUkur::factory()->create([
            'tgl_kalibrasi_terakhir' => '2026-06-17',
            'interval_bulan' => 6,
        ]);

        $alat->update(['interval_bulan' => 12]);

        $this->assertSame('2027-06-17', $alat->fresh()->jatuh_tempo->toDateString());
    }

    public function test_jatuh_tempo_dari_input_diabaikan(): void
    {
        $alat = AlatUkur::create(AlatUkur::factory()->raw([
            'tgl_kalibrasi_terakhir' => '2026-06-17',
            'interval_bulan' => 6,
            'jatuh_tempo' => '2030-01-01',
        ]));

        $this->assertSame('2026-12-17', $alat->fresh()->jatuh_tempo->toDateString());
    }

    public function test_sisa_hari_negatif_bila_sudah_lewat(): void
    {
        $alat = AlatUkur::factory()->create([
            'tgl_kalibrasi_terakhir' => '2026-06-02',
            'interval_bulan' => 6,
        ]);

        $this->assertSame(-15, $alat->sisa_hari);
        $this->assertSame(AlatUkur::STATUS_OVERDUE, $alat->status);
    }

    public function test_cari_berdasarkan_kode_atau_nama(): void
    {
        AlatUkur::factory()->create(['kode' => 'AU-001', 'nama' => 'Jangka Sorong Digital']);
        AlatUkur::factory()->create(['kode' => 'AU-002', 'nama' => 'Mikrometer Luar']);

        $this->assertSame(['AU-002'], AlatUkur::cari('mikrometer')->pluck('kode')->all());
        $this->assertSame(['AU-001'], AlatUkur::cari('AU-001')->pluck('kode')->all());
        $this->assertCount(2, AlatUkur::cari('  ')->get());
    }

    public function test_filter_tipe_mengabaikan_nilai_di_luar_daftar(): void
    {
        AlatUkur::factory()->create(['tipe' => 'Mikrometer']);
        AlatUkur::factory()->create(['tipe' => 'Dial Gauge']);

        $this->assertCount(1, AlatUkur::tipe('Mikrometer')->get());
        $this->assertCount(2, AlatUkur::tipe('Bukan Tipe')->get());
        $this->assertCount(2, AlatUkur::tipe(null)->get());
    }

    public function test_filter_status_mengabaikan_nilai_di_luar_daftar(): void
    {
        AlatUkur::factory()->overdue()->create();
        AlatUkur::factory()->aman()->create();

        $this->assertCount(1, AlatUkur::status('Overdue')->get());
        $this->assertCount(2, AlatUkur::status('')->get());
        $this->assertCount(2, AlatUkur::status('Rusak')->get());
    }

    public function test_perlu_tindakan_hanya_overdue_dan_segera_urut_jatuh_tempo(): void
    {
        $segera = AlatUkur::factory()->segera()->create();
        $overdue = AlatUkur::factory()->overdue()->create();
        AlatUkur::factory()->aman()->create();

        $this->assertSame(
            [$overdue->id, $segera->id],
            AlatUkur::perluTindakan()->pluck('id')->all(),
        );
    }

    public function test_tandai_dikalibrasi_mengubah_status_ke_aman(): void
    {
        $alat = AlatUkur::factory()->overdue()->create(['interval_bulan' => 6]);

        $alat->tandaiDikalibrasi();

        $alat->refresh();
        $this->assertSame('2026-12-17', $alat->tgl_kalibrasi_terakhir->toDateString());
        $this->assertSame('2027-06-17', $alat->jatuh_tempo->toDateString());
        $this->assertSame(AlatUkur::STATUS_AMAN, $alat->status);
    }

    /**
     * Seeder (T-05) bergantung pada state factory. Diuji juga di akhir bulan,
     * tempat addMonthsNoOverflow menggeser tanggal.
     */
    public function test_state_factory_menghasilkan_status_yang_benar_di_hari_apa_pun(): void
    {
        foreach (['2026-12-17', '2026-12-31', '2027-01-31', '2027-02-28', '2027-03-31', '2028-02-29'] as $tanggal) {
            $this->travelTo(Carbon::parse($tanggal));

            foreach (range(1, 15) as $_) {
                foreach (['overdue' => 'Overdue', 'segera' => 'Segera', 'aman' => 'Aman'] as $state => $status) {
                    $alat = AlatUkur::factory()->{$state}()->create();

                    $this->assertSame($status, $alat->status, "{$state} pada {$tanggal}");
                    $this->assertTrue($alat->tgl_kalibrasi_terakhir->lte(today()), "tgl {$state} di masa depan pada {$tanggal}");
                }
            }
        }
    }
}
