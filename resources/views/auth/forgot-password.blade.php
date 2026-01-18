<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - Event Planner</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-md w-full">
            <div class="text-center mb-8">
                <i class="fas fa-lock text-purple-600 text-5xl mb-4"></i>
                <h1 class="text-3xl font-bold text-gray-900">Mot de passe oublié ?</h1>
                <p class="text-gray-600 mt-2">Pas de problème. Entrez votre email et nous vous enverrons un lien de réinitialisation.</p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-xl">
                <form action="#" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Email</label>
                        <input type="email" name="email" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-600 focus:outline-none transition-colors">
                    </div>

                    <button type="submit" 
                            class="w-full bg-purple-600 text-white py-3 rounded-xl font-semibold hover:bg-purple-700 transition-colors">
                        Envoyer le lien
                    </button>

                    <div class="text-center">
                        <a href="{{ route('login') }}" class="text-purple-600 hover:underline">
                            <i class="fas fa-arrow-left mr-2"></i>Retour à la connexion
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>