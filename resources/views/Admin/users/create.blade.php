@extends('Admin.dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Ajouter un utilisateur</h2>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.professeurs.store') }}">
            @csrf

            <!-- Nom -->
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
                <input type="text" id="name" name="name" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Nom et prénom">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Téléphone -->
            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone *</label>
                <input type="tel" id="phone" name="phone" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Numéro de téléphone">
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Code secret -->
            <div class="mb-4">
                <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Code secret *</label>
                <input type="password" id="code" name="code" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Mot de passe temporaire">
                @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Rôle -->
            <div class="mb-4">
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Rôle *</label>
                <select id="role" name="role" required onchange="toggleMatiere(this.value)"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="professeur">Professeur</option>
                    <option value="etudiant">Étudiant</option>
                    <option value="admin">Administrateur</option>
                </select>
                @error('role')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Matière (conditionnel) -->
            <div class="mb-6 hidden" id="matiereField">
                <label for="matiere" class="block text-sm font-medium text-gray-700 mb-1">Matière enseignée</label>
                <input type="text" id="matiere" name="matiere"
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Ex: Mathématiques, Physique...">
                @error('matiere')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bouton de soumission -->
            <div class="flex justify-end">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleMatiere(role) {
        const matiereField = document.getElementById('matiereField');
        if (role === 'professeur') {
            matiereField.classList.remove('hidden');
            document.getElementById('matiere').required = true;
        } else {
            matiereField.classList.add('hidden');
            document.getElementById('matiere').required = false;
        }
    }

    // Initialiser l'état au chargement
    document.addEventListener('DOMContentLoaded', function() {
        toggleMatiere(document.getElementById('role').value);
    });
</script>
@endsection
