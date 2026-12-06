<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pertemuan 11: Authentication, Session, Middleware, dan Role (Authorization).
 */
class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'mitra'): User
    {
        return User::factory()->create([
            'email'    => 'tes@example.com',
            'password' => Hash::make('rahasia123'),
            'role'     => $role,
        ]);
    }

    /* ---------- Authentication ---------- */

    public function test_halaman_login_tampil_untuk_tamu(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('auth.login'), false) // form login mengarah ke route login
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);
    }

    public function test_login_berhasil_ke_dashboard_dan_menyimpan_last_login(): void
    {
        $user = $this->user();

        $this->post(route('auth.login'), ['email' => 'tes@example.com', 'password' => 'rahasia123'])
            ->assertRedirect(route('dashboard.index'))
            ->assertSessionHas('last_login');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_gagal_password_salah(): void
    {
        $this->user();

        $this->from(route('login'))
            ->post(route('auth.login'), ['email' => 'tes@example.com', 'password' => 'salah'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email')
            ->assertSessionHasInput('email', 'tes@example.com');

        $this->assertGuest();
    }

    public function test_login_validasi_wajib_diisi(): void
    {
        $this->post(route('auth.login'), [])
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_user_yang_sudah_login_dialihkan_dari_halaman_login(): void
    {
        $this->actingAs($this->user())
            ->get(route('login'))
            ->assertRedirect(route('dashboard.index'));
    }

    public function test_login_mengembalikan_ke_halaman_tujuan_semula(): void
    {
        $this->user('Super Admin');

        // tamu mencoba membuka /user -> dialihkan ke login, lalu setelah login kembali ke /user
        $this->get(route('user.index'))->assertRedirect(route('login'));

        $this->post(route('auth.login'), ['email' => 'tes@example.com', 'password' => 'rahasia123'])
            ->assertRedirect(route('user.index'));
    }

    /* ---------- Logout & Session ---------- */

    public function test_logout_menghapus_login_dan_session(): void
    {
        $this->actingAs($this->user())
            ->withSession(['last_login' => 'x'])
            ->post(route('auth.logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertNull(session('last_login'));
    }

    public function test_logout_tidak_bisa_dengan_get(): void
    {
        $this->actingAs($this->user())
            ->get('/logout')
            ->assertStatus(405);
    }

    public function test_logout_oleh_tamu_ditolak(): void
    {
        $this->post(route('auth.logout'))->assertRedirect(route('login'));
    }

    /* ---------- Middleware CheckIsLogin & auth ---------- */

    public function test_dashboard_menolak_tamu_dengan_pesan(): void
    {
        $this->get(route('dashboard.index'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors();
    }

    public function test_dashboard_menampilkan_nama_user_dan_last_login(): void
    {
        $user = User::factory()->create(['name' => 'Budi Pengguna', 'role' => 'mitra']);

        $this->actingAs($user)
            ->withSession(['last_login' => '2026-11-23 10:00:00'])
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee('Budi Pengguna')
            ->assertSee('2026-11-23 10:00:00')
            ->assertSee(route('auth.logout'), false);
    }

    public function test_route_pelanggan_dan_user_menolak_tamu(): void
    {
        $this->get(route('pelanggan.index'))->assertRedirect(route('login'));
        $this->get(route('user.index'))->assertRedirect(route('login'));
    }

    /* ---------- Authorization: CheckRole ---------- */

    public function test_super_admin_boleh_akses_user_dan_pelanggan(): void
    {
        $this->actingAs($this->user('Super Admin'));

        $this->get(route('user.index'))->assertOk();
        $this->get(route('pelanggan.index'))->assertOk();
    }

    public function test_mitra_boleh_pelanggan_tapi_403_untuk_user(): void
    {
        $this->actingAs($this->user('mitra'));

        $this->get(route('pelanggan.index'))->assertOk();
        $this->get(route('user.index'))->assertForbidden();
        $this->get(route('user.create'))->assertForbidden();
        $this->post(route('user.store'), [])->assertForbidden();
    }

    public function test_role_tidak_dikenal_ditolak_di_semua_modul_berrole(): void
    {
        $this->actingAs($this->user('tamu-asing'));

        $this->get(route('pelanggan.index'))->assertForbidden();
        $this->get(route('user.index'))->assertForbidden();
    }

    public function test_menu_user_hanya_tampil_untuk_super_admin(): void
    {
        $mitra = User::factory()->create(['role' => 'mitra']);
        $admin = User::factory()->superAdmin()->create();

        $this->actingAs($mitra)
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee(route('pelanggan.index'), false)
            ->assertDontSee(route('user.index'), false);

        $this->actingAs($admin)
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee(route('pelanggan.index'), false)
            ->assertSee(route('user.index'), false);
    }
}
