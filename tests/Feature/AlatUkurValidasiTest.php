<?php

namespace Tests\Feature;

use App\Models\AlatUkur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AlatUkurValidasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-17'));
        $this->actingAs(User::factory()->create());
    }

    private function dataForm(array $ubah = []): array
    {
        return array_merge(AlatUkur::factory()->raw([
            'kode' => 'AU-013',
            'tgl_kalibrasi_terakhir' => '2026-06-17',
            'interval_bulan' => 12,
        ]), $ubah);
    }

    private function assertDitolak(array $ubah, string $field, string $pesan): void
    {
        $sebelum = AlatUkur::count();

        $this->post(route('alat.store'), $this->dataForm($ubah))
            ->assertSessionHasErrors([$field => $pesan]);

        $this->assertSame($sebelum, AlatUkur::count());
    }

    public function test_kode_wajib_diisi(): void
    {
        $this->assertDitolak(['kode' => ''], 'kode', 'Kode wajib diisi.');
    }

    public function test_kode_harus_unik(): void
    {
        AlatUkur::factory()->create(['kode' => 'AU-001']);

        $this->assertDitolak(['kode' => 'AU-001'], 'kode', 'Kode AU-001 sudah dipakai alat lain.');
    }

    public function test_kode_harus_sesuai_format(): void
    {
        foreach (['AU1', 'AU-01', 'AU-0001', 'XX-001'] as $kode) {
            $this->assertDitolak(['kode' => $kode], 'kode', 'Format kode belum benar, contoh: AU-001.');
        }
    }

    /** @return array<string, array{string, string}> */
    public static function fieldWajib(): array
    {
        return [
            'nama' => ['nama', 'Nama alat wajib diisi.'],
            'tipe' => ['tipe', 'Pilih tipe alat.'],
            'rentang ukur' => ['rentang_ukur', 'Rentang ukur wajib diisi.'],
            'lokasi' => ['lokasi', 'Lokasi wajib diisi.'],
            'tanggal kalibrasi' => ['tgl_kalibrasi_terakhir', 'Tanggal kalibrasi terakhir wajib diisi.'],
            'interval' => ['interval_bulan', 'Interval kalibrasi wajib diisi.'],
        ];
    }

    #[DataProvider('fieldWajib')]
    public function test_field_wajib_tidak_boleh_kosong(string $field, string $pesan): void
    {
        $this->assertDitolak([$field => ''], $field, $pesan);
    }

    public function test_merek_dan_keterangan_boleh_kosong(): void
    {
        $this->post(route('alat.store'), $this->dataForm(['merek' => '', 'keterangan' => '']))->assertSessionHasNoErrors();

        $this->assertNull(AlatUkur::sole()->merek);
        $this->assertNull(AlatUkur::sole()->keterangan);
    }

    /** @return array<string, array{string, int}> */
    public static function panjangMaksimal(): array
    {
        return [
            'nama' => ['nama', 100],
            'merek' => ['merek', 50],
            'rentang ukur' => ['rentang_ukur', 50],
            'lokasi' => ['lokasi', 50],
            'keterangan' => ['keterangan', 500],
        ];
    }

    #[DataProvider('panjangMaksimal')]
    public function test_panjang_teks_dibatasi_sesuai_kolom(string $field, int $maks): void
    {
        $this->assertDitolak([$field => str_repeat('a', $maks + 1)], $field, "Maksimal {$maks} karakter.");

        $this->post(route('alat.store'), $this->dataForm([$field => str_repeat('a', $maks)]))->assertSessionHasNoErrors();
    }

    public function test_tanggal_dan_interval_harus_berformat_benar(): void
    {
        $this->assertDitolak(['tgl_kalibrasi_terakhir' => '17/12/2026'], 'tgl_kalibrasi_terakhir', 'Format tanggal belum benar.');
        $this->assertDitolak(['tgl_kalibrasi_terakhir' => '2026-02-30'], 'tgl_kalibrasi_terakhir', 'Format tanggal belum benar.');
        $this->assertDitolak(['interval_bulan' => 'enam'], 'interval_bulan', 'Interval harus berupa angka bulat.');
        $this->assertDitolak(['interval_bulan' => '1.5'], 'interval_bulan', 'Interval harus berupa angka bulat.');
    }

    public function test_interval_harus_1_sampai_60_bulan(): void
    {
        foreach ([0, 61] as $interval) {
            $this->assertDitolak(['interval_bulan' => $interval], 'interval_bulan', 'Interval harus antara 1 sampai 60 bulan.');
        }
    }

    public function test_batas_interval_1_dan_60_diterima(): void
    {
        $this->post(route('alat.store'), $this->dataForm(['interval_bulan' => 1]))->assertSessionHasNoErrors();
        $this->post(route('alat.store'), $this->dataForm(['kode' => 'AU-014', 'interval_bulan' => 60]))->assertSessionHasNoErrors();

        $this->assertSame(2, AlatUkur::count());
    }

    public function test_tanggal_kalibrasi_tidak_boleh_besok(): void
    {
        $this->assertDitolak(
            ['tgl_kalibrasi_terakhir' => '2026-12-18'],
            'tgl_kalibrasi_terakhir',
            'Tanggal kalibrasi terakhir tidak boleh lebih dari hari ini.',
        );
    }

    public function test_tanggal_kalibrasi_hari_ini_diterima(): void
    {
        $this->post(route('alat.store'), $this->dataForm(['tgl_kalibrasi_terakhir' => '2026-12-17']))
            ->assertSessionHasNoErrors();
    }

    public function test_tipe_harus_dari_daftar(): void
    {
        $this->assertDitolak(['tipe' => 'Penggaris'], 'tipe', 'Pilih tipe dari daftar yang tersedia.');
    }

    public function test_jatuh_tempo_dari_form_diabaikan(): void
    {
        $this->post(route('alat.store'), $this->dataForm(['jatuh_tempo' => '2030-01-01']))->assertSessionHasNoErrors();

        $this->assertSame('2027-06-17', AlatUkur::sole()->jatuh_tempo->toDateString());
    }

    public function test_ubah_alat_dengan_kode_miliknya_sendiri_lolos(): void
    {
        $alat = AlatUkur::factory()->create(['kode' => 'AU-013']);

        $this->put(route('alat.update', $alat), $this->dataForm())->assertSessionHasNoErrors();
    }

    public function test_ubah_alat_dengan_kode_alat_lain_ditolak(): void
    {
        AlatUkur::factory()->create(['kode' => 'AU-001']);
        $alat = AlatUkur::factory()->create(['kode' => 'AU-013']);

        $this->put(route('alat.update', $alat), $this->dataForm(['kode' => 'AU-001']))
            ->assertSessionHasErrors(['kode' => 'Kode AU-001 sudah dipakai alat lain.']);

        $this->assertSame('AU-013', $alat->fresh()->kode);
    }

    public function test_ubah_dengan_isian_salah_tidak_mengubah_data(): void
    {
        $alat = AlatUkur::factory()->create(['kode' => 'AU-013', 'lokasi' => 'Line A', 'interval_bulan' => 12]);

        $this->from(route('alat.edit', $alat))
            ->put(route('alat.update', $alat), $this->dataForm(['lokasi' => 'Line C', 'interval_bulan' => 0]))
            ->assertRedirect(route('alat.edit', $alat))
            ->assertSessionHasErrors('interval_bulan');

        $this->assertSame('Line A', $alat->fresh()->lokasi);
        $this->assertSame(12, $alat->fresh()->interval_bulan);
    }

    public function test_form_menampilkan_ringkasan_error_dan_isian_lama(): void
    {
        $this->followingRedirects()
            ->from(route('alat.create'))
            ->post(route('alat.store'), $this->dataForm(['kode' => 'AU1', 'interval_bulan' => 0, 'nama' => 'Mikrometer Uji']))
            ->assertSeeText('Periksa 2 isian yang belum benar.')
            ->assertSeeText('Format kode belum benar, contoh: AU-001.')
            ->assertSee('value="Mikrometer Uji"', false);
    }
}
