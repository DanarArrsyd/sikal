<?php

namespace Tests\Feature;

use App\Models\AlatUkur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class PusatLaporanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-17'));
        $this->actingAs(User::factory()->create());
    }

    /** @param  array<int, string>  $tanggal  Terlama dulu. */
    private function alat(string $kode, array $tanggal, array $ubah = []): AlatUkur
    {
        $alat = AlatUkur::factory()->create(['kode' => $kode, 'tgl_kalibrasi_terakhir' => array_shift($tanggal), 'interval_bulan' => 6, ...$ubah]);

        foreach ($tanggal as $hari) {
            $alat->catatKalibrasi(['tanggal' => $hari, 'pelaksana' => 'Lab Kalibrasi A', 'nomor_sertifikat' => 'CAL-'.$hari]);
        }

        return $alat;
    }

    private function laporan(array $filter): TestResponse
    {
        return $this->get(route('laporan', $filter))->assertOk();
    }

    /** Hanya isi lembar, karena pemilih alat di atasnya selalu memuat semua kode. */
    private function lembar(TestResponse $laporan): string
    {
        preg_match_all('/<article.*?<\/article>/s', $laporan->getContent(), $cocok);

        return html_entity_decode(strip_tags(implode("\n", $cocok[0])));
    }

    public function test_tanpa_jenis_atau_jenis_tidak_dikenal_menampilkan_yang_perlu_dikalibrasi(): void
    {
        $this->alat('AU-001', ['2026-01-10']);

        foreach ([[], ['jenis' => 'rusak'], ['jenis' => ['riwayat']]] as $filter) {
            $this->laporan($filter)->assertSeeText('LAPORAN JATUH TEMPO KALIBRASI ALAT UKUR')->assertSeeText('LAP-KAL/2026-12-17');
        }
    }

    public function test_riwayat_beberapa_alat_dikelompokkan_per_alat(): void
    {
        $satu = $this->alat('AU-001', ['2025-06-01', '2025-12-01', '2026-06-01'], ['nama' => 'Dial Gauge']);
        $dua = $this->alat('AU-002', ['2026-03-01']);
        $this->alat('AU-003', ['2026-04-01']);

        $laporan = $this->laporan(['jenis' => 'riwayat', 'alat' => [$dua->id, $satu->id]])
            ->assertSeeText('LAPORAN RIWAYAT KALIBRASI ALAT UKUR')
            ->assertSeeText('RWY-KAL/2026-12-17')
            ->assertSeeTextInOrder(['Periode', 'Semua periode', 'Jumlah alat', '2 unit', 'Jumlah kalibrasi', '4 kali'])
            ->assertSeeTextInOrder(['AU-001 Dial Gauge', '01 Jun 2026', 'Lab Kalibrasi A', 'CAL-2026-06-01', '01 Des 2026', '01 Des 2025', '01 Jun 2025', 'AU-002', '01 Mar 2026', 'Disetujui oleh']);

        $this->assertStringNotContainsString('AU-003', $this->lembar($laporan));
    }

    public function test_riwayat_disaring_periode_termasuk_hari_batas(): void
    {
        $alat = $this->alat('AU-001', ['2025-06-01', '2025-12-01', '2026-06-01']);
        $kosong = $this->alat('AU-002', ['2024-01-01']);

        $laporan = $this->laporan(['jenis' => 'riwayat', 'alat' => [$alat->id, $kosong->id], 'dari' => '2025-12-01', 'sampai' => '2026-06-01'])
            ->assertSeeTextInOrder(['01 Des 2025 s.d. 01 Jun 2026', '2 unit', '2 kali'])
            ->assertSeeText('Tidak ada kalibrasi di periode ini.')
            ->assertSee('value="2025-12-01"', false);
        $this->assertStringNotContainsString('01 Jun 2025', $this->lembar($laporan));

        $this->laporan(['jenis' => 'riwayat', 'dari' => '2026-01-01'])->assertSeeTextInOrder(['Sejak 01 Jan 2026', '1 unit', '1 kali']);
        $this->laporan(['jenis' => 'riwayat', 'sampai' => '2025-06-01'])->assertSeeTextInOrder(['Sampai 01 Jun 2025', '2 unit', '2 kali']);
    }

    public function test_riwayat_semua_alat_melewati_alat_tanpa_kalibrasi_di_periode_itu(): void
    {
        $this->alat('AU-001', ['2026-06-01']);
        $this->alat('AU-002', ['2024-01-01']);

        $laporan = $this->laporan(['jenis' => 'riwayat', 'dari' => '2026-01-01']);

        $this->assertStringContainsString('AU-001', $this->lembar($laporan));
        $this->assertStringNotContainsString('AU-002', $this->lembar($laporan));
    }

    public function test_periode_terbalik_menampilkan_pesan_tanpa_laporan(): void
    {
        $this->alat('AU-001', ['2026-06-01']);

        $this->laporan(['jenis' => 'riwayat', 'dari' => '2026-06-01', 'sampai' => '2026-01-01'])
            ->assertSeeText('Tanggal awal tidak boleh lebih dari tanggal akhir.')
            ->assertDontSee('<article', false)
            ->assertDontSee('data-print', false);
    }

    public function test_riwayat_tanpa_hasil_menampilkan_pesan(): void
    {
        $this->alat('AU-001', ['2026-06-01']);

        $this->laporan(['jenis' => 'riwayat', 'dari' => '2026-12-01'])
            ->assertSeeText('Tidak ada kalibrasi yang cocok dengan filter ini.')->assertDontSee('data-print', false);
        $this->laporan(['jenis' => 'riwayat', 'alat' => ['999']])
            ->assertSeeText('Tidak ada kalibrasi yang cocok dengan filter ini.');
    }

    public function test_filter_yang_tidak_valid_diabaikan(): void
    {
        $this->alat('AU-001', ['2026-06-01']);

        foreach (['dari=besok', 'dari[]=x', 'sampai=2026-02-31', 'dari=01/01/2027'] as $query) {
            $this->get('/laporan?jenis=riwayat&'.$query)->assertOk()->assertSeeTextInOrder(['Semua periode', '1 unit', '1 kali']);
        }
        $this->get('/laporan?jenis=semua&status=Rusak&tipe[]=x')->assertOk()->assertSeeTextInOrder(['Alat terdaftar', '1 unit', 'Ditampilkan', '1 unit']);
    }

    public function test_riwayat_panjang_dilanjutkan_di_lembar_berikutnya(): void
    {
        $tanggal = collect(range(0, 24))->map(fn (int $i) => Carbon::parse('2024-01-01')->addMonths($i)->toDateString())->all();
        $alat = $this->alat('AU-001', $tanggal, ['nama' => 'Dial Gauge']);

        $laporan = $this->laporan(['jenis' => 'riwayat', 'alat' => [$alat->id]])
            ->assertSeeTextInOrder(['1 dari 3', '2 dari 3', 'AU-001 Dial Gauge (lanjutan)', '3 dari 3', 'AU-001 Dial Gauge (lanjutan)']);

        $isi = $laporan->getContent();
        $this->assertSame(1, substr_count($isi, 'Disetujui oleh'));
        $this->assertSame(1, substr_count($isi, '<td class="nomor-urut">25</td>'));
        $this->assertSame(1, substr_count($isi, '<td class="nomor-urut">1</td>'));
    }

    public function test_daftar_semua_alat_disaring_status_dan_tipe(): void
    {
        AlatUkur::factory()->aman()->create(['kode' => 'AU-002', 'tipe' => 'Mikrometer']);
        AlatUkur::factory()->aman()->create(['kode' => 'AU-001', 'tipe' => 'Dial Gauge']);
        AlatUkur::factory()->overdue()->create(['kode' => 'AU-003', 'tipe' => 'Mikrometer']);

        $this->laporan(['jenis' => 'semua'])
            ->assertSeeText('LAPORAN DAFTAR INDUK ALAT UKUR')
            ->assertSeeText('DFT-ALAT/2026-12-17')
            ->assertSeeTextInOrder(['Alat terdaftar', '3 unit', 'Status', 'Semua', 'Ditampilkan', '3 unit', 'Tipe', 'Semua'])
            ->assertSeeTextInOrder(['AU-001', 'AU-002', 'AU-003']);

        $laporan = $this->laporan(['jenis' => 'semua', 'status' => 'Aman', 'tipe' => 'Mikrometer'])
            ->assertSeeTextInOrder(['Alat terdaftar', '3 unit', 'Status', 'Aman', 'Ditampilkan', '1 unit', 'Tipe', 'Mikrometer'])
            ->assertSee('<option value="Aman" selected>', false);
        $this->assertStringContainsString('AU-002', $this->lembar($laporan));
        $this->assertStringNotContainsString('AU-003', $this->lembar($laporan));

        $this->laporan(['jenis' => 'semua', 'status' => 'Segera'])->assertSeeText('Tidak ada alat yang cocok dengan filter ini.');
    }

    public function test_pemilih_alat_menandai_yang_dipilih(): void
    {
        $satu = $this->alat('AU-001', ['2026-06-01']);
        $dua = $this->alat('AU-002', ['2026-06-01']);

        $isi = $this->laporan(['jenis' => 'riwayat', 'alat' => [$dua->id]])->getContent();

        $this->assertMatchesRegularExpression('/name="alat\[\]" value="'.$dua->id.'"[^>]*checked/', $isi);
        $this->assertDoesNotMatchRegularExpression('/name="alat\[\]" value="'.$satu->id.'"[^>]*checked/', $isi);
    }

    public function test_detail_alat_menautkan_ke_laporan_riwayatnya(): void
    {
        $alat = $this->alat('AU-001', ['2026-06-01']);

        $this->get(route('alat.show', $alat))->assertSee('href="'.e(route('laporan', ['jenis' => 'riwayat', 'alat' => [$alat->id]])).'"', false);
    }
}
