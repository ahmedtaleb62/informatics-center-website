@extends('Admin.dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-md overflow-hidden">
        <!-- En-tête -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-white">Modifier la catégorie</h2>
                <a href="{{ route('admin.categories.index') }}" class="text-blue-200 hover:text-white">
                    <i class="fas fa-arrow-left mr-1"></i> Retour
                </a>
            </div>
        </div>

        <!-- Formulaire -->
        <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" class="p-6">
            @csrf
            @method('PUT')

            <!-- Champ Nom -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nom de la catégorie <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-tag text-gray-400"></i>
                    </div>
                    <input type="text" id="name" name="name" required value="{{ old('name', $category->name) }}"
                           class="pl-10 block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                           placeholder="Ex: Informatique">
                </div>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Champ Description -->
            <div class="mb-8">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 pt-3 flex items-start pointer-events-none">
                        <i class="fas fa-align-left text-gray-400"></i>
                    </div>
                    <textarea id="description" name="description" rows="4"
                              class="pl-10 block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                              placeholder="Décrivez cette catégorie...">{{ old('description', $category->description) }}</textarea>
                </div>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Boutons -->
            <div class="flex justify-between border-t pt-6">
                <button type="button" onclick="window.location.href='{{ route('admin.categories.index') }}'"
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 transition duration-200">
                    Annuler
                </button>
                <div class="flex space-x-3">
                    <button type="reset"
                            class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition duration-200">
                        Réinitialiser
                    </button>
                    <button type="submit"
                            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-sm transition duration-200 flex items-center">
                        <i class="fas fa-save mr-2"></i> Mettre à jour
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Script pour améliorer l'expérience -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Focus automatique sur le premier champ
        document.getElementById('name').focus();

        // Animation des champs au focus
        const inputs = document.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.querySelector('i').classList.add('text-blue-500');
            });
            input.addEventListener('blur', function() {
                this.parentElement.querySelector('i').classList.remove('text-blue-500');
            });
        });
    });
</script>
@endsection
