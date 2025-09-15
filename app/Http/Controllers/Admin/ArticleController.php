<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $query = Article::with('category', 'group');

        // Filtres
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'available') {
                $query->where('is_available', true);
            } else {
                $query->where('is_available', false);
            }
        }

        $articles = $query->paginate(15);
        
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = Category::all();
        $groups = Group::all();
        return view('admin.articles.create', compact('categories', 'groups'));
    }

    public function store(Request $request)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'donation_amount' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'type' => 'required|in:livre,uniforme',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'is_available' => 'boolean'
        ];

        if ($request->type === 'uniforme') {
            $rules['group_id'] = 'required|exists:groups,id';
            $rules['sizes'] = 'nullable|array';
        }

        if ($request->type === 'livre') {
            $rules['isbn'] = 'nullable|string|max:20';
            $rules['author'] = 'nullable|string|max:255';
            $rules['pages'] = 'nullable|integer|min:1';
        }

        $request->validate($rules);

        $data = $request->except(['image', '_token']);
        $data['slug'] = Str::slug($request->title . '-' . uniqid());
        $data['is_available'] = $request->boolean('is_available', true);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article créé avec succès');
    }

    public function show(Article $article)
    {
        $article->load(['category', 'group']);
        return view('admin.articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $categories = Category::all();
        $groups = Group::all();
        return view('admin.articles.edit', compact('article', 'categories', 'groups'));
    }

    public function update(Request $request, Article $article)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'donation_amount' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'type' => 'required|in:livre,uniforme',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'is_available' => 'boolean'
        ];

        if ($request->type === 'uniforme') {
            $rules['group_id'] = 'required|exists:groups,id';
            $rules['sizes'] = 'nullable|array';
        }

        if ($request->type === 'livre') {
            $rules['isbn'] = 'nullable|string|max:20';
            $rules['author'] = 'nullable|string|max:255';
            $rules['pages'] = 'nullable|integer|min:1';
        }

        $request->validate($rules);

        $data = $request->except(['image', '_token', '_method']);
        $data['slug'] = Str::slug($request->title . '-' . $article->id);
        $data['is_available'] = $request->boolean('is_available', true);

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article mis à jour avec succès');
    }

    public function destroy(Article $article)
    {
        // Supprimer l'image si elle existe
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article supprimé avec succès');
    }
}