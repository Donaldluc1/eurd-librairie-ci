@extends('admin.layouts.app')

@section('title', 'Détails de l\'Article')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $article->title }}</h1>
            <p class="text-gray-600">Détails de l'article</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.articles.edit', $article) }}" class="btn-primary">
                Modifier
            </a>
            <a href="{{ route('admin.articles.index') }}" class="btn-secondary">
                Retour à la liste
            </a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="md:flex">
            <!-- Image -->
            <div class="md:w-1/3">
                <div class="aspect-w-4 aspect-h-5">
                    <img src="{{ $article->main_image }}" alt="{{ $article->title }}" 
                         class="w-full h-96 md:h-full object-cover">
                </div>
            </div>

            <!-- Informations -->
            <div class="md:w-2/3 p-6">
                <div class="space-y-4">
                    <div class="flex items-center space-x-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            {{ $article->type === 'livre' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                            {{ ucfirst($article->type) }}
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            {{ $article->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $article->is_available ? 'Disponible' : 'Indisponible' }}
                        </span>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Description</h3>
                        <p class="mt-1 text-sm text-gray-900">{{ $article->description ?? 'Aucune description' }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Catégorie</h3>
                            <p class="mt-1 text-sm text-gray-900">{{ $article->category->name }}</p>
                        </div>

                        @if($article->group)
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Groupe</h3>
                            <p class="mt-1 text-sm text-gray-900">{{ $article->group->name }} - {{ $article->group->full_name }}</p>
                        </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Montant du don</h3>
                            <p class="mt-1 text-lg font-semibold text-blue-600">
                                {{ number_format($article->donation_amount, 0, ',', ' ') }} FCFA
                            </p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Stock</h3>
                            <p class="mt-1 text-sm text-gray-900 {{ $article->stock <= 5 ? 'text-red-600 font-medium' : '' }}">
                                {{ $article->stock }} {{ $article->stock <= 1 ? 'unité' : 'unités' }}
                            </p>
                        </div>
                    </div>

                    @if($article->is_book)
                    <div class="border-t border-gray-200 pt-4">
                        <h4 class="text-md font-medium text-gray-900 mb-3">Informations du livre</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @if($article->author)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Auteur</h3>
                                <p class="mt-1 text-sm text-gray-900">{{ $article->author }}</p>
                            </div>
                            @endif

                            @if($article->isbn)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">ISBN</h3>
                                <p class="mt-1 text-sm text-gray-900">{{ $article->isbn }}</p>
                            </div>
                            @endif

                            @if($article->pages)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Pages</h3>
                                <p class="mt-1 text-sm text-gray-900">{{ $article->pages }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if($article->is_uniform && $article->sizes)
                    <div class="border-t border-gray-200 pt-4">
                        <h4 class="text-md font-medium text-gray-900 mb-3">Tailles disponibles</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($article->sizes as $size)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ $size }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="border-t border-gray-200 pt-4">
                        <div class="grid grid-cols-2 gap-4 text-sm text-gray-500">
                            <div>
                                <span class="font-medium">Créé le:</span> {{ $article->created_at->format('d/m/Y à H:i') }}
                            </div>
                            <div>
                                <span class="font-medium">Mis à jour:</span> {{ $article->updated_at->format('d/m/Y à H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions danger -->
    <div class="mt-8 bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Actions</h3>
        <div class="flex space-x-4">
            <a href="{{ route('article', $article) }}" target="_blank" class="btn-secondary">
                Voir sur le site
            </a>
            <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" 
                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ? Cette action est irréversible.')" 
                  class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition duration-200">
                    Supprimer l'Article
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
