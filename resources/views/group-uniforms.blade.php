@extends('layouts.app')

@section('title', 'Uniformes ' . $group->name . ' - Librairie EURD Côte d\'Ivoire')
@section('description', 'Découvrez tous les uniformes du groupe ' . $group->full_name)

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
                    <a href="{{ route('uniforms') }}" class="ml-1 text-gray-700 hover:text-blue-600">Uniformes</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 text-gray-500">{{ $group->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- En-tête du groupe -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8" style="background: linear-gradient(135deg, {{ $group->color }}20 0%, {{ $group->color }}10 100%);">
        <div class="flex items-center space-x-6">
            <div class="w-20 h-20 rounded-full flex items-center justify-center text-white text-3xl font-bold"
                 style="background-color: {{ $group->color }};">
                {{ substr($group->name, 0, 1) }}
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $group->name }}</h1>
                <p class="text-xl text-gray-700 font-medium">{{ $group->full_name }}</p>
                @if($group->description)
                    <p class="text-gray-600 mt-2">{{ $group->description }}</p>
                @endif
                <p class="text-sm text-gray-500 mt-2">{{ $uniforms->total() }} uniforme{{ $uniforms->total() > 1 ? 's' : '' }} disponible{{ $uniforms->total() > 1 ? 's' : '' }}</p>
            </div>
        </div>
    </div>

    <!-- Liste des uniformes -->
    @if($uniforms->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($uniforms as $uniform)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                <div class="aspect-w-3 aspect-h-4">
                    <img src="{{ $uniform->main_image }}" alt="{{ $uniform->title }}" 
                         class="w-full h-64 object-cover">
                </div>
                <div class="p-4">
                    <div class="mb-2">
                        <span class="inline-block bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">
                            {{ $uniform->category->name }}
                        </span>
                    </div>
                    <h3 class="font-semibold text-lg text-gray-900 mb-2 line-clamp-2">{{ $uniform->title }}</h3>
                    
                    @if($uniform->sizes)
                        <div class="mb-3">
                            <p class="text-xs text-gray-500 mb-1">Tailles disponibles:</p>
                            <div class="flex flex-wrap gap-1">
                                @foreach($uniform->sizes as $size)
                                    <span class="text-xs bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded">{{ $size }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $uniform->description }}</p>
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-bold text-blue-600">
                                {{ number_format($uniform->donation_amount, 0, ',', ' ') }} FCFA
                            </span>
                            @if($uniform->stock <= 5)
                                <p class="text-red-500 text-xs">{{ $uniform->stock }} restant(s)</p>
                            @endif
                        </div>
                        @if($uniform->is_available && $uniform->stock > 0)
                            <button onclick="addToCart({{ $uniform->id }})" 
                                    class="bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700 transition duration-200 text-sm">
                                Ajouter
                            </button>
                        @else
                            <span class="text-gray-400 text-sm">Indisponible</span>
                        @endif
                    </div>
                    
                    <a href="{{ route('article', $uniform) }}" 
                       class="block mt-3 text-center text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Voir les détails
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($uniforms->hasPages())
        <div class="mt-12 flex justify-center">
            {{ $uniforms->links() }}
        </div>
    @endif

    @else
    <div class="text-center py-12">
        <div class="text-gray-400 mb-4">
            <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" 
                      d="M16 11V7a4 4 0 00-8 0v4M8 11v6h8v-6M8 11H6a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2h-2"></path>
            </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun uniforme disponible</h3>
        <p class="text-gray-600 mb-6">Aucun uniforme n'est disponible pour le groupe {{ $group->name }} pour le moment.</p>
        <a href="{{ route('uniforms') }}" 
           class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
            Voir les autres groupes
        </a>
    </div>
    @endif
</div>
@endsection
