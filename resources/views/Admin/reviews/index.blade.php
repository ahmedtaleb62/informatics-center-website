
@extends('admin.dashboard')

@section('content')
<div class="container">
    <h2 class="mb-4">Avis reçus</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Note</th>
                <th>Commentaire</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reviews as $review)
                <tr>
                    <td>{{ $review->name }}</td>
                    <td>
                        @for($i = 0; $i < $review->rating; $i++) ★ @endfor
                        @for($i = $review->rating; $i < 5; $i++) ☆ @endfor
                    </td>
                    <td>{{ $review->comment }}</td>
                    <td>{{ $review->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Supprimer cet avis ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Aucun avis trouvé.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $reviews->links() }}
    </div>
</div>
@endsection
