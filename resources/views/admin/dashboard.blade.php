<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Événements - Event Planner</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .hero-video {
            position: relative;
            height: 60vh;
            overflow: hidden;
        }

        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.9) 0%, rgba(139, 92, 246, 0.85) 100%);
            z-index: 1;
        }

        video {
            position: absolute;
            top: 50%;
            left: 50%;
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            transform: translate(-50%, -50%);
            object-fit: cover;
        }

        .gradient-text {
            background: linear-gradient(135deg, #f59e0b 0%, #ef4444 50%, #8b5cf6 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .event-card {
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .event-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .event-card:hover .event-image {
            transform: scale(1.1);
        }

        .event-image {
            transition: transform 0.5s ease;
            height: 200px;
            object-fit: cover;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-free {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .badge-paid {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }

        .badge-popular {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .badge-sold-out {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
        }

        .badge-almost-full {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white;
        }

        .filter-btn {
            transition: all 0.3s ease;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 500;
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
            color: white;
        }

        .filter-btn:not(.active):hover {
            background: #f3f4f6;
        }

        .search-box {
            position: relative;
            transition: all 0.3s ease;
        }

        .search-box:focus-within {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .category-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }
        
        .category-chip {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .category-chip.active {
            border-color: #8b5cf6;
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
            color: white;
        }
        
        .category-chip:not(.active):hover {
            background: #f3f4f6;
        }

        .hidden-event {
            display: none !important;
        }

        /* Logo SVG Styles */
        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-svg {
            width: 45px;
            height: 45px;
            filter: drop-shadow(0 2px 8px rgba(139, 92, 246, 0.3));
            transition: transform 0.3s ease;
        }

        .logo-svg:hover {
            transform: scale(1.05) rotate(-5deg);
        }

        .logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .logo-text-main {
            font-size: 24px;
            font-weight: 800;
            color: #1f2937;
            letter-spacing: -0.5px;
        }

        .logo-text-sub {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Dropdown Menu Styles */
        .dropdown-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }

        .dropdown-group:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* Line clamp utilities */
        .line-clamp-1 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
        }

        .line-clamp-2 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .line-clamp-3 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo avec SVG personnalisé -->
                <a href="{{ route('events.index') }}" class="logo-container">
                    <!-- Logo SVG -->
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
                    
                    <!-- Texte du logo -->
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
                        
                        <!-- Dropdown Menu -->
                        <div class="dropdown-menu absolute top-full right-0 mt-2 w-56 bg-white rounded-xl shadow-xl py-2 z-50 border border-gray-100">
                            <!-- Header -->
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name ?? 'User' }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email ?? 'user@example.com' }}</p>
                            </div>
                            
                            <!-- Menu Items -->
                            <div class="py-2">
                                <!-- Dashboard -->
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors duration-200 group">
                                    <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-purple-100 text-purple-600 group-hover:bg-purple-200 transition-colors duration-200">
                                        <i class="fas fa-tachometer-alt text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm">Dashboard</p>
                                        <p class="text-xs text-gray-500 mt-0.5">Vue d'ensemble</p>
                                    </div>
                                </a>
                                
                                <!-- Gérer Événements -->
                                <a href="{{ route('admin.events.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200 group">
                                    <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-blue-100 text-blue-600 group-hover:bg-blue-200 transition-colors duration-200">
                                        <i class="fas fa-calendar-alt text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm">Gérer Événements</p>
                                        <p class="text-xs text-gray-500 mt-0.5">Tous les événements</p>
                                    </div>
                                </a>
                                
                                <!-- Catégories -->
                                <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors duration-200 group">
                                    <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-green-100 text-green-600 group-hover:bg-green-200 transition-colors duration-200">
                                        <i class="fas fa-tags text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm">Catégories</p>
                                        <p class="text-xs text-gray-500 mt-0.5">Gérer les catégories</p>
                                    </div>
                                </a>
                                
                                <!-- Utilisateurs -->
                                <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors duration-200 group">
                                    <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-orange-100 text-orange-600 group-hover:bg-orange-200 transition-colors duration-200">
                                        <i class="fas fa-users text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm">Utilisateurs</p>
                                        <p class="text-xs text-gray-500 mt-0.5">Gérer les utilisateurs</p>
                                    </div>
                                </a>
                                
                                <!-- Settings -->
                                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors duration-200 group">
                                    <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-indigo-100 text-indigo-600 group-hover:bg-indigo-200 transition-colors duration-200">
                                        <i class="fas fa-cog text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm">Paramètres</p>
                                        <p class="text-xs text-gray-500 mt-0.5">Personnaliser votre compte</p>
                                    </div>
                                </a>
                            </div>
                            
                            <!-- Logout -->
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
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-tachometer-alt mr-4 text-gray-500"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                <!-- Gérer Événements -->
                <a href="{{ route('admin.events.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-calendar-alt mr-4 text-gray-500"></i>
                    <span class="font-medium">Gérer Événements</span>
                </a>
                
                <!-- Catégories -->
                <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-tags mr-4 text-gray-500"></i>
                    <span class="font-medium">Catégories</span>
                </a>
                
                <!-- Utilisateurs -->
                <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-users mr-4 text-gray-500"></i>
                    <span class="font-medium">Utilisateurs</span>
                </a>
                
                <!-- Settings -->
                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-cog mr-4 text-gray-500"></i>
                    <span class="font-medium">Paramètres</span>
                </a>
                
                <!-- Logout -->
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

    <!-- Hero Section with Video -->
    <section class="hero-video">
        <div class="video-overlay"></div>
        <video autoplay muted loop playsinline>
            <source src="https://assets.mixkit.co/videos/preview/mixkit-group-of-people-celebrating-a-victory-4642-large.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        
        <div class="relative z-10 h-full flex items-center justify-center">
            <div class="text-center text-white px-4 max-w-4xl">
                <h1 class="hero-title text-4xl md:text-6xl font-bold mb-6 leading-tight">
                    <span class="block">Discover Amazing</span>
                    <span class="gradient-text">Events</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-200 mb-10 max-w-2xl mx-auto leading-relaxed">
                    Find and book the best events around you. From conferences to concerts, 
                    discover unforgettable experiences.
                </p>
                
                <!-- Search Box avec recherche en temps réel -->
                <div class="search-box max-w-2xl mx-auto bg-white/20 backdrop-blur-sm rounded-full p-2">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <input 
                                type="text" 
                                id="searchInput"
                                placeholder="Search events, categories, or locations..."
                                class="w-full px-6 py-4 bg-transparent text-white placeholder-gray-300 focus:outline-none"
                            >
                        </div>
                        <button type="button" id="searchButton" class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-8 py-4 rounded-full font-semibold hover:from-purple-700 hover:to-indigo-700 transition-all flex items-center">
                            <i class="fas fa-search mr-2"></i>Search
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Quick Category Filters -->
        <div class="mb-6">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">CATEGORIES</h3>
            <div class="category-filter">
                <a href="{{ route('events.index') }}" 
                   class="category-chip {{ !request('category') || request('category') == 'all' ? 'active' : '' }}">
                   All Events
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('events.index', ['category' => $category->id]) }}" 
                       class="category-chip {{ request('category') == $category->id ? 'active' : '' }}"
                       style="color: {{ $category->color ?? '#8b5cf6' }}; border-color: {{ $category->color ?? '#8b5cf6' }}">
                       {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Filters Section -->
        <div class="mb-8 bg-white rounded-xl shadow-lg p-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-1">
                        Upcoming Events
                        <span class="text-purple-600" id="eventCount">({{ $events->total() }})</span>
                    </h2>
                    <p class="text-gray-600">Find events that match your interests</p>
                </div>
                
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <div class="flex items-center space-x-2">
                        <span class="text-gray-700 text-sm font-medium">Sort by:</span>
                        <select name="sort" id="sortSelect" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                            <option value="date_asc" {{ request('sort') == 'date_asc' ? 'selected' : '' }}>Date: Earliest</option>
                            <option value="date_desc" {{ request('sort') == 'date_desc' ? 'selected' : '' }}>Date: Latest</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </div>
                    
                    <button id="filterToggle" class="sm:hidden bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors text-sm">
                        <i class="fas fa-filter mr-2"></i>More Filters
                    </button>
                </div>
            </div>

            <!-- Filter Options -->
            <div id="filterSection" class="hidden sm:block">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">PRICE</h3>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('events.index', array_merge(request()->except('price'), ['price' => 'all'])) }}" 
                               class="filter-btn {{ !request('price') || request('price') == 'all' ? 'active' : '' }}">
                               All Prices
                            </a>
                            <a href="{{ route('events.index', array_merge(request()->except('price'), ['price' => 'free'])) }}" 
                               class="filter-btn {{ request('price') == 'free' ? 'active' : '' }}">
                               <i class="fas fa-gift mr-2"></i>Free
                            </a>
                            <a href="{{ route('events.index', array_merge(request()->except('price'), ['price' => 'paid'])) }}" 
                               class="filter-btn {{ request('price') == 'paid' ? 'active' : '' }}">
                               <i class="fas fa-ticket-alt mr-2"></i>Paid
                            </a>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">DATE</h3>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('events.index', array_merge(request()->except('date'), ['date' => 'all'])) }}" 
                               class="filter-btn {{ !request('date') ? 'active' : '' }}">
                               Any Date
                            </a>
                            <a href="{{ route('events.index', array_merge(request()->except('date'), ['date' => 'today'])) }}" 
                               class="filter-btn {{ request('date') == 'today' ? 'active' : '' }}">
                               Today
                            </a>
                            <a href="{{ route('events.index', array_merge(request()->except('date'), ['date' => 'week'])) }}" 
                               class="filter-btn {{ request('date') == 'week' ? 'active' : '' }}">
                               This Week
                            </a>
                            <a href="{{ route('events.index', array_merge(request()->except('date'), ['date' => 'month'])) }}" 
                               class="filter-btn {{ request('date') == 'month' ? 'active' : '' }}">
                               This Month
                            </a>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">ACTIONS</h3>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('events.index') }}" class="inline-flex items-center text-red-600 hover:text-red-700 font-medium text-sm">
                                <i class="fas fa-times-circle mr-2"></i>
                                Clear Filters
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Events Grid -->
        <div id="eventsContainer">
            @if($events->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12" id="eventsGrid">
                    @foreach($events as $index => $event)
                        <div class="event-card bg-white rounded-xl shadow-lg overflow-hidden animate-fade-in-up" 
                             style="animation-delay: {{ $index * 0.1 }}s"
                             data-title="{{ strtolower($event->title) }}"
                             data-description="{{ strtolower($event->description) }}"
                             data-place="{{ strtolower($event->place) }}"
                             data-category="{{ strtolower($event->category->name ?? '') }}">
                            <!-- Event Image -->
                            <div class="relative overflow-hidden">
                                @if($event->image)
                                    <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="event-image w-full">
                                @else
                                    <div class="event-image w-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center">
                                        <i class="fas fa-calendar text-white text-5xl"></i>
                                    </div>
                                @endif
                                
                                <!-- Badges -->
                                <div class="absolute top-3 left-3 flex flex-col gap-2">
                                    @if($event->is_free)
                                        <span class="badge badge-free">FREE</span>
                                    @else
                                        <span class="badge badge-paid">${{ number_format($event->price, 2) }}</span>
                                    @endif
                                    
                                    @if($event->available_seats == 0)
                                        <span class="badge badge-sold-out">SOLD OUT</span>
                                    @elseif($event->available_seats < 5)
                                        <span class="badge badge-almost-full">ALMOST FULL</span>
                                    @endif
                                </div>
                                
                                <!-- Date Badge -->
                                <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm rounded-lg px-3 py-1 text-center">
                                    <div class="text-sm font-bold text-gray-900">{{ $event->start_date->format('d') }}</div>
                                    <div class="text-xs text-gray-600">{{ $event->start_date->format('M') }}</div>
                                </div>
                            </div>
                            
                            <!-- Event Content -->
                            <div class="p-5">
                                <!-- Category -->
                                <div class="flex items-center mb-2">
                                    <span class="w-2 h-2 rounded-full mr-2" style="background: {{ $event->category->color ?? '#8b5cf6' }}"></span>
                                    <span class="text-xs font-medium text-gray-500">{{ $event->category->name ?? 'General' }}</span>
                                </div>
                                
                                <!-- Title -->
                                <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-1">{{ $event->title }}</h3>
                                
                                <!-- Description -->
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($event->description, 70) }}</p>
                                
                                <!-- Details -->
                                <div class="space-y-2 mb-5">
                                    <div class="flex items-center text-gray-500 text-xs">
                                        <i class="far fa-calendar-alt mr-2 w-4"></i>
                                        <span>{{ $event->start_date->format('D, M d • h:i A') }}</span>
                                    </div>
                                    <div class="flex items-center text-gray-500 text-xs">
                                        <i class="fas fa-map-marker-alt mr-2 w-4"></i>
                                        <span class="truncate">{{ $event->place }}</span>
                                    </div>
                                    <div class="flex items-center text-gray-500 text-xs">
                                        <i class="fas fa-users mr-2 w-4"></i>
                                        <span>{{ $event->available_seats }} seats left</span>
                                    </div>
                                </div>
                                
                                <!-- Boutons -->
                                <div class="flex gap-2">
                                    <a href="{{ route('events.show', $event) }}" 
                                       class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-2 rounded-lg font-semibold text-sm hover:from-purple-700 hover:to-indigo-700 transition-all hover:shadow-md flex-1 text-center">
                                        Voir Détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="mt-6">
                    {{ $events->links() }}
                </div>
            @else
                <!-- No Events Found -->
                <div class="text-center py-16">
                    <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-times text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-700 mb-3">No Events Found</h3>
                    <p class="text-gray-500 max-w-md mx-auto mb-8 text-sm">
                        We couldn't find any events matching your criteria. Try adjusting your filters or check back later.
                    </p>
                    <a href="{{ route('events.index') }}" class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-2 rounded-lg font-semibold text-sm hover:shadow-lg transition-all">
                        <i class="fas fa-redo mr-2"></i>Reset Filters
                    </a>
                </div>
            @endif
        </div>

        <!-- Message No Results (pour recherche en temps réel) -->
        <div id="noResultsMessage" class="text-center py-16 hidden">
            <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center">
                <i class="fas fa-search text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-700 mb-3">Aucun événement trouvé</h3>
            <p class="text-gray-500 max-w-md mx-auto mb-8 text-sm">
                Aucun événement ne correspond à votre recherche. Essayez avec d'autres mots-clés.
            </p>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-12 pb-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- Logo & Description -->
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <!-- Logo SVG dans le footer -->
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="footerLogoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#8B5CF6;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#EC4899;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <circle cx="20" cy="20" r="19" fill="url(#footerLogoGradient)" opacity="0.2"/>
                            <rect x="8" y="10" width="24" height="22" rx="3" fill="url(#footerLogoGradient)"/>
                            <rect x="8" y="10" width="24" height="6" rx="3" fill="url(#footerLogoGradient)" opacity="0.9"/>
                            <circle cx="13" cy="11" r="1.5" fill="white"/>
                            <circle cx="20" cy="11" r="1.5" fill="white"/>
                            <circle cx="27" cy="11" r="1.5" fill="white"/>
                        </svg>
                        <span class="text-2xl font-bold">Event Planner</span>
                    </div>
                    <p class="text-gray-400 text-sm">
                        Your ultimate destination for discovering and booking amazing events worldwide.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-6">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('events.index') }}" class="text-gray-400 hover:text-white transition-colors text-sm">Home</a></li>
                        <li><a href="{{ route('profile.show') }}" class="text-gray-400 hover:text-white transition-colors text-sm">My Profile</a></li>
                        <li><a href="{{ route('user.bookings.index') }}" class="text-gray-400 hover:text-white transition-colors text-sm">My Bookings</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">How It Works</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h3 class="text-lg font-semibold mb-6">Support</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Help Center</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Contact Us</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Privacy Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Terms of Service</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-semibold mb-6">Contact Us</h3>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-purple-400 text-sm"></i>
                            <span class="text-gray-400 text-sm">contact@eventplanner.com</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-purple-400 text-sm"></i>
                            <span class="text-gray-400 text-sm">+1 (555) 123-4567</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-map-marker-alt text-purple-400 text-sm"></i>
                            <span class="text-gray-400 text-sm">123 Event Street, City</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social & Copyright -->
            <div class="border-t border-gray-800 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0">
                        <p class="text-gray-400 text-sm">&copy; 2024 Event Planner. All rights reserved.</p>
                    </div>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // ========== MOBILE MENU ==========
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
                
                const icon = mobileMenuButton.querySelector('i');
                if (mobileMenu.classList.contains('hidden')) {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                } else {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                }
            });
            
            document.addEventListener('click', function(event) {
                if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                    mobileMenu.classList.add('hidden');
                    const icon = mobileMenuButton.querySelector('i');
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            });
        }

        // ========== FILTER TOGGLE ==========
        const filterToggle = document.getElementById('filterToggle');
        const filterSection = document.getElementById('filterSection');
        
        if (filterToggle && filterSection) {
            filterToggle.addEventListener('click', function() {
                filterSection.classList.toggle('hidden');
                
                const icon = filterToggle.querySelector('i');
                if (filterSection.classList.contains('hidden')) {
                    filterToggle.innerHTML = '<i class="fas fa-filter mr-2"></i>More Filters';
                } else {
                    filterToggle.innerHTML = '<i class="fas fa-times mr-2"></i>Close Filters';
                }
            });
        }

        // ========== SORT SELECT CHANGE ==========
        const sortSelect = document.getElementById('sortSelect');
        if (sortSelect) {
            sortSelect.addEventListener('change', function() {
                const url = new URL(window.location.href);
                url.searchParams.set('sort', this.value);
                window.location.href = url.toString();
            });
        }

        // ========== RECHERCHE EN TEMPS RÉEL ==========
        const searchInput = document.getElementById('searchInput');
        const searchButton = document.getElementById('searchButton');
        const eventCards = document.querySelectorAll('.event-card');
        const noResultsMessage = document.getElementById('noResultsMessage');
        const eventsGrid = document.getElementById('eventsGrid');
        const eventCount = document.getElementById('eventCount');

        function filterEvents() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;

            eventCards.forEach(card => {
                const title = card.getAttribute('data-title');
                const description = card.getAttribute('data-description');
                const place = card.getAttribute('data-place');
                const category = card.getAttribute('data-category');

                const matches = title.includes(searchTerm) || 
                               description.includes(searchTerm) || 
                               place.includes(searchTerm) || 
                               category.includes(searchTerm);

                if (searchTerm === '' || matches) {
                    card.classList.remove('hidden-event');
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.classList.add('hidden-event');
                    card.style.display = 'none';
                }
            });

            if (visibleCount === 0 && searchTerm !== '') {
                if (noResultsMessage) noResultsMessage.classList.remove('hidden');
                if (eventsGrid) eventsGrid.classList.add('hidden');
            } else {
                if (noResultsMessage) noResultsMessage.classList.add('hidden');
                if (eventsGrid) eventsGrid.classList.remove('hidden');
            }

            if (eventCount) {
                if (searchTerm !== '') {
                    eventCount.textContent = `(${visibleCount})`;
                } else {
                    eventCount.textContent = `({{ $events->total() }})`;
                }
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', filterEvents);
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    filterEvents();
                }
            });
        }

        if (searchButton) {
            searchButton.addEventListener('click', filterEvents);
        }

        // ========== FILTER BUTTONS ACTIVE STATE ==========
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn, .category-chip');
            const currentUrl = window.location.href;
            
            filterButtons.forEach(button => {
                if (button.href === currentUrl) {
                    button.classList.add('active');
                }
            });
        });

        // ========== VIDEO CONTROLS ==========
        const video = document.querySelector('video');
        if (video) {
            video.volume = 0.3;
            video.playbackRate = 0.9;
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        video.play().catch(e => console.log("Video autoplay prevented:", e));
                    } else {
                        video.pause();
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(video);
        }

        // ========== EVENT CARDS HOVER EFFECT ==========
        document.querySelectorAll('.event-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.zIndex = '10';
                this.style.boxShadow = '0 25px 50px rgba(0, 0, 0, 0.15)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.zIndex = '1';
                this.style.boxShadow = '';
            });
        });

        // ========== DROPDOWN ARROW ANIMATION ==========
        document.querySelectorAll('.dropdown-group').forEach(group => {
            const arrow = group.querySelector('.dropdown-arrow');
            if (arrow) {
                group.addEventListener('mouseenter', () => {
                    arrow.style.transform = 'rotate(180deg)';
                });
                
                group.addEventListener('mouseleave', () => {
                    arrow.style.transform = 'rotate(0deg)';
                });
            }
        });

        // ========== LOADING ANIMATIONS ==========
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-in-up');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.event-card').forEach(card => {
                observer.observe(card);
            });
        });
    </script>
</body>
</html>