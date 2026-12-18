<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactoryTest extends TestCase
{
    use RefreshDatabase;

    // Testing Category Factory
    public function test_category_factory_can_create_data(): void
    {
        $category = Category::factory()->create();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => $category->name,
        ]);
    }

    // Testing Skill Factory
    public function test_skill_factory_can_create_data(): void
    {
        $skill = Skill::factory()->create();

        $this->assertDatabaseHas('skills', [
            'id' => $skill->id,
            'name' => $skill->name,
        ]);
    }

    // Testing Project Factory
    public function test_project_factory_can_create_data(): void
    {
        $project = Project::factory()->create();

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => $project->title,
            'status' => 'published',
        ]);

        $this->assertInstanceOf(
            Category::class,
            $project->category
        );
    }

    // Testing Project Draft
    public function test_project_factory_can_create_draft(): void
    {
        $project = Project::factory()->draft()->create();

        $this->assertEquals('draft', $project->status);
    }

    // Testing relasi Project dan Skill
    public function test_project_can_have_multiple_skills(): void
    {
        $project = Project::factory()->create();

        $skills = Skill::factory()->count(2)->create();

        $project->skills()->sync($skills->modelKeys());

        $this->assertCount(2, $project->skills);

        $this->assertDatabaseCount('project_skill', 2);
    }
}