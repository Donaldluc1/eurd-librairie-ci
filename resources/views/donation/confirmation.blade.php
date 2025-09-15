@extends('layouts.app')

@section('title', 'Confirmation de Don - Librairie EURD Côte d\'Ivoire')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Don enregistré avec succès !</h1>
        <p class="text-gray-600">Merci pour votre générosité et votre soutien à l'église</p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="border-b border-gray-200 pb-4 mb-6">
            <h2 class="text-xl font-semibold text-gray-900">Détails de votre don</h2>
            <p class="text-sm text-gray-500 mt-1">Référence: <span class="font-mono font-medium">{{ $donation->reference }}</span></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h3 class="font-medium text-gray-900 mb-2">Informations du donateur</h3>
                <div class="space-y-1 text-sm">
                    <p><span class="text-gray-500">Nom:</span> {{ $donation->donor_name }}</p>
                    @if($donation->donor_email)
                        <p><span class="text-gray-500">Email:</span> {{ $donation->donor_email }}</p>
                    @endif
                    @if($donation->donor_phone)
                        <p><span class="text-gray-500">Téléphone:</span> {{ $donation->donor_phone }}</p>
                    @endif
                </div>
            </div>

            <div>
                <h3 class="font-medium text-gray-900 mb-2">Statut du don</h3>
                <div class="space-y-1 text-sm">
                    <p>
                        <span class="text-gray-500">État:</span> 
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            En attente de validation
                        </span>
                    </p>
                    <p><span class="text-gray-500">Date:</span> {{ $donation->created_at->format('d/m/Y à H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 pt-4">
            <h3 class="font-medium text-gray-900 mb-4">Articles sélectionnés</h3>
            <div class="space-y-3">
                @foreach($donation->items as $item)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <img src="{{ $item->article->main_image }}" 
                                 alt="{{ $item->article->title }}" 
                                 class="w-12 h-12 object-cover rounded">
                            <div>
                                <h4 class="font-medium text-gray-900">{{ $item->article->title }}</h4>
                                <div class="text-sm text-gray-500">
                                    Quantité: {{ $item->quantity }}
                                    @if($item->size)
                                        • Taille: {{ $item->size }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-semibold text-gray-900">
                                {{ number_format($item->total_amount, 0, ',', ' ') }} FCFA
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ number_format($item->unit_donation_amount, 0, ',', ' ') }} FCFA/unité
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex justify-between items-center text-lg font-semibold">
                    <span>Total du don</span>
                    <span class="text-blue-600">{{ number_format($donation->total_amount, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-blue-50 rounded-lg p-6 mb-8">
        <h3 class="font-semibold text-blue-900 mb-3">Prochaines étapes</h3>
        <div class="space-y-2 text-sm text-blue-800">
            <div class="flex items-start space-x-2">
                <span class="w-5 h-5 bg-blue-200 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">1</span>
                <p>Votre don va être vérifié par nos équipes (sous 24h généralement)</p>
            </div>
            <div class="flex items-start space-x-2">
                <span class="w-5 h-5 bg-blue-200 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">2</span>
                <p>Vous recevrez une confirmation par email ou SMS une fois validé</p>
            </div>
            <div class="flex items-start space-x-2">
                <span class="w-5 h-5 bg-blue-200 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">3</span>
                <p>Vous pourrez récupérer vos articles auprès de votre église locale</p>
            </div>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('home') }}" 
           class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
            Retourner à l'accueil
        </a>
    </div>
</div>

<script>
// Imprimer automatiquement la confirmation (optionnel)
// window.addEventListener('load', function() {
//     window.print();
// });
</script>
@endsection