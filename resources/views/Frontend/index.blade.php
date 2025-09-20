<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centre EFC - Formations en Présentiel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #f59e0b;
        }

        .hero-section {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            min-height: 80vh;
        }

        .presentiel-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background-color: var(--secondary);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .course-card {
            transition: all 0.3s ease;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .review-card {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border-radius: 0.75rem;
        }

        @media (max-width: 640px) {
            .hero-section {
                min-height: 90vh;
            }

            .hero-title {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body class="font-sans bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="text-2xl font-bold text-blue-600">EFC</div>
                </div>

                <!-- Menu Desktop -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Accueil</a>
                    <a href="{{ route('courses') }}"
                        class="text-gray-700 hover:text-blue-600 font-medium">Formations</a>
                           <a href="{{route('events.index')}}"
                        class="text-gray-700 hover:text-blue-600 font-medium">Nos événements</a>
                    <a href="{{ route('reviews.index') }}"
                        class="text-gray-700 hover:text-blue-600 font-medium">Avis</a>


                    @auth
                        <!-- Menu déroulant utilisateur -->
                        <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                            <button class="flex items-center space-x-1 focus:outline-none">
                                <span class="text-gray-700 hover:text-blue-600 font-medium">
                                    <i class="fas fa-user-circle mr-1"></i> Mon compte
                                </span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>

                            <div x-show="open" x-transition
                                class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                @switch(auth()->user()->role)
                                    @case('etudiant')
                                        <a href="{{ route('etudiant.dashboard') }}"
                                            class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                            Tableau de bord
                                        </a>
                                    @break

                                    @case('professeur')
                                        <a href="{{ route('professeur.dashboard') }}"
                                            class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                            Tableau de bord
                                        </a>
                                    @break

                                    @case('admin')
                                        <a href="{{ route('admin.dashboard') }}"
                                            class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                            Tableau de bord
                                        </a>
                                    @break
                                @endswitch

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium">
                            <i class="fas fa-sign-in-alt mr-1"></i> Connexion
                        </a>
                    @endauth
                </div>

                <!-- Menu Mobile -->
                <div class="md:hidden flex items-center">
                    @auth
                        <div class="relative mr-4" x-data="{ userMenuOpen: false }">
                            <button @click="userMenuOpen = !userMenuOpen" class="text-gray-700 focus:outline-none">
                                <i class="fas fa-user-circle text-xl"></i>
                            </button>

                            <div x-show="userMenuOpen" @click.away="userMenuOpen = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                @switch(auth()->user()->role)
                                    @case('etudiant')
                                        <a href="{{ route('etudiant.dashboard') }}"
                                            class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                            Tableau de bord
                                        </a>
                                    @break

                                    @case('professeur')
                                        <a href="{{ route('professeur.dashboard') }}"
                                            class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                            Tableau de bord
                                        </a>
                                    @break

                                    @case('admin')
                                        <a href="{{ route('admin.dashboard') }}"
                                            class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                            Tableau de bord
                                        </a>
                                    @break
                                @endswitch

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-blue-50">
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 mr-4">
                            <i class="fas fa-sign-in-alt text-xl"></i>
                        </a>
                    @endauth

                    <button id="menu-btn" class="text-gray-700 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="container mx-auto px-4 py-2 flex flex-col">
                <a href="{{ route('index') }}" class="py-2 text-gray-700 hover:text-blue-600">Accueil</a>
                <a href="{{ route('courses') }}" class="py-2 text-gray-700 hover:text-blue-600">Formations</a>
                <a href="{{ route('reviews.index') }}" class="py-2 text-gray-700 hover:text-blue-600">Avis</a>


                @auth
                    <div class="border-t my-2 pt-2">
                        @switch(auth()->user()->role)
                            @case('etudiant')
                                <a href="{{ route('etudiant.dashboard') }}" class="block py-2 text-gray-700 hover:text-blue-600">
                                    <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
                                </a>
                            @break

                            @case('professeur')
                                <a href="{{ route('professeur.dashboard') }}" class="block py-2 text-gray-700 hover:text-blue-600">
                                    <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
                                </a>
                            @break

                            @case('admin')
                                <a href="{{ route('admin.dashboard') }}" class="block py-2 text-gray-700 hover:text-blue-600">
                                    <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
                                </a>
                            @break
                        @endswitch

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left py-2 text-gray-700 hover:text-blue-600">
                                <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                            </button>
                        </form>
                    </div>
                @else
                    <div class="border-t my-2 pt-2">
                        <a href="{{ route('login') }}" class="block py-2 text-gray-700 hover:text-blue-600">
                            <i class="fas fa-sign-in-alt mr-2"></i> Connexion
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Alpine JS pour les menus déroulants -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Script pour le menu mobile -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuBtn = document.getElementById('menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            menuBtn.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });

            // Fermer le menu quand on clique ailleurs
            document.addEventListener('click', function(event) {
                if (!menuBtn.contains(event.target) && !mobileMenu.contains(event.target)) {
                    mobileMenu.classList.add('hidden');
                }
            });
        });
    </script>



    <!-- Hero Section -->
    <section class="hero-section flex items-center justify-center text-white">
        <div class="container mx-auto px-4 text-center">
            <h1 class="hero-title text-4xl md:text-5xl font-bold mb-6 leading-tight">Formations Professionnelles <br>en
                Présentiel à EFC</h1>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Apprenez auprès d'experts dans nos locaux modernes et équipés</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{route('courses')}}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg text-lg inline-block transition duration-300">
                    Nos Formations
                </a>
                <a href="#contact"
                    class="bg-white hover:bg-gray-100 text-blue-600 font-bold py-3 px-8 rounded-lg text-lg inline-block transition duration-300">
                    Nous Contacter
                </a>
            </div>
        </div>
    </section>

    <!-- Avantages -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Pourquoi choisir nos formations en présentiel ?</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6 rounded-lg bg-gray-50">
                    <div class="flex justify-center mb-4">
                        <div class="bg-blue-100 text-blue-600 p-4 rounded-full">
                            <i class="fas fa-chalkboard-teacher text-2xl"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Encadrement personnalisé</h3>
                    <p class="text-gray-600">Bénéficiez d'un suivi individuel par nos formateurs experts directement
                        dans notre centre.</p>
                </div>

                <div class="text-center p-6 rounded-lg bg-gray-50">
                    <div class="flex justify-center mb-4">
                        <div class="bg-blue-100 text-blue-600 p-4 rounded-full">
                            <i class="fas fa-laptop-code text-2xl"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Matériel professionnel</h3>
                    <p class="text-gray-600">Accès à des équipements haut de gamme pendant toute la durée de votre
                        formation.</p>
                </div>

                <div class="text-center p-6 rounded-lg bg-gray-50">
                    <div class="flex justify-center mb-4">
                        <div class="bg-blue-100 text-blue-600 p-4 rounded-full">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Réseau professionnel</h3>
                    <p class="text-gray-600">Échangez et collaborez avec d'autres apprenants et professionnels du
                        secteur.</p>
                </div>
            </div>
        </div>
    </section>



    @yield('content')



    <!-- À propos -->
   <!-- À propos Section -->
<section id="about" class="py-16 bg-gray-50" x-data="{ showModal: false, successMessage: false }">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">À propos de Nous</h2>

        <div class="flex flex-col lg:flex-row items-center">
            <!-- Contenu texte -->
            <div class="lg:w-1/2 mb-8 lg:mb-0 lg:pr-12">
                <h2 class="text-3xl font-bold mb-6">Le Centre EFC</h2>
                <p class="text-gray-700 mb-4">Fondé en 2010, le Centre EFC est spécialisé dans les formations
                    professionnelles en présentiel.</p>
                <p class="text-gray-700 mb-6">Nos locaux modernes et équipés offrent un environnement
                    d'apprentissage optimal.</p>

                <ul class="space-y-3 mb-6">
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>Formateurs experts</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>Groupes réduits</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>Matériel professionnel</span>
                    </li>
                </ul>

                <!-- Bouton pour ouvrir le modal -->
                <div class="text-center mt-5">
                    <button @click="showModal = true"
                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300">
                        Laisser un avis
                    </button>
                </div>

                <!-- Message de succès -->
                <div x-show="successMessage" x-transition
                    class="mt-4 p-4 bg-green-100 text-green-700 rounded-lg text-center">
                    Merci pour votre avis !
                </div>
            </div>

            <!-- Grande image unique -->
            <div class="lg:w-1/2">
                <img src="{{asset('assets/images/WhatsApp Image 2025-06-28 à 14.33.56_77e4bb5d.jpg')}}"
                    alt="Salle de formation" class="rounded-lg shadow-md w-full h-auto object-cover">
            </div>
        </div>
    </div>

    <!-- Modal Avis -->
    <div x-show="showModal" x-transition:enter="duration-300 ease-out" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="duration-200 ease-in"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4" style="background-color: rgba(0,0,0,0.5)">

        <div x-show="showModal" @click.away="showModal = false" x-transition:enter="duration-300 ease-out"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="duration-200 ease-in" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-lg shadow-xl overflow-hidden w-full max-w-md">

            <form @submit.prevent="successMessage = true; showModal = false" class="p-6" method="POST" action="{{route('reviews.store')}}">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold">Donnez votre avis</h3>
                    <button @click="showModal = false" type="button" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="space-y-4">
                    <!-- Nom -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                        <input type="text" id="name" name="name"
                            value="{{ old('name', auth()->user()->name ?? '') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email
                            (optionnel)</label>
                        <input type="email" id="email" name="email"
                            value="{{ old('email', auth()->user()->email ?? '') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Note -->
                    <div>
                        <label for="rating" class="block text-sm font-medium text-gray-700 mb-1">Note</label>
                        <select id="rating" name="rating"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="5" {{ old('rating', 5) == 5 ? 'selected' : '' }}>5 - Excellent
                            </option>
                            <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>4 - Très bien
                            </option>
                            <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>3 - Bien</option>
                            <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>2 - Moyen</option>
                            <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>1 - Mauvais</option>
                        </select>
                    </div>

                    <!-- Commentaire -->
                    <div>
                        <label for="comment"
                            class="block text-sm font-medium text-gray-700 mb-1">Commentaire</label>
                        <textarea id="comment" name="comment" rows="4"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>{{ old('comment') }}</textarea>
                    </div>

                    <!-- Champ caché pour user_id si connecté -->
                    @auth
                        <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                    @endauth
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button @click="showModal = false" type="button"
                        class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-md">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white hover:bg-blue-700 rounded-md">
                        Envoyer
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Inclure Alpine.js si pas déjà fait -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<style>
    [x-cloak] {
        display: none !important;
    }
</style>



    <!-- Gallery Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Notre Centre de Formation en Images</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Image 1 - Étudiants en salle informatique -->
            <div class="relative group overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1471&q=80"
                    alt="Étudiants en salle informatique"
                    class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500 ease-in-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                    <div class="translate-y-4 group-hover:translate-y-0 transition duration-300">
                        <h3 class="text-white font-bold text-xl mb-1">Salle Informatique Moderne</h3>
                        <p class="text-gray-200 text-sm">Équipements haut de gamme pour nos étudiants</p>
                    </div>
                </div>
            </div>

            <!-- Image 2 - Formation pratique -->
            <div class="relative group overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                <img src="https://images.unsplash.com/photo-1546410531-bb4caa6b424d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1471&q=80"
                    alt="Formation pratique en groupe"
                    class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500 ease-in-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                    <div class="translate-y-4 group-hover:translate-y-0 transition duration-300">
                        <h3 class="text-white font-bold text-xl mb-1">Apprentissage Collaboratif</h3>
                        <p class="text-gray-200 text-sm">Travaux pratiques en petits groupes</p>
                    </div>
                </div>
            </div>

            <!-- Image 3 - Centre de formation -->
            <div class="relative group overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                    alt="Centre de formation"
                    class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500 ease-in-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                    <div class="translate-y-4 group-hover:translate-y-0 transition duration-300">
                        <h3 class="text-white font-bold text-xl mb-1">Notre Campus</h3>
                        <p class="text-gray-200 text-sm">Environnement propice à l'apprentissage</p>
                    </div>
                </div>
            </div>

            <!-- Image 4 - Étudiants en journée -->
            <div class="relative group overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                    alt="Étudiants diplômés"
                    class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500 ease-in-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                    <div class="translate-y-4 group-hover:translate-y-0 transition duration-300">
                        <h3 class="text-white font-bold text-xl mb-1">Cérémonie de Remise</h3>
                        <p class="text-gray-200 text-sm">Nos étudiants fiers de leur réussite</p>
                    </div>
                </div>
            </div>

            <!-- Image 5 - Laboratoire réseau -->
            <div class="relative group overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1374&q=80"
                    alt="Laboratoire réseau"
                    class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500 ease-in-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                    <div class="translate-y-4 group-hover:translate-y-0 transition duration-300">
                        <h3 class="text-white font-bold text-xl mb-1">Laboratoire Réseaux</h3>
                        <p class="text-gray-200 text-sm">Infrastructure professionnelle pour formations techniques</p>
                    </div>
                </div>
            </div>

            <!-- Image 6 - Bibliothèque -->
            <div class="relative group overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                    alt="Bibliothèque du centre"
                    class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500 ease-in-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                    <div class="translate-y-4 group-hover:translate-y-0 transition duration-300">
                        <h3 class="text-white font-bold text-xl mb-1">Espace Documentation</h3>
                        <p class="text-gray-200 text-sm">Ressources pédagogiques à disposition</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-12">
            <button id="view-more-btn"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center transform hover:-translate-y-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4 5a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V7a2 2 0 00-2-2h-1.586a1 1 0 01-.707-.293l-1.121-1.121A2 2 0 0011.172 3H8.828a2 2 0 00-1.414.586L6.293 4.707A1 1 0 015.586 5H4zm6 9a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                </svg>
                Voir toute la galerie
            </button>
        </div>
    </div>
</section>

<script>
    // Script pour la galerie avec Lightbox (exemple avec basicLightbox)
    document.getElementById('view-more-btn').addEventListener('click', function() {
        // Implémentation optionnelle d'une lightbox
        // Vous pouvez utiliser une librairie comme basicLightbox ou Fancybox
        const galleryImages = [
            'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1471&q=80',
            'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1471&q=80',
            'https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
            'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
            'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1374&q=80',
            'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80'
        ];

        // Exemple basique (à remplacer par une vraie lightbox)
        const randomImage = galleryImages[Math.floor(Math.random() * galleryImages.length)];
        window.open(randomImage, '_blank');
    });
</script>


    <!-- Contact -->
    <section id="contact" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Contactez-nous</h2>

            <div class="flex flex-col lg:flex-row gap-12">
                <div class="lg:w-1/2">
                    <div class="bg-gray-50 p-6 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold mb-4">Informations de contact</h3>

                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="bg-blue-100 text-blue-600 p-2 rounded-lg mr-3">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium">Adresse</h4>
                                    <p class="text-gray-600">24 , rue de Tebb Zayed</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-blue-100 text-blue-600 p-2 rounded-lg mr-3">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium">Téléphone</h4>
                                    <p class="text-gray-600">32098689</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-blue-100 text-blue-600 p-2 rounded-lg mr-3">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium">Email</h4>
                                    <p class="text-gray-600">centreefc@gmail.com</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-blue-100 text-blue-600 p-2 rounded-lg mr-3">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium">Horaires</h4>
                                    <p class="text-gray-600">Lundi-Vendredi: 8h00-19h<br>Samedi: 9h-13h</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h4 class="font-medium mb-2">Suivez-nous</h4>
                            <div class="flex space-x-4">
                                <a href="#" class="text-blue-600 hover:text-blue-800 text-xl">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="text-blue-400 hover:text-blue-600 text-xl">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="text-pink-600 hover:text-pink-800 text-xl">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="text-blue-700 hover:text-blue-900 text-xl">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:w-1/2">
                    <div class="bg-gray-50 p-6 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold mb-4">Envoyez-nous un message</h3>
                        <form>
                            <div class="mb-4">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom
                                    complet</label>
                                <input type="text" id="name"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="mb-4">
                                <label for="email"
                                    class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" id="email"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="mb-4">
                                <label for="phone"
                                    class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                <input type="tel" id="phone"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="mb-4">
                                <label for="message"
                                    class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                                <textarea id="message" rows="4"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>
                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                                Envoyer le message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Centre Nour</h3>
                    <p class="text-gray-300">Votre centre de formation professionnelle en présentiel à Casablanca.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Formations</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white">Informatique</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Comptabilité</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Langues</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Programmation</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Liens utiles</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white">Politique de confidentialité</a>
                        </li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Conditions générales</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Newsletter</h3>
                    <p class="text-gray-300 mb-2">Abonnez-vous pour recevoir nos actualités</p>
                    <div class="flex">
                        <input type="email" placeholder="Votre email"
                            class="px-4 py-2 rounded-l-lg w-full focus:outline-none text-gray-800">
                        <button class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-r-lg">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 Centre Nour. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        document.getElementById('menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });

                // Close mobile menu if open
                document.getElementById('mobile-menu').classList.add('hidden');
            });
        });


        // Gestion du menu mobile
        document.getElementById('menu-btn').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Gestion du menu utilisateur mobile
        const userMenuBtn = document.getElementById('user-menu-btn');
        if (userMenuBtn) {
            userMenuBtn.addEventListener('click', function() {
                const dropdown = document.getElementById('user-menu-dropdown');
                dropdown.classList.toggle('hidden');
            });
        }

        // Fermer les menus quand on clique ailleurs
        document.addEventListener('click', function(event) {
                    const mobileMenu = document.getElementById('mobile-menu');
                    const menuBtn = document.getElementById('menu-btn');

                    if (!mobileMenu.contains(event.target) {
                            if (event.target !== menuBtn && !menuBtn.contains(event.target)) {
                                mobileMenu.classList.add('hidden');
                            }
                        }

                        const userDropdown = document.getElementById('user-menu-dropdown');
                        if (userDropdown) {
                            const userMenuBtn = document.getElementById('user-menu-btn');
                            if (!userDropdown.contains(event.target)) {
                                if (event.target !== userMenuBtn && !userMenuBtn.contains(event.target)) {
                                    userDropdown.classList.add('hidden');
                                }
                            }
                        }
                    });
    </script>

</body>

</html>
