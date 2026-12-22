<?php

namespace Tests\Feature;

use App\Models\AlatUkur;
use App\Models\RiwayatKalibrasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RiwayatKalibrasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-17'));
        $this->actingAs(User::factory()->create());
    }

    /** Overdue: kalibrasi terakhir 5 Jun 2026, interval 6 bulan. */
    private function alat(array $ubah = []): AlatUkur
    {
        return AlatUkur::factory()->create([
            'kode' => 'AU-004', 'tgl_kalibrasi_terakhir' => '2026-06-05', 'interval_bulan' => 6, ...$ubah,
        ]);
    }

    private function dataForm(array $ubah = []): array
    {
        return ['tanggal' => '2026-12-17', 'pelaksana' => 'Lab Kalibrasi A', 'nomor_sertifikat' => 'CAL-0655', 'catatan' => '', ...$ubah];
    }

    /** Tanggal di alat dan catatan terbarunya tidak boleh pernah berbeda. */
    private function assertAlatCocok(AlatUkur $alat, string $terakhir, string $jatuhTempo): void
    {
        $alat->refresh();
        $terbaru = $alat->riwayat()->first();

        $this->assertSame($terakhir, $alat->tgl_kalibrasi_terakhir->toDateString());
        $this->assertSame($jatuhTempo, $alat->jatuh_tempo->toDateString());
        $this->assertSame($terakhir, $terbaru->tanggal->toDateString());
        $this->assertSame($jatuhTempo, $terbaru->jatuh_tempo->toDateString());
    }

    public static function routeKalibrasi(): array
    {
        return [
            'form catat' => ['get', 'create'],
            'simpan' => ['post', 'store'],
            'form ubah' => ['get', 'edit'],
            'ubah' => ['put', 'update'],
            'hapus' => ['delete', 'destroy'],
        ];
    }

    #[DataProvider('routeKalibrasi')]
    public function test_tamu_diarahkan_ke_login(string $method, string $aksi): void
    {
        $alat = $this->alat();
        auth()->logout();

        $this->{$method}(route("alat.kalibrasi.{$aksi}", [$alat, $alat->riwayat()->first()]))->assertRedirect(route('login'));

        $this->assertSame(1, RiwayatKalibrasi::count());
    }

    public function test_tambah_alat_membuat_catatan_awal(): void
    {
        $this->assertAlatCocok($this->alat(), '2026-06-05', '2026-12-05');
        $this->assertNull(RiwayatKalibrasi::sole()->pelaksana);
    }

    public function test_catat_kalibrasi_mengubah_status_ke_aman_dan_menyimpan_riwayat_lama(): void
    {
        $alat = $this->alat();
        $this->assertSame('Overdue', $alat->status);

        $this->post(route('alat.kalibrasi.store', $alat), $this->dataForm())
            ->assertRedirect(route('alat.show', $alat))
            ->assertSessionHas('success', 'Kalibrasi AU-004 tanggal 17 Des 2026 tercatat. Jatuh tempo berikutnya 17 Jun 2027.');

        $this->assertAlatCocok($alat, '2026-12-17', '2027-06-17');
        $this->assertSame('Aman', $alat->status);

        $this->get(route('alat.show', $alat))
            ->assertSeeText('Riwayat kalibrasi (2)')
            ->assertSeeTextInOrder(['17 Des 2026', 'Lab Kalibrasi A', 'CAL-0655', '17 Jun 2027', '05 Jun 2026', 'Tidak tercatat', '05 Des 2026']);
    }

    public function test_mencatat_kalibrasi_lama_tidak_mengubah_jatuh_tempo(): void
    {
        $alat = $this->alat();

        $this->post(route('alat.kalibrasi.store', $alat), $this->dataForm(['tanggal' => '2025-12-04']))->assertSessionHasNoErrors();

        $this->assertAlatCocok($alat, '2026-06-05', '2026-12-05');
        $this->assertSame(2, $alat->riwayat()->count());
        $this->assertSame('2026-06-04', $alat->riwayat()->get()->last()->jatuh_tempo->toDateString());
    }

    public function test_isian_salah_ditolak_dengan_pesan(): void
    {
        $alat = $this->alat();

        foreach ([
            [['tanggal' => ''], 'tanggal', 'Tanggal kalibrasi wajib diisi.'],
            [['tanggal' => '17/12/2026'], 'tanggal', 'Format tanggal belum benar.'],
            [['tanggal' => '2026-12-18'], 'tanggal', 'Tanggal kalibrasi tidak boleh lebih dari hari ini.'],
            [['tanggal' => '2026-06-05'], 'tanggal', 'AU-004 sudah punya catatan di tanggal itu.'],
            [['pelaksana' => ' '], 'pelaksana', 'Isi siapa yang mengerjakan kalibrasi.'],
            [['pelaksana' => str_repeat('a', 101)], 'pelaksana', 'Maksimal 100 karakter.'],
            [['nomor_sertifikat' => str_repeat('a', 51)], 'nomor_sertifikat', 'Maksimal 50 karakter.'],
            [['catatan' => str_repeat('a', 501)], 'catatan', 'Maksimal 500 karakter.'],
        ] as [$ubah, $field, $pesan]) {
            $this->post(route('alat.kalibrasi.store', $alat), $this->dataForm($ubah))->assertSessionHasErrors([$field => $pesan]);
        }

        $this->assertSame(1, $alat->riwayat()->count());
        $this->assertAlatCocok($alat, '2026-06-05', '2026-12-05');
    }

    public function test_tanggal_yang_sama_boleh_untuk_alat_lain(): void
    {
        $this->alat();
        $lain = $this->alat(['kode' => 'AU-005', 'tgl_kalibrasi_terakhir' => '2026-01-10']);

        $this->post(route('alat.kalibrasi.store', $lain), $this->dataForm(['tanggal' => '2026-06-05']))->assertSessionHasNoErrors();
    }

    public function test_ubah_catatan_menghitung_ulang_jatuh_tempo(): void
    {
        $alat = $this->alat();
        $catatan = $alat->riwayat()->first();

        $this->get(route('alat.kalibrasi.edit', [$alat, $catatan]))->assertOk()->assertSee('value="2026-06-05"', false);

        // Tanggal catatan itu sendiri tidak dianggap duplikat.
        $this->put(route('alat.kalibrasi.update', [$alat, $catatan]), $this->dataForm(['tanggal' => '2026-06-05']))->assertSessionHasNoErrors();
        $this->assertSame('Lab Kalibrasi A', $catatan->fresh()->pelaksana);

        $this->put(route('alat.kalibrasi.update', [$alat, $catatan]), $this->dataForm(['tanggal' => '2026-07-01']))
            ->assertRedirect(route('alat.show', $alat))
            ->assertSessionHas('success', 'Catatan kalibrasi AU-004 tanggal 01 Jul 2026 diperbarui. Jatuh tempo berikutnya 01 Jan 2027.');
        $this->assertAlatCocok($alat, '2026-07-01', '2027-01-01');
    }

    public function test_hapus_catatan_terbaru_kembali_ke_catatan_sebelumnya(): void
    {
        $alat = $this->alat();
        $baru = $alat->catatKalibrasi(['tanggal' => '2026-12-17', 'pelaksana' => 'Internal QC']);

        $this->delete(route('alat.kalibrasi.destroy', [$alat, $baru]))
            ->assertRedirect(route('alat.show', $alat))
            ->assertSessionHas('success', 'Catatan kalibrasi AU-004 tanggal 17 Des 2026 dihapus. Jatuh tempo berikutnya 05 Des 2026.');

        $this->assertModelMissing($baru);
        $this->assertAlatCocok($alat, '2026-06-05', '2026-12-05');
    }

    public function test_catatan_yang_tinggal_satu_tidak_bisa_dihapus(): void
    {
        $alat = $this->alat();
        $catatan = $alat->riwayat()->first();

        $this->get(route('alat.show', $alat))->assertDontSee('Hapus catatan');
        $this->delete(route('alat.kalibrasi.destroy', [$alat, $catatan]))
            ->assertRedirect(route('alat.show', $alat))
            ->assertSessionHas('error', 'Catatan terakhir tidak bisa dihapus. Ubah isinya kalau ada yang salah.');

        $this->assertModelExists($catatan);
    }

    public function test_catatan_milik_alat_lain_menghasilkan_404(): void
    {
        $alat = $this->alat();
        $lain = $this->alat(['kode' => 'AU-005']);
        $lain->catatKalibrasi(['tanggal' => '2026-12-01', 'pelaksana' => 'Internal QC']);
        $catatan = $lain->riwayat()->first();

        $this->get(route('alat.kalibrasi.edit', [$alat, $catatan]))->assertNotFound();
        $this->put(route('alat.kalibrasi.update', [$alat, $catatan]), $this->dataForm())->assertNotFound();
        $this->delete(route('alat.kalibrasi.destroy', [$alat, $catatan]))->assertNotFound();
        $this->assertSame('Internal QC', $catatan->fresh()->pelaksana);
    }

    public function test_ubah_interval_hanya_mengubah_catatan_terbaru(): void
    {
        $alat = $this->alat();
        $alat->catatKalibrasi(['tanggal' => '2026-12-01', 'pelaksana' => 'Internal QC']);

        $alat->update(['interval_bulan' => 12]);

        $this->assertAlatCocok($alat, '2026-12-01', '2027-12-01');
        $this->assertSame('2026-12-05', $alat->riwayat()->get()->last()->jatuh_tempo->toDateString());
    }

    public function test_form_ubah_alat_tidak_bisa_mengubah_tanggal_kalibrasi(): void
    {
        $alat = $this->alat();

        $this->get(route('alat.edit', $alat))
            ->assertDontSee('name="tgl_kalibrasi_terakhir"', false)
            ->assertSeeText('05 Jun 2026');
        $this->put(route('alat.update', $alat), ['tgl_kalibrasi_terakhir' => '2026-12-17'] + $alat->only(['kode', 'nama', 'tipe', 'rentang_ukur', 'lokasi', 'interval_bulan']))
            ->assertSessionHasNoErrors();

        $this->assertAlatCocok($alat, '2026-06-05', '2026-12-05');
    }

    public function test_hapus_alat_ikut_menghapus_riwayat(): void
    {
        $alat = $this->alat();
        $alat->catatKalibrasi(['tanggal' => '2026-12-17', 'pelaksana' => 'Internal QC']);
        $this->alat(['kode' => 'AU-005']);

        foreach (['alat.index', 'alat.show'] as $route) {
            $this->get(route($route, $alat))->assertSeeText('Data dan 2 catatan kalibrasinya tidak bisa dikembalikan.');
        }
        $this->delete(route('alat.destroy', $alat));

        $this->assertSame(1, RiwayatKalibrasi::count());
    }

    public function test_isi_catatan_di_escape(): void
    {
        $alat = $this->alat();
        $alat->catatKalibrasi(['tanggal' => '2026-12-17', 'pelaksana' => '<script>alert(1)</script>', 'catatan' => '<script>alert(2)</script>']);

        $this->get(route('alat.show', $alat))->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('<script>alert(2)</script>', false);
    }

    public function test_migration_memberi_catatan_awal_untuk_alat_yang_sudah_ada(): void
    {
        $migration = require database_path('migrations/2026_12_22_000000_create_riwayat_kalibrasi_table.php');
        $migration->down();
        DB::table('alat_ukur')->insert([
            'kode' => 'AU-001', 'nama' => 'Dial Gauge', 'tipe' => 'Dial Gauge', 'rentang_ukur' => '0–10 mm', 'lokasi' => 'Line A',
            'tgl_kalibrasi_terakhir' => '2026-06-05 00:00:00', 'interval_bulan' => 6, 'jatuh_tempo' => '2026-12-05 00:00:00',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $migration->up();

        $this->assertAlatCocok(AlatUkur::sole(), '2026-06-05', '2026-12-05');
    }
}
