@extends('layouts.app')

@section('title', 'Panier - Librairie EURD Côte d\'Ivoire')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Mon Panier</h1>
    
    @if($cartItems->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Articles du panier -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    @foreach($cartItems as $item)
                        <div class="flex items-center p-6 border-b border-gray-200 last:border-b-0">
                            <div class="flex-shrink-0">
                                <img src="{{ $item->article->main_image }}" 
                                     alt="{{ $item->article->title }}" 
                                     class="w-20 h-20 object-cover rounded-lg">
                            </div>
                            
                            <div class="ml-4 flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $item->article->title }}</h3>
                                @if($item->article->group)
                                    <p class="text-sm text-gray-600">{{ $item->article->group->full_name }}</p>
                                @endif
                                @if($item->size)
                                    <p class="text-sm text-gray-600">Taille: {{ $item->size }}</p>
                                @endif
                                <p class="text-lg font-semibold text-blue-600 mt-1">
                                    {{ number_format($item->article->donation_amount, 0, ',', ' ') }} FCFA
                                </p>
                            </div>
                            
                            <div class="flex items-center space-x-4">
                                <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only">Quantité</label>
                                    <select name="quantity" onchange="this.form.submit()" 
                                            class="border border-gray-300 rounded-md px-3 py-2 text-sm">
                                        @for($i = 1; $i <= 10; $i++)
                                            <option value="{{ $i }}" {{ $item->quantity == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </form>
                                
                                <form method="POST" action="{{ route('cart.remove', $item) }}" 
                                      onsubmit="return confirm('Retirer cet article du panier ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="mt-4 flex justify-between">
                    <a href="{{ route('home') }}" 
                       class="text-blue-600 hover:text-blue-800 font-medium">
                        ← Continuer les dons
                    </a>
                    
                    <form method="POST" action="{{ route('cart.clear') }}" 
                          onsubmit="return confirm('Vider complètement le panier ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">
                            Vider le panier
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Résumé -->
            <div class="bg-white rounded-lg shadow-md p-6 h-fit">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Résumé</h3>
                
                <div class="space-y-3">
                    @foreach($cartItems as $item)
                        <div class="flex justify-between text-sm">
                            <span>{{ $item->article->title }} (x{{ $item->quantity }})</span>
                            <span>{{ number_format($item->quantity * $item->article->donation_amount, 0, ',', ' ') }} FCFA</span>
                        </div>
                    @endforeach
                </div>
                
                <div class="border-t border-gray-200 mt-4 pt-4">
                    <div class="flex justify-between text-lg font-semibold">
                        <span>Total du don</span>
                        <span class="text-blue-600">{{ number_format($totalAmount, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
                
                <a href="{{ route('donation.checkout') }}" 
                   class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 transition duration-200 mt-6 block text-center">
                    Procéder au Don
                </a>
                
                <p class="text-xs text-gray-500 mt-3 text-center">
                    En procédant, vous contribuez aux œuvres de l'église
                </p>
            </div>
        </div>
    @else
        <div class="text-center py-12">
            <div class="text-gray-400 mb-4">
                <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" 
                          d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 8H19"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Votre panier est vide</h3>
            <p class="text-gray-600 mb-6">Découvrez nos livres et uniformes</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('books') }}" 
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
                    Voir les Livres
                </a>
                <a href="{{ route('uniforms') }}" 
                   class="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-50 transition duration-200">
                    Voir les Uniformes
                </a>
            </div>
        </div>
    @endif
</div>
@endsection