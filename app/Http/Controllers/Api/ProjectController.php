<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Menampilkan daftar project yang sudah dipublikasikan.
     */
    public function index(Request $request)
    {
        $query = Project::where('status', 'published');

        // Pencarian berdasarkan judul project
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $projects = $query->latest()->paginate(9);

        return ProjectResource::collection($projects);
    }

    /**
     * Menampilkan detail satu project.
     */
    public function show(Project $project)
    {
        if ($project->status !== 'published') {
            abort(404);
        }

        return new ProjectResource($project);
    }
}
