@extends('Admin.dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Gestion des Inscriptions</h2>
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded" role="alert">
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Formation</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Paiement</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Preuve</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($registrations as $r)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $r->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500">{{ $r->phone }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $r->course->title ?? '---' }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ ucfirst($r->payment_method) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($r->status === 'validee')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Validée
                                </span>
                            @else @if($r->status === 'rejete')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Réjetée
                                </span>

                                @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Réjetée
                                </span>
                            @endif
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($r->proof)
                                <a href="{{ asset('storage/' . $r->proof) }}" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline flex items-center justify-center">
                                    <i class="fas fa-file-invoice mr-1"></i> Voir
                                </a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-sm text-gray-500">{{ $r->created_at->format('d/m/Y H:i') }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ route('admin.registrations.show', $r->id) }}"
                                   class="p-2 rounded-full text-blue-600 hover:text-white hover:bg-blue-600 transition-colors duration-200"
                                   title="Voir détails">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if($r->status !== 'validee')
                                <form action="{{ route('admin.registrations.validate', $r->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit"
                                            class="p-2 rounded-full text-green-600 hover:text-white hover:bg-green-600 transition-colors duration-200"
                                            title="Valider"
                                            onclick="return confirm('Valider cette inscription ?')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                @endif

                                <form action="{{ route('admin.registrations.destroy', $r->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="p-2 rounded-full text-red-600 hover:text-white hover:bg-red-600 transition-colors duration-200"
                                            title="Supprimer"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette inscription ?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($registrations instanceof \Illuminate\Pagination\LengthAwarePaginator && $registrations->hasPages())
    <div class="mt-6 flex justify-center">
        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
            {{ $registrations->links() }}
        </nav>
    </div>
    @endif
</div>

<style>
    .pagination {
        display: flex;
        border-radius: 0.25rem;
    }
    .page-item {
        margin: 0;
    }
    .page-item:first-child .page-link {
        border-top-left-radius: 0.375rem;
        border-bottom-left-radius: 0.375rem;
    }
    .page-item:last-child .page-link {
        border-top-right-radius: 0.375rem;
        border-bottom-right-radius: 0.375rem;
    }
    .page-link {
        position: relative;
        display: block;
        padding: 0.5rem 0.75rem;
        margin-left: -1px;
        line-height: 1.25;
        color: #3b82f6;
        background-color: #fff;
        border: 1px solid #e5e7eb;
    }
    .page-item.active .page-link {
        z-index: 1;
        color: #fff;
        background-color: #3b82f6;
        border-color: #3b82f6;
    }
    .page-item.disabled .page-link {
        color: #9ca3af;
        pointer-events: none;
        background-color: #fff;
        border-color: #e5e7eb;
    }
    .page-link:hover {
        z-index: 2;
        color: #2563eb;
        background-color: #f3f4f6;
        border-color: #e5e7eb;
    }
</style>
@endsection
