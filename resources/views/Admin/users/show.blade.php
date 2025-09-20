
@extends('Admin.dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white shadow-md rounded-lg overflow-hidden">
        <div class="bg-blue-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">Détails du professeur</h2>
        </div>

        <div class="p-6">
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-gray-800">{{ $professeur->name }}</h3>
                <p class="text-sm text-gray-500">ID: {{ $professeur->id }}</p>
            </div>

            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-500">Téléphone</p>
                    <p class="font-medium">{{ $professeur->phone }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Rôle</p>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                        {{ $professeur->role == 'professeur' ? 'bg-green-100 text-green-800' :
                           ($professeur->role == 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800') }}">
                        {{ ucfirst($professeur->role) }}
                    </span>
                </div>

                @if($professeur->role == 'professeur' && $professeur->matiere)
                <div>
                    <p class="text-sm text-gray-500">Matière enseignée</p>
                    <p class="font-medium">{{ $professeur->matiere }}</p>
                </div>
                @endif

                <div>
                    <p class="text-sm text-gray-500">Date de création</p>
                    <p class="font-medium">{{ $professeur->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200 flex justify-between">
                <a href="{{ route('admin.professeurs.index') }}"
                   class="px-4 py-2 text-gray-600 hover:text-gray-800 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Retour
                </a>

                <div class="flex space-x-2">
                    <a href="{{ route('admin.professeurs.edit', $professeur->id) }}"
                       class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 flex items-center">
                        <i class="fas fa-edit mr-2"></i> Modifier
                    </a>

                    <form action="{{ route('admin.professeurs.destroy', $professeur->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 flex items-center"
                                onclick="return confirm('Confirmer la suppression ?')">
                            <i class="fas fa-trash mr-2"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
