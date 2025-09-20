<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Étudiant</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.3s;
        }
        .sidebar-collapsed {
            width: 80px;
        }
        .sidebar-collapsed .sidebar-text {
            display: none;
        }
        .sidebar-collapsed .logo-text {
            display: none;
        }
        .sidebar-collapsed .menu-item {
            justify-content: center;
        }
        .content-area {
            transition: all 0.3s;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <div id="sidebar" class="sidebar bg-blue-800 text-white w-64 flex flex-col">
        <!-- Logo -->
        <div class="p-4 flex items-center space-x-2 border-b border-blue-700">
            <i class="fas fa-graduation-cap text-2xl"></i>
            <span class="logo-text text-xl font-bold">Centre EFC</span>
        </div>

        <!-- Menu -->
        <nav class="flex-1 overflow-y-auto py-4">
            <div class="space-y-1 px-4">
                <a href="{{route('etudiant.heade')}}" class="menu-item flex items-center space-x-3 px-3 py-3 bg-blue-700 rounded-lg">
                    <i class="fas fa-tachometer-alt"></i>
                    <span class="sidebar-text">Tableau de bord</span>
                </a>
                <a href="{{route('etudiant.index')}}" class="menu-item flex items-center space-x-3 px-3 py-3 hover:bg-blue-700 rounded-lg">
                    <i class="fas fa-book"></i>
                    <span class="sidebar-text">Mes Cours</span>
                </a>

                <a href="#" class="menu-item flex items-center space-x-3 px-3 py-3 hover:bg-blue-700 rounded-lg">
                    <i class="fas fa-tasks"></i>
                    <span class="sidebar-text">Devoirs</span>
                </a>
                 <a href="#" class="menu-item flex items-center space-x-3 px-3 py-3 hover:bg-blue-700 rounded-lg">
                    <i class="fas fa-tasks"></i>
                    <span class="sidebar-text">Examens</span>
                </a>
                <a href="{{route('index')}}" class="menu-item flex items-center space-x-3 px-3 py-3 hover:bg-blue-700 rounded-lg">
                    <i class="fas fa-chart-bar"></i>
                    <span class="sidebar-text">Retour au site</span>
                </a>
                <a href="#" class="menu-item flex items-center space-x-3 px-3 py-3 hover:bg-blue-700 rounded-lg">
                    <i class="fas fa-certificate"></i>
                    <span class="sidebar-text">Certificats</span>
                </a>
            </div>


        </nav>

        <!-- User & Collapse -->
        <div class="p-4 border-t border-blue-700">
            <button id="toggle-sidebar" class="menu-item flex items-center space-x-3 px-3 py-2 hover:bg-blue-700 rounded-lg w-full">
                <i class="fas fa-chevron-left"></i>
                <span class="sidebar-text">Réduire</span>
            </button>
            <div class="menu-item flex items-center space-x-3 px-3 py-3 mt-2 rounded-lg">
                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Profil" class="w-8 h-8 rounded-full">
                <div class="sidebar-text">
                    <p class="text-sm">Sophie Martin</p>
                    <p class="text-xs text-blue-300">Étudiante</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div id="content-area" class="content-area flex-1 flex flex-col overflow-hidden">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="flex justify-between items-center p-4">
                <div class="flex items-center space-x-4">
                    <h1 class="text-xl font-bold text-gray-800">Tableau de Bord</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="text-gray-600 hover:text-blue-600 relative">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute top-0 right-0 h-2 w-2 bg-red-500 rounded-full"></span>
                    </button>
                    <button class="text-gray-600 hover:text-blue-600">
                        <i class="fas fa-envelope text-xl"></i>
                    </button>
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 overflow-y-auto p-6 bg-gray-100">
            <!-- Stats Cards -->
            {{-- <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                            <i class="fas fa-book-open text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500">Cours en cours</p>
                            <p class="text-2xl font-bold">3</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                            <i class="fas fa-check-circle text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500">Tâches complétées</p>
                            <p class="text-2xl font-bold">12</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                            <i class="fas fa-certificate text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500">Certificats</p>
                            <p class="text-2xl font-bold">2</p>
                        </div>
                    </div>
                </div>
            </div> --}}




           @yield('content')


        </main>
    </div>

    <script>
        // Toggle sidebar
        document.getElementById('toggle-sidebar').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content-area');

            sidebar.classList.toggle('sidebar-collapsed');
            content.classList.toggle('lg:ml-64');
            content.classList.toggle('lg:ml-20');

            const icon = this.querySelector('i');
            if (sidebar.classList.contains('sidebar-collapsed')) {
                icon.classList.remove('fa-chevron-left');
                icon.classList.add('fa-chevron-right');
                this.querySelector('.sidebar-text').textContent = 'Étendre';
            } else {
                icon.classList.remove('fa-chevron-right');
                icon.classList.add('fa-chevron-left');
                this.querySelector('.sidebar-text').textContent = 'Réduire';
            }
        });
    </script>
</body>
</html>
