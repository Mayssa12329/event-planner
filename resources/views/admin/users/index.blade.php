<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Event Planner Admin</title>
    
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

        .table-row {
            transition: all 0.3s ease;
            border-bottom: 1px solid #e5e7eb;
        }

        .table-row:hover {
            background-color: #f9fafb;
            transform: scale(1.001);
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

        .search-box {
            position: relative;
            transition: all 0.3s ease;
        }

        .search-box:focus-within {
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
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

        .text-truncate {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e5e7eb;
        }

        .booking-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 24px;
            height: 24px;
            padding: 0 8px;
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
            color: white;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-view-profile {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }

        .btn-view-profile:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        }

        .btn-view-bookings {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
        }

        .btn-view-bookings:hover {
            background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
        }

        .btn-view-bookings:disabled {
            background: #e5e7eb;
            color: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }

        .btn-view-bookings:disabled:hover {
            box-shadow: none;
            transform: none;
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
        <!-- Header Section -->
        <div class="mb-8 animate-slide-in">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Manage Users</h1>
                    <p class="text-gray-600">View all users and their booking history</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 px-4 py-2">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-users text-purple-600"></i>
                            <span class="text-sm font-semibold text-gray-700">Total Users:</span>
                            <span class="text-lg font-bold text-purple-600">{{ $users->total() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 flex items-center gap-3">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                <p class="text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Search and Filter Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8 animate-slide-in" style="animation-delay: 0.1s;">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search -->
                <div class="search-box">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input 
                        type="text" 
                        id="searchInput" 
                        placeholder="Search users by name or email..." 
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                    >
                </div>

                <!-- Role Filter -->
                <select id="roleFilter" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">All Roles</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>

                <!-- Booking Filter -->
                <select id="bookingFilter" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">All Users</option>
                    <option value="with-bookings">Users with Bookings</option>
                    <option value="no-bookings">Users without Bookings</option>
                </select>
            </div>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden animate-slide-in" style="animation-delay: 0.2s;">
            <!-- Table Header -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total Bookings</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Joined Date</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        @forelse($users as $user)
                            <tr class="table-row user-row" 
                                data-user-id="{{ $user->id }}" 
                                data-role="{{ $user->role }}" 
                                data-name="{{ strtolower($user->name) }}"
                                data-email="{{ strtolower($user->email) }}"
                                data-booking-count="{{ $user->bookings->count() }}">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" 
                                             alt="{{ $user->name }}" 
                                             class="user-avatar">
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                                            <p class="text-xs text-gray-500">ID: #{{ $user->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-600">{{ $user->email }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="booking-count">{{ $user->bookings->count() }}</span>
                                        <span class="text-xs text-gray-500">booking(s)</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-600">{{ $user->created_at->format('M d, Y') }}</span>
                                    <p class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.users.show', $user) }}" class="action-btn btn-view-profile">
                                            <i class="fas fa-eye"></i>
                                            <span>Profile</span>
                                        </a>
                                        @if($user->bookings->count() > 0)
                                            <a href="{{ route('admin.users.show', ['user' => $user, 'tab' => 'bookings']) }}" class="action-btn btn-view-bookings">
                                                <i class="fas fa-calendar-check"></i>
                                                <span>Bookings</span>
                                            </a>
                                        @else
                                            <button disabled class="action-btn btn-view-bookings">
                                                <i class="fas fa-calendar-times"></i>
                                                <span>No Bookings</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-users"></i>
                                        <p class="text-gray-600 font-medium mb-2">No users found</p>
                                        <p class="text-gray-500 text-sm">There are no users in the system yet</p>
                                    </div>
                                </td>
                            </tr>
                        @endempty
                    </tbody>
                </table>
            </div>

            <!-- Table Footer with Pagination -->
            @if($users->count() > 0)
                <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between bg-gray-50">
                    <div class="text-sm text-gray-600">
                        Showing <span class="font-semibold">{{ $users->firstItem() }}</span> to <span class="font-semibold">{{ $users->lastItem() }}</span> of <span class="font-semibold">{{ $users->total() }}</span> users
                    </div>
                    <div>
                        {{ $users->links() }}
                    </div>
                </div>
            @endif
        </div>
    </main>

    <!-- JavaScript -->
    <script>
        // Search and filter functionality
        const searchInput = document.getElementById('searchInput');
        const roleFilter = document.getElementById('roleFilter');
        const bookingFilter = document.getElementById('bookingFilter');
        const userRows = document.querySelectorAll('.user-row');

        function filterUsers() {
            const searchTerm = searchInput.value.toLowerCase();
            const roleValue = roleFilter.value;
            const bookingValue = bookingFilter.value;

            userRows.forEach(row => {
                const name = row.getAttribute('data-name');
                const email = row.getAttribute('data-email');
                const role = row.getAttribute('data-role');
                const bookingCount = parseInt(row.getAttribute('data-booking-count'));

                const searchMatch = name.includes(searchTerm) || email.includes(searchTerm);
                const roleMatch = !roleValue || role === roleValue;
                
                let bookingMatch = true;
                if (bookingValue === 'with-bookings') {
                    bookingMatch = bookingCount > 0;
                } else if (bookingValue === 'no-bookings') {
                    bookingMatch = bookingCount === 0;
                }

                row.style.display = (searchMatch && roleMatch && bookingMatch) ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterUsers);
        roleFilter.addEventListener('change', filterUsers);
        bookingFilter.addEventListener('change', filterUsers);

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

        // Add animation to rows on load
        document.addEventListener('DOMContentLoaded', function() {
            userRows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateY(10px)';
                row.style.transition = `all 0.3s ease ${index * 50}ms`;
                
                setTimeout(() => {
                    row.style.opacity = '1';
                    row.style.transform = 'translateY(0)';
                }, 50 * index);
            });
        });
    </script>
</body>
</html>