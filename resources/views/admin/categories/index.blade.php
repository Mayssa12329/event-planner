<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les Catégories - Event Planner</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .card { @apply bg-white rounded-lg shadow-md; }
        .btn-primary { @apply bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-4 py-2 rounded-lg font-semibold hover:shadow-lg transition-all; }
        .btn-danger { @apply bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 transition-all; }
        .btn-edit { @apply bg-blue-600 text-white px-3 py-1 rounded font-semibold text-sm hover:bg-blue-700 transition-all; }

        /* Logo Container */
        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-svg {
            width: 44px;
            height: 44px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }

        .logo-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .logo-text-main {
            font-size: 18px;
            font-weight: 700;
            background: linear-gradient(135deg, #8B5CF6 0%, #6366F1 50%, #EC4899 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .logo-text-sub {
            font-size: 11px;
            font-weight: 600;
            color: #6366F1;
            text-transform: uppercase;
        }

        /* Dropdown Styles */
        .dropdown-group { position: relative; }

        .dropdown-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px);
            transition: all 0.3s ease;
        }

        .dropdown-group:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-arrow {
            display: inline-block;
            transition: transform 0.3s ease;
        }

        .dropdown-group:hover .dropdown-arrow {
            transform: rotate(180deg);
        }

        #mobile-menu {
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('admin.dashboard') }}" class="logo-container">
                    <svg class="logo-svg" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="logoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#8B5CF6;stop-opacity:1" />
                                <stop offset="50%" style="stop-color:#6366F1;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#EC4899;stop-opacity:1" />
                            </linearGradient>
                        </defs>
                        <circle cx="20" cy="20" r="19" fill="url(#logoGradient)" opacity="0.1"/>
                        <rect x="8" y="10" width="24" height="22" rx="3" fill="url(#logoGradient)"/>
                        <rect x="8" y="10" width="24" height="6" rx="3" fill="url(#logoGradient)" opacity="0.9"/>
                        <circle cx="13" cy="11" r="1.5" fill="white"/>
                        <circle cx="20" cy="11" r="1.5" fill="white"/>
                        <circle cx="27" cy="11" r="1.5" fill="white"/>
                        <rect x="10" y="18" width="3" height="2.5" rx="0.5" fill="white" opacity="0.9"/>
                        <rect x="15" y="18" width="3" height="2.5" rx="0.5" fill="white" opacity="0.9"/>
                        <rect x="20" y="18" width="3" height="2.5" rx="0.5" fill="white" opacity="0.9"/>
                        <rect x="25" y="18" width="3" height="2.5" rx="0.5" fill="white" opacity="0.9"/>
                        <rect x="10" y="22" width="3" height="2.5" rx="0.5" fill="white" opacity="0.9"/>
                        <rect x="15" y="22" width="3" height="2.5" rx="0.5" fill="white" opacity="0.9"/>
                        <rect x="20" y="22" width="3" height="2.5" rx="0.5" fill="white" opacity="0.7"/>
                        <rect x="25" y="22" width="3" height="2.5" rx="0.5" fill="white" opacity="0.7"/>
                        <rect x="10" y="26" width="3" height="2.5" rx="0.5" fill="white" opacity="0.7"/>
                        <rect x="15" y="26" width="3" height="2.5" rx="0.5" fill="white" opacity="0.7"/>
                        <rect x="20" y="26" width="3" height="2.5" rx="0.5" fill="white" opacity="0.5"/>
                        <rect x="25" y="26" width="3" height="2.5" rx="0.5" fill="white" opacity="0.5"/>
                        <path d="M30 8 L31 10 L33 10.5 L31.5 12 L32 14 L30 13 L28 14 L28.5 12 L27 10.5 L29 10 Z" fill="#FCD34D" opacity="0.9"/>
                    </svg>
                    <div class="logo-text">
                        <span class="logo-text-main">EventPlanner</span>
                        <span class="logo-text-sub">Book Your Event</span>
                    </div>
                </a>

                <!-- Menu Desktop -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors duration-200 flex items-center py-2">
                        <i class="fas fa-home mr-2 text-sm"></i>Dashboard
                    </a>
                    <a href="{{ route('admin.events.index') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors duration-200 flex items-center py-2">
                        <i class="fas fa-calendar-alt mr-2 text-sm"></i>Gérer Événements
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors duration-200 flex items-center py-2">
                        <i class="fas fa-tags mr-2 text-sm"></i>Catégories
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors duration-200 flex items-center py-2">
                        <i class="fas fa-users mr-2 text-sm"></i>Utilisateurs
                    </a>
                    
                    <!-- User Dropdown -->
                    <div class="relative dropdown-group">
                        <button class="text-gray-700 hover:text-purple-600 font-medium transition-colors duration-200 flex items-center focus:outline-none py-2">
                            <i class="fas fa-user-circle mr-2 text-lg"></i>
                            <span class="font-medium">{{ Auth::user()->name ?? 'User' }}</span>
                            <i class="fas fa-chevron-down ml-2 text-xs transition-transform duration-200 dropdown-arrow"></i>
                        </button>
                        
                        <div class="dropdown-menu absolute top-full right-0 mt-2 w-56 bg-white rounded-xl shadow-xl py-2 z-50 border border-gray-100">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name ?? 'User' }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email ?? 'user@example.com' }}</p>
                            </div>
                            
                            <div class="py-2">
                                <a href="{{ route('profile.show') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors duration-200 group">
                                    <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-purple-100 text-purple-600 group-hover:bg-purple-200 transition-colors duration-200">
                                        <i class="fas fa-user text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm">Mon Profil</p>
                                        <p class="text-xs text-gray-500 mt-0.5">Gérer vos informations</p>
                                    </div>
                                </a>
                            </div>
                            
                            <div class="border-t border-gray-100 pt-2">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full px-4 py-3 text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors duration-200 group">
                                        <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-red-100 text-red-600 group-hover:bg-red-200 transition-colors duration-200">
                                            <i class="fas fa-sign-out-alt text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-sm">Déconnexion</p>
                                            <p class="text-xs text-gray-500 mt-0.5">Quitter votre session</p>
                                        </div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Menu Mobile -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-700 focus:outline-none p-2 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="md:hidden hidden bg-white border-t shadow-lg">
            <div class="px-4 py-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-home mr-4 text-gray-500"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('admin.events.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-calendar-alt mr-4 text-gray-500"></i>
                    <span class="font-medium">Gérer Événements</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-tags mr-4 text-gray-500"></i>
                    <span class="font-medium">Catégories</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-users mr-4 text-gray-500"></i>
                    <span class="font-medium">Utilisateurs</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-user mr-4 text-gray-500"></i>
                    <span class="font-medium">Mon Profil</span>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-4 py-3 text-red-600 hover:bg-red-50 hover:text-red-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-sign-out-alt mr-4"></i>
                        <span class="font-medium">Déconnexion</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-4xl font-bold text-gray-900">Gérer les Catégories</h1>
                <p class="text-gray-600 mt-2">Créez, modifiez et supprimez les catégories d'événements</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="btn-primary flex items-center">
                <i class="fas fa-plus mr-2"></i>Nouvelle Catégorie
            </a>
        </div>

        <!-- Messages -->
        @if ($message = Session::get('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
                <p class="font-bold">Succès!</p>
                <p>{{ $message }}</p>
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
                <p class="font-bold">Erreur!</p>
                <p>{{ $message }}</p>
            </div>
        @endif

        <!-- Categories Table -->
        <div class="card overflow-hidden">
            @if($categories->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Nom</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Description</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Couleur</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Icône</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Événements</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr class="border-b hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $category->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($category->description ?? '-', 50) }}</td>
                                    <td class="px-6 py-4">
                                        @if($category->color)
                                            <div class="flex items-center space-x-2">
                                                <div class="w-6 h-6 rounded" style="background-color: {{ $category->color }}"></div>
                                                <span class="text-sm text-gray-600">{{ $category->color }}</span>
                                            </div>
                                        @else
                                            <span class="text-sm text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        @if($category->icon)
                                            <i class="fas fa-{{ $category->icon }}"></i> {{ $category->icon }}
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block bg-purple-100 text-purple-800 text-xs font-semibold px-3 py-1 rounded-full">
                                            {{ $category->events()->count() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm space-x-2 flex">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn-edit">
                                            <i class="fas fa-edit mr-1"></i>Modifier
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger" onclick="return confirm('Êtes-vous sûr?')">
                                                <i class="fas fa-trash mr-1"></i>Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 text-center">
                    <i class="fas fa-inbox text-gray-400 text-5xl mb-4"></i>
                    <p class="text-gray-500 text-lg">Aucune catégorie trouvée</p>
                    <a href="{{ route('admin.categories.create') }}" class="btn-primary mt-4 inline-block">
                        <i class="fas fa-plus mr-2"></i>Créer la première catégorie
                    </a>
                </div>
            @endif
        </div>
    </main>

    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        const mobileMenuLinks = mobileMenu.querySelectorAll('a, button');
        mobileMenuLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
    </script>
</body>
</html>
