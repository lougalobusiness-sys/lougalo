<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Réinitialiser le mot de passe - {{ config('app.name', 'LougaLo') }}</title>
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
        .animate-float { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-20px) rotate(5deg); } }
        .password-strength {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-600 via-blue-700 to-purple-700 min-h-screen flex items-center justify-center p-3 sm:p-4">
    <!-- Decorative elements -->
    <div class="absolute top-20 left-10 w-32 h-32 bg-white/10 rounded-full blur-xl animate-float hidden sm:block"></div>
    <div class="absolute top-40 right-20 w-40 h-40 bg-purple-400/20 rounded-full blur-2xl animate-float hidden sm:block" style="animation-delay: 2s;"></div>
    <div class="absolute bottom-20 left-1/4 w-36 h-36 bg-blue-400/20 rounded-full blur-xl animate-float hidden sm:block" style="animation-delay: 4s;"></div>

    <div class="w-full max-w-md relative z-10">
        <!-- Logo -->
        <div class="text-center mb-3 sm:mb-4">
            <a href="{{ route('accueil') }}" class="inline-flex items-center justify-center space-x-2 mb-2 group">
                <img src="{{ asset('logo.svg') }}" alt="LougaLo" class="h-10 w-10 sm:h-12 sm:w-12 transition-transform group-hover:scale-110">
                <h1 class="text-xl sm:text-2xl font-bold text-white group-hover:text-blue-200 transition-colors">
                    <span class="text-white">Louga</span><span class="text-yellow-300">Lo</span>
                </h1>
            </a>
            <p class="text-blue-100 text-xs sm:text-sm">Créer un nouveau mot de passe</p>
        </div>

        <!-- Main Card -->
        <div class="glass-effect rounded-lg shadow-2xl p-4 sm:p-5">
            <h2 class="text-base sm:text-lg font-bold text-gray-800 mb-2 text-center">
                <i class="fas fa-lock-open text-primary mr-2"></i>Réinitialiser le mot de passe
            </h2>

            <p class="text-xs sm:text-sm text-gray-600 mb-3 sm:mb-4 text-center">
                Choisissez un nouveau mot de passe sécurisé pour votre compte.
            </p>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-3 p-2.5 bg-red-50 border border-red-200 rounded-md">
                    <ul class="text-xs sm:text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-exclamation-circle mr-1"></i>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Address -->
                <div class="mb-3">
                    <label for="email" class="block text-gray-700 font-semibold mb-1 text-xs sm:text-sm">
                        <i class="fas fa-envelope text-primary mr-1"></i>Adresse email
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email', $request->email) }}" 
                        required 
                        autofocus 
                        autocomplete="username"
                        class="input-field w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-md focus:border-primary focus:outline-none bg-gray-50" 
                        placeholder="votreemail@exemple.com"
                        readonly
                    >
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="block text-gray-700 font-semibold mb-1 text-xs sm:text-sm">
                        <i class="fas fa-lock text-primary mr-1"></i>Nouveau mot de passe
                    </label>
                    <div class="relative">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required 
                            autocomplete="new-password"
                            class="input-field w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-md focus:border-primary focus:outline-none pr-10" 
                            placeholder="Au moins 8 caractères"
                            oninput="checkPasswordStrength()"
                        >
                        <button type="button" onclick="togglePassword('password', 'password-icon')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-primary transition-colors">
                            <i class="fas fa-eye text-xs sm:text-sm" id="password-icon"></i>
                        </button>
                    </div>
                    <!-- Password Strength Indicator -->
                    <div class="mt-1.5">
                        <div class="password-strength bg-gray-200" id="strength-bar"></div>
                        <p class="text-xs text-gray-500 mt-1" id="strength-text">Choisissez un mot de passe fort</p>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="password_confirmation" class="block text-gray-700 font-semibold mb-1 text-xs sm:text-sm">
                        <i class="fas fa-lock text-primary mr-1"></i>Confirmer le mot de passe
                    </label>
                    <div class="relative">
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            required 
                            autocomplete="new-password"
                            class="input-field w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-md focus:border-primary focus:outline-none pr-10" 
                            placeholder="Confirmez votre mot de passe"
                        >
                        <button type="button" onclick="togglePassword('password_confirmation', 'confirm-icon')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-primary transition-colors">
                            <i class="fas fa-eye text-xs sm:text-sm" id="confirm-icon"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-primary w-full text-white py-2 sm:py-2.5 rounded-md font-bold shadow-xl mb-3 text-sm">
                    <i class="fas fa-check-circle mr-2"></i>Réinitialiser le mot de passe
                </button>

                <!-- Back to Login -->
                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-xs sm:text-sm text-primary hover:underline font-semibold inline-flex items-center">
                        <i class="fas fa-arrow-left mr-1"></i>Retour à la connexion
                    </a>
                </div>
            </form>

            <!-- Security Tips -->
            <div class="mt-3 p-2.5 bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-200 rounded-md">
                <p class="text-xs text-gray-700 font-semibold mb-1">
                    <i class="fas fa-shield-alt text-primary mr-1"></i>Conseils de sécurité :
                </p>
                <ul class="text-xs text-gray-600 space-y-0.5 ml-5">
                    <li>• Minimum 8 caractères</li>
                    <li>• Mélangez majuscules et minuscules</li>
                    <li>• Ajoutez des chiffres et symboles</li>
                    <li>• Évitez les mots courants</li>
                </ul>
            </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-blue-100 text-xs mt-2 sm:mt-3">
            &copy; {{ date('Y') }} <span class="font-semibold">LougaLo</span>. Tous droits réservés.
        </p>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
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

        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthBar = document.getElementById('strength-bar');
            const strengthText = document.getElementById('strength-text');
            
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (password.length >= 12) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            
            const colors = ['#EF4444', '#F97316', '#EAB308', '#84CC16', '#10B981'];
            const texts = ['Très faible', 'Faible', 'Moyen', 'Bon', 'Excellent'];
            const widths = ['20%', '40%', '60%', '80%', '100%'];
            
            strengthBar.style.width = widths[strength - 1] || '0%';
            strengthBar.style.backgroundColor = colors[strength - 1] || '#E5E7EB';
            strengthText.textContent = texts[strength - 1] || 'Trop court';
            strengthText.style.color = colors[strength - 1] || '#6B7280';
        }
    </script>
</body>
</html>
