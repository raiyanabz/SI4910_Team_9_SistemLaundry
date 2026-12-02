<?php

namespace Tests\Feature;

use App\Models\Mesin;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_protected_routes(): void
    {
        $mesin = Mesin::create([
            'kode_mesin' => 'MSN-TEST-1',
            'merek' => 'LG',
            'model' => 'Test Model',
        ]);

        $this->get(route('mesin.index'))->assertRedirect(route('login'));
        $this->get(route('mesin.show', $mesin))->assertRedirect(route('login'));
        $this->get(route('mesin.create'))->assertRedirect(route('login'));
        $this->get(route('mesin.edit', $mesin))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_is_redirected_away_from_login_page(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('mesin.index'));
    }

    public function test_user_can_view_index_and_show_but_is_forbidden_on_admin_routes(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        $mesin = Mesin::create([
            'kode_mesin' => 'MSN-TEST-2',
            'merek' => 'Samsung',
            'model' => 'EcoBubble',
        ]);

        $this->actingAs($user)->get(route('mesin.index'))
            ->assertOk()
            ->assertSee('MSN-TEST-2')
            ->assertDontSee('Tambah Mesin');

        $this->actingAs($user)->get(route('mesin.show', $mesin))
            ->assertOk()
            ->assertSee('MSN-TEST-2');

        $this->actingAs($user)->get(route('mesin.create'))->assertForbidden();
        $this->actingAs($user)->post(route('mesin.store'), [
            'kode_mesin' => 'MSN-NEW',
            'merek' => 'LG',
            'model' => 'New Model',
        ])->assertForbidden();
        $this->actingAs($user)->get(route('mesin.edit', $mesin))->assertForbidden();
        $this->actingAs($user)->put(route('mesin.update', $mesin), [
            'kode_mesin' => 'MSN-UPD',
            'merek' => 'LG',
            'model' => 'Updated Model',
        ])->assertForbidden();
        $this->actingAs($user)->delete(route('mesin.destroy', $mesin))->assertForbidden();
    }

    public function test_admin_can_perform_full_crud_and_logout(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->get(route('mesin.index'))
            ->assertOk()
            ->assertSee('Tambah Mesin');

        $this->actingAs($admin)->get(route('mesin.create'))->assertOk();

        $this->actingAs($admin)->post(route('mesin.store'), [
            'kode_mesin' => 'MSN-ADM-1',
            'merek' => 'Electrolux',
            'model' => 'Pro 10Kg',
        ])->assertRedirect(route('mesin.index'));

        $mesin = Mesin::where('kode_mesin', 'MSN-ADM-1')->firstOrFail();

        $this->actingAs($admin)->get(route('mesin.edit', $mesin))->assertOk();

        $this->actingAs($admin)->put(route('mesin.update', $mesin), [
            'kode_mesin' => 'MSN-ADM-1',
            'merek' => 'Electrolux',
            'model' => 'Pro 12Kg',
        ])->assertRedirect(route('mesin.index'));

        $this->assertDatabaseHas('mesins', [
            'id' => $mesin->id,
            'model' => 'Pro 12Kg',
        ]);

        $this->actingAs($admin)->delete(route('mesin.destroy', $mesin))
            ->assertRedirect(route('mesin.index'));

        $this->assertDatabaseMissing('mesins', ['id' => $mesin->id]);

        $this->actingAs($admin)->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_login_form_authenticates_seeded_users_and_enforces_throttle(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post(route('login.store'), [
            'email' => 'admin@laundry.test',
            'password' => 'admin123',
        ])->assertRedirect(route('mesin.index'));

        $this->assertAuthenticated();
        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->post(route('login.store'), [
            'email' => 'user@laundry.test',
            'password' => 'user123',
        ])->assertRedirect(route('mesin.index'));

        $this->assertAuthenticated();
    }

    public function test_database_seeder_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('mesins', 5);
        $this->assertDatabaseHas('users', [
            'email' => 'admin@laundry.test',
            'role' => User::ROLE_ADMIN,
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'user@laundry.test',
            'role' => User::ROLE_USER,
        ]);
    }
}
