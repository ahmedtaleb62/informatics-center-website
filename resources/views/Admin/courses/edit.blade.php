@extends('Admin.dashboard')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Modifier le cours</h2>
                <a href="{{ route('admin.courses.index') }}" class="text-gray-600 hover:text-gray-900 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
                </a>
            </div>

            <form method="POST" action="{{ route('admin.courses.update', $course->id) }}" enctype="multipart/form-data"
                class="bg-white shadow-md rounded-lg p-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Titre -->
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Titre</label>
                        <input type="text" name="title" value="{{ old('title', $course->title) }}"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            required>
                    </div>

                    <!-- Catégorie -->
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Catégorie</label>
                        <select name="category_id"
                            class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ $course->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Professeur -->
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Professeur</label>
                        <select name="user_id"
                            class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            required>
                            @foreach ($professeurs as $prof)
                                <option value="{{ $prof->id }}" {{ $course->user_id == $prof->id ? 'selected' : '' }}>
                                    {{ $prof->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Statut -->
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Statut</label>
                        <select name="status"
                            class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="en_attente" {{ $course->status == 'en_attente' ? 'selected' : '' }}>En attente
                            </option>
                            <option value="encours" {{ $course->status == 'encours' ? 'selected' : '' }}>En cours</option>
                            <option value="fin" {{ $course->status == 'fin' ? 'selected' : '' }}>Terminé</option>
                        </select>
                    </div>

                    <!-- Dates et Durée -->
                    <!-- Dans la section Dates et Durée -->
                    <input type="date" name="date_debut"
                        value="{{ old('date_debut', $course->date_debut ? \Carbon\Carbon::createFromFormat('Y-m-d', $course->date_debut)->format('Y-m-d') : '') }}"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">

                    <input type="date" name="date_fin"
                        value="{{ old('date_fin', $course->date_fin ? (is_string($course->date_fin) ? $course->date_fin : $course->date_fin->format('Y-m-d')) : '') }}"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">

                    

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Heures</label>
                        <input type="number" name="hours" value="{{ old('hours', $course->hours) }}"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Prix (DH)</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $course->price) }}"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>

                    <!-- Image -->
                    <div class="mb-4 md:col-span-2">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Image</label>
                        @if ($course->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $course->image) }}" alt="Image actuelle"
                                    class="h-32 rounded">
                            </div>
                        @endif
                        <input type="file" name="image"
                            class="block w-full text-sm text-gray-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-md file:border-0
                        file:text-sm file:font-semibold
                        file:bg-blue-50 file:text-blue-700
                        hover:file:bg-blue-100">
                    </div>

                    <!-- Description -->
                    <div class="mb-4 md:col-span-2">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                        <textarea name="description" rows="4"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('description', $course->description) }}</textarea>
                    </div>
                </div>

                <div class="flex items-center justify-between mt-6">
                    <a href="{{ route('admin.courses.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Annuler
                    </a>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline flex items-center">
                        <i class="fas fa-save mr-2"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
