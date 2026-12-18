<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    // 1. Testing halaman utama
    public function test_home_page_can_be_rendered(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        $response->assertViewIs('welcome');

        $response->assertSee('MyPortfolio.');

        $response->assertSee('Klarissa Dyta Silaban');
    }


    // 2. Testing halaman kontak
    public function test_contact_page_can_be_rendered(): void
    {
        $response = $this->get('/contact');

        $response->assertOk();

        $response->assertViewIs('contact');
    }


    // 3. Testing halaman login
    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertOk();

        $response->assertViewIs('auth.login');
    }


    // 4. Testing halaman register
    public function test_register_page_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertOk();

        $response->assertViewIs('auth.register');
    }


    // 5. Testing daftar project
    public function test_admin_can_view_projects_page(): void
    {
        // Membuat akun admin dummy
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        // Membuat project dummy
        Project::factory()->create([
            'title' => 'Project Terbit Uji',
            'status' => 'published',
        ]);

        // Mengakses halaman sebagai admin
        $response = $this->actingAs($admin)
            ->get('/post/projects');

        $response->assertOk();

        $response->assertViewIs('post.projects.index');

        $response->assertSee('Project Terbit Uji');
    }


    // 6. Testing detail project berdasarkan ID
    public function test_admin_can_view_project_detail(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $project = Project::factory()->create([
            'title' => 'Project Detail Uji',
            'description' => 'Deskripsi project untuk testing.',
        ]);

        $response = $this->actingAs($admin)
            ->get('/post/projects/' . $project->id);

        $response->assertOk();

        $response->assertViewIs('post.projects.show');

        $response->assertSee('Project Detail Uji');

        $response->assertSee('Deskripsi project untuk testing.');
    }


    // 7. Testing project yang tidak ditemukan
    public function test_unknown_project_returns_404(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->get('/post/projects/999999');

        $response->assertNotFound();
    }
}