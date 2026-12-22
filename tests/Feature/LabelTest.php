<?php

namespace Tests\Feature;

use App\Models\AlatUkur;
use App\Models\User;
use App\Support\QrAlat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LabelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-20'));
        config(['sikal.qr_url' => 'http://192.168.1.10:8000/']);
    }

    public function test_tamu_tidak_bisa_membuka_halaman_label(): void
    {
        $this->get(route('label'))->assertRedirect(route('login'));
    }

    public function test_label_memuat_identitas_alat_tanpa_tanggal(): void
    {
        $alat = AlatUkur::factory()->overdue()->create(['kode' => 'AU-004', 'nama' => 'Mikrometer Luar', 'rentang_ukur' => '0–25 mm', 'lokasi' => 'Line B']);

        $this->actingAs(User::factory()->create())
            ->get(route('label', ['alat' => [$alat->id]]))
            ->assertOk()
            ->assertSee('aria-label="QR AU-004"', false)
            ->assertSeeTextInOrder(['1 label', 'AU-004', 'Mikrometer Luar', '0–25 mm', 'Line B', 'Pindai untuk status'])
            ->assertDontSeeText($alat->jatuh_tempo->translatedFormat('d M Y'))
            ->assertDontSeeText('belum bisa dibuka dari HP');
    }

    public function test_tanpa_pilihan_semua_alat_dicetak(): void
    {
        $alat = AlatUkur::factory()->count(3)->create();
        $this->actingAs(User::factory()->create());

        $this->assertCount(3, $this->get(route('label'))->viewData('daftarAlat'));
        $this->assertCount(2, $this->get(route('label', ['alat' => [$alat[0]->id, $alat[2]->id]]))->viewData('daftarAlat'));
    }

    public function test_pilihan_tidak_valid_tidak_mencetak_semua_alat(): void
    {
        AlatUkur::factory()->count(2)->create();
        $this->actingAs(User::factory()->create());

        foreach (['alat[]=999', 'alat[]=x', 'alat=x', 'alat[][]=1', 'alat='] as $query) {
            $this->get('/label?'.$query)->assertOk()->assertSeeText('Tidak ada label untuk dicetak.');
        }
    }

    public function test_peringatan_tampil_bila_alamat_qr_masih_localhost(): void
    {
        AlatUkur::factory()->create();
        config(['sikal.qr_url' => 'http://localhost:8000']);

        $this->actingAs(User::factory()->create())->get(route('label'))->assertSeeText('QR ini belum bisa dibuka dari HP.');
    }

    public function test_alamat_qr_memakai_alamat_jaringan_dan_membuka_halaman_status(): void
    {
        $alat = AlatUkur::factory()->create(['kode' => 'AU-004']);

        $this->assertSame('http://192.168.1.10:8000/cek/AU-004', QrAlat::alamat($alat));
        $this->get(parse_url(QrAlat::alamat($alat), PHP_URL_PATH))->assertOk()->assertSeeText('AU-004');
    }

    /** @return array<string, array{string, string}> jatuh tempo, kalimat */
    public static function kalimatStatus(): array
    {
        return [
            'Overdue' => ['2026-12-05', 'Lewat 15 hari. Jangan dipakai sebelum dikalibrasi.'],
            'hari ini' => ['2026-12-20', 'Jatuh tempo hari ini. Siapkan jadwal kalibrasi.'],
            'Segera' => ['2026-12-26', 'Jatuh tempo 6 hari lagi. Siapkan jadwal kalibrasi.'],
            'Aman' => ['2027-06-20', 'Masih dalam masa kalibrasi.'],
        ];
    }

    #[DataProvider('kalimatStatus')]
    public function test_hasil_scan_menampilkan_status_tanpa_login(string $jatuhTempo, string $kalimat): void
    {
        $alat = AlatUkur::factory()->create([
            'tgl_kalibrasi_terakhir' => Carbon::parse($jatuhTempo)->subMonths(12),
            'interval_bulan' => 12,
        ]);

        $this->get(route('cek', $alat))
            ->assertOk()
            ->assertSeeText($alat->status)
            ->assertSeeText($kalimat)
            ->assertSeeText($alat->jatuh_tempo->translatedFormat('d M Y'));
        $this->assertGuest();
    }

    public function test_halaman_label_dicetak_tanpa_margin(): void
    {
        AlatUkur::factory()->create();

        // Dengan margin, Safari mengecilkan label dari 70 × 37 mm.
        $this->actingAs(User::factory()->create())->get(route('label'))->assertSee('@page { margin: 0; }', false);
    }

    public function test_hasil_scan_ikut_berubah_setelah_alat_dikalibrasi(): void
    {
        $alat = AlatUkur::factory()->overdue()->create();
        $this->get(route('cek', $alat))->assertSeeText('Overdue');

        $alat->catatKalibrasi(['tanggal' => today(), 'pelaksana' => 'Internal QC']);

        $this->get(route('cek', $alat))->assertSeeText('Aman')->assertDontSeeText('Overdue');
    }

    public function test_hasil_scan_tidak_membuka_data_internal_atau_aksi(): void
    {
        $alat = AlatUkur::factory()->create(['merek' => 'Merek Rahasia', 'keterangan' => 'Catatan internal']);

        $this->get(route('cek', $alat))
            ->assertDontSeeText('Merek Rahasia')
            ->assertDontSeeText('Catatan internal')
            ->assertDontSee('<form', false)
            ->assertDontSeeText('Buka detail alat')
            ->assertDontSeeText('Scan QR');
    }

    public function test_admin_yang_login_bisa_lanjut_ke_detail_dan_scan_lagi(): void
    {
        $alat = AlatUkur::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('cek', $alat))
            ->assertOk()
            ->assertSee('href="'.route('alat.show', $alat).'"', false)
            ->assertSeeText('Buka detail alat')
            ->assertSeeText('Scan QR');
    }

    public function test_kode_yang_tidak_ada_menghasilkan_404_dan_permintaan_dibatasi(): void
    {
        $this->get('/cek/AU-999')->assertNotFound();

        for ($i = 0; $i < 60; $i++) {
            $terakhir = $this->get('/cek/AU-999');
        }
        $terakhir->assertStatus(429);
    }
}
