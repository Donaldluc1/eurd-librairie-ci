<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Liste des catégories
     */
    public function index()
    {
        $categories = Category::withCount('articles')->get();

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Catégories par type
     */
    public function byType($type)
    {
        $categories = Category::where('type', $type)
            ->withCount('articles')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }
}
