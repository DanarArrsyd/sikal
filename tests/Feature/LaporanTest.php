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
            ->assertSeeText('Dicetak 17 Des 2026 · 4 overdue, 3 segera')
            ->assertSeeTextInOrder(['AU-011', 'AU-001', 'AU-004', 'AU-008', 'AU-002', 'AU-005', 'AU-009', 'Dibuat oleh', 'Diperiksa oleh'])
            ->assertDontSeeText('Aman')
            ->assertSee('data-print', false);
    }

    public function test_laporan_memuat_semua_alat_tanpa_paginasi(): void
    {
        AlatUkur::factory()->count(25)->overdue()->create();

        $laporan = $this->actingAs(User::factory()->create())->get(route('laporan'));

        $this->assertCount(25, $laporan->viewData('daftarAlat'));
        $laporan->assertSeeText('25 overdue, 0 segera');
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
