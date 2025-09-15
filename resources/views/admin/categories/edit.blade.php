@extends('admin.layouts.app')

@section('title', 'Modifier la Catégorie')

@section('content')
<div class="max-w-2xl mx-auto py-6 px-4">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Modifier la Catégorie</h1>
        <p class="text-gray-600">{{ $category->name }}</p>
    </div>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="bg-white shadow rounded-lg">
        @csrf
        @method('PATCH')
        
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium">Informations de la catégorie</h3>
        </div>

        <div class="p-6 space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-input w-full" required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Type *</label>
                <select name="type" class="form-input w-full" required>
                    <option value="">Sélectionner un type</option>
                    <option value="livre" {{ old('type', $category->type) === 'livre' ? 'selected' : '' }}>Livre</option>
                    <option value="uniforme" {{ old('type', $category->type) === 'uniforme' ? 'selected' : '' }}>Uniforme</option>
                </select>
                @error('type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="3" class="form-input w-full" placeholder="Description de la catégorie...">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
            <a href="{{ route('admin.categories.index') }}" class="btn-secondary">
                Annuler
            </a>
            <button type="submit" class="btn-primary">
                Mettre à Jour
            </button>
        </div>
    </form>
</div>
@endsection
