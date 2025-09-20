@extends('admin.dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- En-tête -->
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Détails de l'événement</h2>
            <a href="{{ route('admin.events.index') }}" class="flex items-center text-blue-600 hover:text-blue-800">
                <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
            </a>
        </div>

        <!-- Carte de détail -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <!-- Image (si existante) -->
            @if($event->image)
            <div class="h-64 overflow-hidden">
                <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}"
                     class="w-full h-full object-cover">
            </div>
            @endif

            <!-- Contenu -->
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $event->title }}</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div class="flex items-start">
                        <i class="fas fa-calendar-day text-gray-500 mt-1 mr-3"></i>
                       <div>
    <p class="text-sm text-gray-500">Date</p>
    <p class="font-medium">
        {{ \Carbon\Carbon::parse($event->date)->format('d/m/Y H:i') }}
    </p>
</div>
                    </div>

                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-gray-500 mt-1 mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-500">Lieu</p>
                            <p class="font-medium">{{ $event->location ?? 'Non spécifié' }}</p>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <h4 class="text-sm font-medium text-gray-500 mb-1">Description</h4>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($event->description)) !!}
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex flex-wrap gap-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('admin.events.edit', $event->id) }}"
                       class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition flex items-center">
                        <i class="fas fa-edit mr-2"></i> Modifier
                    </a>

                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST"
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition flex items-center">
                            <i class="fas fa-trash mr-2"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .prose {
        line-height: 1.6;
    }
    .prose br {
        content: "";
        display: block;
        margin-bottom: 0.75em;
    }
</style>
@endsection
