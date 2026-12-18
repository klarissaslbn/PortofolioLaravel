<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    // Menampilkan daftar project
    public function index(Request $request)
    {
        // Mengambil daftar skill untuk filter
        $skills = Cache::remember('portfolio.skills', 3600, function () {
            return Skill::orderBy('name')->get();
        });

        // Mengambil project beserta relasinya
        $query = Project::with(['category', 'skills']);

        // Search berdasarkan judul
        $query->when($request->search, function ($query, $search) {
            $query->where('title', 'like', '%' . $search . '%');
        });

        // Filter berdasarkan skill
        $query->when($request->skill_id, function ($query, $skillId) {
            $query->whereHas('skills', function ($query) use ($skillId) {
                $query->where('skills.id', $skillId);
            });
        });

        // Sorting
        switch ($request->sort) {
            case 'oldest':
                $query->oldest();
                break;

            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;

            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;

            default:
                $query->latest();
                break;
        }

        // Pagination
        $projects = $query->paginate(10)->withQueryString();

        return view('post.projects.index', compact(
            'projects',
            'skills'
        ));
    }


    // Menampilkan form tambah project
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        $skills = Skill::orderBy('name')->get();

        return view('post.projects.create', compact(
            'categories',
            'skills'
        ));
    }


    // Menyimpan project baru
    public function store(Request $request)
    {
        $validated = $this->validateProject($request);

        $skillIds = $validated['skills'] ?? [];

        unset($validated['skills']);

        $thumbnail = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');

            if (!$thumbnail) {
                return back()->withInput()->withErrors([
                    'thumbnail' => 'Thumbnail gagal disimpan.',
                ]);
            }

            $validated['thumbnail'] = $thumbnail;
        }

        try {
            DB::transaction(function () use ($validated, $skillIds) {

                $project = Project::create($validated);

                // Menyimpan relasi skill
                $project->skills()->sync($skillIds);
            });
        } catch (\Throwable $e) {

            if ($thumbnail) {
                Storage::disk('public')->delete($thumbnail);
            }

            throw $e;
        }

        $this->clearProjectCache();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil ditambahkan!');
    }


    // Menampilkan detail project
    public function show(Project $project)
    {
        $project->load([
            'category',
            'skills',
            'images'
        ]);

        return view('post.projects.show', compact('project'));
    }


    // Menampilkan form edit project
    public function edit(Project $project)
    {
        $categories = Category::orderBy('name')->get();

        $skills = Skill::orderBy('name')->get();

        $project->load(['category', 'skills']);

        return view('post.projects.edit', compact(
            'project',
            'categories',
            'skills'
        ));
    }


    // Memperbarui project
    public function update(Request $request, Project $project)
    {
        $validated = $this->validateProject($request);

        $skillIds = $validated['skills'] ?? [];

        unset($validated['skills']);

        $oldThumbnail = $project->thumbnail;

        $newThumbnail = null;

        // Upload thumbnail baru
        if ($request->hasFile('thumbnail')) {

            $newThumbnail = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');

            if (!$newThumbnail) {
                return back()->withInput()->withErrors([
                    'thumbnail' => 'Thumbnail gagal disimpan.',
                ]);
            }

            $validated['thumbnail'] = $newThumbnail;

        } else {

            unset($validated['thumbnail']);
        }

        try {
            DB::transaction(function () use (
                $project,
                $validated,
                $skillIds,
                $request
            ) {
                $project->update($validated);

                // Sinkronisasi skill jika form relasi tersedia
                if ($request->has('skills_form')) {
                    $project->skills()->sync($skillIds);
                }
            });
        } catch (\Throwable $e) {

            if ($newThumbnail) {
                Storage::disk('public')->delete($newThumbnail);
            }

            throw $e;
        }

        // Hapus thumbnail lama setelah update berhasil
        if ($newThumbnail && $oldThumbnail) {
            Storage::disk('public')->delete($oldThumbnail);
        }

        $this->clearProjectCache();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil diperbarui!');
    }


    // Soft Delete
    public function destroy(Project $project)
    {
        $project->delete();

        $this->clearProjectCache();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil dipindahkan ke Trash.');
    }


    // Menampilkan Trash
    public function trash()
    {
        $projects = Project::onlyTrashed()
            ->latest()
            ->paginate(10);

        return view('post.projects.trash', compact('projects'));
    }


    // Restore project
    public function restore($id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);

        $project->restore();

        $this->clearProjectCache();

        return redirect()
            ->route('projects.trash')
            ->with('success', 'Project berhasil dipulihkan!');
    }


    // Menghapus project secara permanen
    public function forceDelete($id)
    {
        $project = Project::onlyTrashed()
            ->with('images')
            ->findOrFail($id);

        $thumbnail = $project->thumbnail;

        $images = $project->images->pluck('image');

        DB::transaction(function () use ($project) {

            // Menghapus relasi skill
            $project->skills()->detach();

            // Menghapus data galeri
            $project->images()->delete();

            // Menghapus project
            $project->forceDelete();
        });

        // Menghapus file thumbnail
        if ($thumbnail) {
            Storage::disk('public')->delete($thumbnail);
        }

        // Menghapus file galeri
        foreach ($images as $image) {
            if ($image) {
                Storage::disk('public')->delete($image);
            }
        }

        $this->clearProjectCache();

        return redirect()
            ->route('projects.trash')
            ->with('success', 'Project berhasil dihapus secara permanen!');
    }


    // Validasi untuk tambah dan edit project
    private function validateProject(Request $request): array
    {
        return $request->validate([

            'title' => 'required|string|max:200',

            'description' => 'required|string',

            'status' => 'required|in:draft,published',

            'category_id' => 'nullable|integer|exists:categories,id',

            'skills' => 'nullable|array',

            'skills.*' => 'integer|distinct|exists:skills,id',

            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:min_width=400,min_height=300',
            ],

        ]);
    }


    // Membersihkan cache project
    private function clearProjectCache(): void
    {
        Cache::forget('dashboard.latest_projects');

        Cache::forget('api.categories');
    }
}