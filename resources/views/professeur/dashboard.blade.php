
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Professeur - FormaTech</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .chart-container {
            position: relative;
            height: 250px;
        }
        .avatar-group {
            display: flex;
        }
        .avatar-group > * {
            margin-right: -0.75rem;
        }
        .avatar-group > *:hover {
            z-index: 1;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <i class="fas fa-chalkboard-teacher text-2xl text-indigo-600"></i>
                <span class="text-xl font-bold">Espace Professeur</span>
            </div>
            <div class="flex items-center space-x-4">
                <button class="text-gray-600 hover:text-indigo-600 relative">
                    <i class="fas fa-bell text-xl"></i>
                    <span class="absolute top-0 right-0 h-2 w-2 bg-red-500 rounded-full"></span>
                </button>
                <div class="flex items-center">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Photo profil" class="h-8 w-8 rounded-full mr-2">
                    <span>Prof. Dupont</span>
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 py-8">
        <!-- En-tête -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-2/3 mb-6 md:mb-0">
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">Bonjour, Professeur Dupont</h1>
                    <p class="text-gray-600">Voici un résumé de vos activités et de vos cours.</p>

                    <div class="mt-6 flex flex-wrap gap-4">
                        <div class="flex items-center bg-indigo-50 px-4 py-2 rounded-lg">
                            <i class="fas fa-book-open text-indigo-600 mr-2"></i>
                            <span>3 cours assignés</span>
                        </div>
                        <div class="flex items-center bg-green-50 px-4 py-2 rounded-lg">
                            <i class="fas fa-users text-green-600 mr-2"></i>
                            <span>42 étudiants</span>
                        </div>
                        <div class="flex items-center bg-yellow-50 px-4 py-2 rounded-lg">
                            <i class="fas fa-clipboard-list text-yellow-600 mr-2"></i>
                            <span>5 devoirs à corriger</span>
                        </div>
                    </div>
                </div>

                <div class="md:w-1/3 flex justify-center">
                    <div class="bg-indigo-100 text-indigo-800 p-4 rounded-lg text-center">
                        <div class="text-3xl font-bold mb-1">4.8</div>
                        <div class="flex justify-center mb-2">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star-half-alt text-yellow-400"></i>
                        </div>
                        <p class="text-sm">Note moyenne des étudiants</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-md">
                <div class="flex justify-between">
                    <div>
                        <p class="text-gray-500">Sessions en cours</p>
                        <h3 class="text-2xl font-bold">3</h3>
                    </div>
                    <div class="bg-indigo-100 text-indigo-800 p-3 rounded-full">
                        <i class="fas fa-chalkboard text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-sm text-gray-600">Prochaine session: <span class="font-medium">25 Oct - 9h</span></p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md">
                <div class="flex justify-between">
                    <div>
                        <p class="text-gray-500">Devoirs à corriger</p>
                        <h3 class="text-2xl font-bold">5</h3>
                    </div>
                    <div class="bg-red-100 text-red-800 p-3 rounded-full">
                        <i class="fas fa-clipboard-check text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-sm text-gray-600">Échéance: <span class="font-medium">2 jours</span></p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md">
                <div class="flex justify-between">
                    <div>
                        <p class="text-gray-500">Messages non lus</p>
                        <h3 class="text-2xl font-bold">7</h3>
                    </div>
                    <div class="bg-blue-100 text-blue-800 p-3 rounded-full">
                        <i class="fas fa-envelope text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-sm text-gray-600">Dernier: <span class="font-medium">Aujourd'hui</span></p>
                </div>
            </div>
        </div>

        <!-- Mes Cours -->
        <section class="mb-10">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-800">Mes Cours</h2>
                <a href="#" class="text-indigo-600 hover:text-indigo-800">Voir tous</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Cours 1 -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1542626991-cbc4e32524cc?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Bureautique" class="w-full h-40 object-cover">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent h-16"></div>
                        <span class="absolute bottom-3 left-3 text-white font-medium">Session: Oct 2023</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-lg mb-2">Bureautique Avancée</h3>

                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            <i class="fas fa-users mr-2"></i>
                            <span>15 étudiants</span>
                        </div>

                        <div class="mb-4">
                            <div class="flex justify-between text-sm mb-1">
                                <span>Progression moyenne</span>
                                <span>68%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-indigo-600 h-2 rounded-full" style="width: 68%"></div>
                            </div>
                        </div>

                        <div class="flex justify-between items-center">
                            <div class="avatar-group -space-x-3">
                                <img class="w-8 h-8 rounded-full border-2 border-white" src="https://randomuser.me/api/portraits/women/44.jpg" alt="">
                                <img class="w-8 h-8 rounded-full border-2 border-white" src="https://randomuser.me/api/portraits/men/32.jpg" alt="">
                                <img class="w-8 h-8 rounded-full border-2 border-white" src="https://randomuser.me/api/portraits/women/68.jpg" alt="">
                                <div class="w-8 h-8 rounded-full border-2 border-white bg-gray-100 flex items-center justify-center text-xs font-medium">+12</div>
                            </div>

                            <a href="/prof/course/1" class="text-indigo-600 hover:text-indigo-800 font-medium">Gérer</a>
                        </div>
                    </div>
                </div>

                <!-- Cours 2 -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Comptabilité" class="w-full h-40 object-cover">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent h-16"></div>
                        <span class="absolute bottom-3 left-3 text-white font-medium">Session: Nov 2023</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-lg mb-2">Comptabilité Générale</h3>

                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            <i class="fas fa-users mr-2"></i>
                            <span>22 étudiants</span>
                        </div>

                        <div class="mb-4">
                            <div class="flex justify-between text-sm mb-1">
                                <span>Progression moyenne</span>
                                <span>42%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-indigo-600 h-2 rounded-full" style="width: 42%"></div>
                            </div>
                        </div>

                        <div class="flex justify-between items-center">
                            <div class="avatar-group -space-x-3">
                                <img class="w-8 h-8 rounded-full border-2 border-white" src="https://randomuser.me/api/portraits/men/42.jpg" alt="">
                                <img class="w-8 h-8 rounded-full border-2 border-white" src="https://randomuser.me/api/portraits/women/63.jpg" alt="">
                                <img class="w-8 h-8 rounded-full border-2 border-white" src="https://randomuser.me/api/portraits/men/75.jpg" alt="">
                                <div class="w-8 h-8 rounded-full border-2 border-white bg-gray-100 flex items-center justify-center text-xs font-medium">+19</div>
                            </div>

                            <a href="/prof/course/2" class="text-indigo-600 hover:text-indigo-800 font-medium">Gérer</a>
                        </div>
                    </div>
                </div>

                <!-- Cours 3 -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1546410531-bb4caa6b424d?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Anglais" class="w-full h-40 object-cover">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent h-16"></div>
                        <span class="absolute bottom-3 left-3 text-white font-medium">Session: Sep 2023</span>
                        <span class="absolute top-3 right-3 bg-green-400 text-green-900 text-xs font-bold px-2 py-1 rounded-full">Fin bientôt</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-lg mb-2">Anglais des Affaires</h3>

                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            <i class="fas fa-users mr-2"></i>
                            <span>5 étudiants</span>
                        </div>

                        <div class="mb-4">
                            <div class="flex justify-between text-sm mb-1">
                                <span>Progression moyenne</span>
                                <span>89%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-indigo-600 h-2 rounded-full" style="width: 89%"></div>
                            </div>
                        </div>

                        <div class="flex justify-between items-center">
                            <div class="avatar-group -space-x-3">
                                <img class="w-8 h-8 rounded-full border-2 border-white" src="https://randomuser.me/api/portraits/women/44.jpg" alt="">
                                <img class="w-8 h-8 rounded-full border-2 border-white" src="https://randomuser.me/api/portraits/men/22.jpg" alt="">
                                <img class="w-8 h-8 rounded-full border-2 border-white" src="https://randomuser.me/api/portraits/women/65.jpg" alt="">
                            </div>

                            <a href="/prof/course/3" class="text-indigo-600 hover:text-indigo-800 font-medium">Gérer</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Graphique et Tâches -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Graphique de Performance -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-md p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Performance des Étudiants</h2>
                    <select class="bg-gray-100 border-0 rounded-lg px-3 py-1 text-sm">
                        <option>30 derniers jours</option>
                        <option>Ce semestre</option>
                        <option>Cette année</option>
                    </select>
                </div>

                <div class="chart-container">
                    <!-- Placeholder pour le graphique (remplacer par Chart.js ou autre) -->
                    <div class="bg-gray-100 rounded-lg h-full flex items-center justify-center text-gray-400">
                        [Graphique des performances des étudiants]
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-3 gap-4 text-center">
                    <div>
                        <p class="text-sm text-gray-500">Moyenne générale</p>
                        <p class="text-xl font-bold">14.2/20</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Taux de complétion</p>
                        <p class="text-xl font-bold">76%</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Satisfaction</p>
                        <p class="text-xl font-bold">4.5/5</p>
                    </div>
                </div>
            </div>

            <!-- Tâches à faire -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Tâches à Faire</h2>

                <div class="space-y-4">
                    <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                        <input type="checkbox" class="mt-1 mr-3" checked>
                        <div>
                            <p class="font-medium line-through text-gray-500">Préparer le cours sur Excel avancé</p>
                            <p class="text-sm text-gray-600">Terminé hier</p>
                        </div>
                    </div>

                    <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                        <input type="checkbox" class="mt-1 mr-3">
                        <div>
                            <p class="font-medium">Corriger les devoirs de comptabilité</p>
                            <p class="text-sm text-gray-600">5 en attente - Échéance: 25 Oct</p>
                        </div>
                    </div>

                    <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                        <input type="checkbox" class="mt-1 mr-3">
                        <div>
                            <p class="font-medium">Envoyer les feedbacks aux étudiants</p>
                            <p class="text-sm text-gray-600">3 étudiants en attente</p>
                        </div>
                    </div>

                    <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                        <input type="checkbox" class="mt-1 mr-3">
                        <div>
                            <p class="font-medium">Mettre à jour le syllabus</p>
                            <p class="text-sm text-gray-600">Nouvelle version requise</p>
                        </div>
                    </div>

                    <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                        <input type="checkbox" class="mt-1 mr-3">
                        <div>
                            <p class="font-medium">Planifier la session de révision</p>
                            <p class="text-sm text-gray-600">Avant l'examen final</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg">
                        <i class="fas fa-plus mr-2"></i> Ajouter une tâche
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Pour un graphique réel, vous utiliseriez Chart.js par exemple:
        // document.addEventListener('DOMContentLoaded', function() {
        //     const ctx = document.createElement('canvas');
        //     document.querySelector('.chart-container').appendChild(ctx);
        //     new Chart(ctx, { ... });
        // });
    </script>
</body>
</html>
