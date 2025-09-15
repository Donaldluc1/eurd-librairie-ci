@extends('layouts.app')

@section('title', 'Validation du Don - Librairie EURD Côte d\'Ivoire')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Validation de votre Don</h1>
        <p class="text-gray-600">Vérifiez vos articles et renseignez vos coordonnées</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Résumé des articles -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Articles sélectionnés</h2>
                
                <div class="space-y-4">
                    @foreach($cartItems as $item)
                        <div class="flex items-center p-4 border border-gray-200 rounded-lg">
                            <div class="flex-shrink-0">
                                <img src="{{ $item->article->main_image }}" 
                                     alt="{{ $item->article->title }}" 
                                     class="w-16 h-16 object-cover rounded-lg">
                            </div>
                            
                            <div class="ml-4 flex-1">
                                <h3 class="font-medium text-gray-900">{{ $item->article->title }}</h3>
                                @if($item->article->group)
                                    <p class="text-sm text-gray-600">{{ $item->article->group->full_name }}</p>
                                @endif
                                @if($item->size)
                                    <p class="text-sm text-gray-600">Taille: {{ $item->size }}</p>
                                @endif
                                <div class="flex items-center space-x-4 mt-1 text-sm text-gray-500">
                                    <span>Quantité: {{ $item->quantity }}</span>
                                    <span>{{ number_format($item->article->donation_amount, 0, ',', ' ') }} FCFA/unité</span>
                                </div>
                            </div>
                            
                            <div class="text-right">
                                <div class="text-lg font-semibold text-blue-600">
                                    {{ number_format($item->quantity * $item->article->donation_amount, 0, ',', ' ') }} FCFA
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Formulaire de don -->
        <div>
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Informations du donateur</h2>
                
                <form method="POST" action="{{ route('donation.store') }}">
                    @csrf
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                            <input type="text" name="donor_name" 
                                   value="{{ old('donor_name', auth()->user()->name ?? '') }}" 
                                   class="form-input w-full" required>
                            @error('donor_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        @guest
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Adresse email</label>
                            <input type="email" name="donor_email" 
                                   value="{{ old('donor_email') }}" 
                                   class="form-input w-full">
                            @error('donor_email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Numéro de téléphone</label>
                            <input type="tel" name="donor_phone" 
                                   value="{{ old('donor_phone') }}" 
                                   class="form-input w-full"
                                   placeholder="+225 01 23 45 67 89">
                            @error('donor_phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                            <p class="text-yellow-800 text-sm">
                                <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                </svg>
                                Veuillez fournir au moins un email ou un numéro de téléphone pour le suivi de votre don.
                            </p>
                        </div>
                        @endguest
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="flex justify-between text-lg font-semibold mb-4">
                            <span>Total du don</span>
                            <span class="text-blue-600">{{ number_format($totalAmount, 0, ',', ' ') }} FCFA</span>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
                            Confirmer le Don
                        </button>
                    </div>
                </form>
            </div>

            <!-- Informations importantes -->
            <div class="bg-blue-50 rounded-lg p-4">
                <h3 class="font-semibold text-blue-900 mb-2">À propos des dons</h3>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li>• Chaque article est obtenu par don, non par vente</li>
                    <li>• Votre contribution soutient les œuvres de l'église</li>
                    <li>• Vous recevrez une confirmation par email/SMS</li>
                    <li>• Récupération à prévoir à l'église locale</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
