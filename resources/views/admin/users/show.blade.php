<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - {{ $user->name }} - Event Planner Admin</title>
    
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
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-admin {
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
            color: white;
        }

        .badge-user {
            background: linear-gradient(135deg, #06b6d4 0%, #0284c7 100%);
            color: white;
        }

        .badge-confirmed {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .badge-pending {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }

        .badge-cancelled {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .dropdown-menu {
            position: absolute;
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            min-width: 150px;
            z-index: 50;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }

        .dropdown-trigger:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            color: #374151;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s ease;
            border-bottom: 1px solid #f3f4f6;
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item:hover {
            background-color: #f3f4f6;
            color: #8b5cf6;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide-in {
            animation: slideIn 0.5s ease-out forwards;
        }

        .user-avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #e5e7eb;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .event-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            transition: all 0.3s ease;
        }

        .event-card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            transform: translateY(-4px);
        }

        .event-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 16px;
            background-color: #f3f4f6;
        }

        @media (min-width: 768px) {
            .event-image {
                width: 256px;
                height: auto;
                min-height: 200px;
                max-height: 300px;
                margin-bottom: 0;
            }
        }

        .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }

        .empty-state i {
            font-size: 64px;
            color: #d1d5db;
            margin-bottom: 20px;
        }

        .tab-button {
            padding: 12px 24px;
            font-weight: 600;
            border: none;
            background: transparent;
            color: #6b7280;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .tab-button:hover {
            color: #8b5cf6;
        }

        .tab-button.active {
            color: #8b5cf6;
            border-bottom-color: #8b5cf6;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo Section -->
                <a href="{{ route('admin.dashboard') }}" class="logo-container flex items-center space-x-3">
                    <svg class="logo-svg w-10 h-10" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="logoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#a855f7;stop-opacity:1" />
                                <stop offset="50%" style="stop-color:#6366f1;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#ec4899;stop-opacity:1" />
                            </linearGradient>
                        </defs>
                        <rect x="5" y="5" width="30" height="30" rx="6" fill="url(#logoGradient)"/>
                        <path d="M12 12V28C12 29.1 12.9 30 14 30H26C27.1 30 28 29.1 28 28V14H20V12H14C12.9 12 12 12.9 12 14Z" fill="white" opacity="0.9"/>
                        <line x1="16" y1="18" x2="24" y2="18" stroke="white" stroke-width="1.5" opacity="0.7"/>
                        <line x1="16" y1="22" x2="24" y2="22" stroke="white" stroke-width="1.5" opacity="0.7"/>
                        <line x1="16" y1="26" x2="20" y2="26" stroke="white" stroke-width="1.5" opacity="0.7"/>
                    </svg>
                    <div class="logo-text flex flex-col">
                        <span class="logo-text-main text-lg font-bold bg-gradient-to-r from-purple-600 via-indigo-600 to-pink-600 bg-clip-text text-transparent">EventPlanner</span>
                        <span class="logo-text-sub text-xs text-gray-500">Book Your Event</span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors">
                        <i class="fas fa-chart-line"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.events.index') }}" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors">
                        <i class="fas fa-calendar"></i>
                        <span>Manage Events</span>
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors">
                        <i class="fas fa-tags"></i>
                        <span>Categories</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-2 text-purple-600 font-semibold">
                        <i class="fas fa-users"></i>
                        <span>Users</span>
                    </a>
                </div>

                <!-- User Dropdown & Mobile Menu -->
                <div class="flex items-center space-x-4">
                    <!-- Desktop User Dropdown -->
                    <div class="hidden md:flex items-center relative dropdown-group">
                        <button class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors focus:outline-none">
                            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=random" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-full">
                            <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs dropdown-arrow"></i>
                        </button>
                        <div class="dropdown-menu absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-100 opacity-0 invisible transition-all duration-300 translate-y-2">
                            <a href="{{ route('profile.show') }}" class="flex items-center space-x-2 block px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors border-b border-gray-100">
                                <i class="fas fa-user"></i>
                                <span>My Profile</span>
                            </a>
                            <a href="{{ route('user.bookings.index') }}" class="flex items-center space-x-2 block px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors border-b border-gray-100">
                                <i class="fas fa-calendar"></i>
                                <span>My Events</span>
                            </a>
                            <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-2 block px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors border-b border-gray-100">
                                <i class="fas fa-tags"></i>
                                <span>Categories</span>
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-2 block px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors border-b border-gray-100">
                                <i class="fas fa-users"></i>
                                <span>Users</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-2 block px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors border-b border-gray-100">
                                <i class="fas fa-cog"></i>
                                <span>Settings</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="block">
                                @csrf
                                <button type="submit" class="w-full flex items-center space-x-2 px-4 py-2 text-red-600 hover:bg-red-50 transition-colors text-left">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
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
                    <i class="fas fa-calendar"></i>
                    <span>Manage Events</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-2 px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors rounded">
                    <i class="fas fa-tags"></i>
                    <span>Categories</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-2 px-4 py-2 text-purple-600 font-semibold rounded">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
                <hr class="my-2">
                <a href="{{ route('profile.show') }}" class="flex items-center space-x-2 px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors rounded">
                    <i class="fas fa-user"></i>
                    <span>My Profile</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-2 px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors rounded">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-2 px-4 py-2 text-red-600 hover:bg-red-50 transition-colors text-left rounded">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <style>
        .logo-container {
            transition: transform 0.3s ease;
        }
        .logo-container:hover {
            transform: scale(1.05);
        }
        .logo-svg {
            filter: drop-shadow(0 2px 4px rgba(168, 85, 247, 0.15));
        }
        .dropdown-group:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .dropdown-arrow {
            transition: transform 0.3s ease;
        }
        .dropdown-group:hover .dropdown-arrow {
            transform: rotate(180deg);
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
        #mobile-menu {
            animation: slideDown 0.3s ease-out;
        }
    </style>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Back Button -->
        <div class="mb-6 animate-slide-in">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-semibold transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Users
            </a>
        </div>

        <!-- User Profile Header -->
        <div class="bg-transparent rounded-xl overflow-hidden mb-8 animate-slide-in" style="animation-delay: 0.1s;">
            <div class="bg-transparent h-32"></div>
            <div class="px-8 pb-8">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between -mt-16 mb-6">
                    <div class="flex flex-col md:flex-row md:items-end gap-6 mb-4 md:mb-0">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random&size=200" 
                             alt="{{ $user->name }}" 
                             class="user-avatar-large">
                        <div class="mb-4">
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $user->name }}</h1>
                            <p class="text-gray-600 mb-2">{{ $user->email }}</p>
                            <div class="flex items-center gap-3">
                                <span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                                <span class="text-sm text-gray-500">
                                    <i class="fas fa-calendar mr-1"></i>
                                    Joined {{ $user->created_at->format('M d, Y') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-all shadow-md hover:shadow-lg">
                            <i class="fas fa-edit"></i>
                            Edit User
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 animate-slide-in" style="animation-delay: 0.2s;">
            <div class="stat-card">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-600 font-semibold">Total Bookings</span>
                    <i class="fas fa-calendar-check text-purple-600 text-xl"></i>
                </div>
                <p class="text-3xl font-bold text-gray-900">{{ $user->bookings->count() }}</p>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-600 font-semibold">Confirmed</span>
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <p class="text-3xl font-bold text-green-600">{{ $user->bookings->where('status', 'confirmed')->count() }}</p>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-600 font-semibold">Pending</span>
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <p class="text-3xl font-bold text-yellow-600">{{ $user->bookings->where('status', 'pending')->count() }}</p>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-600 font-semibold">Total Spent</span>
                    <i class="fas fa-dollar-sign text-indigo-600 text-xl"></i>
                </div>
                <p class="text-3xl font-bold text-indigo-600">${{ number_format($user->bookings->sum('total_price'), 2) }}</p>
            </div>
        </div>

        <!-- Tabs -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden animate-slide-in" style="animation-delay: 0.3s;">
            <!-- Tab Headers -->
            <div class="border-b border-gray-200">
                <div class="flex">
                    <button class="tab-button {{ $activeTab === 'profile' ? 'active' : '' }}" onclick="switchTab('profile')">
                        <i class="fas fa-user mr-2"></i>Profile Information
                    </button>
                    <button class="tab-button {{ $activeTab === 'bookings' ? 'active' : '' }}" onclick="switchTab('bookings')">
                        <i class="fas fa-calendar-alt mr-2"></i>Event Bookings ({{ $user->bookings->count() }})
                    </button>
                </div>
            </div>

            <!-- Tab Contents -->
            <div class="p-8">
                <!-- Profile Tab -->
                <div id="profile-tab" class="tab-content {{ $activeTab === 'profile' ? 'active' : '' }}">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">User Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-sm font-semibold text-gray-600 mb-2 block">Full Name</label>
                            <p class="text-lg text-gray-900">{{ $user->name }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-600 mb-2 block">Email Address</label>
                            <p class="text-lg text-gray-900">{{ $user->email }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-600 mb-2 block">User ID</label>
                            <p class="text-lg text-gray-900">#{{ $user->id }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-600 mb-2 block">Role</label>
                            <span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-600 mb-2 block">Member Since</label>
                            <p class="text-lg text-gray-900">{{ $user->created_at->format('F d, Y') }}</p>
                            <p class="text-sm text-gray-500">{{ $user->created_at->diffForHumans() }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-600 mb-2 block">Last Updated</label>
                            <p class="text-lg text-gray-900">{{ $user->updated_at->format('F d, Y') }}</p>
                            <p class="text-sm text-gray-500">{{ $user->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h4 class="text-lg font-bold text-gray-900 mb-4">Account Statistics</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-purple-50 rounded-lg p-4">
                                <p class="text-sm font-semibold text-purple-600 mb-1">Total Bookings</p>
                                <p class="text-2xl font-bold text-purple-900">{{ $user->bookings->count() }}</p>
                            </div>
                            <div class="bg-green-50 rounded-lg p-4">
                                <p class="text-sm font-semibold text-green-600 mb-1">Active Bookings</p>
                                <p class="text-2xl font-bold text-green-900">{{ $user->bookings->where('status', 'confirmed')->count() }}</p>
                            </div>
                            <div class="bg-indigo-50 rounded-lg p-4">
                                <p class="text-sm font-semibold text-indigo-600 mb-1">Total Amount Spent</p>
                                <p class="text-2xl font-bold text-indigo-900">${{ number_format($user->bookings->sum('total_price'), 2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bookings Tab -->
                <div id="bookings-tab" class="tab-content {{ $activeTab === 'bookings' ? 'active' : '' }}">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900">Event Bookings</h3>
                        <span class="text-sm text-gray-600">
                            Total: <span class="font-bold text-purple-600">{{ $user->bookings->count() }}</span> booking(s)
                        </span>
                    </div>

                    @forelse($user->bookings as $booking)
                        <div class="event-card">
                            <div class="flex flex-col md:flex-row gap-6">
                                <!-- Event Image -->
                                @if($booking->event->image)
                                    @if(filter_var($booking->event->image, FILTER_VALIDATE_URL))
                                        <!-- External URL (like Unsplash) -->
                                        <img src="{{ $booking->event->image }}" 
                                             alt="{{ $booking->event->title }}" 
                                             class="event-image md:w-64 md:h-auto"
                                             onerror="this.onerror=null; this.src='https://via.placeholder.com/400x200/8B5CF6/FFFFFF?text={{ urlencode($booking->event->title) }}';">
                                    @else
                                        <!-- Local storage -->
                                        <img src="{{ asset('storage/' . $booking->event->image) }}" 
                                             alt="{{ $booking->event->title }}" 
                                             class="event-image md:w-64 md:h-auto"
                                             onerror="this.onerror=null; this.src='https://via.placeholder.com/400x200/8B5CF6/FFFFFF?text={{ urlencode($booking->event->title) }}';">
                                    @endif
                                @else
                                    <!-- Fallback gradient -->
                                    <div class="event-image md:w-64 md:h-auto bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center">
                                        <i class="fas fa-calendar-alt text-white text-5xl"></i>
                                    </div>
                                @endif

                                <!-- Event Details -->
                                <div class="flex-1">
                                    <div class="flex items-start justify-between mb-4">
                                        <div>
                                            <h4 class="text-2xl font-bold text-gray-900 mb-2">{{ $booking->event->title }}</h4>
                                            <p class="text-gray-600 mb-3">{{ Str::limit($booking->event->description, 150) }}</p>
                                        </div>
                                        <span class="badge {{ $booking->status === 'confirmed' ? 'badge-confirmed' : ($booking->status === 'pending' ? 'badge-pending' : 'badge-cancelled') }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div class="flex items-center gap-2 text-gray-600">
                                            <i class="fas fa-calendar text-purple-600"></i>
                                            <span class="font-semibold">Event Date:</span>
                                            <span>{{ $booking->event->start_date->format('M d, Y') }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 text-gray-600">
                                            <i class="fas fa-clock text-purple-600"></i>
                                            <span class="font-semibold">Time:</span>
                                            <span>{{ $booking->event->start_date->format('h:i A') }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 text-gray-600">
                                            <i class="fas fa-map-marker-alt text-purple-600"></i>
                                            <span class="font-semibold">Location:</span>
                                            <span>{{ $booking->event->place }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 text-gray-600">
                                            <i class="fas fa-ticket-alt text-purple-600"></i>
                                            <span class="font-semibold">Tickets:</span>
                                            <span>{{ $booking->quantity }} ticket(s)</span>
                                        </div>
                                    </div>

                                    <div class="bg-gray-50 rounded-lg p-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <p class="text-xs font-semibold text-gray-500 mb-1">Booking ID</p>
                                            <p class="text-sm font-bold text-gray-900">#{{ $booking->id }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-gray-500 mb-1">Booking Date</p>
                                            <p class="text-sm font-bold text-gray-900">{{ $booking->created_at->format('M d, Y h:i A') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-gray-500 mb-1">Total Price</p>
                                            <p class="text-lg font-bold text-purple-600">${{ number_format($booking->total_price, 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fas fa-calendar-times"></i>
                            <p class="text-xl font-bold text-gray-600 mb-2">No bookings yet</p>
                            <p class="text-gray-500">This user hasn't made any event bookings</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <!-- JavaScript -->
    <script>
        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });

            // Remove active class from all buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active');
            });

            // Show selected tab
            document.getElementById(tabName + '-tab').classList.add('active');

            // Add active class to clicked button
            event.target.closest('.tab-button').classList.add('active');
        }

        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });

            const mobileMenuLinks = mobileMenu.querySelectorAll('a, button');
            mobileMenuLinks.forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                });
            });
        }
    </script>
</body>
</html>