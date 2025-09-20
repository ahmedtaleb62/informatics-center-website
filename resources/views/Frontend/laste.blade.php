@extends('Frontend.index')


<!-- Formations -->
<section id="formations" class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Nos Formations en Présentiel</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($lastCourses as $course)
                <div class="course-card bg-white shadow-lg rounded-lg overflow-hidden">
                    <div class="relative">
                        <img src="{{ $course->image ? asset('storage/' . $course->image) : 'https://via.placeholder.com/600x300?text=Formation' }}"
                             alt="{{ $course->title }}"
                             class="w-full h-48 object-cover">
                        <div class="presentiel-badge absolute top-2 left-2 bg-blue-600 text-white text-xs px-2 py-1 rounded shadow">
                            <i class="fas fa-map-marker-alt mr-1"></i> Présentiel
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                {{ $course->category->name ?? 'Sans catégorie' }}
                            </span>
                            <span class="text-sm text-gray-500">
                                {{ $course->hours }}h •
                                @if($course->date_debut && $course->date_fin)
                                    {{ \Carbon\Carbon::parse($course->date_debut)->diffInWeeks($course->date_fin) }} semaines
                                @else
                                    Durée inconnue
                                @endif
                            </span>
                        </div>
                        <h3 class="text-xl font-bold mb-2">{{ $course->title }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($course->description, 80) }}</p>
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-lg">{{ number_format($course->price, 0, ',', ' ') }} MRU</span>
                            <a href="{{ route('show', $course->id) }}"
                               class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                                Détails <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p>Aucune formation disponible pour le moment.</p>
            @endforelse
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('courses') }}"
                class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300">
                Voir toutes nos formations
            </a>
        </div>
    </div>
</section>








<!-- Avis  -->

{{--
<section id="reviews" class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Ce que disent nos étudiants</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <div class="review-card bg-gray-50 p-6">
                <div class="flex items-center mb-4">
                    <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Étudiante"
                        class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <h4 class="font-bold">Fatima E.</h4>
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="text-gray-700 italic">"La formation en bureautique m'a permis de maîtriser Excel en seulement
                    4 semaines. Les formateurs sont très pédagogues et le cadre est agréable."</p>
                <div class="mt-4 text-sm text-gray-500">
                    Formation Bureautique Avancée • 2024
                </div>
            </div>




        </div>
    </div>
</section> --}}








@section('content')
@endsection
