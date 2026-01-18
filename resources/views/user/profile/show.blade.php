<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Event Planner</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
            background: linear-gradient(135deg, #f3f4f6 0%, #fdf2f8 50%, #fefce8 100%);
            min-height: 100vh;
        }

        .gradient-text {
            background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .badge-admin {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .badge-organizer {
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
            color: white;
        }

        .badge-user {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
        }

        .btn-primary {
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(139, 92, 246, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
        }

        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .modal.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            width: 100%;
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }

        .modal.active .modal-content {
            transform: translateY(0);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        .sticky-sidebar {
            position: sticky;
            top: 20px;
        }

        /* Logo Styles */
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
    </style>
</head>
<body>
    <!-- Navigation temporaire -->
    <nav class="bg-white shadow-lg py-4 px-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-4">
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
            </div>
            <div class="flex items-center space-x-6">
                <a href="{{ route('events.index') }}" class="text-gray-600 hover:text-purple-600 transition">
                    <i class="fas fa-home mr-2"></i>Événements
                </a>
                <a href="{{ route('profile.edit') }}" class="text-gray-600 hover:text-purple-600 transition">
                    <i class="fas fa-edit mr-2"></i>Modifier
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-700">
                        <i class="fas fa-sign-out-alt mr-2"></i>Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            
            <!-- Header -->
            <div class="mb-10 text-center animate-fade-in">
                <h1 class="text-4xl font-bold text-gray-900 mb-3">Mon Profil</h1>
                <p class="text-gray-600 text-lg">Gérez vos informations personnelles</p>
            </div>

            @if(session('success'))
                <div class="mb-8 card p-6 bg-green-50 border border-green-200 animate-fade-in">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-600 text-xl mr-3"></i>
                        <p class="text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                
                <!-- Sidebar - Photo et Stats -->
                <div class="lg:col-span-1">
                    <div class="card p-6 sticky-sidebar">
                        
                        <!-- Photo de profil -->
                        <div class="text-center mb-8">
                            <div class="relative inline-block mb-6">
                                @if($user->profile_photo)
                                    <img src="{{ asset('storage/' . $user->profile_photo) }}" 
                                         alt="{{ $user->name }}" 
                                         class="w-40 h-40 rounded-full object-cover border-4 border-purple-100 shadow-lg">
                                @else
                                    <div class="w-40 h-40 rounded-full bg-gradient-to-br from-purple-400 to-pink-400 flex items-center justify-center border-4 border-purple-100 shadow-lg">
                                        <span class="text-white text-5xl font-bold">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                                <button onclick="openModal('photoModal')" 
                                        class="absolute bottom-0 right-0 bg-purple-600 text-white p-3 rounded-full hover:bg-purple-700 transition shadow-lg">
                                    <i class="fas fa-camera text-lg"></i>
                                </button>
                            </div>
                            
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $user->name }}</h2>
                            <p class="text-gray-600 mb-4">{{ $user->email }}</p>
                            
                            <div class="mb-6">
                                @if($user->role === 'admin')
                                    <span class="badge badge-admin">Administrateur</span>
                                @elseif($user->role === 'organizer')
                                    <span class="badge badge-organizer">Organisateur</span>
                                @else
                                    <span class="badge badge-user">Participant</span>
                                @endif
                            </div>
                        </div>

                        <!-- Statistiques -->
                        <div class="border-t border-gray-100 pt-6">
                            <h3 class="text-sm font-semibold text-gray-700 mb-4 uppercase tracking-wider">Statistiques</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Réservations confirmées</span>
                                    <span class="font-bold text-purple-600">{{ $user->registrations()->where('status', 'confirmed')->count() }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Événements créés</span>
                                    <span class="font-bold text-purple-600">{{ $user->events()->count() }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Membre depuis</span>
                                    <span class="font-bold text-gray-700">{{ $user->created_at->format('M Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons -->
                        <div class="mt-8 space-y-4">
                            <a href="{{ route('profile.edit') }}" 
                               class="btn-primary w-full flex items-center justify-center">
                                <i class="fas fa-edit mr-2"></i>
                                Modifier le profil
                            </a>
                            
                            <a href="{{ route('user.bookings.index') }}" 
                               class="btn-secondary w-full flex items-center justify-center">
                                <i class="fas fa-ticket-alt mr-2"></i>
                                Mes réservations
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contenu principal -->
                <div class="lg:col-span-3">
                    <div class="space-y-8">
                        
                        <!-- Informations personnelles -->
                        <div class="card p-8 animate-fade-in" style="animation-delay: 0.1s">
                            <h2 class="text-2xl font-bold text-gray-900 mb-8 flex items-center">
                                <i class="fas fa-user-circle text-purple-600 mr-3 text-2xl"></i>
                                Informations personnelles
                            </h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-700">Nom complet</label>
                                    <p class="text-gray-900 text-lg">{{ $user->name }}</p>
                                </div>
                                
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-700">Email</label>
                                    <p class="text-gray-900 text-lg">{{ $user->email }}</p>
                                </div>
                                
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-700">Téléphone</label>
                                    <p class="text-gray-900 text-lg">{{ $user->phone ?? 'Non renseigné' }}</p>
                                </div>
                                
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-700">Ville</label>
                                    <p class="text-gray-900 text-lg">{{ $user->city ?? 'Non renseigné' }}</p>
                                </div>
                                
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-700">Pays</label>
                                    <p class="text-gray-900 text-lg">{{ $user->country ?? 'Non renseigné' }}</p>
                                </div>
                                
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-700">Rôle</label>
                                    <p class="text-gray-900 text-lg">
                                        @if($user->role === 'admin')
                                            <span class="badge badge-admin">Administrateur</span>
                                        @elseif($user->role === 'organizer')
                                            <span class="badge badge-organizer">Organisateur</span>
                                        @else
                                            <span class="badge badge-user">Utilisateur</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            @if($user->bio)
                                <div class="mt-8 pt-8 border-t border-gray-100">
                                    <label class="text-sm font-semibold text-gray-700 mb-4 block">Biographie</label>
                                    <p class="text-gray-900 whitespace-pre-line leading-relaxed">{{ $user->bio }}</p>
                                </div>
                            @endif

                            @if($user->address)
                                <div class="mt-8 pt-8 border-t border-gray-100">
                                    <label class="text-sm font-semibold text-gray-700 mb-4 block">Adresse complète</label>
                                    <p class="text-gray-900 text-lg">{{ $user->address }}</p>
                                    @if($user->city || $user->country)
                                        <p class="text-gray-600 mt-2">
                                            {{ $user->city ? $user->city . ', ' : '' }}{{ $user->country ?? '' }}
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Activité récente -->
                        <div class="card p-8 animate-fade-in" style="animation-delay: 0.2s">
                            <h2 class="text-2xl font-bold text-gray-900 mb-8 flex items-center">
                                <i class="fas fa-history text-purple-600 mr-3 text-2xl"></i>
                                Activité récente
                            </h2>
                            
                            @php
                                $recentBookings = $user->registrations()
                                    ->with('event')
                                    ->latest()
                                    ->take(5)
                                    ->get();
                            @endphp

                            @if($recentBookings->count() > 0)
                                <div class="space-y-4">
                                    @foreach($recentBookings as $booking)
                                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                            <div class="flex items-center space-x-4">
                                                <div class="w-12 h-12 bg-gradient-to-br from-purple-100 to-pink-100 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-calendar text-purple-600 text-xl"></i>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-gray-900">{{ $booking->event->title ?? 'Événement supprimé' }}</p>
                                                    <p class="text-sm text-gray-600">
                                                        <i class="far fa-clock mr-1"></i>
                                                        {{ $booking->created_at->diffForHumans() }}
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="px-3 py-1 text-sm font-semibold rounded-full
                                                {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                {{ $booking->status === 'confirmed' ? 'Confirmé' : 'Annulé' }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <i class="fas fa-calendar-times text-gray-300 text-5xl mb-4"></i>
                                    <p class="text-gray-500">Aucune activité récente</p>
                                </div>
                            @endif
                            
                            @if($user->registrations()->count() > 0)
                                <div class="mt-8 text-center">
                                    <a href="{{ route('user.bookings.index') }}" 
                                       class="text-purple-600 hover:text-purple-700 font-semibold inline-flex items-center">
                                        Voir toutes mes réservations
                                        <i class="fas fa-arrow-right ml-2"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour changer la photo -->
    <div id="photoModal" class="modal">
        <div class="modal-content">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Photo de profil</h3>
                <button onclick="closeModal('photoModal')" 
                        class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <!-- Upload photo -->
            <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Choisir une nouvelle photo
                    </label>
                    <input type="file" name="profile_photo" accept="image/*" required
                           class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg">
                    @error('profile_photo')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" 
                        class="btn-primary w-full py-3">
                    <i class="fas fa-upload mr-2"></i>
                    Télécharger
                </button>
            </form>

            @if($user->profile_photo)
                <form action="{{ route('profile.photo.delete') }}" method="POST" class="mt-4">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer votre photo de profil ?')"
                            class="w-full bg-red-100 text-red-600 py-3 rounded-lg font-semibold hover:bg-red-200 transition">
                        <i class="fas fa-trash mr-2"></i>
                        Supprimer la photo
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Gestion des modals
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Fermer modals avec Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal('photoModal');
            }
        });

        // Fermer modals en cliquant à l'extérieur
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal(this.id);
                }
            });
        });

        // Animation au scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, { threshold: 0.1 });

        // Observer toutes les cartes
        document.querySelectorAll('.card').forEach(card => {
            observer.observe(card);
        });
    </script>
</body>
</html>