<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Category;
use App\Models\Skill;
use App\Models\Contact;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProjects = Project::count();
        $totalCategories = Category::count();
        $totalSkills = Skill::count();
        $totalMessages = Contact::count();

        $latestProjects = Cache::remember('dashboard.latest_projects', 1800, function () {
            return Project::latest()
                ->take(5)
                ->get();
        });

        // Memeriksa status Cache
        $cacheStatus = [
            'categories' => Cache::has('api.categories'),
            'skills' => Cache::has('portfolio.skills'),
            'latest_projects' => Cache::has('dashboard.latest_projects'),
        ];

        // Menghitung Job yang menunggu dan gagal
        $pendingJobs = DB::table('jobs')->count();
        $failedJobs = DB::table('failed_jobs')->count();

        return view('post.dashboard.index', compact(
            'totalProjects',
            'totalCategories',
            'totalSkills',
            'totalMessages',
            'latestProjects',
            'cacheStatus',
            'pendingJobs',
            'failedJobs'
        ));
    }

    // Menghapus Cache
    public function clearCache()
    {
        Cache::forget('api.categories');
        Cache::forget('portfolio.skills');
        Cache::forget('dashboard.latest_projects');

        return redirect()
            ->route('post.dashboard')
            ->with('success', 'Cache berhasil dibersihkan!');
    }
}
