<?php

namespace Tests\Feature;

use App\Models\AlatUkur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AlatUkurFilterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-12-17'));
        $this->actingAs(User::factory()->create());
    }

    public function test_cari_berdasarkan_nama_atau_kode(): void
    {
        AlatUkur::factory()->create(['kode' => 'AU-001', 'nama' => 'Jangka Sorong Digital']);
        AlatUkur::factory()->create(['kode' => 'AU-002', 'nama' => 'Mikrometer Luar']);

        $this->get(route('alat.index', ['q' => 'mikrometer']))
            ->assertSeeText('AU-002')->assertDontSeeText('AU-001')
            ->assertSee('value="mikrometer"', false);

        $this->get(route('alat.index', ['q' => 'au-001']))
            ->assertSeeText('AU-001')->assertDontSeeText('AU-002');
    }

    public function test_filter_status_overdue(): void
    {
        AlatUkur::factory()->overdue()->create(['kode' => 'AU-001']);
        AlatUkur::factory()->segera()->create(['kode' => 'AU-002']);
        AlatUkur::factory()->aman()->create(['kode' => 'AU-003']);

        $this->get(route('alat.index', ['status' => 'Overdue']))
            ->assertSeeText('AU-001')->assertDontSeeText('AU-002')->assertDontSeeText('AU-003')
            ->assertSee('<option value="Overdue" selected>', false);
    }

    public function test_filter_tipe(): void
    {
        AlatUkur::factory()->create(['kode' => 'AU-001', 'tipe' => 'Mikrometer']);
        AlatUkur::factory()->create(['kode' => 'AU-002', 'tipe' => 'Dial Gauge']);

        $this->get(route('alat.index', ['tipe' => 'Dial Gauge']))
            ->assertSeeText('AU-002')->assertDontSeeText('AU-001')
            ->assertSee('<option value="Dial Gauge" selected>', false);
    }

    public function test_filter_digabung_dengan_pencarian(): void
    {
        AlatUkur::factory()->overdue()->create(['kode' => 'AU-001', 'nama' => 'Mikrometer Luar', 'tipe' => 'Mikrometer']);
        AlatUkur::factory()->aman()->create(['kode' => 'AU-002', 'nama' => 'Mikrometer Luar', 'tipe' => 'Mikrometer']);
        AlatUkur::factory()->overdue()->create(['kode' => 'AU-003', 'nama' => 'Dial Gauge', 'tipe' => 'Dial Gauge']);

        $this->get(route('alat.index', ['q' => 'mikro', 'status' => 'Overdue', 'tipe' => 'Mikrometer']))
            ->assertSeeText('AU-001')->assertDontSeeText('AU-002')->assertDontSeeText('AU-003')
            ->assertSeeText('Menampilkan 1–1 dari 1 alat');
    }

    public function test_pencarian_tanpa_hasil_menampilkan_pesan(): void
    {
        AlatUkur::factory()->create();

        $this->get(route('alat.index', ['q' => 'xyz']))
            ->assertSeeText("Tidak ada alat dengan kata kunci 'xyz'.")
            ->assertSeeText('Reset filter')
            ->assertDontSeeText('Belum ada alat ukur.');
    }

    public function test_filter_tanpa_hasil_menampilkan_pesan(): void
    {
        AlatUkur::factory()->aman()->create();

        $this->get(route('alat.index', ['status' => 'Overdue']))
            ->assertSeeText('Tidak ada alat yang cocok dengan filter ini.')
            ->assertSeeText('Reset filter');
    }

    public function test_reset_hanya_tampil_saat_ada_filter(): void
    {
        AlatUkur::factory()->create();

        $this->get(route('alat.index'))->assertDontSeeText('Reset');
        $this->get(route('alat.index', ['q' => '', 'status' => '', 'tipe' => '']))->assertDontSeeText('Reset');
        $this->get(route('alat.index', ['q' => 'AU']))->assertSeeText('Reset');
    }

    public function test_paginasi_10_per_halaman_membawa_filter(): void
    {
        AlatUkur::factory()->count(12)->overdue()->create();
        AlatUkur::factory()->aman()->create();

        $halaman1 = $this->get(route('alat.index', ['status' => 'Overdue']))
            ->assertSeeText('Menampilkan 1–10 dari 12 alat')
            ->assertSee('status=Overdue&amp;page=2', false);
        $this->assertCount(10, $halaman1->viewData('daftarAlat'));

        $this->get(route('alat.index', ['status' => 'Overdue', 'page' => 2]))
            ->assertSeeText('Menampilkan 11–12 dari 12 alat');
    }

    public function test_halaman_melebihi_batas_dialihkan_ke_halaman_terakhir(): void
    {
        AlatUkur::factory()->count(12)->overdue()->create();

        $this->get(route('alat.index', ['status' => 'Overdue', 'page' => 99]))
            ->assertRedirect(route('alat.index', ['status' => 'Overdue', 'page' => 2]));
    }

    public function test_parameter_tidak_valid_diabaikan(): void
    {
        AlatUkur::factory()->create(['kode' => 'AU-001']);

        foreach (['q[]=x', 'status=Rusak', 'tipe[]=x', 'page=abc'] as $query) {
            $this->get('/alat?'.$query)->assertOk()->assertSeeText('AU-001')->assertDontSeeText('Reset');
        }
    }

    public function test_kata_kunci_di_escape(): void
    {
        $this->get(route('alat.index', ['q' => '<script>alert(1)</script>']))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
