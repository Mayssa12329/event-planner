<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Event Planner</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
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
            overflow-x: hidden;
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px) scale(1) rotate(0deg); }
            50% { transform: translateY(-20px) scale(1.05) rotate(5deg); }
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.1); }
        }

        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        .floating-element {
            animation: float 8s ease-in-out infinite;
        }

        .pulse-element {
            animation: pulse 6s ease-in-out infinite;
        }

        /* Overlay avec pattern géométrique */
        .geometric-pattern {
            background-image: 
                linear-gradient(45deg, rgba(99, 102, 241, 0.1) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(139, 92, 246, 0.1) 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, rgba(99, 102, 241, 0.1) 75%),
                linear-gradient(-45deg, transparent 75%, rgba(139, 92, 246, 0.1) 75%);
            background-size: 60px 60px;
            background-position: 0 0, 0 30px, 30px -30px, -30px 0px;
        }

        /* Gradient animé pour le bouton */
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .gradient-btn {
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 50%, #8b5cf6 100%);
            background-size: 200% 200%;
            animation: gradient 3s ease infinite;
            transition: all 0.3s ease;
        }

        .gradient-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(139, 92, 246, 0.4);
        }

        /* Input styles */
        .input-field {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
        }

        .input-field:focus {
            outline: none;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
            transform: translateY(-1px);
        }

        .input-field.input-error {
            border-color: #ef4444;
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        /* Animations d'entrée */
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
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

        .animate-slide-right {
            animation: slideInRight 0.8s ease-out;
        }

        .animate-slide-left {
            animation: slideInLeft 0.8s ease-out;
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        /* Checkbox personnalisé */
        .custom-checkbox {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .custom-checkbox:checked {
            background-color: #8b5cf6;
            border-color: #8b5cf6;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='white'%3E%3Cpath d='M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z'/%3E%3C/svg%3E");
            background-size: 16px;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Alert styles */
        .alert {
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Glassmorphism effect */
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="min-h-screen flex">
        <!-- Section Gauche - Image avec effet parallax -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-gradient-to-br from-indigo-900 via-purple-800 to-purple-900 overflow-hidden">
            <!-- Pattern géométrique animé -->
            <div class="absolute inset-0 geometric-pattern opacity-30"></div>
            
            <!-- Éléments flottants décoratifs -->
            <div class="absolute top-20 left-20 w-40 h-40 bg-purple-500 rounded-full opacity-40 blur-3xl floating-element"></div>
            <div class="absolute top-40 right-32 w-56 h-56 bg-indigo-500 rounded-full opacity-30 blur-3xl floating-element" style="animation-delay: 1.5s;"></div>
            <div class="absolute bottom-32 left-32 w-48 h-48 bg-pink-500 rounded-full opacity-35 blur-3xl pulse-element"></div>
            <div class="absolute bottom-20 right-20 w-32 h-32 bg-purple-400 rounded-full opacity-50 blur-2xl pulse-element" style="animation-delay: 2s;"></div>
            
            <!-- Image principale avec overlay -->
            <div class="absolute inset-0 bg-black bg-opacity-40">
                <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=2070" 
                     alt="Conference Event" 
                     class="w-full h-full object-cover opacity-50">
            </div>
            
            <!-- Contenu central -->
            <div class="relative z-10 flex flex-col items-center justify-center w-full px-16 text-white animate-slide-left">
                <div class="text-center space-y-8">
                    <!-- Icône animée -->
                    <div class="inline-block p-6 glass rounded-3xl mb-8 floating-element">
                        <i class="fas fa-calendar-check text-7xl"></i>
                    </div>
                    
                    <!-- Titre principal -->
                    <h1 class="text-7xl font-bold leading-tight">
                        Hello<br>Friend
                    </h1>
                    
                    <!-- Sous-titre -->
                    <p class="text-2xl text-purple-200 max-w-lg mx-auto leading-relaxed">
                        To keep connected with us provide us with your information
                    </p>
                    
                    <!-- Bouton Sign Up -->
                    <div class="pt-10">
                        <a href="{{ route('register') }}" 
                           class="inline-flex items-center gap-3 px-12 py-5 glass hover:bg-white hover:bg-opacity-20 text-white font-bold rounded-full text-lg shadow-2xl transform hover:scale-105 transition-all duration-300 group">
                            <span>Sign Up</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>

                    <!-- Features list -->
                    <div class="grid grid-cols-3 gap-6 pt-16 mt-16 border-t border-white border-opacity-20">
                        <div class="text-center space-y-2">
                            <i class="fas fa-ticket text-3xl mb-2"></i>
                            <div class="text-3xl font-bold">500+</div>
                            <div class="text-sm text-purple-200">Événements</div>
                        </div>
                        <div class="text-center space-y-2">
                            <i class="fas fa-users text-3xl mb-2"></i>
                            <div class="text-3xl font-bold">2K+</div>
                            <div class="text-sm text-purple-200">Utilisateurs</div>
                        </div>
                        <div class="text-center space-y-2">
                            <i class="fas fa-star text-3xl mb-2"></i>
                            <div class="text-3xl font-bold">4.9</div>
                            <div class="text-sm text-purple-200">Note moyenne</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Droite - Formulaire de connexion -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-16 animate-slide-right">
            <div class="w-full max-w-md">
                <!-- Messages de succès/erreur -->
                @if(session('success'))
                    <div class="alert mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <p class="text-green-800 font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                            <p class="text-red-800 font-medium">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Logo et titre -->
                <div class="text-center mb-10 animate-fade-in">
                    <div class="inline-flex items-center gap-2 mb-6">
                        <span class="text-4xl font-bold text-gray-900">Event</span>
                        <span class="text-4xl font-bold text-purple-600">Planner</span>
                    </div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-3">
                        Sign In to Event Planner
                    </h2>
                    <p class="text-gray-600 text-lg">
                        Connectez-vous pour découvrir des événements incroyables
                    </p>
                </div>

                <!-- Formulaire de connexion -->
                <form action="{{ route('login') }}" method="POST" class="space-y-6 animate-fade-in" style="animation-delay: 0.2s;">
                    @csrf

                    <!-- Email -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-semibold text-gray-900 uppercase tracking-wide">
                            Your Email
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input 
                                type="email" 
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Enter your email"
                                class="input-field w-full pl-12 pr-4 py-4 rounded-xl bg-gray-50 @error('email') input-error @enderror"
                                required
                                autofocus
                            >
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Mot de passe -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-sm font-semibold text-gray-900 uppercase tracking-wide">
                                Password
                            </label>
                            <a href="{{ route('password.request') }}" 
                               class="text-sm font-medium text-purple-600 hover:text-purple-700 hover:underline transition-colors">
                                Forgot your password?
                            </a>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input 
                                type="password" 
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                class="input-field w-full pl-12 pr-12 py-4 rounded-xl bg-gray-50 @error('password') input-error @enderror"
                                required
                            >
                            <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                <i class="fas fa-eye text-gray-400 hover:text-purple-600 transition-colors" id="password-icon"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Remember me -->
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            id="remember" 
                            name="remember"
                            class="custom-checkbox"
                        >
                        <label for="remember" class="ml-3 text-sm font-medium text-gray-700 cursor-pointer select-none">
                            Se souvenir de moi
                        </label>
                    </div>

                    <!-- Bouton Submit -->
                    <button 
                        type="submit" 
                        class="gradient-btn w-full py-4 rounded-xl text-white font-bold text-lg shadow-lg flex items-center justify-center gap-3 group">
                        <span>Sign In</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </button>

                    <!-- Divider -->
                    <div class="relative py-4">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-gray-50 text-gray-500 font-medium">OU</span>
                        </div>
                    </div>

                    <!-- Lien vers Sign Up -->
                    <div class="text-center pt-2">
                        <p class="text-gray-600">
                            Vous n'avez pas de compte ?
                            <a href="{{ route('register') }}" class="font-semibold text-purple-600 hover:text-purple-700 hover:underline transition-colors">
                                Créer un compte
                            </a>
                        </p>
                    </div>
                </form>

                <!-- Version mobile du bouton Sign Up -->
                <div class="lg:hidden mt-8 text-center">
                    <a href="{{ route('register') }}" 
                       class="inline-flex items-center gap-3 px-8 py-3 bg-gray-100 text-gray-800 font-semibold rounded-full hover:bg-gray-200 transition-all duration-300 transform hover:scale-105">
                        <span>Sign Up</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Footer -->
                <div class="mt-12 text-center text-sm text-gray-500">
                    <p>© 2025 Event Planner. Tous droits réservés.</p>
                    <div class="flex items-center justify-center gap-4 mt-4">
                        <a href="#" class="hover:text-purple-600 transition-colors">Conditions d'utilisation</a>
                        <span>•</span>
                        <a href="#" class="hover:text-purple-600 transition-colors">Politique de confidentialité</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword() {
            const field = document.getElementById('password');
            const icon = document.getElementById('password-icon');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Animation au focus des inputs
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.input-field');
            
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('scale-102');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('scale-102');
                });
            });

            // Auto-hide alerts après 5 secondes
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s ease-out';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }, 5000);
            });
        });

        // Empêcher la soumission multiple du formulaire
        document.querySelector('form').addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Connexion en cours...</span>';
        });
    </script>
</body>
</html>