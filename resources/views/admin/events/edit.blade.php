<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - Event Planner Admin</title>
    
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

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input,
        .form-textarea,
        .form-select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: all 0.3s ease;
            background-color: #fafafa;
        }

        .form-input:focus,
        .form-textarea:focus,
        .form-select:focus {
            outline: none;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
            background-color: #fff;
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
            color: white;
            padding: 12px 32px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(139, 92, 246, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            padding: 12px 32px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(239, 68, 68, 0.3);
        }

        .btn-delete:active {
            transform: translateY(0);
        }

        .btn-cancel {
            background: #e5e7eb;
            color: #374151;
            padding: 12px 32px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-cancel:hover {
            background: #d1d5db;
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

        .info-box {
            background: #f0f9ff;
            border-left: 4px solid #0284c7;
            padding: 12px 16px;
            border-radius: 6px;
            font-size: 13px;
            color: #0369a1;
            margin-bottom: 24px;
        }

        .file-upload-container {
            border: 2px dashed #cbd5e1;
            border-radius: 8px;
            padding: 40px 20px;
            text-align: center;
            background-color: #f8fafc;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-upload-container:hover,
        .file-upload-container.dragover {
            border-color: #8b5cf6;
            background-color: #f5f3ff;
        }

        .file-upload-icon {
            font-size: 48px;
            color: #8b5cf6;
            margin-bottom: 16px;
        }

        .file-upload-text {
            font-size: 16px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
        }

        .file-upload-hint {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 16px;
        }

        .file-upload-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
            color: white;
            border-radius: 6px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-upload-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(139, 92, 246, 0.2);
        }

        .file-upload-input {
            display: none;
        }

        .file-preview-container {
            margin-top: 20px;
            display: none;
        }

        .file-preview {
            max-width: 100%;
            max-height: 300px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .file-info {
            margin-top: 12px;
            font-size: 14px;
            color: #6b7280;
        }

        .remove-file-btn {
            margin-top: 12px;
            padding: 6px 12px;
            background-color: #fee2e2;
            color: #dc2626;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .remove-file-btn:hover {
            background-color: #fecaca;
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

        .modal {
            display: none;
            position: fixed;
            z-index: 100;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease;
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .modal-content {
            background-color: white;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            width: 90%;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            margin-bottom: 16px;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
        }

        .modal-body {
            margin-bottom: 24px;
            color: #6b7280;
            font-size: 14px;
        }

        .modal-footer {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .modal-btn {
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .modal-btn-confirm {
            background: #ef4444;
            color: white;
        }

        .modal-btn-confirm:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        .modal-btn-cancel {
            background: #e5e7eb;
            color: #374151;
        }

        .modal-btn-cancel:hover {
            background: #d1d5db;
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
                    <a href="{{ route('admin.events.index') }}" class="flex items-center space-x-2 text-purple-600 font-semibold">
                        <i class="fas fa-calendar"></i>
                        <span>Gérer Événements</span>
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors">
                        <i class="fas fa-tags"></i>
                        <span>Catégories</span>
                    </a>
                    <a href="#" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors">
                        <i class="fas fa-users"></i>
                        <span>Utilisateurs</span>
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
                                <span>Mon Profil</span>
                            </a>
                            <a href="{{ route('user.bookings.index') }}" class="flex items-center space-x-2 block px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors border-b border-gray-100">
                                <i class="fas fa-calendar"></i>
                                <span>Mes Événements</span>
                            </a>
                            <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-2 block px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors border-b border-gray-100">
                                <i class="fas fa-tags"></i>
                                <span>Catégories</span>
                            </a>
                            <a href="#" class="flex items-center space-x-2 block px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors border-b border-gray-100">
                                <i class="fas fa-users"></i>
                                <span>Utilisateurs</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-2 block px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors border-b border-gray-100">
                                <i class="fas fa-cog"></i>
                                <span>Paramètres</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="block">
                                @csrf
                                <button type="submit" class="w-full flex items-center space-x-2 px-4 py-2 text-red-600 hover:bg-red-50 transition-colors text-left">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Déconnexion</span>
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
                <a href="{{ route('admin.events.index') }}" class="flex items-center space-x-2 px-4 py-2 text-purple-600 font-semibold rounded">
                    <i class="fas fa-calendar"></i>
                    <span>Gérer Événements</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-2 px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors rounded">
                    <i class="fas fa-tags"></i>
                    <span>Catégories</span>
                </a>
                <a href="#" class="flex items-center space-x-2 px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors rounded">
                    <i class="fas fa-users"></i>
                    <span>Utilisateurs</span>
                </a>
                <hr class="my-2">
                <a href="{{ route('profile.show') }}" class="flex items-center space-x-2 px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors rounded">
                    <i class="fas fa-user"></i>
                    <span>Mon Profil</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-2 px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-colors rounded">
                    <i class="fas fa-cog"></i>
                    <span>Paramètres</span>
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
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 animate-slide-in">
            <div class="flex items-center gap-3 mb-4">
                <a href="{{ route('admin.events.index') }}" class="text-purple-600 hover:text-purple-700 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Edit Event</h1>
            </div>
            <p class="text-gray-600">Update event details below</p>
        </div>

        <!-- Form Container -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-8 animate-slide-in" style="animation-delay: 0.1s;">
            
            <!-- Info Box -->
            <div class="info-box">
                <i class="fas fa-info-circle mr-2"></i>
                All fields marked with <span style="color: #dc2626; font-weight: bold;">*</span> are required
            </div>

            <!-- Form -->
            <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" id="event-form">
                @csrf
                @method('PUT')

                <!-- Basic Information Section -->
                <div class="mb-8 pb-8 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Basic Information</h2>

                    <!-- Event Title -->
                    <div class="form-group">
                        <label class="form-label">Event Title <span style="color: #dc2626;">*</span></label>
                        <input 
                            type="text" 
                            name="title" 
                            class="form-input @error('title') border-red-500 @enderror" 
                            placeholder="e.g., Summer Music Festival"
                            value="{{ old('title', $event->title) }}"
                            required
                        >
                        @error('title')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label class="form-label">Description <span style="color: #dc2626;">*</span></label>
                        <textarea 
                            name="description" 
                            class="form-textarea @error('description') border-red-500 @enderror"
                            placeholder="Describe your event in detail..."
                            required
                        >{{ old('description', $event->description) }}</textarea>
                        @error('description')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="form-group">
                        <div class="flex items-center justify-between mb-2">
                            <label class="form-label m-0">Category <span style="color: #dc2626;">*</span></label>
                            <a href="{{ route('admin.categories.index') }}" class="text-purple-600 hover:text-purple-700 text-sm font-semibold flex items-center gap-1">
                                <i class="fas fa-cog text-xs"></i>Manage Categories
                            </a>
                        </div>
                        <select 
                            name="category_id" 
                            class="form-select @error('category_id') border-red-500 @enderror"
                            required
                        >
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Date & Time Section -->
                <div class="mb-8 pb-8 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Date & Time</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Start Date -->
                        <div class="form-group">
                            <label class="form-label">Start Date <span style="color: #dc2626;">*</span></label>
                            <input 
                                type="datetime-local" 
                                name="start_date" 
                                class="form-input @error('start_date') border-red-500 @enderror"
                                value="{{ old('start_date', $event->start_date->format('Y-m-d\TH:i')) }}"
                                required
                            >
                            @error('start_date')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- End Date -->
                        <div class="form-group">
                            <label class="form-label">End Date <span style="color: #dc2626;">*</span></label>
                            <input 
                                type="datetime-local" 
                                name="end_date" 
                                class="form-input @error('end_date') border-red-500 @enderror"
                                value="{{ old('end_date', $event->end_date->format('Y-m-d\TH:i')) }}"
                                required
                            >
                            @error('end_date')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Location & Pricing Section -->
                <div class="mb-8 pb-8 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Location & Pricing</h2>

                    <!-- Place -->
                    <div class="form-group">
                        <label class="form-label">Event Location <span style="color: #dc2626;">*</span></label>
                        <input 
                            type="text" 
                            name="place" 
                            class="form-input @error('place') border-red-500 @enderror"
                            placeholder="e.g., Central Park, New York"
                            value="{{ old('place', $event->place) }}"
                            required
                        >
                        @error('place')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Price -->
                        <div class="form-group">
                            <label class="form-label">Price <span style="color: #dc2626;">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                                <input 
                                    type="number" 
                                    name="price" 
                                    class="form-input pl-8 @error('price') border-red-500 @enderror"
                                    placeholder="0.00"
                                    step="0.01"
                                    min="0"
                                    value="{{ old('price', $event->price) }}"
                                    required
                                >
                            </div>
                            <small class="text-gray-500 mt-1 block">Enter 0 for free events</small>
                            @error('price')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Capacity -->
                        <div class="form-group">
                            <label class="form-label">Capacity <span style="color: #dc2626;">*</span></label>
                            <input 
                                type="number" 
                                name="capacity" 
                                class="form-input @error('capacity') border-red-500 @enderror"
                                placeholder="e.g., 500"
                                min="1"
                                value="{{ old('capacity', $event->capacity) }}"
                                required
                            >
                            @error('capacity')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Media Section -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Media</h2>

                    <!-- Image Upload -->
                    <div class="form-group">
                        <label class="form-label">Event Image (Optional)</label>
                        
                        <!-- Current Image Display -->
                        @if($event->image)
                            <div class="mb-6">
                                <p class="text-sm font-semibold text-gray-700 mb-3">Current Image</p>
                                <img src="{{ asset('storage/' . $event->image) }}" alt="Event image" class="max-w-xs rounded-lg shadow-md">
                            </div>
                        @endif
                        
                        <!-- File Upload Container -->
                        <div class="file-upload-container" id="fileUploadContainer">
                            <div class="file-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="file-upload-text">
                                Drag & drop your image here
                            </div>
                            <div class="file-upload-hint">
                                or click to browse files from your computer
                            </div>
                            <button type="button" class="file-upload-button" id="browseButton">
                                <i class="fas fa-folder-open"></i>
                                Browse Files
                            </button>
                            <input 
                                type="file" 
                                name="image" 
                                id="fileInput"
                                class="file-upload-input"
                                accept="image/*"
                            >
                        </div>

                        <!-- Image Preview -->
                        <div class="file-preview-container" id="previewContainer">
                            <img id="imagePreview" class="file-preview" src="#" alt="Image preview">
                            <div class="file-info" id="fileInfo"></div>
                            <button type="button" class="remove-file-btn" id="removeFileBtn">
                                <i class="fas fa-times"></i> Remove Image
                            </button>
                        </div>

                        <small class="text-gray-500 mt-2 block">
                            Supported formats: JPG, PNG, GIF, WebP. Max size: 5MB
                        </small>
                        
                        @error('image')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center gap-4 flex-wrap">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-edit"></i>
                        Update Event
                    </button>
                    <button type="button" class="btn-delete" id="deleteBtn">
                        <i class="fas fa-trash"></i>
                        Delete Event
                    </button>
                    <a href="{{ route('admin.events.index') }}" class="btn-cancel">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </main>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Confirm Deletion</h2>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete "<strong>{{ $event->title }}</strong>"? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="modal-btn modal-btn-cancel" id="cancelDeleteBtn">Cancel</button>
                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="modal-btn modal-btn-confirm">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('fileInput');
            const fileUploadContainer = document.getElementById('fileUploadContainer');
            const browseButton = document.getElementById('browseButton');
            const previewContainer = document.getElementById('previewContainer');
            const imagePreview = document.getElementById('imagePreview');
            const fileInfo = document.getElementById('fileInfo');
            const removeFileBtn = document.getElementById('removeFileBtn');
            const deleteBtn = document.getElementById('deleteBtn');
            const deleteModal = document.getElementById('deleteModal');
            const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');

            // Browse button click
            browseButton.addEventListener('click', () => {
                fileInput.click();
            });

            // File input change
            fileInput.addEventListener('change', handleFileSelect);

            // Drag and drop events
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                fileUploadContainer.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                fileUploadContainer.addEventListener(eventName, highlight, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                fileUploadContainer.addEventListener(eventName, unhighlight, false);
            });

            function highlight() {
                fileUploadContainer.classList.add('dragover');
            }

            function unhighlight() {
                fileUploadContainer.classList.remove('dragover');
            }

            // Handle drop
            fileUploadContainer.addEventListener('drop', handleDrop, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    handleFileSelect();
                }
            }

            // Handle file selection
            function handleFileSelect() {
                const file = fileInput.files[0];
                
                if (file) {
                    // Validate file size (5MB max)
                    if (file.size > 5 * 1024 * 1024) {
                        alert('File is too large. Maximum size is 5MB.');
                        resetFileInput();
                        return;
                    }

                    // Validate file type
                    const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    if (!validTypes.includes(file.type)) {
                        alert('Invalid file type. Please upload an image (JPG, PNG, GIF, WebP).');
                        resetFileInput();
                        return;
                    }

                    // Display file info
                    const fileSize = (file.size / 1024 / 1024).toFixed(2);
                    fileInfo.textContent = `${file.name} (${fileSize} MB)`;

                    // Preview image
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        previewContainer.style.display = 'block';
                        fileUploadContainer.style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                }
            }

            // Remove file
            removeFileBtn.addEventListener('click', () => {
                resetFileInput();
                previewContainer.style.display = 'none';
                fileUploadContainer.style.display = 'block';
            });

            function resetFileInput() {
                fileInput.value = '';
            }

            // Delete button handler
            deleteBtn.addEventListener('click', (e) => {
                e.preventDefault();
                deleteModal.classList.add('show');
            });

            // Cancel delete button
            cancelDeleteBtn.addEventListener('click', () => {
                deleteModal.classList.remove('show');
            });

            // Close modal when clicking outside
            deleteModal.addEventListener('click', (e) => {
                if (e.target === deleteModal) {
                    deleteModal.classList.remove('show');
                }
            });

            // Mobile Menu Toggle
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
        });
    </script>
</body>
</html>
