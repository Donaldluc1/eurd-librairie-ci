@extends('layouts.app')

@section('title', $article->title . ' - Librairie EURD Côte d\'Ivoire')
@section('description', $article->description)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-8 text-sm">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600">Accueil</a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <a href="{{ $article->is_book ? route('books') : route('uniforms') }}" 
                       class="ml-1 text-gray-700 hover:text-blue-600">
                        {{ $article->is_book ? 'Livres' : 'Uniformes' }}
                    </a>
                </div>
            </li>
            @if($article->group)
            <li>
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <a href="{{ route('group.uniforms', $article->group) }}" 
                       class="ml-1 text-gray-700 hover:text-blue-600">
                        {{ $article->group->name }}
                    </a>
                </div>
            </li>
            @endif
            <li>
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 text-gray-500">{{ $article->title }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Images -->
        <div>
            <div class="sticky top-8">
                <div class="aspect-w-4 aspect-h-5 mb-4">
                    <img src="{{ $article->main_image }}" alt="{{ $article->title }}" 
                         class="w-full h-96 object-cover rounded-lg shadow-lg">
                </div>
                
                @if($article->images && count($article->images) > 1)
                <div class="grid grid-cols-4 gap-2">
                    @foreach(array_slice($article->images, 0, 4) as $image)
                    <div class="aspect-square">
                        <img src="{{ Storage::url($image) }}" alt="{{ $article->title }}" 
                             class="w-full h-full object-cover rounded cursor-pointer hover:opacity-75"
                             onclick="document.querySelector('.main-image').src = this.src">
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <!-- Détails -->
        <div>
            <!-- Badges -->
            <div class="flex items-center space-x-3 mb-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    {{ $article->type === 'livre' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                    {{ ucfirst($article->type) }}
                </span>
                
                @if($article->group)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium text-white"
                      style="background-color: {{ $article->group->color }};">
                    {{ $article->group->name }}
                </span>
                @endif
                
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                    {{ $article->category->name }}
                </span>
            </div>

            <!-- Titre -->
            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $article->title }}</h1>

            <!-- Groupe pour uniformes -->
            @if($article->group)
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <h3 class="font-semibold text-gray-900 mb-2">{{ $article->group->full_name }}</h3>
                @if($article->group->description)
                    <p class="text-gray-600 text-sm">{{ $article->group->description }}</p>
                @endif
            </div>
            @endif

            <!-- Prix -->
            <div class="bg-blue-50 rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">Montant du don</h3>
                        <p class="text-sm text-gray-600">Contribution pour obtenir cet article</p>
                    </div>
                    <div class="text-right">
                        <span class="text-3xl font-bold text-blue-600">
                            {{ number_format($article->donation_amount, 0, ',', ' ') }} FCFA
                        </span>
                    </div>
                </div>
            </div>

            <!-- Formulaire d'ajout au panier -->
            @if($article->is_available && $article->stock > 0)
            <form id="add-to-cart-form" class="mb-6" onsubmit="return handleAddToCart(event)">
                @if($article->is_uniform && $article->sizes)
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Taille *</label>
                    <div class="grid grid-cols-4 md:grid-cols-6 gap-2">
                        @foreach($article->sizes as $size)
                        <label class="cursor-pointer">
                            <input type="radio" name="size" value="{{ $size }}" class="sr-only peer" required>
                            <div class="border-2 border-gray-200 rounded-lg p-2 text-center text-sm font-medium 
                                        peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600
                                        hover:border-gray-300 transition-colors">
                                {{ $size }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="flex items-center space-x-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantité</label>
                        <select name="quantity" class="border border-gray-300 rounded-md px-3 py-2 min-w-20">
                            @for($i = 1; $i <= min(5, $article->stock); $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    
                    <div class="flex-1">
                        <button type="submit" 
                                class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-700 transition duration-200 flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 8H19"></path>
                            </svg>
                            <span>Ajouter au panier</span>
                        </button>
                    </div>
                </div>
            </form>
            @else
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <p class="text-red-800 font-medium">
                    @if(!$article->is_available)
                        Cet article n'est pas disponible actuellement.
                    @elseif($article->stock <= 0)
                        Cet article est en rupture de stock.
                    @endif
                </p>
            </div>
            @endif

            <!-- Stock info -->
            @if($article->is_available && $article->stock <= 10)
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-6">
                <p class="text-yellow-800 text-sm">
                    <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    Il ne reste que {{ $article->stock }} exemplaire{{ $article->stock > 1 ? 's' : '' }} en stock !
                </p>
            </div>
            @endif

            <!-- Description -->
            @if($article->description)
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Description</h3>
                <div class="prose text-gray-700">
                    {!! nl2br(e($article->description)) !!}
                </div>
            </div>
            @endif

            <!-- Détails spécifiques -->
            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Détails</h3>
                
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    @if($article->is_book)
                        @if($article->author)
                        <div>
                            <dt class="font-medium text-gray-500">Auteur</dt>
                            <dd class="text-gray-900">{{ $article->author }}</dd>
                        </div>
                        @endif
                        
                        @if($article->isbn)
                        <div>
                            <dt class="font-medium text-gray-500">ISBN</dt>
                            <dd class="text-gray-900 font-mono">{{ $article->isbn }}</dd>
                        </div>
                        @endif
                        
                        @if($article->pages)
                        <div>
                            <dt class="font-medium text-gray-500">Nombre de pages</dt>
                            <dd class="text-gray-900">{{ $article->pages }}</dd>
                        </div>
                        @endif
                    @endif
                    
                    <div>
                        <dt class="font-medium text-gray-500">Catégorie</dt>
                        <dd class="text-gray-900">{{ $article->category->name }}</dd>
                    </div>
                    
                    @if($article->sizes)
                    <div>
                        <dt class="font-medium text-gray-500">Tailles disponibles</dt>
                        <dd class="text-gray-900">{{ implode(', ', $article->sizes) }}</dd>
                    </div>
                    @endif
                    
                    <div>
                        <dt class="font-medium text-gray-500">Stock disponible</dt>
                        <dd class="text-gray-900">{{ $article->stock }} unité{{ $article->stock > 1 ? 's' : '' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <!-- Articles similaires -->
    @if($relatedArticles->count() > 0)
    <div class="mt-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Articles similaires</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedArticles as $related)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                <div class="aspect-w-3 aspect-h-4">
                    <img src="{{ $related->main_image }}" alt="{{ $related->title }}" 
                         class="w-full h-48 object-cover">
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">{{ $related->title }}</h3>
                    @if($related->group)
                        <p class="text-sm text-gray-600 mb-2">{{ $related->group->name }}</p>
                    @endif
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold text-blue-600">
                            {{ number_format($related->donation_amount, 0, ',', ' ') }} FCFA
                        </span>
                        <a href="{{ route('article', $related) }}" 
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Voir
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
function handleAddToCart(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const size = formData.get('size');
    const quantity = parseInt(formData.get('quantity')) || 1;
    
    // Vérifier la taille si requis
    @if($article->is_uniform && $article->sizes)
    if (!size) {
        showNotification('Veuillez sélectionner une taille', 'error');
        return false;
    }
    @endif
    
    addToCart({{ $article->id }}, size);
    return false;
}
</script>
@endsection
