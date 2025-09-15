@extends('layouts.app')

@section('title', 'Uniformes - Librairie EURD Côte d\'Ivoire')
@section('description', 'Découvrez nos uniformes par groupe EURD : FJU, TFTEEN, EVG, Ouvriers, CALEB, EBI')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Uniformes par Groupe</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Trouvez l'uniforme correspondant à votre groupe dans l'Église Universelle du Royaume de Dieu
        </p>
    </div>

    <!-- Groupes -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($groups as $group)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
            <div class="p-6 text-center border-b" style="background-color: {{ $group->color }}20;">
                <div class="w-20 h-20 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-3xl font-bold"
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
                    <!-- Aperçu des uniformes -->
                    @if($group->articles->count() > 0)
                    <div class="grid grid-cols-3 gap-2 mb-4">
                        @foreach($group->articles->take(3) as $uniform)
                            <div class="aspect-square">
                                <img src="{{ $uniform->main_image }}" alt="{{ $uniform->title }}" 
                                     class="w-full h-full object-cover rounded">
                            </div>
                        @endforeach
                    </div>
                    @endif
                    
                    <div class="text-center mb-4">
                        <p class="text-gray-600 text-sm">{{ $group->articles->count() }} uniforme{{ $group->articles->count() > 1 ? 's' : '' }} disponible{{ $group->articles->count() > 1 ? 's' : '' }}</p>
                    </div>
                    
                    <a href="{{ route('group.uniforms', $group) }}" 
                       class="w-full bg-gray-900 text-white py-3 px-4 rounded-lg font-semibold hover:bg-gray-800 transition duration-200 block text-center">
                        Voir les Uniformes
                    </a>
                </div>
            @else
                <div class="p-6 text-center text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" 
                              d="M16 11V7a4 4 0 00-8 0v4M8 11v6h8v-6M8 11H6a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2h-2"></path>
                    </svg>
                    <p class="text-sm">Aucun uniforme disponible</p>
                    <p class="text-xs text-gray-400 mt-1">Revenez bientôt</p>
                </div>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endsection
