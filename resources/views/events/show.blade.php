<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }} - Event Planner</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gradient-text { 
            background: linear-gradient(135deg, #f59e0b 0%, #ef4444 50%, #8b5cf6 100%); 
            -webkit-background-clip: text; 
            background-clip: text; 
            color: transparent; 
        }
        .event-header { 
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.9) 0%, rgba(139, 92, 246, 0.85) 100%); 
        }
        
        /* CORRECTION ICI : Sidebar sans sticky, position normale */
        .sticky-sidebar {
            position: relative;
            top: 0;
            /* Pas de position sticky = pas de mouvement */
        }

        /* Navigation Styles */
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
            flex-shrink: 0;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
            transition: filter 0.3s ease;
        }

        .logo-container:hover .logo-svg {
            filter: drop-shadow(0 4px 8px rgba(139, 92, 246, 0.3));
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
            letter-spacing: -0.5px;
        }

        .logo-text-sub {
            font-size: 11px;
            font-weight: 600;
            color: #6366F1;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Dropdown Menu Styles */
        .dropdown-group {
            position: relative;
        }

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
        }

        .dropdown-group:hover .dropdown-arrow {
            transform: rotate(180deg);
        }

        /* Mobile Menu Styles */
        #mobile-menu {
            animation: slideDown 0.3s ease;
        }

        #mobile-menu.hidden {
            animation: slideUp 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUp {
            from {
                opacity: 1;
                transform: translateY(0);
            }
            to {
                opacity: 0;
                transform: translateY(-10px);
            }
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
                    <a href="{{ route('events.index') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors duration-200 flex items-center py-2">
                        <i class="fas fa-home mr-2 text-sm"></i>Home
                    </a>
                    <a href="{{ route('user.bookings.index') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors duration-200 flex items-center py-2">
                        <i class="fas fa-ticket-alt mr-2 text-sm"></i>My Bookings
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
                                <!-- PROFIL - LIEN CORRIGÉ -->
                                <a href="{{ route('profile.show') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors duration-200 group">
                                    <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-purple-100 text-purple-600 group-hover:bg-purple-200 transition-colors duration-200">
                                        <i class="fas fa-user text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm">Mon Profil</p>
                                        <p class="text-xs text-gray-500 mt-0.5">Gérer vos informations</p>
                                    </div>
                                </a>
                                
                                <!-- Mes Réservations -->
                                <a href="{{ route('user.bookings.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200 group">
                                    <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-blue-100 text-blue-600 group-hover:bg-blue-200 transition-colors duration-200">
                                        <i class="fas fa-ticket-alt text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm">Mes Réservations</p>
                                        <p class="text-xs text-gray-500 mt-0.5">Voir toutes mes réservations</p>
                                    </div>
                                </a>
                                
                                <!-- Settings -->
                                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors duration-200 group">
                                    <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-green-100 text-green-600 group-hover:bg-green-200 transition-colors duration-200">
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
                <!-- Home -->
                <a href="{{ route('events.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-home mr-4 text-gray-500"></i>
                    <span class="font-medium">Home</span>
                </a>
                
                <!-- My Bookings -->
                <a href="{{ route('user.bookings.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-ticket-alt mr-4 text-gray-500"></i>
                    <span class="font-medium">My Bookings</span>
                </a>
                
                <!-- Profile -->
                <a href="{{ route('profile.show') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-user mr-4 text-gray-500"></i>
                    <span class="font-medium">Mon Profil</span>
                </a>
                
                <!-- Settings -->
                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-600 rounded-lg transition-colors duration-200">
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

    <!-- Event Header -->
    <div class="event-header text-white py-16 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col lg:flex-row gap-8 items-start">
                <!-- Event Image -->
                <div class="lg:w-2/5">
                    @if($event->image)
                        <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="w-full h-80 object-cover rounded-2xl shadow-2xl">
                    @else
                        <div class="w-full h-80 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl shadow-2xl flex items-center justify-center">
                            <i class="fas fa-calendar text-white text-8xl"></i>
                        </div>
                    @endif
                </div>

                <!-- Event Info -->
                <div class="lg:w-3/5">
                    <!-- Badges -->
                    <div class="flex flex-wrap gap-3 mb-4">
                        <span class="bg-purple-500 text-white px-4 py-2 rounded-full font-bold text-sm">
                            {{ $event->category->name ?? 'General' }}
                        </span>
                        @if($event->is_free)
                            <span class="bg-green-500 text-white px-4 py-2 rounded-full font-bold text-sm">GRATUIT</span>
                        @else
                            <span class="bg-yellow-500 text-white px-4 py-2 rounded-full font-bold text-sm">
                                ${{ number_format($event->price, 2) }}
                            </span>
                        @endif
                        @if($event->available_seats == 0)
                            <span class="bg-red-600 text-white px-4 py-2 rounded-full font-bold text-sm">SOLD OUT</span>
                        @elseif($event->available_seats < 5)
                            <span class="bg-orange-500 text-white px-4 py-2 rounded-full font-bold text-sm">ALMOST FULL</span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h1 class="text-3xl md:text-4xl font-bold mb-4">{{ $event->title }}</h1>

                    <!-- Meta Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="flex items-center">
                            <i class="far fa-calendar-alt text-xl mr-4"></i>
                            <div>
                                <div class="font-bold">{{ $event->start_date->translatedFormat('l d F Y') }}</div>
                                <div class="text-gray-200">{{ $event->start_date->format('H:i') }} - {{ $event->end_date->format('H:i') }}</div>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt text-xl mr-4"></i>
                            <div>
                                <div class="font-bold">Lieu</div>
                                <div class="text-gray-200">{{ $event->place }}</div>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-users text-xl mr-4"></i>
                            <div>
                                <div class="font-bold">Places disponibles</div>
                                <div class="text-gray-200">{{ $event->available_seats }} sur {{ $event->capacity }}</div>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-user text-xl mr-4"></i>
                            <div>
                                <div class="font-bold">Organisateur</div>
                                <div class="text-gray-200">{{ $event->creator->name }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Description & Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Description -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Description</h2>
                    <div class="prose max-w-none text-gray-600 whitespace-pre-line">
                        {{ $event->description }}
                    </div>
                </div>

                <!-- Section de réservation -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Réserver cet événement</h2>
                    
                    @if($isRegistered)
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                                <div>
                                    <div class="font-bold text-green-800">Vous êtes déjà inscrit !</div>
                                    <div class="text-green-600 text-sm">
                                        Référence: {{ $userRegistration->booking_reference ?? 'N/A' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($event->available_seats > 0)
                        <form action="{{ route('events.book', $event) }}" method="POST">
                            @csrf
                            
                            <div class="space-y-4">
                                <!-- Nombre de tickets -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Nombre de tickets
                                    </label>
                                    <select name="tickets_count" 
                                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        @for($i = 1; $i <= min(10, $event->available_seats); $i++)
                                            <option value="{{ $i }}">{{ $i }} ticket(s)</option>
                                        @endfor
                                    </select>
                                </div>
                                
                                <!-- Demandes spéciales -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Demandes spéciales (optionnel)
                                    </label>
                                    <textarea name="special_requests" 
                                            rows="3" 
                                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                            placeholder="Allergies, besoins particuliers, etc."></textarea>
                                </div>
                                
                                <!-- Prix total -->
                                @if(!$event->is_free)
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">Prix unitaire:</span>
                                        <span class="font-bold">${{ number_format($event->price, 2) }}</span>
                                    </div>
                                    <div class="flex justify-between items-center mt-2">
                                        <span class="text-gray-600">Total:</span>
                                        <span class="text-xl font-bold text-purple-600" id="totalPrice">
                                            ${{ number_format($event->price, 2) }}
                                        </span>
                                    </div>
                                </div>
                                @endif
                                
                                <!-- Bouton de réservation -->
                                <button type="submit" 
                                        class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-3 rounded-lg font-bold text-lg hover:shadow-xl transition-all flex items-center justify-center gap-2">
                                    <i class="fas fa-ticket-alt"></i>
                                    Réserver maintenant
                                </button>
                                
                                @guest
                                <p class="text-center text-gray-500 text-sm mt-2">
                                    <a href="{{ route('login') }}" class="text-purple-600 hover:text-purple-700">Connectez-vous</a> 
                                    pour réserver cet événement
                                </p>
                                @endguest
                            </div>
                        </form>
                    @else
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <i class="fas fa-times-circle text-red-500 text-xl mr-3"></i>
                                <div class="font-bold text-red-800">Complet</div>
                            </div>
                            <p class="text-red-600 text-sm mt-2">
                                Cet événement n'a plus de places disponibles.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Agenda/Schedule -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Programme</h2>
                    <div class="space-y-4">
                        <div class="border-l-4 border-purple-500 pl-4 py-3">
                            <div class="font-bold text-gray-900">Accueil et enregistrement</div>
                            <div class="text-gray-600">{{ $event->start_date->format('H:i') }}</div>
                        </div>
                        <div class="border-l-4 border-purple-500 pl-4 py-3">
                            <div class="font-bold text-gray-900">Programme principal</div>
                            <div class="text-gray-600">
                                {{ $event->start_date->addHour()->format('H:i') }} - 
                                {{ $event->end_date->subHour()->format('H:i') }}
                            </div>
                        </div>
                        <div class="border-l-4 border-purple-500 pl-4 py-3">
                            <div class="font-bold text-gray-900">Clôture et réseautage</div>
                            <div class="text-gray-600">{{ $event->end_date->format('H:i') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Location Map -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Lieu</h2>
                    <div class="h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-map-marker-alt text-4xl text-gray-400 mb-4"></i>
                            <p class="text-gray-600 font-bold text-lg">{{ $event->place }}</p>
                            <button class="mt-4 text-purple-600 hover:text-purple-700 font-medium">
                                <i class="fas fa-directions mr-2"></i>Obtenir l'itinéraire
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sidebar - CORRECTION ICI -->
            <div class="space-y-6">
                <!-- Quick Info Box - SIDEBAR FIXE SANS MOUVEMENT -->
                <div class="bg-white rounded-xl shadow-lg p-6 sticky-sidebar">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Informations rapides</h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Statut:</span>
                            <span class="font-bold {{ $event->available_seats > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $event->available_seats > 0 ? 'Disponible' : 'Complet' }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Places restantes:</span>
                            <span class="font-bold {{ $event->available_seats < 10 ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $event->available_seats }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Date:</span>
                            <span class="font-bold">{{ $event->start_date->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Heure:</span>
                            <span class="font-bold">{{ $event->start_date->format('H:i') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Durée:</span>
                            <span class="font-bold">
                                {{ $event->start_date->diff($event->end_date)->format('%h heures %i minutes') }}
                            </span>
                        </div>
                    </div>
                    
                    @if($isRegistered && $userRegistration)
                    <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                        <h4 class="font-bold text-blue-800 mb-2">Votre réservation</h4>
                        <div class="space-y-1 text-sm">
                            <div class="flex justify-between">
                                <span class="text-blue-600">Référence:</span>
                                <span class="font-bold">{{ $userRegistration->booking_reference }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-600">Tickets:</span>
                                <span class="font-bold">{{ $userRegistration->tickets_count }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-600">Date réservation:</span>
                                <span>{{ $userRegistration->created_at->format('d/m/Y') }}</span>
                            </div>
                        </div>
                        <a href="{{ route('user.bookings.index') }}" 
                           class="block w-full mt-4 bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            Voir mes réservations
                        </a>
                    </div>
                    @endif
                </div>

                <!-- Organizer Info -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Organisateur</h3>
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white text-2xl"></i>
                        </div>
                        <div>
                            <div class="font-bold text-gray-900">{{ $event->creator->name }}</div>
                            <div class="text-gray-600 text-sm">{{ $event->creator->email }}</div>
                            <div class="flex space-x-2 mt-2">
                                <a href="#" class="text-gray-400 hover:text-blue-600">
                                    <i class="fab fa-facebook text-lg"></i>
                                </a>
                                <a href="#" class="text-gray-400 hover:text-blue-400">
                                    <i class="fab fa-twitter text-lg"></i>
                                </a>
                                <a href="#" class="text-gray-400 hover:text-blue-700">
                                    <i class="fab fa-linkedin text-lg"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Share Event -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Partager</h3>
                    <div class="flex space-x-3">
                        <a href="#" class="flex-1 bg-blue-600 text-white py-3 rounded-lg text-center hover:bg-blue-700 transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="flex-1 bg-blue-400 text-white py-3 rounded-lg text-center hover:bg-blue-500 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="flex-1 bg-red-600 text-white py-3 rounded-lg text-center hover:bg-red-700 transition-colors">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <button onclick="copyEventLink()" 
                                class="flex-1 bg-gray-800 text-white py-3 rounded-lg text-center hover:bg-gray-900 transition-colors">
                            <i class="fas fa-link"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODIFICATION ICI : Événements similaires -->
        @if($similarEvents->count() > 0)
            <div class="mt-12">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Événements similaires</h2>
                    <a href="{{ route('events.index') }}" class="text-purple-600 hover:text-purple-700 font-medium">
                        Voir tous <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($similarEvents as $similarEvent)
                        <a href="{{ route('events.show', $similarEvent) }}" 
                           class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow block">
                            <div class="h-48 bg-gradient-to-br from-purple-500 to-pink-500"></div>
                            <div class="p-6">
                                <h3 class="font-bold text-gray-900 mb-2">{{ $similarEvent->title }}</h3>
                                <div class="flex items-center text-gray-600 text-sm mb-3">
                                    <i class="far fa-calendar-alt mr-2"></i>
                                    {{ $similarEvent->start_date->translatedFormat('d M Y') }}
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-purple-600">
                                        @if($similarEvent->is_free)
                                            GRATUIT
                                        @else
                                            ${{ number_format($similarEvent->price, 2) }}
                                        @endif
                                    </span>
                                    <span class="text-gray-500 text-sm">{{ $similarEvent->available_seats }} places</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-12 pb-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- Logo & Description -->
                <div>
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-600 to-indigo-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-star text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold">Event Planner</span>
                    </div>
                    <p class="text-gray-400 text-sm">
                        Votre destination pour découvrir et réserver des événements incroyables.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-6">Liens rapides</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('events.index') }}" class="text-gray-400 hover:text-white transition-colors text-sm">Événements</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Catégories</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Organisateurs</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h3 class="text-lg font-semibold mb-6">Support</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Centre d'aide</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Contact</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">FAQ</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-semibold mb-6">Contact</h3>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-purple-400 text-sm"></i>
                            <span class="text-gray-400 text-sm">contact@eventplanner.com</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-purple-400 text-sm"></i>
                            <span class="text-gray-400 text-sm">+216 29037656</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-800 pt-8 text-center">
                <p class="text-gray-400 text-sm">&copy; 2024 Event Planner. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        // Calculer le prix total
        const price = {{ $event->price }};
        const ticketsSelect = document.querySelector('select[name="tickets_count"]');
        const totalPriceElement = document.getElementById('totalPrice');
        
        if (ticketsSelect && totalPriceElement) {
            ticketsSelect.addEventListener('change', function() {
                const tickets = this.value;
                const total = price * tickets;
                totalPriceElement.textContent = '$' + total.toFixed(2);
            });
        }
        
        // Copier le lien de l'événement
        function copyEventLink() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                const shareButtons = document.querySelectorAll('button[onclick="copyEventLink()"]');
                shareButtons.forEach(button => {
                    const originalHTML = button.innerHTML;
                    button.innerHTML = '<i class="fas fa-check"></i>';
                    button.classList.remove('bg-gray-800');
                    button.classList.add('bg-green-600');
                    
                    setTimeout(() => {
                        button.innerHTML = originalHTML;
                        button.classList.remove('bg-green-600');
                        button.classList.add('bg-gray-800');
                    }, 2000);
                });
            });
        }
        
        // Gestion du formulaire de réservation
        const bookForm = document.querySelector('form[action*="book"]');
        if (bookForm) {
            bookForm.addEventListener('submit', function(e) {
                const button = this.querySelector('button[type="submit"]');
                if (button) {
                    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Traitement...';
                    button.disabled = true;
                }
            });
        }
        
        // Animation au scroll
        document.addEventListener('DOMContentLoaded', function() {
            const animateElements = document.querySelectorAll('.bg-white.rounded-xl');
            animateElements.forEach((element, index) => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    element.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Mobile Menu Toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu when a link is clicked
        const mobileMenuLinks = mobileMenu.querySelectorAll('a, button');
        mobileMenuLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
    </script>
</body>
</html>