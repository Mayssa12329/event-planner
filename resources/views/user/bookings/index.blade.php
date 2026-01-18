<!-- resources/views/user/bookings/index.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Bookings - Event Planner</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        .booking-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .booking-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-confirmed {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        
        .status-cancelled {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }
        
        .action-btn {
            transition: all 0.3s ease;
        }
        
        .action-btn:hover:not(:disabled) {
            transform: translateY(-1px);
        }
        
        .empty-state {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }
        
        .tab {
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
            cursor: pointer;
        }
        
        .tab.active {
            border-bottom-color: #8b5cf6;
            color: #8b5cf6;
            font-weight: 600;
        }

        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }

        .slide-out {
            animation: slideOut 0.3s ease forwards;
        }

        /* Logo Styles */
        .logo-svg {
            width: 45px;
            height: 45px;
            filter: drop-shadow(0 2px 8px rgba(139, 92, 246, 0.3));
            transition: transform 0.3s ease;
        }

        .logo-svg:hover {
            transform: scale(1.05) rotate(-5deg);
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
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('events.index') }}" class="flex items-center gap-3">
                    <!-- SVG Logo -->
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
                    
                    <!-- Text Logo -->
                    <div class="flex flex-col leading-tight">
                        <span class="logo-text-main">EventPlanner</span>
                        <span class="logo-text-sub">Book Your Event</span>
                    </div>
                </a>

                <!-- Menu Desktop -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('events.index') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors duration-200 flex items-center py-2">
                        <i class="fas fa-home mr-2 text-sm"></i>Home
                    </a>
                    <a href="{{ route('user.bookings.index') }}" class="text-purple-600 font-medium transition-colors duration-200 flex items-center py-2">
                        <i class="fas fa-ticket-alt mr-2 text-sm"></i>My Bookings
                    </a>
                    
                    <!-- User Dropdown -->
                    <div class="relative dropdown-group">
                        <button class="text-gray-700 hover:text-purple-600 font-medium transition-colors duration-200 flex items-center focus:outline-none py-2">
                            <i class="fas fa-user-circle mr-2 text-lg"></i>
                            <span class="font-medium">{{ Auth::user()->name ?? 'User' }}</span>
                            <i class="fas fa-chevron-down ml-2 text-xs transition-transform duration-200"></i>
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
                                <!-- Profile -->
                                <a href="{{ url('/profile') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors duration-200 group">
                                    <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-full bg-purple-100 text-purple-600 group-hover:bg-purple-200 transition-colors duration-200">
                                        <i class="fas fa-user text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm">Mon Profil</p>
                                        <p class="text-xs text-gray-500 mt-0.5">Gérer vos informations</p>
                                    </div>
                                </a>
                                
                                <!-- My Bookings -->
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
                                <a href="{{ url('/profile/edit') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors duration-200 group">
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

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center gap-4">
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
                <a href="{{ url('/profile') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-user mr-4 text-gray-500"></i>
                    <span class="font-medium">Mon Profil</span>
                </a>
                
                <!-- Settings -->
                <a href="{{ url('/profile/edit') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-600 rounded-lg transition-colors duration-200">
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

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">My Bookings</h1>
            <p class="text-gray-600">Manage all your event bookings</p>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Bookings</p>
                        <p class="text-3xl font-bold text-gray-900" id="total-bookings">{{ $totalBookings }}</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-ticket-alt text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Confirmed</p>
                        <p class="text-3xl font-bold text-gray-900" id="confirmed-bookings">{{ $confirmedBookings }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-check-circle text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Upcoming</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $upcomingBookings }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Cancelled</p>
                        <p class="text-3xl font-bold text-gray-900" id="cancelled-bookings">{{ $cancelledBookings }}</p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-times-circle text-red-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                    <p class="text-green-800 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                    <p class="text-red-800 font-medium">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Tabs -->
        <div class="flex space-x-6 border-b mb-6">
            <a href="{{ route('user.bookings.index') }}" 
               class="tab pb-2 {{ !request('filter') || request('filter') == 'upcoming' ? 'active' : '' }}">
                <i class="fas fa-clock mr-2"></i>Upcoming
            </a>
            <a href="{{ route('user.bookings.index', ['filter' => 'past']) }}" 
               class="tab pb-2 {{ request('filter') == 'past' ? 'active' : '' }}">
                <i class="fas fa-history mr-2"></i>Past
            </a>
            <a href="{{ route('user.bookings.index', ['filter' => 'cancelled']) }}" 
               class="tab pb-2 {{ request('filter') == 'cancelled' ? 'active' : '' }}">
                <i class="fas fa-times-circle mr-2"></i>Cancelled
            </a>
        </div>

        <!-- Bookings List -->
        @if($bookings->count() > 0)
            <div class="space-y-4" id="bookings-container">
                @foreach($bookings as $booking)
                    <div class="booking-card bg-white rounded-xl shadow p-6" id="booking-{{ $booking->id }}">
                        <div class="flex flex-col lg:flex-row gap-6">
                            <!-- Event Image -->
                            <div class="lg:w-1/5">
                                @if($booking->event && $booking->event->image)
                                    <img src="{{ $booking->event->image_url }}" 
                                         alt="{{ $booking->event->title ?? 'Event' }}" 
                                         class="w-full h-40 object-cover rounded-lg">
                                @else
                                    <div class="w-full h-40 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-calendar text-white text-4xl"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Event Details -->
                            <div class="lg:w-3/5">
                                @if($booking->event)
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="w-2 h-2 rounded-full" 
                                              style="background: {{ $booking->event->category->color ?? '#8b5cf6' }}"></span>
                                        <span class="text-sm text-gray-500">{{ $booking->event->category->name ?? 'General' }}</span>
                                    </div>
                                    
                                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $booking->event->title }}</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-gray-600 text-sm">
                                        <div>
                                            <i class="far fa-calendar-alt mr-2"></i>
                                            {{ $booking->event->start_date->format('m/d/Y \a\t h:i A') }}
                                        </div>
                                        <div>
                                            <i class="fas fa-map-marker-alt mr-2"></i>
                                            {{ $booking->event->place }}
                                        </div>
                                        <div>
                                            <i class="fas fa-ticket-alt mr-2"></i>
                                            {{ $booking->tickets_count }} ticket(s)
                                        </div>
                                        <div>
                                            <i class="fas fa-barcode mr-2"></i>
                                            Ref: {{ $booking->booking_reference }}
                                        </div>
                                    </div>
                                @else
                                    <p class="text-gray-500 italic">Event deleted</p>
                                @endif
                            </div>

                            <!-- Status & Actions -->
                            <div class="lg:w-1/5 flex flex-col justify-between">
                                <div>
                                    <p class="text-sm text-gray-500 mb-2">Status</p>
                                    <span class="status-badge status-{{ $booking->status }}">
                                        {{ $booking->status == 'confirmed' ? 'Confirmed' : 'Cancelled' }}
                                    </span>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-500 mb-2">Price</p>
                                    <p class="text-2xl font-bold text-gray-900">
                                        @if($booking->event && $booking->event->is_free)
                                            Free
                                        @elseif($booking->event)
                                            ${{ number_format($booking->event->price * $booking->tickets_count, 2) }}
                                        @else
                                            N/A
                                        @endif
                                    </p>
                                </div>

                                <!-- Actions -->
                                <div class="flex flex-col gap-2">
                                    <!-- View Details Button -->
                                    @if($booking->event)
                                        <a href="{{ route('events.show', $booking->event->id) }}" 
                                           class="action-btn bg-purple-100 text-purple-600 px-4 py-2 rounded-lg hover:bg-purple-200 text-sm font-medium transition-colors text-center">
                                            <i class="fas fa-eye mr-2"></i>Details
                                        </a>
                                    @else
                                        <button type="button" disabled
                                                class="action-btn bg-gray-100 text-gray-400 px-4 py-2 rounded-lg text-sm font-medium cursor-not-allowed text-center">
                                            <i class="fas fa-eye mr-2"></i>Details
                                        </button>
                                    @endif

                                    @if($booking->status == 'confirmed' && $booking->event && $booking->event->start_date > now())
                                        <!-- Edit Button -->
                                        <a href="{{ route('user.bookings.edit', $booking->id) }}" 
                                           class="action-btn bg-blue-100 text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-200 text-sm font-medium transition-colors text-center">
                                            <i class="fas fa-edit mr-2"></i>Edit
                                        </a>

                                        <!-- Delete Button -->
                                        <button type="button"
                                                onclick="showDeleteModal({{ $booking->id }}, '{{ addslashes($booking->event->title ?? 'this booking') }}')"
                                                class="action-btn bg-red-100 text-red-600 px-4 py-2 rounded-lg hover:bg-red-200 text-sm font-medium transition-colors">
                                            <i class="fas fa-trash mr-2"></i>Delete
                                        </button>
                                    @elseif($booking->event && $booking->event->start_date > now())
                                        <!-- Download Ticket Button -->
                                        <a href="{{ route('user.bookings.ticket', $booking->id) }}" 
                                           class="action-btn bg-green-100 text-green-600 px-4 py-2 rounded-lg hover:bg-green-200 text-sm font-medium transition-colors text-center">
                                            <i class="fas fa-download mr-2"></i>Ticket
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($bookings->hasPages())
                <div class="mt-8">
                    {{ $bookings->links('pagination::tailwind') }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="empty-state rounded-2xl p-12 text-center">
                <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center">
                    <i class="fas fa-ticket-alt text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-700 mb-3">No Bookings Yet</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-8">
                    @if(request('filter') == 'cancelled')
                        You don't have any cancelled bookings.
                    @elseif(request('filter') == 'past')
                        You don't have any past bookings.
                    @else
                        You haven't booked any events yet. Browse our events and book your first experience!
                    @endif
                </p>
                <a href="{{ route('events.index') }}" 
                   class="inline-flex items-center gap-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:shadow-lg transition-all">
                    <i class="fas fa-search mr-2"></i>Explore Events
                </a>
            </div>
        @endif
    </main>

    <!-- Delete Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
            <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 bg-red-100 rounded-full">
                <i class="fas fa-trash text-red-600 text-xl"></i>
            </div>
            
            <h3 class="text-xl font-bold text-gray-900 text-center mb-2">Delete Booking</h3>
            
            <p class="text-gray-600 text-center mb-6">
                Are you sure you want to delete your booking for 
                "<span id="eventTitleModal" class="font-semibold"></span>"?
                <br><br>
                <strong>This action cannot be undone.</strong>
            </p>
            
            <div class="flex justify-end gap-3">
                <button type="button" 
                        onclick="closeDeleteModal()"
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors font-medium">
                    Cancel
                </button>
                <button type="button"
                        id="confirmDeleteBtn"
                        onclick="performDelete()"
                        class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium">
                    <i class="fas fa-trash mr-2"></i>Delete
                </button>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white font-medium z-50 hidden" role="alert">
        <div class="flex items-center">
            <i id="toast-icon" class="fas fa-check-circle mr-2"></i>
            <span id="toast-message"></span>
        </div>
    </div>

    <script>
        let deleteBookingId = null;

        // Mobile menu toggle
        document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
            
            // Animate the menu icon
            const icon = this.querySelector('i');
            if (mobileMenu.classList.contains('hidden')) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            } else {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            }
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuBtn = document.getElementById('mobile-menu-button');
            
            if (mobileMenu && mobileMenuBtn && 
                !mobileMenu.contains(event.target) && 
                !mobileMenuBtn.contains(event.target) &&
                !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
                const icon = mobileMenuBtn.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Show delete modal
        function showDeleteModal(bookingId, eventTitle) {
            deleteBookingId = bookingId;
            document.getElementById('eventTitleModal').textContent = eventTitle;
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        // Close delete modal
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
            document.body.style.overflow = 'auto';
            deleteBookingId = null;
        }

        // Perform delete
        async function performDelete() {
            if (!deleteBookingId) return;

            const bookingId = deleteBookingId;
            const bookingCard = document.getElementById(`booking-${bookingId}`);
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const originalBtnText = confirmBtn.innerHTML;

            // Disable and show spinner
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Deleting...';

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                const response = await fetch(`/my-bookings/${bookingId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // Close modal
                    closeDeleteModal();

                    // Animate removal
                    if (bookingCard) {
                        bookingCard.classList.add('slide-out');
                        
                        setTimeout(() => {
                            bookingCard.remove();
                            
                            // Update total count
                            const totalEl = document.getElementById('total-bookings');
                            if (totalEl) {
                                const current = parseInt(totalEl.textContent) || 0;
                                totalEl.textContent = Math.max(0, current - 1);
                            }

                            // Update cancelled count
                            const cancelledEl = document.getElementById('cancelled-bookings');
                            if (cancelledEl) {
                                const currentCancelled = parseInt(cancelledEl.textContent) || 0;
                                cancelledEl.textContent = currentCancelled + 1;
                            }

                            // Update confirmed count
                            const confirmedEl = document.getElementById('confirmed-bookings');
                            if (confirmedEl) {
                                const currentConfirmed = parseInt(confirmedEl.textContent) || 0;
                                confirmedEl.textContent = Math.max(0, currentConfirmed - 1);
                            }

                            // Update upcoming count if applicable
                            const upcomingEl = document.getElementById('upcoming-bookings');
                            if (upcomingEl) {
                                const currentUpcoming = parseInt(upcomingEl.textContent) || 0;
                                upcomingEl.textContent = Math.max(0, currentUpcoming - 1);
                            }

                            // Check if list is empty
                            const container = document.getElementById('bookings-container');
                            if (container && container.children.length === 0) {
                                setTimeout(() => {
                                    location.reload();
                                }, 500);
                            }

                            // Show toast
                            showToast('Booking deleted successfully', 'success');
                        }, 300);
                    }
                } else {
                    // Error
                    showToast(data.error || 'Error deleting booking', 'error');
                    confirmBtn.disabled = false;
                    confirmBtn.innerHTML = originalBtnText;
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('Connection error', 'error');
                confirmBtn.disabled = false;
                confirmBtn.innerHTML = originalBtnText;
            }
        }

        // Show toast notification
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');
            const toastIcon = document.getElementById('toast-icon');

            if (type === 'success') {
                toast.style.backgroundColor = '#10b981';
                toastIcon.className = 'fas fa-check-circle mr-2';
            } else {
                toast.style.backgroundColor = '#ef4444';
                toastIcon.className = 'fas fa-exclamation-circle mr-2';
            }

            toastMessage.textContent = message;
            toast.classList.remove('hidden');

            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        }

        // Close modal on outside click
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });

        // Dropdown arrow animation
        document.querySelectorAll('.dropdown-group').forEach(group => {
            const arrow = group.querySelector('.fa-chevron-down');
            if (arrow) {
                group.addEventListener('mouseenter', () => {
                    arrow.style.transform = 'rotate(180deg)';
                });
                
                group.addEventListener('mouseleave', () => {
                    arrow.style.transform = 'rotate(0deg)';
                });
            }
        });
    </script>
</body>
</html>