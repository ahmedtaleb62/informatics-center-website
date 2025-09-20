
@extends('etudiant.dashboard')

@section('content')






         <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Total des inscriptions -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-gray-100 text-gray-600 mr-4">
                <i class="fas fa-list-alt text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">Total des inscriptions</p>
                <p class="text-2xl font-bold">{{ $stats['total'] }}</p>
            </div>
        </div>
    </div>

    <!-- En attente -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                <i class="fas fa-clock text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">En attente</p>
                <p class="text-2xl font-bold">{{ $stats['en_attente'] }}</p>
            </div>
        </div>
    </div>

    <!-- Validées -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                <i class="fas fa-check-circle text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">Validées</p>
                <p class="text-2xl font-bold">{{ $stats['validee'] }}</p>
            </div>
        </div>
    </div>

    <!-- Rejetées -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                <i class="fas fa-times-circle text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">Rejetées</p>
                <p class="text-2xl font-bold">{{ $stats['rejetee'] }}</p>
            </div>
        </div>
    </div>
</div>








@endsection
