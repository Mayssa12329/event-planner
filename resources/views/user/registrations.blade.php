<!-- resources/views/user/registrations.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Registrations - Event Planner</title>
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
                        <path d="M30 8 L31 10 L33 10.5 L31.5 12 L32 14 L30 13 L28 14 L28.5 12 L27 10.5 L29 10 Z" fill="#FCD34D" opacity="0.9"/>
                    </svg>
                    
                    <!-- Text Logo -->
                    <div class="flex flex-col leading-tight">
                        <span class="logo-text-main">EventPlanner</span>
                        <span class="logo-text-sub">Book Your Event</span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('events.index') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors">
                        <i class="fas fa-home mr-2"></i>Events
                    </a>
                    <a href="{{ route('user.bookings.index') }}" class="text-purple-600 font-medium transition-colors">
                        <i class="fas fa-ticket-alt mr-2"></i>My Bookings
                    </a>
                    <div class="relative group">
                        <button class="text-gray-700 hover:text-purple-600 font-medium transition-colors flex items-center">
                            <i class="fas fa-user-circle mr-2"></i>
                            {{ Auth::user()->name }}
                            <i class="fas fa-chevron-down ml-2 text-sm"></i>
                        </button>
                        <div class="absolute top-full right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 invisible group-hover:visible opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="text-gray-700">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="md:hidden hidden bg-white border-t">
            <div class="px-4 py-4 space-y-4">
                <a href="{{ route('events.index') }}" class="block text-gray-700 hover:text-purple-600 font-medium">
                    <i class="fas fa-home mr-3"></i>Events
                </a>
                <a href="{{ route('user.bookings.index') }}" class="block text-purple-600 font-medium">
                    <i class="fas fa-ticket-alt mr-3"></i>My Bookings
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="block w-full text-left text-red-600 hover:text-red-700 font-medium">
                        <i class="fas fa-sign-out-alt mr-3"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">My Registrations</h1>
            <p class="text-gray-600">View all your event registrations</p>
        </div>
        
        @if($registrations->count() > 0)
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reference</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach($registrations as $registration)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            @if($registration->event->image)
                                                <img class="h-10 w-10 rounded-full object-cover" src="{{ $registration->event->image_url }}" alt="{{ $registration->event->title }}">
                                            @else
                                                <div class="h-10 w-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                                                    <i class="fas fa-calendar text-white text-sm"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $registration->event->title }}</div>
                                            <div class="text-sm text-gray-500">{{ $registration->event->category->name ?? 'General' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $registration->event->start_date->format('m/d/Y') }}</div>
                                    <div class="text-sm text-gray-500">{{ $registration->event->start_date->format('h:i A') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $registration->status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        <i class="fas {{ $registration->status === 'confirmed' ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                                        {{ $registration->status === 'confirmed' ? 'Confirmed' : 'Cancelled' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-mono">{{ $registration->booking_reference }}</div>
                                    <div class="text-xs text-gray-500">{{ $registration->tickets_count ?? 1 }} ticket(s)</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex gap-2">
                                        <a href="{{ route('user.bookings.show', $registration) }}" 
                                           class="text-purple-600 hover:text-purple-900 transition-colors">
                                            <i class="fas fa-eye mr-1"></i>View
                                        </a>
                                        @if($registration->status === 'confirmed')
                                            <a href="{{ route('user.bookings.edit', $registration) }}" 
                                               class="text-blue-600 hover:text-blue-900 transition-colors">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    {{ $registrations->links() }}
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center">
                    <i class="fas fa-ticket-alt text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-700 mb-3">No Registrations Yet</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-8">
                    You haven't registered for any events yet. Browse our events and book your first experience!
                </p>
                <a href="{{ route('events.index') }}" 
                   class="inline-flex items-center gap-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:shadow-lg transition-all">
                    <i class="fas fa-search"></i>
                    <span>Explore Events</span>
                </a>
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-gray-400 text-sm">&copy; 2024 Event Planner. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>