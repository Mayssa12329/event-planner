<!-- resources/views/user/bookings/edit.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Booking - Event Planner</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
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
                <!-- Logo with back button -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('user.bookings.index') }}" class="text-gray-600 hover:text-purple-600 transition-colors">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <div class="flex items-center gap-3">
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
                        <div class="flex flex-col leading-tight">
                            <span class="logo-text-main">EventPlanner</span>
                            <span class="logo-text-sub">Book Your Event</span>
                        </div>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="hidden md:flex items-center space-x-4">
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
                <!-- Profile -->
                <a href="{{ url('/profile') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-user mr-4 text-gray-500"></i>
                    <span class="font-medium">Mon Profil</span>
                </a>
                
                <!-- My Bookings -->
                <a href="{{ route('user.bookings.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                    <i class="fas fa-ticket-alt mr-4 text-gray-500"></i>
                    <span class="font-medium">Mes Réservations</span>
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
    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Event Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
            <div class="md:flex">
                <!-- Event Image -->
                <div class="md:w-2/5">
                    @if($booking->event && $booking->event->image)
                        <img src="{{ $booking->event->image_url }}" 
                             alt="{{ $booking->event->title }}" 
                             class="w-full h-80 md:h-full object-cover">
                    @else
                        <div class="w-full h-80 md:h-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center">
                            <i class="fas fa-calendar text-white text-6xl"></i>
                        </div>
                    @endif
                </div>

                <!-- Event Info -->
                <div class="md:w-3/5 p-8">
                    @if($booking->event && $booking->event->category)
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-3 h-3 rounded-full" 
                                  style="background: {{ $booking->event->category->color ?? '#8b5cf6' }}"></span>
                            <span class="text-sm font-medium text-gray-600">{{ $booking->event->category->name }}</span>
                        </div>
                    @endif

                    <h1 class="text-3xl font-bold text-gray-900 mb-4">
                        {{ $booking->event->title ?? 'Event deleted' }}
                    </h1>

                    <div class="space-y-3 text-gray-600">
                        <div class="flex items-center">
                            <i class="far fa-calendar-alt w-5 mr-3"></i>
                            <span>{{ $booking->event->start_date->format('m/d/Y \a\t h:i A') }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt w-5 mr-3"></i>
                            <span>{{ $booking->event->place }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-users w-5 mr-3"></i>
                            @php
                                $availableSeats = $booking->event->available_seats;
                                $totalSeats = $availableSeats + $booking->tickets_count;
                                $percentageFull = (($totalSeats - $availableSeats) / $totalSeats) * 100;
                            @endphp
                            @if($availableSeats == 0)
                                <span class="text-red-600 font-semibold">Event Full - No seats available</span>
                            @elseif($percentageFull >= 80)
                                <span class="text-orange-600 font-semibold">Almost Full - Only {{ $availableSeats }} seats left</span>
                            @else
                                <span>{{ $availableSeats }} seats available</span>
                            @endif
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mt-6">
                        <span class="inline-block bg-green-100 text-green-800 px-4 py-2 rounded-full font-semibold text-sm">
                            <i class="fas fa-check-circle mr-2"></i>Confirmed
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Your Booking</h2>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-red-800 mb-2">Validation Errors</h3>
                            <ul class="text-red-700 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li><i class="fas fa-times-circle mr-2"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            @php
                $maxAvailable = $booking->event->available_seats + $booking->tickets_count;
            @endphp

            @if($booking->event->available_seats == 0 && $booking->tickets_count > 0)
                <!-- Event Full Warning (can only decrease tickets) -->
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-red-800 mb-2">Event Full</h3>
                            <p class="text-red-700">This event is now full. You can only reduce your ticket count, not increase it.</p>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('user.bookings.update', $booking->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Number of Tickets -->
                <div>
                    <label for="tickets_count" class="block text-sm font-semibold text-gray-900 mb-2">
                        Number of Tickets
                    </label>
                    <input type="number" 
                           name="tickets_count" 
                           id="tickets_count"
                           min="1"
                           max="{{ $maxAvailable }}"
                           value="{{ old('tickets_count', $booking->tickets_count) }}"
                           class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-600 focus:ring-2 focus:ring-purple-100 transition-all @error('tickets_count') border-red-500 @enderror">
                    <p class="mt-2 text-sm text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        Maximum available: {{ $maxAvailable }} ticket(s)
                    </p>
                    @error('tickets_count')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Special Requests -->
                <div>
                    <label for="special_requests" class="block text-sm font-semibold text-gray-900 mb-2">
                        Special Requests (optional)
                    </label>
                    <textarea name="special_requests" 
                              id="special_requests"
                              rows="4" 
                              class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-600 focus:ring-2 focus:ring-purple-100 transition-all @error('special_requests') border-red-500 @enderror"
                              placeholder="Allergies, special needs, specific conditions, etc.">{{ old('special_requests', $booking->special_requests) }}</textarea>
                    @error('special_requests')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Price Summary -->
                @if($booking->event && !$booking->event->is_free)
                    <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                        <h3 class="font-bold text-gray-900 mb-4">Booking Summary</h3>
                        
                        <div class="space-y-2 mb-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Unit Price:</span>
                                <span class="font-semibold">${{ number_format($booking->event->price, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Number of Tickets:</span>
                                <span class="font-semibold" id="ticketsSummary">{{ $booking->tickets_count }}</span>
                            </div>
                            <div class="border-t border-gray-300 pt-2 flex justify-between">
                                <span class="text-gray-900 font-bold">Total:</span>
                                <span class="text-2xl font-bold text-purple-600" id="totalPrice">
                                    ${{ number_format($booking->event->price * $booking->tickets_count, 2) }}
                                </span>
                            </div>
                        </div>

                        <div class="bg-blue-50 border border-blue-200 rounded p-3 text-blue-800 text-sm">
                            <i class="fas fa-info-circle mr-2"></i>
                            <span id="priceChangeInfo">
                                @if($booking->tickets_count > 0)
                                    No change in number of tickets at the moment
                                @endif
                            </span>
                        </div>
                    </div>
                @else
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                        <i class="fas fa-gift text-green-600 text-2xl mr-2"></i>
                        <span class="text-green-800 font-semibold">This event is free</span>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex gap-4 pt-6">
                    <a href="{{ route('user.bookings.index') }}" 
                       class="flex-1 border-2 border-gray-300 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-50 transition-colors text-center">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                    <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-3 rounded-lg font-semibold hover:shadow-lg transition-all flex items-center justify-center">
                        <i class="fas fa-check mr-2"></i>Save Changes
                    </button>
                </div>
            </form>

            <!-- Important Note -->
            <div class="mt-8 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded">
                <h3 class="font-bold text-yellow-800 mb-2">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Important
                </h3>
                <ul class="text-yellow-700 text-sm space-y-1">
                    <li><i class="fas fa-check mr-2"></i>You can modify your booking up to 24 hours before the event</li>
                    <li><i class="fas fa-check mr-2"></i>Additional seats will be deducted from the total available</li>
                    <li><i class="fas fa-check mr-2"></i>Refunds are processed according to our policy</li>
                </ul>
            </div>
        </div>
    </main>

    <script>
        // Update total price in real-time
        const ticketsInput = document.getElementById('tickets_count');
        const unitPrice = {{ $booking->event->price ?? 0 }};
        const totalPriceEl = document.getElementById('totalPrice');
        const ticketsSummaryEl = document.getElementById('ticketsSummary');
        const priceChangeInfoEl = document.getElementById('priceChangeInfo');

        if (ticketsInput && totalPriceEl) {
            ticketsInput.addEventListener('input', function() {
                const newCount = parseInt(this.value) || 0;
                const oldCount = {{ $booking->tickets_count }};
                const newTotal = unitPrice * newCount;
                
                totalPriceEl.textContent = '$' + newTotal.toFixed(2);
                ticketsSummaryEl.textContent = newCount;

                // Show change information
                if (newCount > oldCount) {
                    const diff = newCount - oldCount;
                    priceChangeInfoEl.textContent = `+${diff} ticket(s) = +$${(unitPrice * diff).toFixed(2)}`;
                } else if (newCount < oldCount) {
                    const diff = oldCount - newCount;
                    priceChangeInfoEl.textContent = `-${diff} ticket(s) = -$${(unitPrice * diff).toFixed(2)}`;
                } else {
                    priceChangeInfoEl.textContent = 'No change in number of tickets';
                }
            });
        }

        // Form submission handling
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
            });
        }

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