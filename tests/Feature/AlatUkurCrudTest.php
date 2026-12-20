<?php

namespace Tests\Feature;

use App\Models\AlatUkur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AlatUkurCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-17'));
        $this->actingAs(User::factory()->create());
    }

    /** Data form seperti yang dikirim browser (tanggal berupa teks). */
    private function dataForm(array $ubah = []): array
    {
        return array_merge(AlatUkur::factory()->raw([
            'kode' => 'AU-013',
            'tgl_kalibrasi_terakhir' => '2026-06-17',
            'interval_bulan' => 12,
        ]), $ubah);
    }

    public static function routeAlat(): array
    {
        return [
            'daftar' => ['get', 'alat.index'],
            'form tambah' => ['get', 'alat.create'],
            'simpan' => ['post', 'alat.store'],
            'detail' => ['get', 'alat.show'],
            'form ubah' => ['get', 'alat.edit'],
            'ubah' => ['put', 'alat.update'],
            'hapus' => ['delete', 'alat.destroy'],
            'tandai dikalibrasi' => ['patch', 'alat.kalibrasi'],
        ];
    }

    #[DataProvider('routeAlat')]
    public function test_tamu_diarahkan_ke_login(string $method, string $route): void
    {
        $alat = AlatUkur::factory()->create();
        auth()->logout();

        $this->{$method}(route($route, $alat))->assertRedirect(route('login'));

        $this->assertModelExists($alat);
    }

    public function test_daftar_kosong_menampilkan_ajakan_tambah_alat(): void
    {
        $this->get(route('alat.index'))
            ->assertOk()
            ->assertSeeText('Belum ada alat ukur.')
            ->assertSee(route('alat.create'));
    }

    public function test_daftar_urut_jatuh_tempo_terdekat(): void
    {
        AlatUkur::factory()->aman()->create(['kode' => 'AU-001']);
        AlatUkur::factory()->overdue()->create(['kode' => 'AU-002']);
        AlatUkur::factory()->segera()->create(['kode' => 'AU-003']);

        $this->get(route('alat.index'))
            ->assertSeeTextInOrder(['AU-002', 'Overdue', 'AU-003', 'Segera', 'AU-001', 'Aman']);
    }

    public function test_tambah_alat_valid(): void
    {
        $this->post(route('alat.store'), $this->dataForm())
            ->assertRedirect(route('alat.index'))
            ->assertSessionHas('success', 'Alat AU-013 berhasil ditambahkan.');

        $this->assertSame('2027-06-17', AlatUkur::where('kode', 'AU-013')->sole()->jatuh_tempo->toDateString());
        $this->get(route('alat.index'))->assertSeeText('AU-013')->assertSeeText('17 Jun 2027');
    }

    public function test_kode_huruf_kecil_disimpan_sebagai_huruf_besar(): void
    {
        $this->post(route('alat.store'), $this->dataForm(['kode' => ' au-013 ']))->assertSessionHasNoErrors();

        $this->assertSame('AU-013', AlatUkur::sole()->kode);
    }

    public function test_detail_menampilkan_jatuh_tempo_dan_keterlambatan(): void
    {
        $alat = AlatUkur::factory()->create(['tgl_kalibrasi_terakhir' => '2026-06-02', 'interval_bulan' => 6]);

        $this->get(route('alat.show', $alat))
            ->assertOk()
            ->assertSeeText('Overdue')
            ->assertSeeText('Jatuh tempo 02 Des 2026')
            ->assertSeeText('(lewat 15 hari)');
    }

    public function test_isi_alat_di_escape(): void
    {
        $alat = AlatUkur::factory()->create(['nama' => '<script>alert(1)</script>']);

        foreach (['alat.index', 'alat.show', 'alat.edit'] as $route) {
            $this->get(route($route, $alat))->assertOk()->assertDontSee('<script>alert(1)</script>', false);
        }
    }

    public function test_form_ubah_terisi_data_alat(): void
    {
        $alat = AlatUkur::factory()->create($this->dataForm(['tipe' => 'Mikrometer']));

        $this->get(route('alat.edit', $alat))
            ->assertOk()
            ->assertSee('value="AU-013"', false)
            ->assertSee('value="2026-06-17"', false)
            ->assertSee('<option value="Mikrometer" selected>', false);
    }

    public function test_ubah_alat_menghitung_ulang_jatuh_tempo(): void
    {
        $alat = AlatUkur::factory()->create($this->dataForm());
        $this->assertSame('Aman', $alat->status);

        $this->put(route('alat.update', $alat), $this->dataForm(['lokasi' => 'Line C', 'interval_bulan' => 3]))
            ->assertRedirect(route('alat.show', $alat))
            ->assertSessionHas('success', 'Alat AU-013 berhasil diperbarui.');

        $alat->refresh();
        $this->assertSame('Line C', $alat->lokasi);
        $this->assertSame('2026-09-17', $alat->jatuh_tempo->toDateString());
        $this->assertSame('Overdue', $alat->status);
    }

    public function test_hapus_alat(): void
    {
        $alat = AlatUkur::factory()->create(['kode' => 'AU-013']);

        $this->delete(route('alat.destroy', $alat))
            ->assertRedirect(route('alat.index'))
            ->assertSessionHas('success', 'Alat AU-013 berhasil dihapus.');

        $this->assertModelMissing($alat);
    }

    public function test_dialog_tandai_menyebut_tanggal_hari_ini_dan_jatuh_tempo_berikutnya(): void
    {
        $alat = AlatUkur::factory()->overdue()->create(['kode' => 'AU-004', 'interval_bulan' => 6]);

        $this->get(route('alat.show', $alat))
            ->assertSee(route('alat.kalibrasi', $alat))
            ->assertSeeText('Tandai AU-004 sudah dikalibrasi hari ini, 17 Des 2026?')
            ->assertSeeText('Jatuh tempo berikutnya: 17 Jun 2027.');
    }

    public function test_tandai_dikalibrasi_mengubah_status_ke_aman(): void
    {
        $alat = AlatUkur::factory()->overdue()->create(['kode' => 'AU-004', 'interval_bulan' => 6]);

        $this->from(route('alat.show', $alat))
            ->patch(route('alat.kalibrasi', $alat))
            ->assertRedirect(route('alat.show', $alat))
            ->assertSessionHas('success', 'AU-004 ditandai sudah dikalibrasi. Jatuh tempo berikutnya 17 Jun 2027.');

        $alat->refresh();
        $this->assertSame('2026-12-17', $alat->tgl_kalibrasi_terakhir->toDateString());
        $this->assertSame('Aman', $alat->status);
    }

    public function test_tombol_tandai_hilang_bila_sudah_dikalibrasi_hari_ini(): void
    {
        $alat = AlatUkur::factory()->create(['tgl_kalibrasi_terakhir' => today()]);

        $this->get(route('alat.show', $alat))->assertOk()->assertDontSeeText('Tandai sudah dikalibrasi');
    }

    public function test_alat_yang_tidak_ada_menghasilkan_404(): void
    {
        $this->get(route('alat.show', 999))->assertNotFound();
    }
}
