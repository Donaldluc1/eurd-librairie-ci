@extends('admin.layouts.app')

@section('title', 'Créer un Groupe')

@section('content')
<div class="max-w-2xl mx-auto py-6 px-4">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Créer un Groupe</h1>
        <p class="text-gray-600">Ajouter un nouveau groupe de l'église</p>
    </div>

    <form method="POST" action="{{ route('admin.groups.store') }}" class="bg-white shadow rounded-lg">
        @csrf
        
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium">Informations du groupe</h3>
        </div>

        <div class="p-6 space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nom du groupe *</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-input w-full" 
                       placeholder="Ex: FJU, TFTEEN..." required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-input w-full" 
                       placeholder="Ex: Force Jeune Universelle" required>
                @error('full_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="3" class="form-input w-full" 
                          placeholder="Description du groupe...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Couleur du groupe *</label>
                <div class="flex items-center space-x-4">
                    <input type="color" name="color" value="{{ old('color', '#3b82f6') }}" 
                           class="w-16 h-10 rounded border border-gray-300">
                    <input type="text" name="color_text" value="{{ old('color', '#3b82f6') }}" 
                           class="form-input flex-1" placeholder="#3b82f6">
                </div>
                @error('color')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
            <a href="{{ route('admin.groups.index') }}" class="btn-secondary">
                Annuler
            </a>
            <button type="submit" class="btn-primary">
                Créer le Groupe
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const colorPicker = document.querySelector('input[type="color"]');
    const colorText = document.querySelector('input[name="color_text"]');
    
    colorPicker.addEventListener('change', function() {
        colorText.value = this.value;
    });
    
    colorText.addEventListener('input', function() {
        if (/^#[0-9A-F]{6}$/i.test(this.value)) {
            colorPicker.value = this.value;
        }
    });
});
</script>
@endsection
