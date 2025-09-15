@extends('admin.layouts.app')

@section('title', 'Modifier l\'Article')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Modifier l'Article</h1>
        <p class="text-gray-600">{{ $article->title }}</p>
    </div>

    <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" class="bg-white shadow rounded-lg">
        @csrf
        @method('PATCH')
        
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium">Informations générales</h3>
        </div>

        <div class="p-6 space-y-6">
            <!-- Type d'article -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Type d'article *</label>
                <select name="type" id="article_type" class="form-input w-full" required onchange="toggleFields()">
                    <option value="">Sélectionner le type</option>
                    <option value="livre" {{ old('type', $article->type) === 'livre' ? 'selected' : '' }}>Livre</option>
                    <option value="uniforme" {{ old('type', $article->type) === 'uniforme' ? 'selected' : '' }}>Uniforme</option>
                </select>
                @error('type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Titre -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Titre *</label>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" class="form-input w-full" required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="4" class="form-input w-full">{{ old('description', $article->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catégorie -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie *</label>
                <select name="category_id" class="form-input w-full" required>
                    <option value="">Sélectionner une catégorie</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }} ({{ ucfirst($category->type) }})
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Groupe (pour uniformes) -->
            <div id="group_field">
                <label class="block text-sm font-medium text-gray-700 mb-2">Groupe de l'église *</label>
                <select name="group_id" class="form-input w-full">
                    <option value="">Sélectionner un groupe</option>
                    @foreach($groups as $group)
                        <option value="{{ $group->id }}" {{ old('group_id', $article->group_id) == $group->id ? 'selected' : '' }}>
                            {{ $group->name }} - {{ $group->full_name }}
                        </option>
                    @endforeach
                </select>
                @error('group_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Montant du don -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Montant du don (FCFA) *</label>
                    <input type="number" name="donation_amount" value="{{ old('donation_amount', $article->donation_amount) }}" min="0" class="form-input w-full" required>
                    @error('donation_amount')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stock *</label>
                    <input type="number" name="stock" value="{{ old('stock', $article->stock) }}" min="0" class="form-input w-full" required>
                    @error('stock')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Image actuelle et nouvelle -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Image</label>
                @if($article->image)
                    <div class="mb-3">
                        <p class="text-sm text-gray-600 mb-2">Image actuelle :</p>
                        <img src="{{ Storage::url($article->image) }}" alt="{{ $article->title }}" class="w-32 h-32 object-cover rounded-lg">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" class="form-input w-full">
                <p class="text-sm text-gray-500 mt-1">Laisser vide pour conserver l'image actuelle</p>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Champs spécifiques aux livres -->
            <div id="book_fields">
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-md font-medium text-gray-900 mb-4">Informations du livre</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Auteur</label>
                            <input type="text" name="author" value="{{ old('author', $article->author) }}" class="form-input w-full">
                            @error('author')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">ISBN</label>
                            <input type="text" name="isbn" value="{{ old('isbn', $article->isbn) }}" class="form-input w-full">
                            @error('isbn')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nombre de pages</label>
                            <input type="number" name="pages" value="{{ old('pages', $article->pages) }}" min="1" class="form-input w-full">
                            @error('pages')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Champs spécifiques aux uniformes -->
            <div id="uniform_fields">
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-md font-medium text-gray-900 mb-4">Informations de l'uniforme</h4>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tailles disponibles</label>
                        <div class="grid grid-cols-4 md:grid-cols-8 gap-2">
                            @php
                                $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '36', '38', '40', '42', '44', '46', '48', '50'];
                                $articleSizes = old('sizes', $article->sizes ?? []);
                            @endphp
                            @foreach($sizes as $size)
                                <label class="flex items-center">
                                    <input type="checkbox" name="sizes[]" value="{{ $size }}" 
                                           {{ in_array($size, $articleSizes) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm">{{ $size }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('sizes')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Statut -->
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_available" value="1" {{ old('is_available', $article->is_available) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm font-medium text-gray-700">Article disponible</span>
                </label>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
            <a href="{{ route('admin.articles.index') }}" class="btn-secondary">
                Annuler
            </a>
            <button type="submit" class="btn-primary">
                Mettre à Jour
            </button>
        </div>
    </form>
</div>

<script>
function toggleFields() {
    const type = document.getElementById('article_type').value;
    const groupField = document.getElementById('group_field');
    const bookFields = document.getElementById('book_fields');
    const uniformFields = document.getElementById('uniform_fields');
    const groupSelect = document.querySelector('select[name="group_id"]');

    if (type === 'livre') {
        groupField.style.display = 'none';
        bookFields.style.display = 'block';
        uniformFields.style.display = 'none';
        groupSelect.removeAttribute('required');
    } else if (type === 'uniforme') {
        groupField.style.display = 'block';
        bookFields.style.display = 'none';
        uniformFields.style.display = 'block';
        groupSelect.setAttribute('required', 'required');
    } else {
        groupField.style.display = 'none';
        bookFields.style.display = 'none';
        uniformFields.style.display = 'none';
        groupSelect.removeAttribute('required');
    }
}

// Initialiser au chargement
document.addEventListener('DOMContentLoaded', function() {
    toggleFields();
});
</script>
@endsection
