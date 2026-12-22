<?php

namespace Tests\Feature;

use App\Models\AlatUkur;
use App\Models\User;
use Database\Seeders\AlatUkurSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-17'));
        $this->actingAs(User::factory()->create());
    }

    public function test_angka_ubin_sama_dengan_hasil_filter_di_daftar_alat(): void
    {
        $this->seed(AlatUkurSeeder::class);

        $dashboard = $this->get(route('dashboard'))
            ->assertOk()
            ->assertSeeText('12 alat terdaftar · per 17 Des 2026')
            ->assertSeeTextInOrder(['4', 'Overdue', '3', 'Segera', '5', 'Aman', 'Perlu tindakan (7)']);

        foreach (AlatUkur::STATUS as $status) {
            $url = route('alat.index', ['status' => $status]);
            $dashboard->assertSee('href="'.$url.'"', false);

            $this->assertSame(
                $this->get($url)->viewData('daftarAlat')->total(),
                $dashboard->viewData('jumlah')[$status],
            );
        }
    }

    public function test_perlu_tindakan_hanya_overdue_dan_segera_urut_paling_lama_lewat(): void
    {
        $this->seed(AlatUkurSeeder::class);

        $this->get(route('dashboard'))
            ->assertSeeTextInOrder(['AU-011', 'AU-001', 'AU-004', 'AU-008', 'AU-002', 'AU-005', 'AU-009'])
            ->assertDontSeeText('AU-003')
            ->assertDontSeeText('AU-012');
    }

    public function test_angka_dashboard_berubah_setelah_alat_ditandai_dari_detail(): void
    {
        $this->seed(AlatUkurSeeder::class);
        $alat = AlatUkur::where('kode', 'AU-004')->sole();

        // Tandai hanya ada di halaman detail, tidak di tabel dashboard.
        $this->get(route('dashboard'))->assertDontSee(route('alat.kalibrasi', $alat));

        $this->patch(route('alat.kalibrasi', $alat));

        $this->get(route('dashboard'))
            ->assertSeeText('Perlu tindakan (6)')
            ->assertViewHas('jumlah', fn ($jumlah) => $jumlah->all() === ['Overdue' => 3, 'Segera' => 3, 'Aman' => 6]);
    }

    public function test_tanpa_alat_perlu_tindakan_menyebut_jatuh_tempo_terdekat(): void
    {
        AlatUkur::factory()->create(['kode' => 'AU-001', 'tgl_kalibrasi_terakhir' => '2026-12-01', 'interval_bulan' => 12]);
        AlatUkur::factory()->create(['kode' => 'AU-007', 'tgl_kalibrasi_terakhir' => '2026-08-12', 'interval_bulan' => 6]);

        $this->get(route('dashboard'))
            ->assertSeeText('Semua alat masih dalam masa kalibrasi.')
            ->assertSeeText('Jatuh tempo terdekat: AU-007, 12 Feb 2027.');
    }

    public function test_belum_ada_alat_menampilkan_ajakan_tambah(): void
    {
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSeeText('Belum ada alat ukur.')
            ->assertSee(route('alat.create'))
            ->assertDontSeeText('Perlu tindakan');
    }
}
