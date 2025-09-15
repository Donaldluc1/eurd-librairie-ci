@extends('admin.layouts.app')

@section('title', 'Gestion des Groupes')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Groupes de l'Église</h1>
            <p class="text-gray-600">Gestion des groupes EURD</p>
        </div>
        <a href="{{ route('admin.groups.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
            Nouveau Groupe
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($groups as $group)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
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
            
            <div class="p-6">
                <div class="flex items-center justify-between text-sm text-gray-600 mb-4">
                    <span>{{ $group->articles_count ?? 0 }} uniformes</span>
                    <div class="w-4 h-4 rounded-full" style="background-color: {{ $group->color }};"></div>
                </div>
                
                <div class="flex space-x-2">
                    <a href="{{ route('admin.groups.edit', $group) }}" 
                       class="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-200 text-sm">
                        Modifier
                    </a>
                    <form method="POST" action="{{ route('admin.groups.destroy', $group) }}" 
                          onsubmit="return confirm('Supprimer ce groupe ?')" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition duration-200 text-sm">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <div class="text-gray-400 mb-4">
                <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" 
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun groupe trouvé</h3>
            <p class="text-gray-600">Créez le premier groupe de l'église.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
