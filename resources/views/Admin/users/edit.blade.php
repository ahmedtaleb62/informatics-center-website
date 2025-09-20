
@extends('Admin.dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Modifier le professeur</h2>

        <form method="POST" action="{{ route('admin.professeurs.update', $professeur->id) }}">
            @csrf
            @method('PUT')

            <!-- Nom -->
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $professeur->name) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Téléphone -->
            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone *</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', $professeur->phone) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Rôle -->
            <div class="mb-4">
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Rôle *</label>
                <select id="role" name="role" required onchange="toggleMatiere(this.value)"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="professeur" {{ old('role', $professeur->role) == 'professeur' ? 'selected' : '' }}>Professeur</option>
                    <option value="etudiant" {{ old('role', $professeur->role) == 'etudiant' ? 'selected' : '' }}>Étudiant</option>
                    <option value="admin" {{ old('role', $professeur->role) == 'admin' ? 'selected' : '' }}>Administrateur</option>
                </select>
                @error('role')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Matière -->
            <div class="mb-6" id="matiereField" style="display: {{ old('role', $professeur->role) == 'professeur' ? 'block' : 'none' }};">
                <label for="matiere" class="block text-sm font-medium text-gray-700 mb-1">Matière enseignée</label>
                <input type="text" id="matiere" name="matiere" value="{{ old('matiere', $professeur->matiere) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('matiere')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between">
                <a href="{{ route('admin.professeurs.index') }}"
                   class="px-4 py-2 text-gray-600 hover:text-gray-800 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Retour
                </a>
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleMatiere(role) {
        const matiereField = document.getElementById('matiereField');
        if (role === 'professeur') {
            matiereField.style.display = 'block';
        } else {
            matiereField.style.display = 'none';
        }
    }
</script>
@endsection
