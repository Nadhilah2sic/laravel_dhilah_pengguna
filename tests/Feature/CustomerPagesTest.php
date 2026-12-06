<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Tampilan memakai Vite; test tidak perlu menunggu `npm run build`.
        $this->withoutVite();
    }

    public function test_halaman_publik_dapat_dibuka_tamu(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('schedule'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_dokter_nonaktif_tidak_tampil_di_jadwal_dokter(): void
    {
        Doctor::create(['name' => 'drh. Aktif', 'specialization' => 'Dokter Umum', 'is_active' => true]);
        Doctor::create(['name' => 'drh. Nonaktif', 'specialization' => 'Dokter Umum', 'is_active' => false]);

        $this->get(route('schedule'))
            ->assertOk()
            ->assertSee('drh. Aktif')
            ->assertDontSee('drh. Nonaktif');
    }

    public function test_tamu_yang_membuka_halaman_pemilik_diarahkan_ke_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('booking.history'))->assertRedirect(route('login'));
    }

    public function test_pemilik_dapat_login_dan_membuka_dashboard(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'email' => 'pemilik@khpvet.test']);

        $this->post(route('login.store'), ['email' => 'pemilik@khpvet.test', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($owner);
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_akun_admin_tidak_bisa_login_di_aplikasi_pelanggan(): void
    {
        User::factory()->create(['role' => 'admin', 'email' => 'admin@khpvet.test']);

        $this->post(route('login.store'), ['email' => 'admin@khpvet.test', 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_rute_admin_sudah_tidak_ada(): void
    {
        $this->get('/admin')->assertNotFound();
        $this->get('/admin/masuk')->assertNotFound();
    }
}
