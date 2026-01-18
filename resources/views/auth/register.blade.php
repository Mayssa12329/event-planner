<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Event Planner</title>
    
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

        /* Animation pour le fond gauche */
        @keyframes float {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-20px) scale(1.05); }
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }

        .floating-circle {
            animation: float 6s ease-in-out infinite;
        }

        .pulse-circle {
            animation: pulse 4s ease-in-out infinite;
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

        /* Style pour les inputs */
        .input-field {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
        }

        .input-field:focus {
            outline: none;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
        }

        .input-field.input-error {
            border-color: #ef4444;
        }

        /* Animation d'entrée */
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

        .animate-slide-right {
            animation: slideInRight 0.8s ease-out;
        }

        .animate-slide-left {
            animation: slideInLeft 0.8s ease-out;
        }

        /* Style pour le lien "Sign in" */
        .signin-link {
            background: #f3f4f6;
            transition: all 0.3s ease;
        }

        .signin-link:hover {
            background: #e5e7eb;
            color: #8b5cf6;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Section Gauche - Image avec overlay -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-gradient-to-br from-purple-900 via-purple-700 to-indigo-800 overflow-hidden">
            <!-- Cercles flottants décoratifs -->
            <div class="absolute top-20 left-20 w-32 h-32 bg-purple-500 rounded-full opacity-60 blur-3xl floating-circle"></div>
            <div class="absolute top-40 right-20 w-48 h-48 bg-pink-500 rounded-full opacity-40 blur-3xl floating-circle" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-20 left-40 w-40 h-40 bg-indigo-500 rounded-full opacity-50 blur-3xl pulse-circle"></div>
            <div class="absolute bottom-40 right-10 w-24 h-24 bg-purple-400 rounded-full opacity-60 blur-2xl pulse-circle" style="animation-delay: 2s;"></div>
            
            <!-- Image d'arrière-plan avec overlay -->
            <div class="absolute inset-0 bg-black bg-opacity-30">
                <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=2070" 
                     alt="Events" 
                     class="w-full h-full object-cover opacity-40">
            </div>
            
            <!-- Contenu -->
            <div class="relative z-10 flex flex-col items-center justify-center w-full px-16 text-white animate-slide-left">
                <div class="text-center space-y-6">
                    <div class="inline-block p-4 bg-white bg-opacity-10 rounded-2xl backdrop-blur-sm mb-6">
                        <i class="fas fa-calendar-star text-6xl"></i>
                    </div>
                    <h1 class="text-6xl font-bold leading-tight">
                        Welcome<br>back
                    </h1>
                    <p class="text-xl text-purple-200 max-w-md mx-auto leading-relaxed">
                        To keep connected with us provide us with your information
                    </p>
                    
                    <!-- Bouton Sign In -->
                    <div class="pt-8">
                        <a href="{{ route('login') }}" 
                           class="inline-flex items-center gap-3 px-10 py-4 signin-link text-gray-800 font-semibold rounded-full text-lg shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                            <span>Sign In</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <!-- Statistiques décoratives -->
                    <div class="grid grid-cols-3 gap-8 pt-12 mt-12 border-t border-white border-opacity-20">
                        <div class="text-center">
                            <div class="text-3xl font-bold">500+</div>
                            <div class="text-sm text-purple-200 mt-1">Événements</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold">2K+</div>
                            <div class="text-sm text-purple-200 mt-1">Utilisateurs</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold">50+</div>
                            <div class="text-sm text-purple-200 mt-1">Catégories</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Droite - Formulaire -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-16 animate-slide-right">
            <div class="w-full max-w-md">
                <!-- Logo et titre -->
                <div class="text-center mb-10">
                    <div class="inline-flex items-center gap-2 mb-6">
                        <span class="text-4xl font-bold text-gray-900">Event</span>
                        <span class="text-4xl font-bold text-purple-600">Planner</span>
                    </div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-3">
                        Sign Up to Event Planner
                    </h2>
                    <p class="text-gray-600 text-lg">
                        Créez votre compte et découvrez des événements incroyables
                    </p>
                </div>

                <!-- Formulaire -->
                <form action="{{ route('register') }}" method="POST" class="space-y-6" id="registerForm">
                    @csrf

                    <!-- Nom complet -->
                    <div class="input-group">
                        <label for="name" class="block text-sm font-semibold text-gray-900 mb-2 uppercase tracking-wide">
                            Your Name
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input 
                                type="text" 
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Enter your name"
                                class="input-field w-full pl-12 pr-4 py-4 rounded-xl bg-gray-50 @error('name') input-error @enderror"
                                required
                            >
                        </div>
                        @error('name')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="input-group">
                        <label for="email" class="block text-sm font-semibold text-gray-900 mb-2 uppercase tracking-wide">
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
                    <div class="input-group">
                        <label for="password" class="block text-sm font-semibold text-gray-900 mb-2 uppercase tracking-wide">
                            Password
                        </label>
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
                            <button type="button" onclick="togglePassword('password')" class="absolute inset-y-0 right-0 pr-4 flex items-center">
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

                    <!-- Confirmation mot de passe -->
                    <div class="input-group">
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-900 mb-2 uppercase tracking-wide">
                            Confirm Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input 
                                type="password" 
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Enter your password"
                                class="input-field w-full pl-12 pr-12 py-4 rounded-xl bg-gray-50"
                                required
                            >
                            <button type="button" onclick="togglePassword('password_confirmation')" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                <i class="fas fa-eye text-gray-400 hover:text-purple-600 transition-colors" id="password_confirmation-icon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Bouton Submit -->
                    <button 
                        type="submit" 
                        class="gradient-btn w-full py-4 rounded-xl text-white font-bold text-lg shadow-lg flex items-center justify-center gap-3 group">
                        <span>Sign Up</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </button>

                    <!-- Lien vers Sign In -->
                    <div class="text-center pt-6">
                        <p class="text-gray-600">
                            Vous avez déjà un compte ?
                            <a href="{{ route('login') }}" class="font-semibold text-purple-600 hover:text-purple-700 hover:underline transition-colors">
                                Se connecter
                            </a>
                        </p>
                    </div>
                </form>

                <!-- Version mobile du bouton Sign In -->
                <div class="lg:hidden mt-8 text-center">
                    <a href="{{ route('login') }}" 
                       class="inline-flex items-center gap-3 px-8 py-3 bg-gray-100 text-gray-800 font-semibold rounded-full hover:bg-gray-200 transition-colors">
                        <span>Sign In</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-icon');
            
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

        // Animation au scroll
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.input-field');
            
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.parentElement.classList.add('scale-102');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.parentElement.classList.remove('scale-102');
                });
            });
        });

        // Validation en temps réel
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Les mots de passe ne correspondent pas !');
            }
        });
    </script>
</body>
</html>