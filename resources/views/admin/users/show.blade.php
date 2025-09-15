@extends('admin.layouts.app')

@section('title', 'Profil Utilisateur')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
            <p class="text-gray-600">Profil utilisateur complet</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn-primary">
                Modifier
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">
                Retour à la liste
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Informations principales -->
        <div class="lg:col-span-2">
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations personnelles</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Nom complet</h4>
                        <p class="text-sm text-gray-900">{{ $user->name }}</p>
                    </div>
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Adresse email</h4>
                        <p class="text-sm text-gray-900">{{ $user->email }}</p>
                    </div>
                    
                    @if($user->phone)
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Téléphone</h4>
                        <p class="text-sm text-gray-900">{{ $user->phone }}</p>
                    </div>
                    @endif
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Rôle</h4>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $user->role && $user->role->name === 'ADMIN' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $user->role ? $user->role->display_name : 'Aucun rôle' }}
                        </span>
                    </div>
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Statut</h4>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $user->is_active ? 'Actif' : 'Inactif' }}
                        </span>
                    </div>
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Inscription</h4>
                        <p class="text-sm text-gray-900">{{ $user->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Email vérifié</h4>
                        <p class="text-sm text-gray-900">
                            @if($user->email_verified_at)
                                {{ $user->email_verified_at->format('d/m/Y') }}
                            @else
                                <span class="text-red-600">Non vérifié</span>
                            @endif
                        </p>
                    </div>
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Dernière modification</h4>
                        <p class="text-sm text-gray-900">{{ $user->updated_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Historique des dons -->
            @if($user->donations->count() > 0)
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Historique des Dons ({{ $user->donations->count() }})
                </h3>
                
                <div class="space-y-4">
                    @foreach($user->donations->take(5) as $donation)
                        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                            <div>
                                <div class="font-medium text-gray-900">{{ $donation->reference }}</div>
                                <div class="text-sm text-gray-500">{{ $donation->created_at->format('d/m/Y') }}</div>
                                <div class="text-xs text-gray-400">{{ $donation->items->count() }} articles</div>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold text-blue-600">
                                    {{ number_format($donation->total_amount, 0, ',', ' ') }} FCFA
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    @if($donation->status === 'confirme') bg-green-100 text-green-800
                                    @elseif($donation->status === 'en_attente') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($donation->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                @if($user->donations->count() > 5)
                    <div class="mt-4 text-center">
                        <a href="{{ route('admin.donations.index', ['user_id' => $user->id]) }}" 
                           class="text-blue-600 hover:text-blue-800 text-sm">
                            Voir tous les dons ({{ $user->donations->count() }})
                        </a>
                    </div>
                @endif
            </div>
            @endif
        </div>

        <!-- Statistiques -->
        <div>
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistiques</h3>
                
                <div class="space-y-4">
                    <div>
                        <div class="text-2xl font-bold text-blue-600">{{ $user->donations->count() }}</div>
                        <div class="text-sm text-gray-500">Dons effectués</div>
                    </div>
                    
                    <div>
                        <div class="text-2xl font-bold text-green-600">
                            {{ number_format($user->donations->where('status', 'confirme')->sum('total_amount'), 0, ',', ' ') }}
                        </div>
                        <div class="text-sm text-gray-500">FCFA donnés (confirmés)</div>
                    </div>
                    
                    <div>
                        <div class="text-2xl font-bold text-yellow-600">
                            {{ $user->donations->where('status', 'en_attente')->count() }}
                        </div>
                        <div class="text-sm text-gray-500">Dons en attente</div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            @if($user->id !== auth()->id())
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
                <div class="space-y-3">
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
                          onsubmit="return confirm('Supprimer définitivement cet utilisateur et tous ses dons ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition duration-200">
                            Supprimer l'Utilisateur
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection