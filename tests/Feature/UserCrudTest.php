<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_and_create_pages_render_with_sidebar_menu(): void
    {
        User::factory()->create(['name' => 'Budi', 'email' => 'budi@example.com']);

        $this->get(route('user.index'))
            ->assertOk()->assertSee('Budi')->assertSee('budi@example.com')
            ->assertSee('Pelanggan')->assertSee('Dashboard');

        $this->get(route('user.create'))->assertOk()->assertSee('Tambah User');
    }

    public function test_store_hashes_password_and_redirects_with_success(): void
    {
        $this->post(route('user.store'), [
            'name' => 'Dodi', 'email' => 'dodi@example.com',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('user.index'))
          ->assertSessionHas('success');

        $user = User::where('email', 'dodi@example.com')->firstOrFail();
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertStringStartsWith('$2y$', $user->password); // bukan double hash
    }

    public function test_store_validation_error_repopulates_form(): void
    {
        User::factory()->create(['email' => 'ada@example.com']);

        $this->from(route('user.create'))->post(route('user.store'), [
            'name' => 'Dodi', 'email' => 'ada@example.com',
            'password' => 'pendek', 'password_confirmation' => 'beda',
        ])->assertRedirect(route('user.create'))
          ->assertSessionHasErrors(['email', 'password']);

        $this->followingRedirects()->from(route('user.create'))->post(route('user.store'), [
            'name' => 'Dodi', 'email' => 'ada@example.com',
            'password' => 'pendek', 'password_confirmation' => 'beda',
        ])->assertSee('value="Dodi"', false)
          ->assertSee('value="ada@example.com"', false)
          ->assertSee('Email sudah digunakan.')
          ->assertDontSee('value="pendek"', false);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_update_without_password_keeps_old_hash(): void
    {
        $user = User::factory()->create(['password' => Hash::make('lama12345')]);
        $old = $user->password;

        $this->put(route('user.update', $user->id), [
            'name' => 'Baru', 'email' => $user->email, 'password' => '', 'password_confirmation' => '',
        ])->assertRedirect(route('user.index'))->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Baru', $user->name);
        $this->assertSame($old, $user->password);
    }

    public function test_update_with_password_rehashes_and_own_email_is_allowed(): void
    {
        $user = User::factory()->create();

        $this->put(route('user.update', $user->id), [
            'name' => $user->name, 'email' => $user->email,
            'password' => 'passwordbaru', 'password_confirmation' => 'passwordbaru',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('passwordbaru', $user->fresh()->password));
    }

    public function test_edit_page_prefilled_and_update_error_keeps_old_input(): void
    {
        $user = User::factory()->create(['name' => 'Siti', 'email' => 'siti@example.com']);
        User::factory()->create(['email' => 'lain@example.com']);

        $this->get(route('user.edit', $user->id))->assertOk()
            ->assertSee('value="Siti"', false)->assertSee('value="siti@example.com"', false);

        $this->followingRedirects()->from(route('user.edit', $user->id))
            ->put(route('user.update', $user->id), [
                'name' => 'Siti Baru', 'email' => 'lain@example.com',
            ])->assertSee('value="Siti Baru"', false)->assertSee('Email sudah digunakan.');
    }

    public function test_destroy_deletes_user(): void
    {
        $user = User::factory()->create();

        $this->delete(route('user.destroy', $user->id))
            ->assertRedirect(route('user.index'))->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
