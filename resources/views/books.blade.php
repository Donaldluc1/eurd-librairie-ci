@extends('layouts.app')

@section('title', 'Livres - Librairie EURD Côte d\'Ivoire')
@section('description', 'Découvrez notre collection de livres spirituels pour enrichir votre foi')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Nos Livres Spirituels</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Découvrez notre collection de livres inspirants pour nourrir votre vie spirituelle et approfondir votre foi
        </p>
    </div>

    <!-- Filtres -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <div class="flex flex-wrap gap-4 items-center">
            <h3 class="font-semibold text-gray-900">Filtrer par catégorie:</h3>
            <a href="{{ route('books') }}" 
               class="px-4 py-2 rounded-lg {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Toutes
            </a>
            @foreach($categories as $category)
                <a href="{{ route('books', ['category' => $category->slug]) }}" 
                   class="px-4 py-2 rounded-lg {{ request('category') === $category->slug ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    {{ $category->name }} ({{ $category->articles->count() }})
                </a>
            @endforeach
        </div>
    </div>

    <!-- Liste des livres -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($books as $book)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                <div class="aspect-w-3 aspect-h-4">
                    <img src="{{ $book->main_image }}" alt="{{ $book->title }}" 
                         class="w-full h-64 object-cover">
                </div>
                <div class="p-4">
                    <div class="mb-2">
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                            {{ $book->category->name }}
                        </span>
                    </div>
                    <h3 class="font-semibold text-lg text-gray-900 mb-2 line-clamp-2">{{ $book->title }}</h3>
                    @if($book->author)
                        <p class="text-gray-600 text-sm mb-2">par {{ $book->author }}</p>
                    @endif
                    @if($book->pages)
                        <p class="text-gray-500 text-xs mb-3">{{ $book->pages }} pages</p>
                    @endif
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $book->description }}</p>
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-bold text-blue-600">
                                {{ number_format($book->donation_amount, 0, ',', ' ') }} FCFA
                            </span>
                            @if($book->stock <= 5)
                                <p class="text-red-500 text-xs">{{ $book->stock }} restant(s)</p>
                            @endif
                        </div>
                        @if($book->is_available && $book->stock > 0)
                            <button onclick="addToCart({{ $book->id }})" 
                                    class="bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700 transition duration-200 text-sm">
                                Ajouter
                            </button>
                        @else
                            <span class="text-gray-400 text-sm">Indisponible</span>
                        @endif
                    </div>
                    
                    <a href="{{ route('article', $book) }}" 
                       class="block mt-3 text-center text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Voir les détails
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="text-gray-400 mb-4">
                    <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" 
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun livre trouvé</h3>
                <p class="text-gray-600">Aucun livre ne correspond à votre recherche.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($books->hasPages())
        <div class="mt-12 flex justify-center">
            {{ $books->links() }}
        </div>
    @endif
</div>
@endsection
