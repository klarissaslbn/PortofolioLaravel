<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    // 1. Testing daftar project dalam format JSON
    public function test_projects_endpoint_returns_json_list(): void
    {
        Project::factory()->count(2)->create();

        $response = $this->getJson('/api/projects');

        $response->assertOk();

        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'description',
                    'status',
                    'thumbnail',
                    'created_at',
                ],
            ],
            'links',
            'meta',
        ]);

        $response->assertJsonCount(2, 'data');
    }


    // 2. Testing detail project published
    public function test_project_detail_endpoint_finds_by_id(): void
    {
        $project = Project::factory()->create([
            'title' => 'Website Portfolio',
            'status' => 'published',
        ]);

        $response = $this->getJson(
            '/api/projects/' . $project->id
        );

        $response->assertOk();

        $response->assertJsonPath(
            'data.id',
            $project->id
        );

        $response->assertJsonPath(
            'data.title',
            'Website Portfolio'
        );

        $response->assertJsonPath(
            'data.status',
            'published'
        );
    }


    // 3. Testing project draft tidak dapat diakses
    public function test_draft_project_returns_404(): void
    {
        $project = Project::factory()
            ->draft()
            ->create();

        $response = $this->getJson(
            '/api/projects/' . $project->id
        );

        $response->assertNotFound();
    }


    // 4. Testing project yang tidak ditemukan
    public function test_unknown_project_returns_404(): void
    {
        $response = $this->getJson(
            '/api/projects/999999'
        );

        $response->assertNotFound();
    }


    // 5. Testing API kategori
    public function test_categories_endpoint_returns_json(): void
    {
        $category = Category::factory()->create([
            'name' => 'Web Development',
        ]);

        Project::factory()->count(2)->create([
            'category_id' => $category->id,
        ]);

        $response = $this->getJson('/api/categories');

        $response->assertOk();

        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'projects_count',
                ],
            ],
        ]);

        $response->assertJsonPath(
            'success',
            true
        );

        $response->assertJsonPath(
            'data.0.name',
            'Web Development'
        );

        $response->assertJsonPath(
            'data.0.projects_count',
            2
        );
    }


    // 6. Testing pencarian berdasarkan judul
    public function test_projects_can_be_searched_by_title(): void
    {
        Project::factory()->create([
            'title' => 'Website Portfolio Laravel',
        ]);

        Project::factory()->create([
            'title' => 'Aplikasi Medical Record',
        ]);

        $response = $this->getJson(
            '/api/projects?search=Laravel'
        );

        $response->assertOk();

        $response->assertJsonCount(1, 'data');

        $response->assertJsonPath(
            'data.0.title',
            'Website Portfolio Laravel'
        );
    }


    // 7. Testing filter berdasarkan kategori
    public function test_projects_can_be_filtered_by_category(): void
    {
        $web = Category::factory()->create([
            'name' => 'Web Development',
        ]);

        $mobile = Category::factory()->create([
            'name' => 'Mobile Development',
        ]);

        Project::factory()->create([
            'title' => 'Website Portfolio',
            'category_id' => $web->id,
        ]);

        Project::factory()->create([
            'title' => 'Aplikasi Android',
            'category_id' => $mobile->id,
        ]);

        $response = $this->getJson(
            '/api/projects?category_id=' . $web->id
        );

        $response->assertOk();

        $response->assertJsonCount(1, 'data');

        $response->assertJsonPath(
            'data.0.title',
            'Website Portfolio'
        );
    }


    // 8. Testing hanya project published yang ditampilkan
    public function test_only_published_projects_are_returned(): void
    {
        Project::factory()->published()->create([
            'title' => 'Project Published',
        ]);

        Project::factory()->draft()->create([
            'title' => 'Project Draft',
        ]);

        $response = $this->getJson('/api/projects');

        $response->assertOk();

        $response->assertJsonCount(1, 'data');

        $response->assertJsonPath(
            'data.0.status',
            'published'
        );

        $response->assertJsonFragment([
            'title' => 'Project Published',
        ]);

        $response->assertJsonMissing([
            'title' => 'Project Draft',
        ]);
    }


    // 9. Testing pagination API
    public function test_projects_api_supports_pagination(): void
    {
        Project::factory()->count(12)->create();

        $response = $this->getJson('/api/projects');

        $response->assertOk();

        $response->assertJsonCount(9, 'data');

        $response->assertJsonPath(
            'meta.total',
            12
        );

        $response->assertJsonPath(
            'meta.per_page',
            9
        );

        $response->assertJsonPath(
            'meta.last_page',
            2
        );

        // Testing halaman kedua
        $this->getJson('/api/projects?page=2')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }
}