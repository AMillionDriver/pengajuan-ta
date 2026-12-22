<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_guest_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('Pengajuan TA');
        $response->assertSee('Masuk');
    }

    public function test_mahasiswa_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'mahasiswa@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'mahasiswa@kampus.ac.id',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard'));
    }

    public function test_dosen_can_login_and_see_dosen_role_on_dashboard(): void
    {
        $dosen = User::factory()->create([
            'name' => 'Dr. Siti Rahmawati',
            'email' => 'dosen@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'dosen',
        ]);

        $response = $this->followingRedirects()->post(route('login.attempt'), [
            'email' => 'dosen@kampus.ac.id',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($dosen);
        $response->assertOk();
        $response->assertSee('Dr. Siti Rahmawati');
        $response->assertSee('Dosen');
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'mahasiswa@kampus.ac.id',
            'password' => Hash::make('password'),
        ]);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'email' => 'mahasiswa@kampus.ac.id',
            'password' => 'salah',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
    }

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }
}
