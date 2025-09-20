@extends('Admin.dashboard')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Détails du cours</h2>
                <a href="{{ route('admin.courses.index') }}" class="text-gray-600 hover:text-gray-900 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
                </a>
            </div>

            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <!-- Image du cours -->
                @if ($course->image)
                    <div class="h-64 overflow-hidden">
                        <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}"
                            class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Titre</h3>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $course->title }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Catégorie</h3>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $course->category->name ?? '-' }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Professeur</h3>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $course->professeur->name ?? '-' }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Statut</h3>
                            <p class="mt-1">
                                @if ($course->status === 'en_attente')
                                    <span
                                        class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i> En attente
                                    </span>
                                @elseif($course->status === 'encours')
                                    <span
                                        class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        <i class="fas fa-play-circle mr-1"></i> En cours
                                    </span>
                                @else
                                    <span
                                        class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        <i class="fas fa-check-circle mr-1"></i> Terminé
                                    </span>
                                @endif
                            </p>
                        </div>
                        <!-- Dans la section Dates -->
                        @if ($course->date_debut && $course->date_fin)
    @if (is_string($course->date_debut) && !is_numeric($course->date_debut))
        {{ \Carbon\Carbon::createFromFormat('Y-m-d', $course->date_debut)->format('d/m/Y') }} →
        {{ \Carbon\Carbon::createFromFormat('Y-m-d', $course->date_fin)->format('d/m/Y') }}
    @else
        {{ \Carbon\Carbon::parse($course->date_debut)->format('d/m/Y') }} →
        {{ \Carbon\Carbon::parse($course->date_fin)->format('d/m/Y') }}
    @endif
@else
    Dates non définies
@endif
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Durée</h3>
                            <p class="mt-1 text-gray-900">{{ $course->hours }} heures</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Prix</h3>
                            <p class="mt-1 text-gray-900">
                                {{ number_format($course->price, 2) }}
                                MRU</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Étudiants inscrits</h3>
                            <p class="mt-1 text-gray-900">{{ $course->registrations_count ?? 0 }}</p>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mt-6">
                        <h3 class="text-sm font-medium text-gray-500">Description</h3>
                        <div class="mt-2 p-4 bg-gray-50 rounded-lg">
                            {!! nl2br(e($course->description)) !!}
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-8 flex justify-end space-x-3">
                        <a href="{{ route('admin.courses.edit', $course->id) }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex items-center">
                            <i class="fas fa-edit mr-2"></i> Modifier
                        </a>
                        <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded flex items-center"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?')">
                                <i class="fas fa-trash-alt mr-2"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
