@extends('Admin.dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Détails de l'inscription</h2>
        <a href="{{ route('admin.registrations.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
        </a>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden border border-gray-200">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Étudiant</h3>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $registration->name }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Téléphone</h3>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $registration->phone }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Formation</h3>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $registration->course->title ?? '---' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Méthode de paiement</h3>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ ucfirst($registration->payment_method) }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Date d'inscription</h3>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $registration->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Statut</h3>
                    <p class="mt-1">
                        @if($registration->status === 'validee')
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i> Validée
                            </span>
                        @elseif($registration->status === 'rejetee')
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-1"></i> Rejetée
                            </span>
                        @else
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock mr-1"></i> En attente
                            </span>
                        @endif
                    </p>
                </div>
            </div>

            @if($registration->proof)
            <div class="mb-6">
                <h3 class="text-sm font-medium text-gray-500 mb-2">Preuve de paiement</h3>
                <a href="{{ asset('storage/' . $registration->proof) }}" target="_blank" class="inline-block">
                    <div class="border border-gray-200 rounded-lg p-2 hover:border-blue-400 transition duration-200">
                        <img src="{{ asset('storage/' . $registration->proof) }}" alt="Preuve de paiement" class="max-w-full h-auto max-h-64 rounded">
                    </div>
                    <p class="mt-2 text-sm text-blue-600 hover:text-blue-800">
                        <i class="fas fa-external-link-alt mr-1"></i> Ouvrir en grand
                    </p>
                </a>
            </div>
            @endif

            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Modifier le statut</h3>
                <form action="{{ route('admin.registrations.validate', $registration->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2">
                            <select name="status" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md" required>
                                <option value="en_attente" {{ $registration->status === 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="validee" {{ $registration->status === 'validee' ? 'selected' : '' }}>Validée</option>
                                <option value="rejetee" {{ $registration->status === 'rejetee' ? 'selected' : '' }}>Rejetée</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                                <i class="fas fa-save mr-2"></i> Mettre à jour
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
