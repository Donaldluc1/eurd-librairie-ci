@extends('admin.layouts.app')

@section('title', 'Gestion des Dons')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Dons</h1>
            <p class="text-gray-600">Gestion des dons reçus</p>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white p-4 rounded-lg shadow mb-6">
        <form method="GET" class="flex flex-wrap gap-4">
            <select name="status" class="border border-gray-300 rounded-md px-3 py-2">
                <option value="">Tous les statuts</option>
                <option value="en_attente" {{ request('status') === 'en_attente' ? 'selected' : '' }}>En attente</option>
                <option value="confirme" {{ request('status') === 'confirme' ? 'selected' : '' }}>Confirmé</option>
                <option value="annule" {{ request('status') === 'annule' ? 'selected' : '' }}>Annulé</option>
            </select>
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Rechercher (référence, nom, email...)" 
                   class="border border-gray-300 rounded-md px-3 py-2 flex-1 min-w-64">
            <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md">
                Filtrer
            </button>
        </form>
    </div>

    <!-- Liste des dons -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Référence</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Donateur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($donations as $donation)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $donation->reference }}</div>
                        @if($donation->user)
                            <div class="text-xs text-gray-500">Utilisateur connecté</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $donation->donor_name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-500">
                            @if($donation->donor_email)
                                <div>{{ $donation->donor_email }}</div>
                            @endif
                            @if($donation->donor_phone)
                                <div>{{ $donation->donor_phone }}</div>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-blue-600">
                        {{ number_format($donation->total_amount, 0, ',', ' ') }} FCFA
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($donation->status === 'confirme') bg-green-100 text-green-800
                            @elseif($donation->status === 'en_attente') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
                            @if($donation->status === 'confirme') Confirmé
                            @elseif($donation->status === 'en_attente') En attente
                            @else Annulé @endif
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <div>{{ $donation->created_at->format('d/m/Y') }}</div>
                        <div class="text-xs">{{ $donation->created_at->format('H:i') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.donations.show', $donation) }}" 
                               class="text-indigo-600 hover:text-indigo-900">Voir</a>
                            
                            @if($donation->status === 'en_attente')
                                <form method="POST" action="{{ route('admin.donations.confirm', $donation) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-green-600 hover:text-green-900"
                                            onclick="return confirm('Confirmer ce don ?')">
                                        Confirmer
                                    </button>
                                </form>
                                
                                <form method="POST" action="{{ route('admin.donations.cancel', $donation) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                            onclick="return confirm('Annuler ce don ?')">
                                        Annuler
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">Aucun don trouvé</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $donations->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
