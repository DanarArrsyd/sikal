<?php

namespace Tests\Feature;

use App\Models\AlatUkur;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/** Alur demo PRD bagian 10 dengan data seeder, dari login sampai logout, di hari presentasi. */
class AlurDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_alur_demo_dari_login_sampai_logout(): void
    {
        $this->travelTo(Carbon::parse('2027-01-04 10:00'));
        $this->seed(DatabaseSeeder::class);

        // 1–2. Login dengan akun README, lalu dashboard.
        $this->followingRedirects()->post(route('login'), ['email' => 'admin@sikal.test', 'password' => 'password'])
            ->assertSeeText('12 alat terdaftar · per 04 Jan 2027')
            ->assertSeeText('Perlu tindakan (7)');

        // 3. Cari, lalu filter.
        $this->get(route('alat.index', ['q' => 'mikrometer']))->assertSeeText('dari 3 alat');
        $this->get(route('alat.index', ['q' => 'mikrometer', 'status' => 'Overdue']))
            ->assertSeeText('dari 1 alat')->assertSeeText('AU-004');

        // 4. Tambah dengan input salah, lalu benar.
        $data = [
            'kode' => 'AU-013', 'nama' => 'Mikrometer Demo', 'tipe' => 'Mikrometer', 'rentang_ukur' => '0–25 mm',
            'lokasi' => 'Line A', 'tgl_kalibrasi_terakhir' => '2027-01-04', 'interval_bulan' => '12',
        ];
        $this->followingRedirects()->from(route('alat.create'))->post(route('alat.store'), ['kode' => 'AU-001', 'interval_bulan' => '0'] + $data)
            ->assertSeeText('Periksa 2 isian yang belum benar.');
        $this->followingRedirects()->post(route('alat.store'), $data)->assertSeeText('Alat AU-013 berhasil ditambahkan.');
        $alatBaru = AlatUkur::where('kode', 'AU-013')->sole();

        // 5. Ubah alat tersebut.
        $this->followingRedirects()->put(route('alat.update', $alatBaru), ['lokasi' => 'QC Room'] + $data)
            ->assertSeeText('Alat AU-013 berhasil diperbarui.')->assertSeeText('QC Room');

        // 6. Catat kalibrasi satu alat Overdue.
        $overdue = AlatUkur::where('kode', 'AU-004')->sole();
        $this->assertSame('Overdue', $overdue->status);
        $this->followingRedirects()->post(route('alat.kalibrasi.store', $overdue), ['tanggal' => '2027-01-04', 'pelaksana' => 'Lab Kalibrasi A'])
            ->assertSeeText('Kalibrasi AU-004 tanggal 04 Jan 2027 tercatat. Jatuh tempo berikutnya 04 Jul 2027.')
            ->assertSeeText('Aman');

        // 7. Hapus alat yang baru ditambah.
        $this->followingRedirects()->delete(route('alat.destroy', $alatBaru))->assertSeeText('Alat AU-013 berhasil dihapus.');
        $this->assertSame(12, AlatUkur::count());

        // 8. Laporan tidak lagi memuat AU-004.
        $this->get(route('laporan'))
            ->assertSeeTextInOrder(['Alat terdaftar', '12 unit', 'Overdue', '3 unit', 'Segera', '3 unit'])->assertDontSeeText('AU-004');

        // 9. Logout, lalu halaman data kembali terkunci.
        $this->followingRedirects()->post(route('logout'))->assertSeeText('Masuk');
        $this->assertGuest();
        $this->followingRedirects()->get(route('alat.index'))->assertSeeText('Password')->assertDontSeeText('AU-001');
    }
}
