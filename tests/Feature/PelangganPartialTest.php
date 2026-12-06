<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelangganPartialTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelanggan_pages_render_via_partials(): void
    {
        $p = Pelanggan::create([
            'first_name' => 'Ani', 'last_name' => 'Lestari', 'birthday' => '2000-01-02',
            'gender' => 'Female', 'email' => 'ani@example.com', 'phone' => '0812',
        ]);

        $this->get(route('pelanggan.index'))->assertOk()->assertSee('Ani')->assertSee('Tambah Pelanggan');
        $this->get(route('pelanggan.create'))->assertOk()->assertSee('Tambah Pelanggan');
        $this->get(route('pelanggan.edit', $p->pelanggan_id))->assertOk()
            ->assertSee('value="Ani"', false)
            ->assertSee('<option value="Female" selected>', false);
    }

    public function test_pelanggan_crud_flow_still_works(): void
    {
        $data = ['first_name' => 'A', 'last_name' => 'B', 'birthday' => '2001-01-01',
            'gender' => 'Male', 'email' => 'a@b.com', 'phone' => '1'];

        $this->post(route('pelanggan.store'), $data)->assertRedirect(route('pelanggan.index'));
        $p = Pelanggan::firstOrFail();
        $this->put(route('pelanggan.update', $p->pelanggan_id), array_merge($data, ['first_name' => 'Z']))
            ->assertRedirect(route('pelanggan.index'));
        $this->assertSame('Z', $p->fresh()->first_name);
        $this->delete(route('pelanggan.destroy', $p->pelanggan_id))->assertRedirect(route('pelanggan.index'));
        $this->assertDatabaseCount('pelanggan', 0);
    }
}
