
@extends('Admin.dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md overflow-hidden">
        <!-- En-tête -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-white">Détails de la catégorie</h2>
                <a href="{{ route('admin.categories.index') }}" class="text-blue-200 hover:text-white">
                    <i class="fas fa-arrow-left mr-1"></i> Retour à la liste
                </a>
            </div>
        </div>

        <!-- Contenu -->
        <div class="p-6">
            <div class="flex flex-col md:flex-row gap-8">
                <!-- Icône/Card -->
                <div class="flex-shrink-0">
                    <div class="h-32 w-32 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-4xl shadow-inner">
                        <i class="fas fa-tag"></i>
                    </div>
                </div>

                <!-- Détails -->
                <div class="flex-1">
                    <div class="space-y-6">
                        <!-- Nom -->
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Nom de la catégorie</h3>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $category->name }}</p>
                        </div>

                        <!-- Description -->
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Description</h3>
                            <p class="mt-1 text-gray-700 whitespace-pre-line">{{ $category->description ?? 'Aucune description' }}</p>
                        </div>

                        <!-- Dates -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Date de création</h3>
                                <p class="mt-1 text-gray-700">{{ $category->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Dernière modification</h3>
                                <p class="mt-1 text-gray-700">{{ $category->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end space-x-3">
                <a href="{{ route('admin.categories.edit', $category->id) }}"
                   class="inline-flex items-center px-4 py-2 border border-blue-500 rounded-md text-blue-600 hover:text-white hover:bg-blue-500 transition-colors">
                    <i class="fas fa-edit mr-2"></i> Modifier
                </a>
                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-red-500 rounded-md text-red-600 hover:text-white hover:bg-red-500 transition-colors">
                        <i class="fas fa-trash-alt mr-2"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .whitespace-pre-line {
        white-space: pre-line;
    }
</style>
@endsection
