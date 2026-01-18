<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une Catégorie - Event Planner</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .btn-primary { @apply bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-4 py-2 rounded-lg font-semibold hover:shadow-lg transition-all; }
        .btn-secondary { @apply bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-400 transition-all; }
        
        /* Logo Container */
        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: transform 0.3s ease;
        }
        
        .logo-container:hover {
            transform: scale(1.05);
        }
        
        .logo-svg {
            width: 44px;
            height: 44px;
            filter: drop-shadow(0 2px 4px rgba(168, 85, 247, 0.15));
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
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        #mobile-menu {
            animation: slideDown 0.3s ease-out;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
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
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors flex items-center gap-2">
                        <i class="fas fa-chart-line"></i>Dashboard
                    </a>
                    <a href="{{ route('admin.events.index') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors flex items-center gap-2">
                        <i class="fas fa-calendar-alt"></i>Événements
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="text-purple-600 font-semibold border-b-2 border-purple-600 pb-4 pt-4 transition-colors flex items-center gap-2">
                        <i class="fas fa-tags"></i>Catégories
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors flex items-center gap-2">
                        <i class="fas fa-users"></i>Utilisateurs
                    </a>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <!-- Desktop User Dropdown -->
                    <div class="hidden md:flex items-center relative dropdown-group">
                        <button class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-600 to-pink-600 flex items-center justify-center">
                                <i class="fas fa-user text-white text-xs"></i>
                            </div>
                            <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs dropdown-arrow"></i>
                        </button>
                        
                        <div class="dropdown-menu absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl py-2 z-50 border border-gray-100">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                            </div>
                            
                            <div class="py-2">
                                <a href="{{ route('profile.show') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors group">
                                    <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-purple-100 text-purple-600 group-hover:bg-purple-200 transition-colors">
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
                                    <button type="submit" class="flex items-center w-full px-4 py-3 text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors group">
                                        <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-red-100 text-red-600 group-hover:bg-red-200 transition-colors">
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

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-button" class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors">
                        <i class="fas fa-bars text-gray-700 text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden border-t border-gray-200 py-4 space-y-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors rounded">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.events.index') }}" class="flex items-center space-x-2 px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors rounded">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Événements</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-2 px-4 py-2 text-purple-600 font-semibold rounded">
                    <i class="fas fa-tags"></i>
                    <span>Catégories</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-2 px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors rounded">
                    <i class="fas fa-users"></i>
                    <span>Utilisateurs</span>
                </a>
                <hr class="my-2">
                <a href="{{ route('profile.show') }}" class="flex items-center space-x-2 px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors rounded">
                    <i class="fas fa-user"></i>
                    <span>Mon Profil</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-2 px-4 py-2 text-red-600 hover:bg-red-50 transition-colors text-left rounded">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.categories.index') }}" class="text-purple-600 hover:text-purple-700 mb-4 inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Retour aux catégories
            </a>
            <h1 class="text-4xl font-bold text-gray-900">Modifier la Catégorie</h1>
            <p class="text-gray-600 mt-2">{{ $category->name }}</p>
        </div>

        <!-- Messages d'erreur/succès -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 flex items-center gap-3">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                <p class="text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6 flex items-center gap-3">
                <i class="fas fa-exclamation-circle text-red-600 text-xl"></i>
                <p class="text-red-800">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Form -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nom -->
                <div class="mb-6">
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nom de la Catégorie <span class="text-red-600">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('name') border-red-500 @enderror"
                           placeholder="Ex: Musique, Sport, etc..." required>
                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('description') border-red-500 @enderror"
                              placeholder="Description de la catégorie...">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Couleur -->
                <div class="mb-6">
                    <label for="color" class="block text-sm font-semibold text-gray-700 mb-2">
                        Couleur (Hexadécimal)
                    </label>
                    <div class="flex items-center space-x-4">
                        <input type="color" id="color" value="{{ old('color', $category->color ?? '#8b5cf6') }}"
                               class="w-16 h-10 border border-gray-300 rounded-lg cursor-pointer">
                        <input type="text" id="colorText" name="color" value="{{ old('color', $category->color ?? '#8b5cf6') }}"
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('color') border-red-500 @enderror"
                               placeholder="#8b5cf6">
                    </div>
                    @error('color')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Icône -->
                <div class="mb-6">
                    <label for="icon" class="block text-sm font-semibold text-gray-700 mb-2">
                        Icône (Font Awesome)
                    </label>
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center" id="iconPreview" style="background-color: {{ old('color', $category->color ?? '#8b5cf6') }}20;">
                            <i class="fas fa-{{ old('icon', $category->icon ?? 'calendar') }} text-2xl" id="iconDisplay" style="color: {{ old('color', $category->color ?? '#8b5cf6') }};"></i>
                        </div>
                        <input type="text" id="icon" name="icon" value="{{ old('icon', $category->icon ?? 'calendar') }}"
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('icon') border-red-500 @enderror"
                               placeholder="Ex: music, football, etc... (sans le préfixe 'fa-')">
                    </div>
                    <p class="text-gray-500 text-sm">
                        <a href="https://fontawesome.com/icons" target="_blank" class="text-purple-600 hover:underline">
                            Voir les icônes disponibles
                        </a>
                    </p>
                    @error('icon')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Prévisualisation -->
                <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">Prévisualisation</h3>
                    <div class="flex items-center space-x-4 p-4 bg-white rounded-lg border border-gray-200" id="categoryPreview">
                        <div class="w-16 h-16 rounded-lg flex items-center justify-center" id="previewBox" style="background-color: {{ old('color', $category->color ?? '#8b5cf6') }}20;">
                            <i class="fas fa-{{ old('icon', $category->icon ?? 'calendar') }} text-3xl" id="previewIcon" style="color: {{ old('color', $category->color ?? '#8b5cf6') }};"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg text-gray-900" id="previewName">{{ old('name', $category->name) }}</h4>
                            <p class="text-sm text-gray-600" id="previewDescription">{{ old('description', $category->description ?? 'Aucune description') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('admin.categories.index') }}" class="btn-secondary">
                        <i class="fas fa-times mr-2"></i>Annuler
                    </a>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save mr-2"></i>Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        // Synchronise les deux champs de couleur
        const colorInput = document.getElementById('color');
        const colorText = document.getElementById('colorText');
        const iconInput = document.getElementById('icon');
        const nameInput = document.getElementById('name');
        const descriptionInput = document.getElementById('description');

        // Éléments de prévisualisation
        const iconDisplay = document.getElementById('iconDisplay');
        const iconPreview = document.getElementById('iconPreview');
        const previewBox = document.getElementById('previewBox');
        const previewIcon = document.getElementById('previewIcon');
        const previewName = document.getElementById('previewName');
        const previewDescription = document.getElementById('previewDescription');

        // Synchroniser les couleurs
        colorInput.addEventListener('change', () => {
            colorText.value = colorInput.value;
            updatePreview();
        });

        colorText.addEventListener('input', () => {
            if (/^#[0-9A-Fa-f]{6}$/.test(colorText.value)) {
                colorInput.value = colorText.value;
                updatePreview();
            }
        });

        // Mettre à jour l'icône
        iconInput.addEventListener('input', () => {
            updatePreview();
        });

        // Mettre à jour le nom
        nameInput.addEventListener('input', () => {
            previewName.textContent = nameInput.value || '{{ $category->name }}';
        });

        // Mettre à jour la description
        descriptionInput.addEventListener('input', () => {
            previewDescription.textContent = descriptionInput.value || 'Aucune description';
        });

        // Fonction pour mettre à jour la prévisualisation
        function updatePreview() {
            const color = colorText.value || '#8b5cf6';
            const icon = iconInput.value || 'calendar';
            
            // Mettre à jour l'affichage de l'icône
            iconDisplay.className = `fas fa-${icon} text-2xl`;
            iconDisplay.style.color = color;
            iconPreview.style.backgroundColor = color + '20';
            
            // Mettre à jour la prévisualisation complète
            previewIcon.className = `fas fa-${icon} text-3xl`;
            previewIcon.style.color = color;
            previewBox.style.backgroundColor = color + '20';
        }

        // Mobile Menu Toggle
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

        // Initialiser la prévisualisation au chargement
        updatePreview();
    </script>
</body>
</html>