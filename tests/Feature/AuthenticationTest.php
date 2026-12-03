<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\User;
use Database\Seeders\UserSyncSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembina_can_login_with_valid_credentials_and_access_dashboard(): void
    {
        $pembina = User::factory()->pembina()->create([
            'name' => 'Ria Aryalita',
            'username' => 'riaaryalita',
            'password' => Hash::make('riaar4515'),
        ]);

        $this->get(route('login'))->assertOk();

        $response = $this->post(route('login'), [
            'username' => 'riaaryalita',
            'password' => 'riaar4515',
        ]);

        $response->assertRedirect(route('dashboard.pembina'));
        $this->assertAuthenticatedAs($pembina);

        $this->get(route('dashboard.pembina'))
            ->assertOk()
            ->assertSee('Dashboard Pembina');

        $this->get(route('dashboard.siswa'))->assertForbidden();
    }

    public function test_siswa_can_login_with_valid_credentials_and_access_dashboard(): void
    {
        $class = SchoolClass::factory()->create(['name' => 'PPLG XI-1']);
        $siswa = User::factory()->siswa()->create([
            'name' => 'Moh. Khanapi',
            'username' => 'mohkhanapi',
            'class_id' => $class->id,
            'password' => Hash::make('mohkh4569'),
        ]);

        $response = $this->post(route('login'), [
            'username' => 'mohkhanapi',
            'password' => 'mohkh4569',
        ]);

        $response->assertRedirect(route('dashboard.siswa'));
        $this->assertAuthenticatedAs($siswa);

        $this->get(route('dashboard.siswa'))
            ->assertOk()
            ->assertSee('Belajar Bahasa Inggris tanpa kertas');

        $this->get(route('dashboard.pembina'))->assertForbidden();
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->siswa()->create([
            'username' => 'mohkhanapi',
            'password' => Hash::make('mohkh4569'),
        ]);

        $this->from(route('login'))
            ->post(route('login'), [
                'username' => 'mohkhanapi',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_user_sync_seeder_creates_riaaryalita_and_mohkhanapi_and_they_can_login(): void
    {
        $this->seed(UserSyncSeeder::class);

        $this->assertDatabaseHas('users', [
            'username' => 'riaaryalita',
            'role' => 'pembina',
        ]);
        $this->assertDatabaseHas('users', [
            'username' => 'mohkhanapi',
            'role' => 'siswa',
        ]);
    }
}
