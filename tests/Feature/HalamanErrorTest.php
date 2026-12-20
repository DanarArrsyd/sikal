<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HalamanErrorTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<int, array{int, string, string, string}> */
    public static function halaman(): array
    {
        return [
            403 => [403, 'Akses ditolak', 'Ke dashboard', '/'],
            404 => [404, 'Halaman tidak ditemukan', 'Ke dashboard', '/'],
            419 => [419, 'Sesi sudah berakhir', 'Ke halaman login', '/login'],
            429 => [429, 'Terlalu banyak permintaan', 'Ke dashboard', '/'],
            500 => [500, 'Terjadi kesalahan di sistem', 'Ke dashboard', '/'],
            503 => [503, 'SIKAL sedang diperbaiki', 'Muat ulang', '/uji-error'],
        ];
    }

    #[DataProvider('halaman')]
    public function test_halaman_error_berbahasa_indonesia_dan_punya_jalan_keluar(int $kode, string $judul, string $aksi, string $tujuan): void
    {
        config(['app.debug' => false]);
        Route::get('/uji-error', fn () => abort($kode));

        $this->get('/uji-error')
            ->assertStatus($kode)
            ->assertSeeText($judul)
            ->assertSeeText($aksi)
            ->assertSee('href="'.url($tujuan).'"', false);
    }

    public function test_alamat_dan_alat_yang_tidak_ada_memakai_halaman_404(): void
    {
        $this->get('/tidak-ada')->assertNotFound()->assertSeeText('Halaman tidak ditemukan');

        $this->actingAs(User::factory()->create())
            ->get(route('alat.show', 99999))
            ->assertNotFound()
            ->assertSeeText('Halaman tidak ditemukan');
    }
}
