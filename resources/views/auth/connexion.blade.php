<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - {{ config('app.name', 'LougaLo') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { primary: '#2563EB', secondary: '#7C3AED', accent: '#F97316', success: '#10B981' }}}
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-effect { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.3); }
        .input-field { transition: all 0.3s ease; }
        .input-field:focus { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.2); }
        .btn-primary { background: linear-gradient(135deg, #2563EB, #7C3AED); transition: all 0.3s ease; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 20px 25px -5px rgba(37, 99, 235, 0.4); }
        .btn-secondary { background: linear-gradient(135deg, #F97316, #FB923C); }
        .animate-float { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-20px) rotate(5deg); } }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-600 via-blue-700 to-purple-700 min-h-screen flex items-center justify-center p-3 sm:p-4">
    <div class="absolute top-20 left-10 w-32 h-32 bg-white/10 rounded-full blur-xl animate-float hidden sm:block"></div>
    <div class="absolute top-40 right-20 w-40 h-40 bg-purple-400/20 rounded-full blur-2xl animate-float hidden sm:block" style="animation-delay: 2s;"></div>
    <div class="absolute bottom-20 left-1/4 w-36 h-36 bg-blue-400/20 rounded-full blur-xl animate-float hidden sm:block" style="animation-delay: 4s;"></div>
    <div class="w-full max-w-md relative z-10">
        <div class="text-center mb-3 sm:mb-4">
            <a href="{{ route('accueil') }}" class="inline-flex items-center justify-center space-x-2 mb-2 group">
                <img src="{{ asset('logo.svg') }}" alt="LougaLo" class="h-10 w-10 sm:h-12 sm:w-12 transition-transform group-hover:scale-110">
                <h1 class="text-xl sm:text-2xl font-bold text-white group-hover:text-blue-200 transition-colors"><span class="text-white">Louga</span><span class="text-yellow-300">Lo</span></h1>
            </a>
            <p class="text-blue-100 text-xs sm:text-sm">Bienvenue sur votre plateforme locale</p>
        </div>
        <div class="glass-effect rounded-lg shadow-2xl p-4 sm:p-5">
            <h2 class="text-base sm:text-lg font-bold text-gray-800 mb-3 text-center">
                <i class="fas fa-sign-in-alt text-primary mr-2"></i>Connexion
            </h2>
            
            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-2 sm:mb-3 p-2 sm:p-2.5 bg-green-50 border border-green-200 rounded-md">
                    <p class="text-xs sm:text-sm text-green-600">{{ session('status') }}</p>
                </div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-2 sm:mb-3 p-2 sm:p-2.5 bg-red-50 border border-red-200 rounded-md">
                    <ul class="text-xs sm:text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-exclamation-circle mr-1"></i>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/connexion">
                @csrf
                <div class="mb-2.5 sm:mb-3">
                    <label for="email" class="block text-gray-700 font-semibold mb-1 text-xs sm:text-sm">
                        <i class="fas fa-envelope text-primary mr-1"></i>Email
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="input-field w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-md focus:border-primary focus:outline-none" placeholder="votreemail@exemple.com">
                </div>
                <div class="mb-2.5 sm:mb-3">
                    <label for="password" class="block text-gray-700 font-semibold mb-1 text-xs sm:text-sm">
                        <i class="fas fa-lock text-primary mr-1"></i>Mot de passe
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required class="input-field w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-md focus:border-primary focus:outline-none pr-10" placeholder="Votre mot de passe">
                        <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-primary transition-colors">
                            <i class="fas fa-eye text-xs sm:text-sm" id="password-icon"></i>
                        </button>
                    </div>
                </div>
                <div class="flex items-center justify-between mb-3 sm:mb-4">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-primary border-gray-300 focus:ring-primary cursor-pointer">
                        <span class="ml-2 text-xs text-gray-600">Se souvenir</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-xs text-primary hover:underline font-semibold">Mot de passe oublié ?</a>
                </div>
                <button type="submit" class="btn-primary w-full text-white py-2 sm:py-2.5 rounded-md font-bold shadow-xl mb-2 sm:mb-3 text-sm">
                    <i class="fas fa-sign-in-alt mr-2"></i>Se connecter
                </button>
                <div class="text-center">
                    <p class="text-gray-600 text-xs mb-2">Vous êtes vendeur ?</p>
                    <a href="{{ route('register') }}" class="btn-secondary block text-white py-2 rounded-md font-bold shadow-lg hover:shadow-xl transition-all text-xs sm:text-sm">
                        <i class="fas fa-user-plus mr-2"></i>Créer un compte vendeur
                    </a>
                </div>
            </form>
            <div class="mt-2 sm:mt-3 p-2 sm:p-2.5 bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-200 rounded-md">
                <p class="text-xs text-gray-700 flex items-center">
                    <i class="fas fa-info-circle text-primary mr-2"></i>
                    <strong>Visiteurs :</strong><span class="ml-1">Pas de compte nécessaire</span>
                </p>
            </div>
        </div>
        <p class="text-center text-blue-100 text-xs mt-2 sm:mt-3">&copy; {{ date('Y') }} <span class="font-semibold">LougaLo</span>. Tous droits réservés.</p>
    </div>
    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + '-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
