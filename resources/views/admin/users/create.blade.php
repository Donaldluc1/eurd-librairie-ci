@extends('admin.layouts.app')

@section('title', 'Créer un Utilisateur')

@section('content')
<div class="max-w-2xl mx-auto py-6 px-4">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Créer un Utilisateur</h1>
        <p class="text-gray-600">Ajouter un nouveau compte utilisateur</p>
    </div>

    <form method="POST" action="{{ route('admin.users.store') }}" class="bg-white shadow rounded-lg">
        @csrf
        
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium">Informations utilisateur</h3>
        </div>

        <div class="p-6 space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-input w-full" required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Adresse email *</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-input w-full" required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Numéro de téléphone</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" class="form-input w-full" 
                       placeholder="+225 01 23 45 67 89">
                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Rôle *</label>
                <select name="role_id" class="form-input w-full" required>
                    <option value="">Sélectionner un rôle</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                            {{ $role->display_name }}
                            @if($role->description)
                                - {{ $role->description }}
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('role_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mot de passe *</label>
                    <input type="password" name="password" class="form-input w-full" required>
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirmer le mot de passe *</label>
                    <input type="password" name="password_confirmation" class="form-input w-full" required>
                </div>
            </div>

            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm font-medium text-gray-700">Compte actif</span>
                </label>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">
                Annuler
            </a>
            <button type="submit" class="btn-primary">
                Créer l'Utilisateur
            </button>
        </div>
    </form>
</div>
@endsection
