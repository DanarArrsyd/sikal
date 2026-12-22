<?php

namespace Tests\Feature;

use App\Models\AlatUkur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TampilanTest extends TestCase
{
    use RefreshDatabase;

    public function test_ikon_aksi_di_tabel_punya_nama_yang_menyebut_alatnya(): void
    {
        AlatUkur::factory()->overdue()->create(['kode' => 'AU-004']);
        $this->actingAs(User::factory()->create());

        foreach (['dashboard', 'alat.index'] as $route) {
            $halaman = $this->get(route($route))->assertOk();

            foreach (['Lihat AU-004', 'Ubah AU-004', 'Cetak label QR AU-004', 'Hapus AU-004'] as $nama) {
                $halaman->assertSee('aria-label="'.$nama.'"', false);
            }
        }
    }

    public function test_hapus_dari_tabel_tetap_lewat_dialog_konfirmasi(): void
    {
        $alat = AlatUkur::factory()->create(['kode' => 'AU-004', 'nama' => 'Mikrometer Luar', 'rentang_ukur' => '0–25 mm']);

        $this->actingAs(User::factory()->create())
            ->get(route('alat.index'))
            ->assertSee('data-dialog="dialog-hapus-'.$alat->id.'"', false)
            ->assertSee('<dialog', false)
            ->assertSeeText('Hapus AU-004 Mikrometer Luar 0–25 mm? Data dan 1 catatan kalibrasinya tidak bisa dikembalikan.');
    }

    public function test_setiap_halaman_memakai_sidebar_dengan_menu_aktif(): void
    {
        $this->actingAs(User::factory()->create(['name' => 'Admin QC']));

        foreach (['dashboard' => 'Dashboard', 'alat.index' => 'Alat ukur', 'laporan' => 'Laporan'] as $route => $menu) {
            $this->get(route($route))
                ->assertSeeTextInOrder(['Dashboard', 'Alat ukur', 'Laporan', 'Admin QC', 'Keluar', 'Kecilkan menu'])
                ->assertSeeInOrder(['data-tip-kecil="'.$menu.'"', 'aria-current="page"'], false);
        }
    }

    public function test_sidebar_dan_bar_atas_memakai_latar_navy(): void
    {
        $isi = $this->actingAs(User::factory()->create())->get(route('dashboard'))->getContent();

        // data-navy juga mengganti warna focus ring, jadi penanda ini harus ada di keduanya.
        $this->assertSame(2, substr_count($isi, 'data-navy'));
    }

    public function test_bar_bawah_memuat_scan_qr_dan_menu(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['dashboard', 'alat.index', 'laporan', 'label'] as $route) {
            $this->get(route($route))
                ->assertSee('aria-label="Menu bawah"', false)
                ->assertSee('type="file" id="scan-qr" accept="image/*" capture="environment"', false)
                ->assertSeeTextInOrder(['Scan QR', 'Menu', 'Tambah alat', 'Cetak semua label', 'Keluar']);
        }
    }

    public function test_form_dan_detail_alat_dikelompokkan_dalam_dua_panel(): void
    {
        $alat = AlatUkur::factory()->create();
        $this->actingAs(User::factory()->create());

        foreach ([route('alat.create'), route('alat.edit', $alat)] as $url) {
            $this->get($url)
                ->assertSeeInOrder(['Identitas alat', 'name="kode"', 'name="nama"', 'name="tipe"', 'name="merek"', 'name="rentang_ukur"', 'name="lokasi"', 'name="keterangan"', 'Kalibrasi</legend>', 'name="interval_bulan"', 'Simpan alat'], false)
                ->assertSeeText('Jatuh tempo dan status dihitung otomatis setelah disimpan.');
        }

        $this->get(route('alat.show', $alat))
            ->assertSeeInOrder(['Identitas alat</h2>', 'Lokasi', 'Kalibrasi</h2>', 'Kalibrasi terakhir', 'Interval', 'Jatuh tempo'], false);
    }

    public function test_halaman_login_menampilkan_kalimat_sambutan(): void
    {
        $this->get(route('login'))
            ->assertSeeText('Ukuran yang benar dimulai dari alat yang terkalibrasi.')
            ->assertSee('placeholder="email@contoh.com"', false);
    }
}
