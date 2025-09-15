@extends('admin.layouts.app')

@section('title', 'Détails du Don')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Don {{ $donation->reference }}</h1>
            <p class="text-gray-600">Détails complets du don</p>
        </div>
        <div class="flex space-x-3">
            @if($donation->status === 'en_attente')
                <form method="POST" action="{{ route('admin.donations.confirm', $donation) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700"
                            onclick="return confirm('Confirmer ce don ?')">
                        Confirmer le Don
                    </button>
                </form>
                
                <form method="POST" action="{{ route('admin.donations.cancel', $donation) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700"
                            onclick="return confirm('Annuler ce don ?')">
                        Annuler le Don
                    </button>
                </form>
            @endif
            
            <a href="{{ route('admin.donations.index') }}" class="btn-secondary">
                Retour à la liste
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Informations du don -->
        <div class="lg:col-span-2">
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations générales</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Référence</h4>
                        <p class="text-sm text-gray-900 font-mono">{{ $donation->reference }}</p>
                    </div>
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Statut</h4>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($donation->status === 'confirme') bg-green-100 text-green-800
                            @elseif($donation->status === 'en_attente') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
                            @if($donation->status === 'confirme') Confirmé
                            @elseif($donation->status === 'en_attente') En attente
                            @else Annulé @endif
                        </span>
                    </div>
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Donateur</h4>
                        <p class="text-sm text-gray-900">{{ $donation->donor_name }}</p>
                    </div>
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Contact</h4>
                        <div class="text-sm text-gray-900">
                            @if($donation->donor_email)
                                <div>{{ $donation->donor_email }}</div>
                            @endif
                            @if($donation->donor_phone)
                                <div>{{ $donation->donor_phone }}</div>
                            @endif
                        </div>
                    </div>
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Montant total</h4>
                        <p class="text-lg font-semibold text-blue-600">
                            {{ number_format($donation->total_amount, 0, ',', ' ') }} FCFA
                        </p>
                    </div>
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Date de création</h4>
                        <p class="text-sm text-gray-900">{{ $donation->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
                
                @if($donation->confirmed_at)
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Date de confirmation</h4>
                        <p class="text-sm text-gray-900">{{ $donation->confirmed_at->format('d/m/Y à H:i') }}</p>
                    </div>
                @endif
                
                @if($donation->notes)
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Notes</h4>
                        <p class="text-sm text-gray-900">{{ $donation->notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Articles du don -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Articles ({{ $donation->items->count() }})</h3>
                
                <div class="space-y-4">
                    @foreach($donation->items as $item)
                        <div class="flex items-center p-4 border border-gray-200 rounded-lg">
                            <div class="flex-shrink-0">
                                <img src="{{ $item->article->main_image }}" 
                                     alt="{{ $item->article->title }}" 
                                     class="w-16 h-16 object-cover rounded-lg">
                            </div>
                            
                            <div class="ml-4 flex-1">
                                <h4 class="font-medium text-gray-900">{{ $item->article->title }}</h4>
                                @if($item->article->group)
                                    <p class="text-sm text-gray-600">{{ $item->article->group->full_name }}</p>
                                @endif
                                @if($item->size)
                                    <p class="text-sm text-gray-600">Taille: {{ $item->size }}</p>
                                @endif
                                <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                    <span>Quantité: {{ $item->quantity }}</span>
                                    <span>{{ number_format($item->unit_donation_amount, 0, ',', ' ') }} FCFA/unité</span>
                                </div>
                            </div>
                            
                            <div class="text-right">
                                <div class="text-lg font-semibold text-blue-600">
                                    {{ number_format($item->total_amount, 0, ',', ' ') }} FCFA
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div>
            @if($donation->user)
                <div class="bg-white shadow rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Compte utilisateur</h3>
                    <div class="space-y-3">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Nom</h4>
                            <p class="text-sm text-gray-900">{{ $donation->user->name }}</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Email</h4>
                            <p class="text-sm text-gray-900">{{ $donation->user->email }}</p>
                        </div>
                        @if($donation->user->phone)
                            <div>
                                <h4 class="text-sm font-medium text-gray-500">Téléphone</h4>
                                <p class="text-sm text-gray-900">{{ $donation->user->phone }}</p>
                            </div>
                        @endif
                        <div>
                            <a href="{{ route('admin.users.show', $donation->user) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                Voir le profil complet
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
                <div class="space-y-3">
                    <button onclick="window.print()" class="w-full btn-secondary text-center">
                        Imprimer le don
                    </button>
                    
                    @if($donation->status !== 'annule')
                        <form method="POST" action="{{ route('admin.donations.destroy', $donation) }}" 
                              onsubmit="return confirm('Supprimer définitivement ce don ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition duration-200">
                                Supprimer le Don
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
