<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - FormaTech</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.3s ease;
            width: 250px;
        }

        .sidebar-collapsed {
            width: 80px;
        }

        .sidebar-collapsed .sidebar-text,
        .sidebar-collapsed .notification-badge {
            display: none;
        }

        .active-menu {
            background-color: #1e3a8a;
            border-left: 4px solid #fbbf24;
        }

        .notification-badge {
            transition: all 0.3s ease;
        }

        .content-area {
            transition: margin-left 0.3s ease;
        }

        .sidebar-collapsed + .content-area {
            margin-left: 80px;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                z-index: 50;
                height: 100vh;
                transform: translateX(-100%);
            }
            .sidebar-open {
                transform: translateX(0);
            }
            .content-area {
                margin-left: 0 !important;
            }
        }
    </style>
</head>

<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div id="sidebar" class="sidebar bg-blue-900 text-white flex-shrink-0 flex flex-col">
            <!-- Logo -->
            <div class="p-4 border-b border-blue-800 flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-graduation-cap text-2xl text-yellow-400 mr-3"></i>
                    <span class="text-xl font-bold sidebar-text">FormaTech</span>
                </div>
                <button id="toggle-sidebar" class="text-white focus:outline-none">
                    <i class="fas fa-chevron-left"></i>
                </button>
            </div>

            <!-- Menu -->
            <nav class="flex-1 overflow-y-auto p-4">
                <ul class="space-y-1">
                    <li>
                        <a href="/admin" class="flex items-center p-3 rounded hover:bg-blue-800 active-menu">
                            <i class="fas fa-tachometer-alt mr-3 text-lg"></i>
                            <span class="sidebar-text">Tableau de Bord</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{route('admin.registrations.index')}}" class="flex items-center p-3 rounded hover:bg-blue-800">
                            <i class="fas fa-file-signature mr-3 text-lg"></i>
                            <span class="sidebar-text">Inscriptions</span>
                        </a>
                    </li>
                     <li>
                        <a href="{{route('admin.categories.index')}}" class="flex items-center p-3 rounded hover:bg-blue-800">
                            <i class="fas fa-tags mr-3 text-lg"></i>
                            <span class="sidebar-text">Catégories</span>
                        </a>
                    </li>
                     <li>
                        <a href="{{route('admin.courses.index')}}" class="flex items-center p-3 rounded hover:bg-blue-800">
                            <i class="fas fa-book-open mr-3 text-lg"></i>
                            <span class="sidebar-text">Formations</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{route('admin.professeurs.index')}}" class="flex items-center p-3 rounded hover:bg-blue-800">
                            <i class="fas fa-users mr-3 text-lg"></i>
                            <span class="sidebar-text">Utilisateurs</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{route('admin.events.index')}}" class="flex items-center p-3 rounded hover:bg-blue-800">
                            <i class="fas fa-calendar-alt mr-3 text-lg"></i>
                            <span class="sidebar-text">Événements</span>
                        </a>
                    </li>

                    <li>
                        <a href="/admin/messages" class="flex items-center p-3 rounded hover:bg-blue-800">
                            <i class="fas fa-envelope mr-3 text-lg"></i>
                            <span class="sidebar-text">Messages</span>
                            <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full notification-badge">3</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{route('index')}}" class="flex items-center p-3 rounded hover:bg-blue-800">
                            <i class="fas fa-globe mr-3 text-lg"></i>
                            <span class="sidebar-text">Retour au site</span>
                        </a>
                    </li>
                </ul>

                <!-- Déconnexion -->
                <div class="mt-auto pt-4 border-t border-blue-800">
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="flex items-center p-3 rounded hover:bg-blue-800">
                        <i class="fas fa-sign-out-alt mr-3 text-lg"></i>
                        <span class="sidebar-text">Déconnexion</span>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="content-area flex-1 overflow-auto flex flex-col">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm p-4 flex justify-between items-center">
                <div class="flex items-center">
                    <button id="mobile-menu-btn" class="text-gray-600 mr-4 focus:outline-none md:hidden">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Tableau de Bord')</h2>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <div class="relative">
                        <button id="notifications-btn" class="text-gray-600 hover:text-blue-700 focus:outline-none relative">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 h-3 w-3 rounded-full bg-red-500"></span>
                        </button>
                        <!-- Dropdown Notifications -->
                        <div id="notifications-dropdown" class="hidden absolute right-0 mt-2 w-72 bg-white rounded-md shadow-lg z-10">
                            <div class="p-4 border-b">
                                <h3 class="font-medium">Notifications (3)</h3>
                            </div>
                            <div class="divide-y divide-gray-100">
                                <a href="#" class="flex items-center p-3 hover:bg-gray-50">
                                    <div class="bg-blue-100 p-2 rounded-full mr-3">
                                        <i class="fas fa-user-plus text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm">Nouvelle inscription</p>
                                        <p class="text-xs text-gray-500">Il y a 2 heures</p>
                                    </div>
                                </a>
                                <!-- Plus de notifications... -->
                            </div>
                            <div class="p-2 text-center border-t">
                                <a href="#" class="text-sm text-blue-600 hover:text-blue-800">Voir toutes</a>
                            </div>
                        </div>
                    </div>

                    <!-- User Profile -->
                    <div class="relative">
                        <button id="profile-btn" class="flex items-center focus:outline-none">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Photo de profil"
                                class="h-8 w-8 rounded-full mr-2">
                            <span class="text-gray-700">Admin</span>
                            <i class="fas fa-chevron-down ml-2 text-gray-500 text-xs"></i>
                        </button>
                        <!-- Dropdown Profile -->
                        <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10">
                            <div class="py-1">
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil</a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Paramètres</a>
                                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Déconnexion</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <main class="flex-1 p-6 bg-gray-50">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg shadow card-hover transition duration-300">
                        <div class="flex justify-between">
                            <div>
                                <p class="text-gray-500">Formations Actives</p>
                                <h3 class="text-2xl font-bold">24</h3>
                                <p class="text-sm text-green-600 mt-1"><i class="fas fa-arrow-up mr-1"></i> 3 nouvelles cette semaine</p>
                            </div>
                            <div class="bg-blue-100 text-blue-800 p-3 rounded-full h-12 w-12 flex items-center justify-center">
                                <i class="fas fa-book text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow card-hover transition duration-300">
                        <div class="flex justify-between">
                            <div>
                                <p class="text-gray-500">Inscriptions</p>
                                <h3 class="text-2xl font-bold">156</h3>
                                <p class="text-sm text-green-600 mt-1"><i class="fas fa-arrow-up mr-1"></i> 12 cette semaine</p>
                            </div>
                            <div class="bg-green-100 text-green-800 p-3 rounded-full h-12 w-12 flex items-center justify-center">
                                <i class="fas fa-users text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow card-hover transition duration-300">
                        <div class="flex justify-between">
                            <div>
                                <p class="text-gray-500">Messages non lus</p>
                                <h3 class="text-2xl font-bold">5</h3>
                                <p class="text-sm text-red-600 mt-1"><i class="fas fa-exclamation-circle mr-1"></i> Nécessitent une réponse</p>
                            </div>
                            <div class="bg-yellow-100 text-yellow-800 p-3 rounded-full h-12 w-12 flex items-center justify-center">
                                <i class="fas fa-envelope text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content Section -->
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Toggle Sidebar
        const toggleSidebar = () => {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggle-sidebar');
            const contentArea = document.querySelector('.content-area');

            sidebar.classList.toggle('sidebar-collapsed');
            toggleBtn.querySelector('i').classList.toggle('fa-chevron-left');
            toggleBtn.querySelector('i').classList.toggle('fa-chevron-right');

            if (window.innerWidth > 768) {
                const margin = sidebar.classList.contains('sidebar-collapsed') ? '80px' : '250px';
                contentArea.style.marginLeft = margin;
            }
        };

        document.getElementById('toggle-sidebar').addEventListener('click', toggleSidebar);

        // Mobile Menu Toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('sidebar-open');
        });

        // Dropdowns
        const setupDropdown = (btnId, dropdownId) => {
            const btn = document.getElementById(btnId);
            const dropdown = document.getElementById(dropdownId);

            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdown.classList.toggle('hidden');
            });

            // Close when clicking outside
            document.addEventListener('click', () => {
                dropdown.classList.add('hidden');
            });
        };

        setupDropdown('notifications-btn', 'notifications-dropdown');
        setupDropdown('profile-btn', 'profile-dropdown');

        // Initialize sidebar state
        document.addEventListener('DOMContentLoaded', () => {
            if (window.innerWidth <= 768) {
                document.getElementById('sidebar').classList.add('hidden');
            }
        });
    </script>
</body>
</html>
