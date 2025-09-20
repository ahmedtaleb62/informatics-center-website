@extends('Frontend.index')

@section('content')
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-800 mb-3">Nos Événements</h1>
            <div class="w-20 h-1 bg-blue-600 mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($events as $key => $event)
            <div class="rounded-xl overflow-hidden shadow-md transition-all duration-300 hover:shadow-lg hover:-translate-y-1 {{ $key % 2 === 0 ? 'bg-white' : 'bg-gray-50' }}">
                <!-- Image -->
                <div class="h-48 overflow-hidden">
                    @if($event->image)
                    <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}"
                         class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                    @else
                    <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                         class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                    @endif
                </div>

                <!-- Content -->
                <div class="p-6">
                    <!-- Date Badge -->
                    <div class="flex justify-between items-center mb-3">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                            {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}
                        </span>
                        @if($event->location)
                        <span class="text-gray-600 text-sm flex items-center">
                            <i class="fas fa-map-marker-alt text-blue-500 mr-1"></i>
                            {{ Str::limit($event->location, 15) }}
                        </span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2">{{ $event->title }}</h3>

                    <!-- Description -->
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        {{ $event->excerpt ?? Str::limit($event->description, 120) }}
                    </p>

                    <!-- Footer -->
                    <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                        <a href="{{ route('events.show', $event->id) }}"
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                            Voir plus
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                        @if($event->registration_link)
                        <a href="{{ $event->registration_link }}"
                           class="px-3 py-1 bg-blue-600 text-white text-xs rounded-lg hover:bg-blue-700 transition-colors">
                            S'inscrire
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 py-12 text-center">
                <div class="inline-block p-8 bg-white rounded-xl shadow-sm max-w-md">
                    <svg class="h-16 w-16 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <h3 class="text-xl font-bold text-gray-700 mt-4 mb-2">Aucun événement disponible</h3>
                    <p class="text-gray-500">Revenez plus tard pour découvrir nos prochains événements.</p>
                </div>
            </div>
            @endforelse
        </div>

       
    </div>
</section>
@endsection
