<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centre d'Informatique et Formation</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Glide.js pour le slider -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Glide.js/3.5.0/css/glide.core.min.css">
    <style>
        .hero-section {
            background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 70vh;
        }
        .course-card {
            transition: transform 0.3s ease;
        }
        .course-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="font-sans">
    <!-- Navigation -->
    <nav class="bg-blue-800 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-2xl font-bold">FormaTech</div>
            <div class="hidden md:flex space-x-8">
                <a href="/" class="hover:text-yellow-300">Accueil</a>
                <a href="/courses" class="hover:text-yellow-300">Formations</a>
                <a href="/about" class="hover:text-yellow-300">À propos</a>
                <a href="/contact" class="hover:text-yellow-300">Contact</a>
            </div>
            <div class="md:hidden">
                <button id="menu-btn" class="text-white focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-blue-900 px-4 pb-4">
            <a href="/" class="block py-2 hover:text-yellow-300">Accueil</a>
            <a href="/courses" class="block py-2 hover:text-yellow-300">Formations</a>
            <a href="/about" class="block py-2 hover:text-yellow-300">À propos</a>
            <a href="/contact" class="block py-2 hover:text-yellow-300">Contact</a>
        </div>
    </nav>

    <!-- Hero Section avec Background Image -->
    <section class="hero-section flex items-center justify-center text-white text-center">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Formez-vous aux métiers d'avenir</h1>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Développez vos compétences en informatique, comptabilité, langues et programmation avec nos experts</p>
            <a href="/courses" class="bg-yellow-500 hover:bg-yellow-600 text-blue-900 font-bold py-3 px-8 rounded-lg text-lg inline-block">Découvrir nos formations</a>
        </div>
    </section>

    <!-- Slider des Formations -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Nos Formations Populaires</h2>

            <div class="glide">
                <div class="glide__track" data-glide-el="track">
                    <ul class="glide__slides">
                        <!-- Formation 1 -->
                        <li class="glide__slide px-2">
                            <div class="bg-white rounded-lg shadow-lg overflow-hidden course-card">
                                <img src="https://images.unsplash.com/photo-1542626991-cbc4e32524cc?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Formation en Informatique" class="w-full h-48 object-cover">
                                <div class="p-6">
                                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">Informatique</span>
                                    <h3 class="text-xl font-bold mt-2">Bureautique Avancée</h3>
                                    <p class="text-gray-600 mt-2">Maîtrisez Word, Excel et PowerPoint comme un professionnel</p>
                                    <div class="mt-4 flex justify-between items-center">
                                        <span class="font-bold text-lg">150€</span>
                                        <a href="/courses/1" class="text-blue-600 hover:text-blue-800 font-medium">Détails <i class="fas fa-arrow-right ml-1"></i></a>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <!-- Formation 2 -->
                        <li class="glide__slide px-2">
                            <div class="bg-white rounded-lg shadow-lg overflow-hidden course-card">
                                <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Formation en Comptabilité" class="w-full h-48 object-cover">
                                <div class="p-6">
                                    <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">Comptabilité</span>
                                    <h3 class="text-xl font-bold mt-2">Comptabilité Générale</h3>
                                    <p class="text-gray-600 mt-2">Apprenez les fondamentaux de la comptabilité pour entreprises</p>
                                    <div class="mt-4 flex justify-between items-center">
                                        <span class="font-bold text-lg">250€</span>
                                        <a href="/courses/2" class="text-blue-600 hover:text-blue-800 font-medium">Détails <i class="fas fa-arrow-right ml-1"></i></a>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <!-- Formation 3 -->
                        <li class="glide__slide px-2">
                            <div class="bg-white rounded-lg shadow-lg overflow-hidden course-card">
                                <img src="https://images.unsplash.com/photo-1546410531-bb4caa6b424d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Formation en Anglais" class="w-full h-48 object-cover">
                                <div class="p-6">
                                    <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">Anglais</span>
                                    <h3 class="text-xl font-bold mt-2">Anglais des Affaires</h3>
                                    <p class="text-gray-600 mt-2">Développez votre anglais professionnel pour le monde du travail</p>
                                    <div class="mt-4 flex justify-between items-center">
                                        <span class="font-bold text-lg">180€</span>
                                        <a href="/courses/3" class="text-blue-600 hover:text-blue-800 font-medium">Détails <i class="fas fa-arrow-right ml-1"></i></a>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <!-- Formation 4 -->
                        <li class="glide__slide px-2">
                            <div class="bg-white rounded-lg shadow-lg overflow-hidden course-card">
                                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Formation en Programmation" class="w-full h-48 object-cover">
                                <div class="p-6">
                                    <span class="bg-purple-100 text-purple-800 text-xs font-semibold px-2.5 py-0.5 rounded">Programmation</span>
                                    <h3 class="text-xl font-bold mt-2">Python pour Débutants</h3>
                                    <p class="text-gray-600 mt-2">Initiation à la programmation avec Python</p>
                                    <div class="mt-4 flex justify-between items-center">
                                        <span class="font-bold text-lg">200€</span>
                                        <a href="/courses/4" class="text-blue-600 hover:text-blue-800 font-medium">Détails <i class="fas fa-arrow-right ml-1"></i></a>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="glide__arrows mt-8 flex justify-center space-x-4" data-glide-el="controls">
                    <button class="glide__arrow glide__arrow--left bg-blue-700 hover:bg-blue-800 text-white p-2 rounded-full" data-glide-dir="<">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="glide__arrow glide__arrow--right bg-blue-700 hover:bg-blue-800 text-white p-2 rounded-full" data-glide-dir=">">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Section À propos -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Notre Centre" class="rounded-lg shadow-lg w-full">
                </div>
                <div class="md:w-1/2">
                    <h2 class="text-3xl font-bold mb-6">À propos de FormaTech</h2>
                    <p class="text-gray-700 mb-4">Depuis 2010, FormaTech accompagne les professionnels et particuliers dans l'acquisition de compétences clés pour le marché du travail moderne.</p>
                    <p class="text-gray-700 mb-6">Nos formateurs experts vous guident à travers des programmes pratiques et adaptés à vos besoins.</p>
                    <a href="/about" class="bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 px-8 rounded-lg inline-block">En savoir plus</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">FormaTech</h3>
                    <p>Votre centre de formation en informatique, comptabilité et langues à Paris.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Liens rapides</h3>
                    <ul class="space-y-2">
                        <li><a href="/" class="hover:text-yellow-300">Accueil</a></li>
                        <li><a href="/courses" class="hover:text-yellow-300">Formations</a></li>
                        <li><a href="/about" class="hover:text-yellow-300">À propos</a></li>
                        <li><a href="/contact" class="hover:text-yellow-300">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Contactez-nous</h3>
                    <p><i class="fas fa-map-marker-alt mr-2"></i> 123 Rue de la Formation, 75015 Paris</p>
                    <p><i class="fas fa-phone mr-2"></i> +33 1 23 45 67 89</p>
                    <p><i class="fas fa-envelope mr-2"></i> contact@formatech.com</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p>© 2023 FormaTech. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Glide.js/3.5.0/glide.min.js"></script>
    <script>
        // Mobile Menu Toggle
        document.getElementById('menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Initialiser le slider Glide.js
        new Glide('.glide', {
            type: 'carousel',
            perView: 3,
            gap: 20,
            breakpoints: {
                1024: {
                    perView: 2
                },
                768: {
                    perView: 1
                }
            }
        }).mount();
    </script>
</body>
</html>
