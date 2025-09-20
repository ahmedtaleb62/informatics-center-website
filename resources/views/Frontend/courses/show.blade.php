@extends('Frontend.index')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <!-- Breadcrumb -->
            <nav class="flex mb-8" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('index') }}"
                            class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                            <i class="fas fa-home mr-2"></i>
                            Accueil
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href=""
                                class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Formations</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ $course->title }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Contenu principal -->
                <div class="lg:w-2/3">
                    <!-- En-tête -->
                    <div class="bg-white rounded-xl shadow-md overflow-hidden mb-8">
                        <div class="relative">
                            @if ($course->image)
                                <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}"
                                    class="w-full h-64 object-cover">
                            @else
                                <img src="https://images.unsplash.com/photo-1542626991-cbc4e32524cc?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                                    alt="{{ $course->title }}" class="w-full h-64 object-cover">
                            @endif
                            <div class="absolute top-4 left-4">
                                @if ($course->status == 'en_attente')
                                    <span
                                        class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-3 py-1 rounded-full">À
                                        venir</span>
                                @elseif($course->status == 'encours')
                                    <span
                                        class="bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full">En
                                        cours</span>
                                @endif
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $course->title }}</h1>
                                    <div class="flex items-center text-gray-600 mb-4">
                                        <i class="fas fa-tag mr-2"></i>
                                        <span>{{ $course->category->name }}</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-3xl font-bold text-blue-600">{{ number_format($course->price, 2) }}
                                        DH</span>
                                    <p class="text-sm text-gray-500">TTC</p>
                                </div>
                            </div>

                            <div class="border-t border-gray-200 my-6"></div>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                                <div class="bg-gray-50 p-3 rounded-lg">
                                    <div class="text-gray-500 text-sm mb-1"><i class="far fa-clock mr-1"></i> Durée</div>
                                    <div class="font-medium">{{ $course->hours }} heures</div>
                                </div>
                                <div class="bg-gray-50 p-3 rounded-lg">
                                    <div class="text-gray-500 text-sm mb-1"><i class="far fa-calendar-alt mr-1"></i> Début
                                    </div>
                                    <div class="font-medium">
                                        @if ($course->date_debut)
                                            {{ \Carbon\Carbon::parse($course->date_debut)->format('d/m/Y') }}
                                        @else
                                            À définir
                                        @endif
                                    </div>
                                </div>
                                <div class="bg-gray-50 p-3 rounded-lg">
                                    <div class="text-gray-500 text-sm mb-1"><i class="far fa-calendar-check mr-1"></i> Fin
                                    </div>
                                    <div class="font-medium">
                                        @if ($course->date_fin)
                                            {{ \Carbon\Carbon::parse($course->date_fin)->format('d/m/Y') }}
                                        @else
                                            À définir
                                        @endif
                                    </div>
                                </div>
                                <div class="bg-gray-50 p-3 rounded-lg">
                                    <div class="text-gray-500 text-sm mb-1"><i class="fas fa-user-tie mr-1"></i> Formateur
                                    </div>
                                    <div class="font-medium">{{ $course->user->name }}</div>
                                </div>
                            </div>

                            <div class="prose max-w-none mb-6">
                                <h3 class="text-xl font-bold text-gray-800 mb-3">Description</h3>
                                {!! $course->description ?? '<p class="text-gray-500">Aucune description disponible</p>' !!}
                            </div>

                            <div class="flex flex-wrap gap-4">
                                @auth
                                    @if (auth()->user()->role === 'etudiant')
                                        <!-- Bouton d'inscription -->
                                        <button
                                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300 flex items-center"
                                            onclick="openModal()">
                                            <i class="fas fa-file-signature mr-2"></i> S'inscrire
                                        </button>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}"
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300 flex items-center">
                                        <i class="fas fa-sign-in-alt mr-2"></i> Se connecter pour s'inscrire
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:w-1/3">
                    <!-- Formateur -->
                    <div class="bg-white rounded-xl shadow-md overflow-hidden mb-8">
                        <div class="p-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-4">Votre formateur</h2>
                            <div class="flex items-center mb-4">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($course->user->name) }}&background=2563eb&color=fff"
                                    alt="{{ $course->user->name }}" class="w-16 h-16 rounded-full mr-4">
                                <div>
                                    <h3 class="font-bold">{{ $course->user->name }}</h3>
                                    <p class="text-gray-600 text-sm">Formateur certifié</p>
                                </div>
                            </div>
                            <p class="text-gray-700 mb-4">Avec plus de 10 ans d'expérience dans le domaine, votre formateur
                                vous accompagnera tout au long de cette formation.</p>
                            <button
                                class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded-lg transition duration-300">
                                <i class="fas fa-envelope mr-2"></i> Contacter le formateur
                            </button>
                        </div>
                    </div>

                    <!-- Formations similaires -->
                    @if ($relatedCourses->count() > 0)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden">
                            <div class="p-6">
                                <h2 class="text-xl font-bold text-gray-800 mb-4">Formations similaires</h2>
                                <div class="space-y-4">
                                    @foreach ($relatedCourses as $relatedCourse)
                                        <a href="{{ route('show', $relatedCourse->id) }}" class="flex group">
                                            <div class="flex-shrink-0 w-20 h-20">
                                                @if ($relatedCourse->image)
                                                    <img src="{{ asset('storage/' . $relatedCourse->image) }}"
                                                        alt="{{ $relatedCourse->title }}"
                                                        class="w-full h-full object-cover rounded-lg">
                                                @else
                                                    <div
                                                        class="w-full h-full bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                                                        <i class="fas fa-book-open"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <h3 class="font-medium text-gray-800 group-hover:text-blue-600">
                                                    {{ Str::limit($relatedCourse->title, 40) }}</h3>
                                                <p class="text-sm text-gray-600">
                                                    {{ number_format($relatedCourse->price, 2) }} DH</p>
                                                <div class="flex items-center text-sm text-gray-500">
                                                    <i class="far fa-clock mr-1"></i>
                                                    <span>{{ $relatedCourse->hours }}h</span>
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal d'inscription -->
    <div id="inscriptionModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

            <!-- Modal panel -->
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Inscription à {{ $course->title }}
                                </h3>
                                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-500">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            <form method="POST" action="{{ route('etudiant.inscription') }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="course_id" value="{{ $course->id }}">

                                <div class="mb-4">
                                    <label class="block text-gray-700 mb-2">Nom complet</label>
                                    <input type="text" name="name" class="w-full px-4 py-2 border rounded-lg"
                                           value="{{ Auth::user()->name }}" required readonly>
                                </div>



                                <div class="mb-4">
                                    <label class="block text-gray-700 mb-2">Téléphone <span class="text-red-500">*</span></label>
                                    <input type="tel" name="phone" class="w-full px-4 py-2 border rounded-lg"
                                           value="{{ old('phone') }}" required>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-gray-700 mb-2">Méthode de paiement <span class="text-red-500">*</span></label>
                                    <select name="payment_method" class="w-full px-4 py-2 border rounded-lg" required
                                            onchange="toggleProofField()">
                                        <option value="">Sélectionnez...</option>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="bankily" {{ old('payment_method') == 'bankily' ? 'selected' : '' }}>Bankily(42740370)</option>
                                        <option value="sedade" {{ old('payment_method') == 'sedade' ? 'selected' : '' }}>Sedade(42740370)</option>
                                        <option value="masrivi" {{ old('payment_method') == 'masrivi' ? 'selected' : '' }}>Masrivi(42740370)</option>
                                    </select>
                                </div>

                                <div class="mb-4 hidden" id="proofField">
                                    <label class="block text-gray-700 mb-2">Preuve de paiement <span class="text-red-500">*</span></label>
                                    <input type="file" name="proof" class="w-full px-4 py-2 border rounded-lg">
                                    <p class="text-sm text-gray-500 mt-1">Veuillez uploader une capture d'écran du paiement</p>
                                </div>

                                <div class="bg-gray-100 p-4 rounded-lg mb-4">
                                    <div class="flex justify-between mb-2">
                                        <span class="font-medium">Total à payer:</span>
                                        <span class="font-bold">{{ number_format($course->price, 2) }} DH</span>
                                    </div>
                                    <p class="text-sm text-gray-600">Votre inscription sera validée après vérification du paiement.</p>
                                </div>

                                <div class="flex justify-end space-x-3">
                                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                                        Annuler
                                    </button>
                                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                                        Confirmer l'inscription
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fonction pour ouvrir le modal
        function openModal() {
            document.getElementById('inscriptionModal').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        // Fonction pour fermer le modal
        function closeModal() {
            document.getElementById('inscriptionModal').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        // Fonction pour afficher/masquer le champ de preuve de paiement
        function toggleProofField() {
            const select = document.querySelector('select[name="payment_method"]');
            const proofField = document.getElementById('proofField');
            const proofInput = proofField.querySelector('input');

            if (select.value !== 'cash' && select.value !== '') {
                proofField.classList.remove('hidden');
                proofInput.required = true;
            } else {
                proofField.classList.add('hidden');
                proofInput.required = false;
            }
        }

        // Fermer le modal si on clique en dehors
        window.onclick = function(event) {
            const modal = document.getElementById('inscriptionModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        // Initialiser le champ de preuve si nécessaire
        document.addEventListener('DOMContentLoaded', function() {
            @if(old('payment_method'))
                toggleProofField();
            @endif
        });
    </script>
@endsection
