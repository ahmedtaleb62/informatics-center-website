@extends('Frontend.index')

@section('content')
<section class="py-16 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Header with back button -->
        <div class="mb-6">
            <a href="{{ route('events.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour aux événements
            </a>
        </div>

        <!-- Event header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span class="inline-block px-3 py-1 text-xs font-semibold text-blue-600 bg-blue-100 rounded-full mb-2">ÉVÉNEMENT</span>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $event->title }}</h1>
                    <div class="flex flex-wrap items-center gap-4 text-gray-600">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-day text-blue-500 mr-2"></i>
                            <span>{{ \Carbon\Carbon::parse($event->date)->isoFormat('dddd D MMMM YYYY') }}</span>
                        </div>
                        @if($event->location)
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                            <span>{{ $event->location }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="md:text-right">
                    <div class="text-sm text-gray-500 mb-1">Partager</div>
                    <div class="flex space-x-2">
                        <a href="#" class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Event image -->
        @if($event->image)
        <div class="mb-8 rounded-xl overflow-hidden shadow-lg">
            <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}"
                 class="w-full h-auto max-h-96 object-cover">
        </div>
        @endif

        <!-- Event content -->
        <div class="prose max-w-none">
            {!! nl2br(e($event->description)) !!}
        </div>

        <!-- Additional details -->
        <div class="mt-12 bg-blue-50 rounded-xl p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Informations pratiques</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-medium text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-clock text-blue-500 mr-2"></i>
                        Horaires
                    </h4>
                    <p class="text-gray-600">{{ $event->schedule ?? 'À déterminer' }}</p>
                </div>
                <div>
                    <h4 class="font-medium text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-ticket-alt text-blue-500 mr-2"></i>
                        Participation
                    </h4>
                    <p class="text-gray-600">{{ $event->participation ?? 'Ouvert à tous' }}</p>
                </div>
            </div>
        </div>

        <!-- CTA Button -->
        <div class="mt-12 text-center">
            <a href="#" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold rounded-lg shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-1">
                <i class="fas fa-ticket-alt mr-3"></i>
                S'inscrire à cet événement
            </a>
        </div>
    </div>
</section>
@endsection
