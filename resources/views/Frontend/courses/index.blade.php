@extends('Frontend.index')

@section('content')
<!-- Formations Section -->
<section id="formations" class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Nos Formations en Présentiel</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Découvrez nos formations disponibles et développez vos compétences</p>
        </div>

        <!-- Filtres -->
        <div class="mb-8 flex flex-wrap justify-center gap-4">
            <button class="filter-btn active px-4 py-2 rounded-full bg-blue-600 text-white" data-filter="all">Toutes</button>
            <button class="filter-btn px-4 py-2 rounded-full bg-white border border-blue-600 text-blue-600" data-filter="encours">En cours</button>
            <button class="filter-btn px-4 py-2 rounded-full bg-white border border-blue-600 text-blue-600" data-filter="en_attente">À venir</button>
            <button class="filter-btn px-4 py-2 rounded-full bg-white border border-blue-600 text-blue-600" data-filter="termine">Terminées</button>
        </div>

        <!-- Liste des formations -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($courses as $course)
            <div class="course-card bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all duration-300
                @if($course->status === 'termine') opacity-80 border-l-4 border-gray-400 @endif"
                data-status="{{ $course->status }}">

                <!-- Image du cours -->
                <div class="relative h-48 overflow-hidden">
                    @if($course->image)
                        <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}"
                             class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                    @else
                        <img src="https://images.unsplash.com/photo-1542626991-cbc4e32524cc?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80"
                             alt="Image par défaut" class="w-full h-full object-cover">
                    @endif

                    <!-- Badges -->
                    <div class="absolute top-3 left-3 flex flex-col space-y-2">
                        <span class="bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded-full flex items-center">
                            <i class="fas fa-map-marker-alt mr-1"></i> Présentiel
                        </span>

                        @if($course->status == 'en_attente')
                            <span class="bg-yellow-500 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                À venir
                            </span>
                        @elseif($course->status == 'encours')
                            <span class="bg-green-500 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                En cours
                            </span>
                        @else
                            <span class="bg-gray-500 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                Terminé
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Contenu du cours -->
                <div class="p-6">
                    <!-- Catégorie et durée -->
                    <div class="flex justify-between items-center mb-3">
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                            {{ $course->category->name ?? 'Non catégorisé' }}
                        </span>
                        <span class="text-sm text-gray-500">
                            <i class="far fa-clock mr-1"></i>
                            @if($course->date_debut && $course->date_fin)
                                {{ \Carbon\Carbon::parse($course->date_debut)->diffInWeeks($course->date_fin) }} semaines
                            @else
                                Durée variable
                            @endif
                        </span>
                    </div>

                    <!-- Titre et description -->
                    <h3 class="text-xl font-bold mb-2 text-gray-800">{{ $course->title }}</h3>
                    <p class="text-gray-600 mb-4 text-sm line-clamp-2">
                        {{ $course->description ?? 'Description non disponible' }}
                    </p>

                    <!-- Prix et CTA -->
                    <div class="pt-4 border-t border-gray-100">
                        @if($course->status === 'termine')
                            <div class="text-center py-2">
                                <span class="text-gray-500 text-sm">Formation terminée</span>
                            </div>
                        @else
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-lg text-blue-600">
                                    {{ number_format($course->price, 2) }} MRU
                                </span>
                                <div class="flex items-center space-x-2">
                                    @if($course->date_debut)
                                        <span class="text-xs text-gray-500 hidden sm:block">
                                            <i class="far fa-calendar-alt mr-1"></i>
                                            {{ \Carbon\Carbon::parse($course->date_debut)->format('d/m/Y') }}
                                        </span>
                                    @endif
                                    <a href="{{ route('show', $course->id) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium flex items-center text-sm">
                                        Détails <i class="fas fa-arrow-right ml-1 text-xs"></i>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12">
                <div class="text-gray-500 text-lg mb-4">Aucune formation disponible pour le moment</div>
                <a href="{{ route('contact') }}"
                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                    Contactez-nous pour plus d'informations
                </a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($courses->hasPages())
        <div class="mt-12 flex justify-center">
            {{ $courses->links() }}
        </div>
        @endif
    </div>
</section>

<!-- Script pour le filtrage -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const courseCards = document.querySelectorAll('.course-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Active le bouton sélectionné
            filterBtns.forEach(b => b.classList.remove('active', 'bg-blue-600', 'text-white'));
            filterBtns.forEach(b => b.classList.add('bg-white', 'border', 'border-blue-600', 'text-blue-600'));

            this.classList.add('active', 'bg-blue-600', 'text-white');
            this.classList.remove('bg-white', 'border', 'text-blue-600');

            const filter = this.dataset.filter;

            // Filtre les cartes
            courseCards.forEach(card => {
                if (filter === 'all') {
                    card.style.display = 'block';
                } else {
                    if (card.dataset.status === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                }
            });
        });
    });
});
</script>

<style>
    .course-card {
        transition: all 0.3s ease;
    }
    .course-card:hover {
        transform: translateY(-5px);
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .filter-btn {
        transition: all 0.3s ease;
    }
    .filter-btn:hover {
        transform: translateY(-2px);
    }
</style>
@endsection
