<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Group;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredBooks = Article::where('type', 'livre')
            ->where('is_available', true)
            ->latest()
            ->take(6)
            ->get();

        $groups = Group::with(['articles' => function ($query) {
            $query->where('is_available', true)->take(3);
        }])->get();

        return view('home', compact('featuredBooks', 'groups'));
    }

    public function books(Request $request)
    {
        $categories = Category::where('type', 'livre')->with('articles')->get();
        
        $query = Article::where('type', 'livre')
            ->where('is_available', true)
            ->with('category');

        // Filtrer par catégorie si spécifié
        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        $books = $query->paginate(12);

        return view('books', compact('books', 'categories'));
    }

    public function uniforms()
    {
        $groups = Group::with(['articles' => function ($query) {
            $query->where('is_available', true);
        }])->get();

        return view('uniforms', compact('groups'));
    }

    public function groupUniforms(Group $group)
    {
        $uniforms = $group->articles()
            ->where('is_available', true)
            ->with('category')
            ->paginate(12);

        return view('group-uniforms', compact('group', 'uniforms'));
    }

    public function article(Article $article)
    {
        $relatedArticles = Article::where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->where('is_available', true)
            ->take(4)
            ->get();

        return view('article', compact('article', 'relatedArticles'));
    }
}
