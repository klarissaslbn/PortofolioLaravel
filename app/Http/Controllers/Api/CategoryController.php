<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori beserta jumlah project.
     */
    public function index()
    {
        $categories = Cache::remember('api.categories', 3600, function () {
            return Category::withCount('projects')->get();
        });

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }
}