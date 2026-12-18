<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    // 1. Guest tidak dapat mengakses halaman project
    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/post/projects')
            ->assertRedirect('/login');
    }


    // 2. Guest tidak dapat mengakses dashboard admin
    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get('/post/dashboard')
            ->assertRedirect('/login');
    }


    // 3. Login menggunakan akun yang valid
    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'password' => Hash::make('password-uji'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password-uji',
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }


    // 4. Login menggunakan password yang salah
    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password-benar'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password-salah',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }


    // 5. Admin dapat mengakses halaman project
    public function test_admin_can_access_projects(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('/post/projects')
            ->assertOk()
            ->assertViewIs('post.projects.index');
    }


    // 6. Admin dapat mengakses dashboard admin
    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('/post/dashboard')
            ->assertOk()
            ->assertViewIs('post.dashboard.index');
    }


    // 7. User biasa tidak dapat mengakses project
    public function test_regular_user_cannot_access_projects(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get('/post/projects')
            ->assertForbidden();
    }


    // 8. User biasa tidak dapat mengakses dashboard admin
    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get('/post/dashboard')
            ->assertForbidden();
    }


    // 9. User biasa tidak dapat mengakses Trash
    public function test_regular_user_cannot_access_trash(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get('/post/projects-trash')
            ->assertForbidden();
    }


    // 10. User biasa tidak dapat mengakses pesan masuk
    public function test_regular_user_cannot_access_contacts(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get('/post/contacts')
            ->assertForbidden();
    }
}