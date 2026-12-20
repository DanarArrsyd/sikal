<?php

namespace Tests\Feature;

use App\Http\Controllers\AuthController;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['email' => 'admin@sikal.test']);
    }

    public function test_admin_bisa_login(): void
    {
        $response = $this->post(route('login'), [
            'email' => 'admin@sikal.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        $response = $this->from(route('login'))->post(route('login'), [
            'email' => 'admin@sikal.test',
            'password' => 'salah',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Email atau password salah.')
            ->assertSessionHasInput('email', 'admin@sikal.test')
            ->assertSessionMissing('_old_input.password');
        $this->assertGuest();

        $this->get(route('login'))->assertSeeText('Email atau password salah.');
    }

    public function test_login_wajib_isi_email_dan_password(): void
    {
        $this->from(route('login'))->post(route('login'), [])
            ->assertSessionHasErrors([
                'email' => 'Email wajib diisi.',
                'password' => 'Password wajib diisi.',
            ]);

        $this->assertGuest();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_yang_sudah_login_tidak_melihat_form_login(): void
    {
        $this->actingAs($this->admin)
            ->get(route('login'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_bisa_logout(): void
    {
        $this->actingAs($this->admin)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_login_dibatasi_setelah_lima_percobaan_gagal(): void
    {
        for ($i = 0; $i < AuthController::MAKS_PERCOBAAN; $i++) {
            $this->post(route('login'), ['email' => 'admin@sikal.test', 'password' => 'salah']);
        }

        $response = $this->post(route('login'), [
            'email' => 'admin@sikal.test',
            'password' => 'password',
        ]);

        $this->assertGuest();
        $this->assertMatchesRegularExpression(
            '/^Terlalu banyak percobaan\. Coba lagi dalam \d+ detik\.$/',
            $response->getSession()->get('error'),
        );
    }

    public function test_dashboard_menampilkan_nama_admin_dan_tombol_keluar(): void
    {
        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSeeText($this->admin->name)
            ->assertSeeText('Keluar')
            ->assertSee('aria-current="page"', false);
    }

    public function test_seeder_membuat_akun_admin(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@sikal.test')->sole();
        $this->assertSame('Admin QC', $admin->name);
        $this->assertTrue(Hash::check('password', $admin->password));
    }
}
