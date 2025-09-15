<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Group;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Liste des articles avec filtres
     */
    public function index(Request $request)
    {
        $query = Article::with(['category', 'group'])
            ->where('is_available', true);

        // Filtrer par type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filtrer par catégorie
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filtrer par groupe
        if ($request->has('group_id')) {
            $query->where('group_id', $request->group_id);
        }

        // Recherche
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('author', 'LIKE', "%{$search}%");
            });
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $articles = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $articles->items(),
            'meta' => [
                'current_page' => $articles->currentPage(),
                'last_page' => $articles->lastPage(),
                'per_page' => $articles->perPage(),
                'total' => $articles->total()
            ]
        ]);
    }

    /**
     * Détails d'un article
     */
    public function show(Article $article)
    {
        $article->load(['category', 'group']);

        // Articles similaires
        $relatedArticles = Article::where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->where('is_available', true)
            ->take(4)
            ->get(['id', 'title', 'image', 'donation_amount']);

        return response()->json([
            'success' => true,
            'data' => [
                'article' => $article,
                'related_articles' => $relatedArticles
            ]
        ]);
    }

    /**
     * Articles en vedette
     */
    public function featured()
    {
        $featuredBooks = Article::where('type', 'livre')
            ->where('is_available', true)
            ->latest()
            ->take(6)
            ->get();

        $groupsWithUniforms = Group::with(['articles' => function ($query) {
            $query->where('is_available', true)->take(3);
        }])->get();

        return response()->json([
            'success' => true,
            'data' => [
                'featured_books' => $featuredBooks,
                'groups_with_uniforms' => $groupsWithUniforms
            ]
        ]);
    }
}
