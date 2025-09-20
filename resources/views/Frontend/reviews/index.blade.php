
@extends('Frontend.index') {{-- ou ton layout général --}}

@section('content')
<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-10">Avis des étudiants</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($reviews as $review)
                <div class="bg-white p-6 rounded shadow">
                    <div class="flex items-center mb-3">
                        <div class="w-10 h-10 rounded-full bg-blue-200 flex items-center justify-center text-white font-bold">
                            {{ strtoupper(substr($review->name, 0, 1)) }}
                        </div>
                        <div class="ml-3">
                            <h5 class="font-semibold">{{ $review->name }}</h5>
                            <p class="text-sm text-gray-500">{{ $review->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>
                    <p class="text-gray-700 mb-2">{{ $review->comment }}</p>
                    <div class="text-yellow-400">
                        @for($i = 0; $i < $review->rating; $i++)
                            ★
                        @endfor
                        @for($i = $review->rating; $i < 5; $i++)
                            ☆
                        @endfor
                    </div>
                </div>
            @empty
                <p class="text-center">Aucun avis pour le moment.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
