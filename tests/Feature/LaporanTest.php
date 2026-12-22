<?php

namespace Tests\Feature;

use App\Models\AlatUkur;
use App\Models\User;
use Database\Seeders\AlatUkurSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-17'));
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('laporan'))->assertRedirect(route('login'));
    }

    public function test_laporan_hanya_overdue_dan_segera_urut_jatuh_tempo(): void
    {
        $this->seed(AlatUkurSeeder::class);

        $this->actingAs(User::factory()->create())
            ->get(route('laporan'))
            ->assertOk()
            ->assertSeeText('Dari 12 alat terdaftar, 4 alat overdue dan 3 alat jatuh tempo dalam 30 hari.')
            ->assertSeeTextInOrder(['AU-011', 'AU-001', 'AU-004', 'AU-008', 'AU-002', 'AU-005', 'AU-009'])
            ->assertDontSeeText('Aman')
            ->assertSee('data-print', false);
    }

    public function test_laporan_memuat_semua_alat_tanpa_paginasi(): void
    {
        AlatUkur::factory()->count(25)->overdue()->create();

        $laporan = $this->actingAs(User::factory()->create())->get(route('laporan'));

        $this->assertCount(25, $laporan->viewData('daftarAlat'));
        $laporan->assertSeeText('Dari 25 alat terdaftar, 25 alat overdue dan 0 alat jatuh tempo dalam 30 hari.');
    }

    public function test_laporan_memuat_kop_keterangan_dan_tiga_penanda_tangan(): void
    {
        $this->seed(AlatUkurSeeder::class);

        $this->actingAs(User::factory()->create())
            ->get(route('laporan'))
            ->assertSeeTextInOrder([
                'Sistem Informasi Kontrol Kalibrasi Alat Ukur', 'LAP-KAL/2026-12-17', '17 Des 2026',
                'Laporan alat ukur yang harus dikalibrasi',
                'AU-004', 'Overdue', 'Lewat 15 hari', 'AU-002', 'Segera', '6 hari lagi',
                'Dibuat oleh', 'Admin QC', 'Diperiksa oleh', 'Supervisor QC', 'Disetujui oleh', 'Direktur',
            ]);
    }

    public function test_laporan_panjang_dibagi_per_lembar_dengan_judul_kolom_dan_nomor_halaman(): void
    {
        AlatUkur::factory()->count(25)->overdue()->create();

        $isi = $this->actingAs(User::factory()->create())
            ->get(route('laporan'))
            ->assertSeeTextInOrder(['Halaman 1 dari 3', 'Halaman 2 dari 3', 'Halaman 3 dari 3'])
            ->getContent();

        $this->assertSame(3, substr_count($isi, '>Jatuh tempo</th>'));
        $this->assertSame(1, substr_count($isi, 'Disetujui oleh'));
        // Nomor urut tidak mulai lagi dari 1 di lembar berikutnya.
        $this->assertSame(1, substr_count($isi, '<td class="nomor-urut">25</td>'));
    }

    public function test_laporan_kosong_menampilkan_pesan_tanpa_tombol_cetak(): void
    {
        AlatUkur::factory()->aman()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('laporan'))
            ->assertOk()
            ->assertSeeText('Tidak ada alat yang harus dikalibrasi saat ini.')
            ->assertDontSee('data-print', false);
    }
}
