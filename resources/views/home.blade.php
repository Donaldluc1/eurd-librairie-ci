@extends('layouts.app')

@section('title', 'Accueil - Librairie EURD Côte d\'Ivoire')
@section('description', 'Découvrez les livres spirituels et uniformes de l\'Église Universelle du Royaume de Dieu en Côte d\'Ivoire')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-purple-700 text-white">
    <div class="max-w-7xl mx-auto px-4 py-16">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Bienvenue à la Librairie EURD
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-blue-100">
                Découvrez nos livres spirituels et uniformes pour tous les groupes de l'église
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('books') }}" 
                   class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
                    Découvrir les Livres
                </a>
                <a href="{{ route('uniforms') }}" 
                   class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition duration-300">
                    Voir les Uniformes
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Livres en vedette -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Livres en Vedette</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Enrichissez votre vie spirituelle avec notre sélection de livres inspirants
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredBooks as $book)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                    <div class="aspect-w-3 aspect-h-4">
                        <img src="{{ $book->main_image }}" alt="{{ $book->title }}" 
                             class="w-full h-64 object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="font-semibold text-lg text-gray-900 mb-2">{{ $book->title }}</h3>
                        @if($book->author)
                            <p class="text-gray-600 text-sm mb-2">par {{ $book->author }}</p>
                        @endif
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $book->description }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-bold text-blue-600">
                                {{ number_format($book->donation_amount, 0, ',', ' ') }} FCFA
                            </span>
                            <button onclick="addToCart({{ $book->id }})" 
                                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                Ajouter au Panier
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="text-center mt-8">
            <a href="{{ route('books') }}" 
               class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
                Voir Tous les Livres
            </a>
        </div>
    </div>
</section>

<!-- Uniformes par groupe -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Uniformes par Groupe</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Trouvez l'uniforme adapté à votre groupe dans l'église
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($groups as $group)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                    <div class="p-6 text-center border-b" style="background-color: {{ $group->color }}20;">
                        <div class="w-16 h-16 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold"
                             style="background-color: {{ $group->color }};">
                            {{ substr($group->name, 0, 1) }}
                        </div>
                        <h3 class="font-bold text-xl text-gray-900">{{ $group->name }}</h3>
                        <p class="text-gray-600 font-medium">{{ $group->full_name }}</p>
                        @if($group->description)
                            <p class="text-gray-500 text-sm mt-2">{{ $group->description }}</p>
                        @endif
                    </div>
                    
                    @if($group->articles->count() > 0)
                        <div class="p-6">
                            <div class="grid grid-cols-3 gap-2 mb-4">
                                @foreach($group->articles->take(3) as $uniform)
                                    <div class="aspect-square">
                                        <img src="{{ $uniform->main_image }}" alt="{{ $uniform->title }}" 
                                             class="w-full h-full object-cover rounded">
                                    </div>
                                @endforeach
                            </div>
                            <a href="{{ route('group.uniforms', $group) }}" 
                               class="w-full bg-gray-900 text-white py-2 px-4 rounded-lg font-semibold hover:bg-gray-800 transition duration-200 block text-center">
                                Voir les Uniformes ({{ $group->articles->count() }})
                            </a>
                        </div>
                    @else
                        <div class="p-6 text-center text-gray-500">
                            <p>Aucun uniforme disponible</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Section À propos -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">À propos de notre librairie</h2>
                <p class="text-gray-600 mb-4">
                    La librairie de l'Église Universelle du Royaume de Dieu en Côte d'Ivoire propose une large gamme de livres spirituels et d'uniformes pour tous les groupes de notre communauté.
                </p>
                <p class="text-gray-600 mb-6">
                    Chaque article est disponible en échange d'un don qui contribue au développement de nos activités spirituelles et communautaires.
                </p>
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span class="text-gray-700">Livres spirituels inspirants</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span class="text-gray-700">Uniformes pour tous les groupes</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span class="text-gray-700">Contribution aux œuvres de l'église</span>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="aspect-w-4 aspect-h-3">
                    <img src="https://placehold.co/500x400?text=EURD" alt="Intérieur de l'église" 
                         class="w-full h-96 object-cover rounded-lg shadow-lg">
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
