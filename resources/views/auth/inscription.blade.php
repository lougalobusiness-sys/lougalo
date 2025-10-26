<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription Vendeur - {{ config('app.name', 'LougaLo') }}</title>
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
        .input-field:focus { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(249, 115, 22, 0.2); }
        .btn-accent { background: linear-gradient(135deg, #F97316, #FB923C); transition: all 0.3s ease; }
        .btn-accent:hover { transform: translateY(-2px); box-shadow: 0 20px 25px -5px rgba(249, 115, 22, 0.4); }
        .animate-float { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-20px) rotate(5deg); } }
    </style>
</head>
<body class="bg-gradient-to-br from-orange-500 via-orange-600 to-red-600 min-h-screen flex items-center justify-center p-3 sm:p-4">
    <div class="absolute top-20 left-10 w-32 h-32 bg-white/10 rounded-full blur-xl animate-float hidden sm:block"></div>
    <div class="absolute top-40 right-20 w-40 h-40 bg-yellow-400/20 rounded-full blur-2xl animate-float hidden sm:block" style="animation-delay: 2s;"></div>
    <div class="absolute bottom-20 left-1/4 w-36 h-36 bg-red-400/20 rounded-full blur-xl animate-float hidden sm:block" style="animation-delay: 4s;"></div>
    <div class="w-full max-w-2xl relative z-10 my-2">
        <!-- Header - Avant le formulaire -->
        <div class="text-center mb-4">
            <a href="{{ route('accueil') }}" class="inline-flex items-center justify-center space-x-2 mb-2 group">
                <img src="{{ asset('logo.svg') }}" alt="LougaLo" class="h-10 w-10 sm:h-12 sm:w-12 transition-transform group-hover:scale-110">
                <h1 class="text-xl sm:text-2xl font-bold">
                    <span class="text-white">Louga</span><span class="text-yellow-300">Lo</span>
                </h1>
            </a>
            <p class="text-white font-semibold text-sm drop-shadow-lg">Créez votre compte vendeur</p>
            <p class="text-yellow-200 text-xs drop-shadow-md">Première publication gratuite !</p>
        </div>
        
        <div class="glass-effect rounded-lg shadow-2xl p-4 sm:p-5">
            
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

            <form method="POST" action="/inscription">
                @csrf
                <input type="hidden" name="role" value="vendeur">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 sm:gap-3">
                    <div>
                        <label for="name" class="block text-gray-700 font-semibold mb-1 text-xs sm:text-sm"><i class="fas fa-user text-accent mr-1"></i>Nom Complet <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="input-field w-full px-3 py-2 rounded-md border-2 border-gray-200 focus:border-accent focus:outline-none text-xs sm:text-sm" placeholder="Amadou Diallo">
                    </div>
                    <div>
                        <label for="email" class="block text-gray-700 font-semibold mb-1 text-xs sm:text-sm"><i class="fas fa-envelope text-accent mr-1"></i>Email <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required class="input-field w-full px-3 py-2 rounded-md border-2 border-gray-200 focus:border-accent focus:outline-none text-xs sm:text-sm" placeholder="email@exemple.com">
                    </div>
                    <div>
                        <label for="phone" class="block text-gray-700 font-semibold mb-1 text-xs sm:text-sm"><i class="fas fa-phone text-accent mr-1"></i>Téléphone <span class="text-gray-400 text-xs">(opt.)</span></label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="input-field w-full px-3 py-2 rounded-md border-2 border-gray-200 focus:border-accent focus:outline-none text-xs sm:text-sm" placeholder="+221 77 123 45 67">
                    </div>
                    <div>
                        <label for="whatsapp" class="block text-gray-700 font-semibold mb-1 text-xs sm:text-sm"><i class="fab fa-whatsapp text-success mr-1"></i>WhatsApp <span class="text-gray-400 text-xs">(opt.)</span></label>
                        <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" class="input-field w-full px-3 py-2 rounded-md border-2 border-gray-200 focus:border-accent focus:outline-none text-xs sm:text-sm" placeholder="+221 77 123 45 67">
                    </div>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <label for="address" class="block text-gray-700 font-semibold mb-1 text-xs sm:text-sm"><i class="fas fa-map-marker-alt text-accent mr-1"></i>Adresse <span class="text-gray-400 text-xs">(opt.)</span></label>
                    <textarea id="address" name="address" rows="2" class="input-field w-full px-3 py-2 rounded-md border-2 border-gray-200 focus:border-accent focus:outline-none resize-none text-xs sm:text-sm" placeholder="Quartier, Rue...">{{ old('address') }}</textarea>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <label for="category" class="block text-gray-700 font-semibold mb-1 text-xs sm:text-sm"><i class="fas fa-tags text-accent mr-1"></i>Catégorie <span class="text-gray-400 text-xs">(opt.)</span></label>
                    <select id="category" name="category" class="input-field w-full px-3 py-2 rounded-md border-2 border-gray-200 focus:border-accent focus:outline-none text-xs sm:text-sm">
                        <option value="">Sélectionnez</option>
                        <option value="agriculture">🌾 Agriculture</option>
                        <option value="commerce">🛒 Commerce</option>
                        <option value="hotellerie">🍽️ Hôtellerie</option>
                        <option value="education">🎓 Éducation</option>
                        <option value="artisanat">🔨 Artisanat</option>
                        <option value="automobile">🚗 Automobile</option>
                        <option value="immobilier">🏠 Immobilier</option>
                        <option value="sante">⚕️ Santé</option>
                        <option value="informatique">💻 Informatique</option>
                        <option value="mode">👗 Mode</option>
                        <option value="transport">🚌 Transport</option>
                        <option value="evenementiel">🎉 Événementiel</option>
                        <option value="finance">💰 Finance</option>
                        <option value="autres">🔧 Autres</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 sm:gap-3 mt-2.5 sm:mt-3">
                    <div>
                        <label for="password" class="block text-gray-700 font-semibold mb-1 text-xs sm:text-sm"><i class="fas fa-lock text-accent mr-1"></i>Mot de passe <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required minlength="8" class="input-field w-full px-3 py-2 rounded-md border-2 border-gray-200 focus:border-accent focus:outline-none pr-10 text-xs sm:text-sm" placeholder="Min. 8 caractères">
                            <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-accent transition-colors">
                                <i class="fas fa-eye text-xs sm:text-sm" id="password-icon"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-gray-700 font-semibold mb-1 text-xs sm:text-sm"><i class="fas fa-lock text-accent mr-1"></i>Confirmation <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" class="input-field w-full px-3 py-2 rounded-md border-2 border-gray-200 focus:border-accent focus:outline-none pr-10 text-xs sm:text-sm" placeholder="Répéter">
                            <button type="button" onclick="togglePassword('password_confirmation')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-accent transition-colors">
                                <i class="fas fa-eye text-xs" id="password_confirmation-icon"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-2.5">
                    <label class="flex items-start cursor-pointer">
                        <input type="checkbox" name="terms" required class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-accent border-gray-300 rounded focus:ring-accent cursor-pointer mt-0.5">
                        <span class="ml-2 text-xs text-gray-700">J'accepte les <a href="#" class="text-accent font-semibold hover:underline">CGU</a> et la <a href="#" class="text-accent font-semibold hover:underline">Politique</a></span>
                    </label>
                </div>
                <button type="submit" class="btn-accent w-full text-white py-2 sm:py-2.5 rounded-md font-bold shadow-xl mt-3 mb-2 text-sm">
                    <i class="fas fa-rocket mr-2"></i>Créer Mon Compte
                </button>
                <div class="text-center">
                    <p class="text-gray-600 text-xs">Déjà un compte ? <a href="{{ route('login') }}" class="text-accent font-bold hover:underline">Se connecter</a></p>
                </div>
            </form>
            <div class="mt-2 sm:mt-3 p-2 sm:p-2.5 bg-gradient-to-r from-orange-50 to-yellow-50 border border-orange-200 rounded-md">
                <p class="font-semibold text-orange-800 mb-1 text-xs sm:text-sm flex items-center"><i class="fas fa-gift text-orange-600 mr-1"></i>Avantages</p>
                <ul class="space-y-0.5 text-xs text-gray-700">
                    <li><i class="fas fa-check-circle text-success mr-1"></i>1ère publication gratuite</li>
                    <li><i class="fas fa-check-circle text-success mr-1"></i>Contact direct acheteurs</li>
                    <li><i class="fas fa-check-circle text-success mr-1"></i>100% local</li>
                </ul>
            </div>
        </div>
        <p class="text-center text-orange-100 text-xs mt-3 sm:mt-4">&copy; {{ date('Y') }} <span class="font-semibold">LougaLo</span>. Tous droits réservés.</p>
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
        document.getElementById('phone').addEventListener('input', function(e) {
            const whatsappField = document.getElementById('whatsapp');
            if (whatsappField.value === '') {
                whatsappField.value = e.target.value;
            }
        });
    </script>
</body>
</html>
