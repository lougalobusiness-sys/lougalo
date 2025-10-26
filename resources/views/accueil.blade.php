<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LougaLo') }} - Marketplace Locale de Louga</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="LougaLo - La première marketplace locale de Louga. Découvrez tous les produits et services de votre région : commerce, artisanat, agriculture, immobilier et plus encore.">
    <meta name="keywords" content="Louga, marketplace, commerce local, artisanat, agriculture, services, Sénégal">
    <meta name="author" content="LougaLo">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="LougaLo - Marketplace Locale de Louga">
    <meta property="og:description" content="Découvrez tous les produits et services de la région de Louga sur notre marketplace locale">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('logo.svg') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563EB',
                        'primary-dark': '#1D4ED8',
                        secondary: '#7C3AED',
                        'secondary-dark': '#6D28D9',
                        accent: '#F97316',
                        'accent-dark': '#EA580C',
                        success: '#10B981',
                        dark: '#1F2937',
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-primary {
            background: linear-gradient(135deg, #2563EB 0%, #7C3AED 100%);
        }
        
        .gradient-accent {
            background: linear-gradient(135deg, #F97316 0%, #FB923C 100%);
        }
        
        .gradient-success {
            background: linear-gradient(135deg, #10B981 0%, #34D399 100%);
        }
        
        .hero-pattern {
            background-image: 
                radial-gradient(circle at 25px 25px, rgba(255,255,255,.15) 2%, transparent 2%),
                radial-gradient(circle at 75px 75px, rgba(255,255,255,.15) 2%, transparent 2%);
            background-size: 100px 100px;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .category-card {
            background: white;
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
        }
        
        .category-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(37, 99, 235, 0.25);
            border-color: #2563EB;
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(37, 99, 235, 0.4);
        }
        
        .btn-accent {
            background: linear-gradient(135deg, #F97316, #FB923C);
            transition: all 0.3s ease;
        }
        
        .btn-accent:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(249, 115, 22, 0.4);
        }
        
        /* Active Navigation Link Styles */
        .nav-link {
            position: relative;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            border-radius: 2px;
            transform: translateX(-50%);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }
        
        .nav-link.active {
            color: #2563EB;
            font-weight: 600;
        }
        
        .mobile-nav-link.active {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(124, 58, 237, 0.1));
            color: #2563EB;
            font-weight: 600;
            border-left: 4px solid #2563EB;
        }
        
        /* Mobile Menu Animation */
        #mobile-menu {
            max-height: 0;
            transition: max-height 0.3s ease-in-out;
        }
        
        /* Smooth transitions for mobile menu icon */
        #menu-icon {
            transition: transform 0.3s ease;
        }
        
        #mobile-menu-btn:hover #menu-icon {
            transform: scale(1.1);
        }
        
        /* Banner Slider Styles */
        .banner-slide {
            transition: opacity 0.7s ease-in-out;
        }
        
        .banner-slide.active {
            opacity: 1 !important;
            z-index: 2;
        }
        
        .banner-slide:not(.active) {
            opacity: 0 !important;
            z-index: 1;
        }
        
        /* Responsive improvements */
        @media (max-width: 1024px) {
            .category-card {
                padding: 1.25rem;
            }
        }
        
        @media (max-width: 640px) {
            .category-card:hover {
                transform: translateY(-4px) scale(1.01);
            }
        }
    </style>
</head>

<body class="bg-gray-50 antialiased">
    <!-- Navigation Header -->
    <header class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur-md shadow-lg border-b border-gray-100">
        <nav class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20">
                <!-- Logo -->
                <div class="flex items-center space-x-2 sm:space-x-3 group cursor-pointer">
                    <img src="{{ asset('logo.svg') }}" alt="LougaLo Logo" class="h-10 w-10 sm:h-12 sm:w-12 transition-transform group-hover:scale-110">
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold">
                            <span class="text-primary">Louga</span><span class="text-accent">Lo</span>
                        </h1>
                        <p class="text-xs font-semibold text-gray-500 hidden sm:block">Marketplace Locale</p>
                    </div>
                </div>
                
                <!-- Navigation Links - Desktop -->
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="#accueil" class="nav-link text-gray-700 hover:text-primary font-medium transition-all duration-300 relative pb-1">
                        <i class="fas fa-home mr-2"></i>Accueil
                    </a>
                    <a href="#categories" class="nav-link text-gray-700 hover:text-primary font-medium transition-all duration-300 relative pb-1">
                        <i class="fas fa-th-large mr-2"></i>Catégories
                    </a>
                    <a href="#services" class="nav-link text-gray-700 hover:text-primary font-medium transition-all duration-300 relative pb-1">
                        <i class="fas fa-concierge-bell mr-2"></i>Services
                    </a>
                    <a href="#apropos" class="nav-link text-gray-700 hover:text-primary font-medium transition-all duration-300 relative pb-1">
                        <i class="fas fa-info-circle mr-2"></i>À Propos
                    </a>
                </div>
                
                <!-- Auth Buttons -->
                <div class="flex items-center space-x-2 sm:space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-primary text-white px-3 py-2 sm:px-6 sm:py-2.5 rounded-full font-semibold shadow-lg text-sm sm:text-base">
                                <i class="fas fa-tachometer-alt mr-1 sm:mr-2"></i><span class="hidden sm:inline">Tableau de Bord</span><span class="sm:hidden">Dashboard</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-primary hover:text-primary-dark font-semibold transition-colors hidden md:block">
                                <i class="fas fa-sign-in-alt mr-2"></i>Connexion
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-accent text-white px-3 py-2 sm:px-6 sm:py-2.5 rounded-full font-semibold shadow-lg text-sm sm:text-base">
                                    <i class="fas fa-user-plus mr-1 sm:mr-2"></i><span class="hidden sm:inline">S'inscrire</span><span class="sm:hidden">Inscription</span>
                                </a>
                            @endif
                        @endauth
                    @endif
                    
                    <!-- Mobile Menu Button -->
                    <button class="lg:hidden text-gray-700 hover:text-primary transition-colors p-2" id="mobile-menu-btn" aria-label="Toggle menu">
                        <i class="fas fa-bars text-xl sm:text-2xl" id="menu-icon"></i>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden lg:hidden overflow-hidden transition-all duration-300 ease-in-out">
                <div class="flex flex-col space-y-1 py-4 border-t border-gray-200">
                    <a href="#accueil" class="mobile-nav-link text-gray-700 hover:text-primary hover:bg-blue-50 font-medium transition-all duration-200 px-4 py-3 rounded-lg">
                        <i class="fas fa-home mr-3 text-primary"></i>Accueil
                    </a>
                    <a href="#categories" class="mobile-nav-link text-gray-700 hover:text-primary hover:bg-blue-50 font-medium transition-all duration-200 px-4 py-3 rounded-lg">
                        <i class="fas fa-th-large mr-3 text-primary"></i>Catégories
                    </a>
                    <a href="#services" class="mobile-nav-link text-gray-700 hover:text-primary hover:bg-blue-50 font-medium transition-all duration-200 px-4 py-3 rounded-lg">
                        <i class="fas fa-concierge-bell mr-3 text-primary"></i>Services
                    </a>
                    <a href="#apropos" class="mobile-nav-link text-gray-700 hover:text-primary hover:bg-blue-50 font-medium transition-all duration-200 px-4 py-3 rounded-lg">
                        <i class="fas fa-info-circle mr-3 text-primary"></i>À Propos
                    </a>
                    
                    <!-- Mobile Auth Buttons -->
                    <div class="pt-4 mt-2 border-t border-gray-200 space-y-2">
                        @guest
                            <a href="{{ route('login') }}" class="block text-center text-primary hover:text-primary-dark font-semibold transition-colors px-4 py-3 border-2 border-primary rounded-lg">
                                <i class="fas fa-sign-in-alt mr-2"></i>Connexion
                            </a>
                            <a href="{{ route('register') }}" class="block text-center bg-gradient-to-r from-accent to-orange-600 text-white font-semibold px-4 py-3 rounded-lg shadow-lg hover:shadow-xl transition-all">
                                <i class="fas fa-user-plus mr-2"></i>S'inscrire
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Bannière Publicitaire -->
    <section class="banner-ads-section pt-16 sm:pt-20 bg-gray-50 relative">
        <div class="relative overflow-hidden shadow-lg">
            <!-- Slider Container - Taille fixe pour correspondre à l'image 1920x280 -->
            <div class="banner-slider relative h-[280px]">
                    @php
                        $hasActiveAds = isset($advertisements) && $advertisements->count() > 0;
                        $totalSlides = $hasActiveAds ? $advertisements->count() + 3 : 3; // Pubs actives + 3 slides par défaut
                        $slideIndex = 0;
                    @endphp

                    @if($hasActiveAds)
                        <!-- Publicités actives -->
                        @foreach($advertisements as $ad)
                            <div class="banner-slide {{ $slideIndex === 0 ? 'active' : '' }} absolute inset-0"
                                 data-ad-id="{{ $ad->id }}"
                                 style="{{ $slideIndex === 0 ? 'opacity: 1; z-index: 2;' : 'opacity: 0; z-index: 1;' }}">
                                @if($ad->generated_slide_path)
                                    <!-- Conteneur du slide avec lien cliquable sur toute l'image -->
                                    <div class="block w-full h-full relative group">
                                        <!-- Image générée (1920x280) - Les boutons sont déjà dans l'image PNG -->
                                        <img src="{{ asset('storage/' . $ad->generated_slide_path) }}" 
                                             alt="{{ $ad->title }}"
                                             class="w-full h-full"
                                             style="object-fit: fill;"
                                             onload="if(typeof trackAdView === 'function') trackAdView({{ $ad->id }})">
                                        
                                        <!-- Hover overlay léger pour effet visuel -->
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-all duration-300 pointer-events-none"></div>
                                    </div>
                                @else
                                    <!-- Fallback si pas de slide généré -->
                                    <div class="relative w-full h-full bg-gradient-to-r from-blue-600 to-purple-600 flex items-center justify-center">
                                        <div class="text-center text-white px-6">
                                            <h3 class="text-2xl sm:text-4xl font-bold mb-2">{{ $ad->title }}</h3>
                                            <p class="text-sm sm:text-base mb-4 opacity-90">{{ Str::limit($ad->description, 100) }}</p>
                                            <a href="tel:{{ $ad->phone }}" class="inline-block bg-white text-blue-600 px-6 py-2 rounded-full font-semibold hover:bg-gray-100">
                                                <i class="fas fa-phone"></i> {{ $ad->phone }}
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            @php $slideIndex++; @endphp
                        @endforeach
                    @endif

                    <!-- Ad Slide 1 (Exemple par défaut) -->
                    <div class="banner-slide {{ $slideIndex === 0 ? 'active' : '' }} absolute inset-0"
                         style="{{ $slideIndex === 0 ? 'opacity: 1; z-index: 2;' : 'opacity: 0; z-index: 1;' }}">
                        <div class="relative w-full h-full bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 flex items-center justify-center overflow-hidden">
                            <!-- Pattern Background -->
                            <div class="absolute inset-0 opacity-10">
                                <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.1) 35px, rgba(255,255,255,.1) 70px);"></div>
                            </div>
                            
                            <div class="relative z-10 text-center px-4 sm:px-6 max-w-4xl">
                                <div class="mb-2 sm:mb-3">
                                    <span class="bg-yellow-400 text-gray-900 px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
                                        💼 Publicité Sponsorisée
                                    </span>
                                </div>
                                <h2 class="text-xl sm:text-4xl lg:text-5xl font-black text-white mb-2 sm:mb-3 drop-shadow-lg">
                                    Votre Publicité Ici !
                                </h2>
                                <p class="text-sm sm:text-base lg:text-lg text-white/90 mb-3 sm:mb-4 font-medium drop-shadow-md">
                                    Atteignez des milliers de clients potentiels à Louga
                                </p>
                                <a href="#contact" class="inline-block bg-white text-primary px-4 py-2 sm:px-6 sm:py-3 rounded-full text-sm sm:text-base font-bold hover:bg-gray-100 transition-all shadow-xl">
                                    <i class="fas fa-phone-alt mr-1 sm:mr-2"></i>Réserver cet Espace
                                </a>
                            </div>
                        </div>
                    </div>
                    @php $slideIndex++; @endphp

                    <!-- Ad Slide 2 (Exemple) -->
                    <div class="banner-slide opacity-0 absolute inset-0 transition-opacity duration-700">
                        <div class="relative w-full h-full bg-gradient-to-r from-green-500 via-teal-600 to-blue-600 flex items-center justify-center overflow-hidden">
                            <div class="absolute inset-0 opacity-10">
                                <div class="absolute inset-0" style="background-image: repeating-linear-gradient(-45deg, transparent, transparent 35px, rgba(255,255,255,.1) 35px, rgba(255,255,255,.1) 70px);"></div>
                            </div>
                            
                            <div class="relative z-10 text-center px-4 sm:px-6 max-w-4xl">
                                <div class="mb-2 sm:mb-3">
                                    <span class="bg-orange-400 text-white px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
                                        🎯 Espace Premium Disponible
                                    </span>
                                </div>
                                <h2 class="text-xl sm:text-4xl lg:text-5xl font-black text-white mb-2 sm:mb-3 drop-shadow-lg">
                                    Boostez Votre Visibilité
                                </h2>
                                <p class="text-sm sm:text-base lg:text-lg text-white/90 mb-3 sm:mb-4 font-medium drop-shadow-md hidden sm:block">
                                    Format Hero • Rotation automatique • Tarifs attractifs
                                </p>
                                <a href="#contact" class="inline-block bg-white text-teal-600 px-4 py-2 sm:px-6 sm:py-3 rounded-full text-sm sm:text-base font-bold hover:bg-gray-100 transition-all shadow-xl">
                                    <i class="fas fa-rocket mr-1 sm:mr-2"></i>Louer Maintenant
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Ad Slide 3 (Exemple) -->
                    <div class="banner-slide opacity-0 absolute inset-0 transition-opacity duration-700">
                        <div class="relative w-full h-full bg-gradient-to-r from-orange-500 via-red-500 to-pink-600 flex items-center justify-center overflow-hidden">
                            <div class="absolute inset-0 opacity-10">
                                <div class="absolute inset-0" style="background-image: repeating-linear-gradient(90deg, transparent, transparent 35px, rgba(255,255,255,.1) 35px, rgba(255,255,255,.1) 70px);"></div>
                            </div>
                            
                            <div class="relative z-10 text-center px-4 sm:px-6 max-w-4xl">
                                <div class="mb-2 sm:mb-3">
                                    <span class="bg-yellow-300 text-gray-900 px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
                                        ⭐ Promotion Spéciale
                                    </span>
                                </div>
                                <h2 class="text-xl sm:text-4xl lg:text-5xl font-black text-white mb-2 sm:mb-3 drop-shadow-lg">
                                    Publicité qui Convertit
                                </h2>
                                <p class="text-sm sm:text-base lg:text-lg text-white/90 mb-3 sm:mb-4 font-medium drop-shadow-md hidden sm:block">
                                    Exposition maximale • Audience qualifiée • Résultats garantis
                                </p>
                                <a href="#contact" class="inline-block bg-white text-red-600 px-4 py-2 sm:px-6 sm:py-3 rounded-full text-sm sm:text-base font-bold hover:bg-gray-100 transition-all shadow-xl">
                                    <i class="fas fa-envelope mr-1 sm:mr-2"></i>Nous Contacter
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Dots (dynamique) -->
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-20">
                    @for($i = 0; $i < $totalSlides; $i++)
                        <button class="banner-dot {{ $i === 0 ? 'active' : '' }} w-3 h-3 rounded-full bg-white{{ $i === 0 ? '' : '/50' }} shadow-lg transition-all hover:bg-white/80" 
                                data-slide="{{ $i }}"></button>
                    @endfor
                </div>

                <!-- Navigation Arrows -->
                <button class="banner-prev absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/20 backdrop-blur-md hover:bg-white/40 rounded-full flex items-center justify-center transition-all z-20 group">
                    <i class="fas fa-chevron-left text-white group-hover:scale-110 transition-transform"></i>
                </button>
                <button class="banner-next absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/20 backdrop-blur-md hover:bg-white/40 rounded-full flex items-center justify-center transition-all z-20 group">
                    <i class="fas fa-chevron-right text-white group-hover:scale-110 transition-transform"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- Quick Search Section -->
    <section class="py-6 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-4">
                <div class="flex items-center justify-center gap-2 mb-1">
                    <i class="fas fa-search text-primary"></i>
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800">Recherche Rapide</h2>
                    <i class="fas fa-filter text-accent"></i>
                </div>
                <p class="text-xs text-gray-600">Trouvez ce que vous cherchez en quelques clics</p>
            </div>

            <form action="{{ route('catalogue') }}" method="GET" class="bg-gradient-to-br from-gray-50 to-blue-50 rounded-xl shadow-lg p-3 border border-blue-100">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2">
                    <!-- Recherche par mot-clé -->
                    <div class="sm:col-span-2 lg:col-span-2">
                        <label for="search" class="block text-xs font-medium text-gray-700 mb-1">
                            <i class="fas fa-search mr-1 text-primary text-xs"></i>Recherche
                        </label>
                        <input type="text" 
                               id="search" 
                               name="search" 
                               placeholder="Téléphone, Voiture..." 
                               class="w-full px-2.5 py-1.5 text-sm rounded-lg border border-gray-300 focus:border-primary focus:ring-1 focus:ring-primary/30 transition-all text-gray-800 placeholder-gray-400">
                    </div>

                    <!-- Filtre Catégorie -->
                    <div>
                        <label for="category" class="block text-xs font-medium text-gray-700 mb-1">
                            <i class="fas fa-th-large mr-1 text-accent text-xs"></i>Catégorie
                        </label>
                        <select id="category" 
                                name="category" 
                                class="w-full px-2.5 py-1.5 text-sm rounded-lg border border-gray-300 focus:border-accent focus:ring-1 focus:ring-accent/30 transition-all text-gray-800 bg-white">
                            <option value="">Toutes</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->emoji }} {{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filtre Localisation -->
                    <div>
                        <label for="location" class="block text-xs font-medium text-gray-700 mb-1">
                            <i class="fas fa-map-marker-alt mr-1 text-success text-xs"></i>Localisation
                        </label>
                        <input type="text" 
                               id="location" 
                               name="location" 
                               placeholder="Louga..." 
                               class="w-full px-2.5 py-1.5 text-sm rounded-lg border border-gray-300 focus:border-success focus:ring-1 focus:ring-success/30 transition-all text-gray-800 placeholder-gray-400">
                    </div>

                    <!-- Bouton de recherche -->
                    <div class="flex items-end">
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-primary to-blue-600 hover:from-primary-dark hover:to-blue-700 text-white px-3 py-1.5 rounded-lg font-bold text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-1.5">
                            <i class="fas fa-search text-xs"></i>
                            <span>Rechercher</span>
                        </button>
                    </div>
                </div>
            </form>

            <!-- Recherches populaires -->
            <div class="mt-4 text-center">
                <p class="text-xs text-gray-500 mb-2 font-semibold">🔥 Recherches populaires</p>
                <div class="flex flex-wrap gap-2 justify-center">
                    <a href="{{ route('catalogue', ['search' => 'téléphone']) }}" 
                       class="px-2.5 py-1 bg-white hover:bg-primary hover:text-white border border-gray-300 hover:border-primary rounded-full text-xs font-medium text-gray-700 transition-all shadow-sm hover:shadow">
                        📱 Téléphone
                    </a>
                    <a href="{{ route('catalogue', ['search' => 'voiture']) }}" 
                       class="px-2.5 py-1 bg-white hover:bg-primary hover:text-white border border-gray-300 hover:border-primary rounded-full text-xs font-medium text-gray-700 transition-all shadow-sm hover:shadow">
                        🚗 Voiture
                    </a>
                    <a href="{{ route('catalogue', ['search' => 'terrain']) }}" 
                       class="px-2.5 py-1 bg-white hover:bg-primary hover:text-white border border-gray-300 hover:border-primary rounded-full text-xs font-medium text-gray-700 transition-all shadow-sm hover:shadow">
                        🏡 Terrain
                    </a>
                    <a href="{{ route('catalogue', ['search' => 'moto']) }}" 
                       class="px-2.5 py-1 bg-white hover:bg-primary hover:text-white border border-gray-300 hover:border-primary rounded-full text-xs font-medium text-gray-700 transition-all shadow-sm hover:shadow">
                        🏍️ Moto
                    </a>
                    <a href="{{ route('catalogue', ['search' => 'ordinateur']) }}" 
                       class="px-2.5 py-1 bg-white hover:bg-primary hover:text-white border border-gray-300 hover:border-primary rounded-full text-xs font-medium text-gray-700 transition-all shadow-sm hover:shadow">
                        💻 Ordinateur
                    </a>
                    <a href="{{ route('catalogue', ['search' => 'maison']) }}" 
                       class="px-2.5 py-1 bg-white hover:bg-primary hover:text-white border border-gray-300 hover:border-primary rounded-full text-xs font-medium text-gray-700 transition-all shadow-sm hover:shadow">
                        🏠 Maison
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Hero Section -->
    <section id="accueil" class="pt-20 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-4xl mx-auto">
                <p class="text-sm sm:text-base text-gray-700 mb-6 max-w-3xl mx-auto animate-fade-in-up">
                    Connectez-vous avec les meilleurs vendeurs locaux. Agriculture, commerce, artisanat, services... Tout ce dont vous avez besoin, près de chez vous.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-3 justify-center items-center animate-fade-in-up" style="animation-delay: 0.2s;">
                    <a href="{{ route('catalogue') }}" class="btn-accent text-white px-6 py-3 rounded-full text-base font-bold shadow-lg w-full sm:w-auto text-center">
                        <i class="fas fa-search mr-2"></i>
                        Explorer le Catalogue
                    </a>
                    <a href="{{ route('catalogue') }}" class="btn-primary text-white px-6 py-3 rounded-full text-base font-bold shadow-lg w-full sm:w-auto text-center">
                        <i class="fas fa-shopping-bag mr-2"></i>
                        Explorer les Catégories
                    </a>
                    <a href="{{ route('register') }}" class="bg-gray-800 text-white px-6 py-3 rounded-full text-base font-bold hover:bg-gray-700 transition-all shadow-lg w-full sm:w-auto text-center">
                        <i class="fas fa-store mr-2"></i>
                        Devenir Vendeur
                    </a>
                </div>
            </div>
            
            <!-- Stats -->
            <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="text-center bg-gray-50 rounded-lg p-3 hover:shadow-lg transition-all duration-300 animate-fade-in-up hover:scale-105" style="animation-delay: 0.4s;">
                    <div class="text-2xl font-black text-primary mb-1">{{ $totalPublications }}</div>
                    <p class="text-gray-600 text-xs font-medium">Produits</p>
                </div>
                <div class="text-center bg-gray-50 rounded-lg p-3 hover:shadow-lg transition-all duration-300 animate-fade-in-up hover:scale-105" style="animation-delay: 0.5s;">
                    <div class="text-2xl font-black text-accent mb-1">{{ $totalVendeurs }}</div>
                    <p class="text-gray-600 text-xs font-medium">Vendeurs</p>
                </div>
                <div class="text-center bg-gray-50 rounded-lg p-3 hover:shadow-lg transition-all duration-300 animate-fade-in-up hover:scale-105" style="animation-delay: 0.6s;">
                    <div class="text-2xl font-black text-secondary mb-1">{{ count($categories) }}</div>
                    <p class="text-gray-600 text-xs font-medium">Catégories</p>
                </div>
                <div class="text-center bg-gray-50 rounded-lg p-3 hover:shadow-lg transition-all duration-300 animate-fade-in-up hover:scale-105" style="animation-delay: 0.7s;">
                    <div class="text-2xl font-black text-success mb-1">100%</div>
                    <p class="text-gray-600 text-xs font-medium">Local</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <div class="flex items-center justify-center gap-2 mb-2">
                    <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    <span class="text-accent font-bold text-xs uppercase tracking-widest">Nos Catégories</span>
                    <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black mt-1 mb-3 leading-tight">
                    <span class="bg-gradient-to-r from-primary via-accent to-secondary bg-clip-text text-transparent">
                        Explorez Tous Nos Services
                    </span>
                </h2>
                <p class="text-sm text-gray-600 max-w-2xl mx-auto">
                    {{ count($categories) }} catégories pour répondre à tous vos besoins quotidiens
                </p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($categories as $category)
                <a href="{{ route('catalogue', ['category' => $category->id]) }}" class="category-card p-4 cursor-pointer group">
                    <div class="w-14 h-14 {{ $category->color }} rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                        <span class="text-4xl">{{ $category->emoji }}</span>
                    </div>
                    <h3 class="text-base font-bold text-dark text-center mb-2">{{ $category->name }}</h3>
                    <p class="text-xs text-gray-600 text-center mb-2">{{ $category->description }}</p>
                    <div class="text-center">
                        <span class="inline-block {{ $category->badge_color }} px-2.5 py-1 rounded-lg text-xs font-semibold">
                            {{ $category->count > 0 ? $category->count . ' annonce' . ($category->count > 1 ? 's' : '') : 'Bientôt' }}
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
            
            <div class="text-center mt-10">
                <a href="{{ route('catalogue') }}" class="btn-primary text-white px-6 py-3 rounded-lg text-base font-bold inline-block shadow-lg hover:shadow-xl transition-shadow">
                    <i class="fas fa-th mr-2"></i>
                    Voir Toutes les Catégories
                </a>
            </div>
        </div>
    </section>

    @if($publicationsRecentes->count() > 0)
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <div class="flex items-center justify-center gap-2 mb-2">
                    <svg class="w-4 h-4 text-secondary" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                    <span class="text-secondary font-bold text-xs uppercase tracking-widest">Nouveautés</span>
                    <svg class="w-4 h-4 text-secondary" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black mt-1 mb-2 leading-tight">
                    <span class="bg-gradient-to-r from-secondary via-orange-500 to-accent bg-clip-text text-transparent">
                        Publications Récentes
                    </span>
                </h2>
                <p class="text-sm text-gray-600 max-w-2xl mx-auto">
                    Découvrez les dernières annonces publiées sur LougaLo
                </p>
            </div>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3">
                @foreach($publicationsRecentes as $pub)
                <div class="bg-white rounded-lg shadow-md border border-gray-100 overflow-hidden group">
                    <!-- Image -->
                    <a href="{{ route('catalogue.show', $pub->id) }}" class="block">
                        <div class="relative h-28 bg-gray-100 overflow-hidden">
                            @if($pub->hasImages())
                                <img 
                                    src="{{ asset('storage/' . $pub->getFirstImageThumb()) }}" 
                                    alt="{{ $pub->title }}" 
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                    loading="lazy"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-image text-gray-300 text-2xl"></i>
                                </div>
                            @endif
                            
                            <!-- Badge catégorie -->
                            <span class="absolute top-1 left-1 bg-white/90 backdrop-blur-sm text-primary px-1.5 py-0.5 rounded text-xs font-semibold shadow-sm">
                                {{ $pub->category?->emoji }} {{ $pub->category?->name ?? 'Sans catégorie' }}
                            </span>
                            
                            <!-- Badge état -->
                            @if($pub->condition)
                            @php
                                $conditionInfo = \App\Helpers\CategoryHelper::getConditionInfo($pub->condition);
                            @endphp
                            <span class="absolute top-1 right-1 {{ $conditionInfo['badge_class'] }} backdrop-blur-sm px-1.5 py-0.5 rounded text-xs font-semibold shadow-sm">
                                {{ $conditionInfo['label'] }}
                            </span>
                            @endif
                        </div>
                    </a>
                    
                    <!-- Contenu -->
                    <div class="p-2">
                        <a href="{{ route('catalogue.show', $pub->id) }}">
                            <h3 class="font-bold text-sm text-dark mb-1 line-clamp-1 group-hover:text-primary transition-colors">
                                {{ $pub->title }}
                            </h3>
                        </a>
                        
                        <!-- État du produit -->
                        @if($pub->condition)
                        @php
                            $conditionInfo = \App\Helpers\CategoryHelper::getConditionInfo($pub->condition);
                        @endphp
                        <div class="mb-1">
                            <span class="inline-block {{ $conditionInfo['badge_class'] }} px-2 py-0.5 rounded text-xs font-medium">
                                <i class="fas {{ $conditionInfo['icon'] }} mr-1"></i>{{ $conditionInfo['label'] }}
                            </span>
                        </div>
                        @endif
                        
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center text-gray-500 text-xs">
                                <i class="fas fa-map-marker-alt mr-1 text-xs"></i>
                                <span>{{ Str::limit($pub->location, 12) }}</span>
                            </div>
                            <div class="font-bold text-primary text-sm">
                                {{ number_format($pub->price, 0, ',', ' ') }} F
                            </div>
                        </div>
                        
                        <!-- Icônes de contact -->
                        <div class="flex items-center justify-between pt-1.5 border-t border-gray-100">
                            <div class="flex items-center text-gray-400 text-xs">
                                <i class="far fa-clock mr-1"></i>
                                <span>{{ $pub->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="flex gap-2">
                                <a href="tel:{{ $pub->phone ?? $pub->user->phone }}" 
                                   class="w-7 h-7 bg-primary hover:bg-blue-700 text-white rounded-full flex items-center justify-center transition-colors"
                                   onclick="event.stopPropagation()"
                                   title="Appeler">
                                    <i class="fas fa-phone text-xs"></i>
                                </a>
                                @php
                                    $whatsappHome = $pub->whatsapp ?? $pub->phone ?? $pub->user->whatsapp ?? $pub->user->phone;
                                    $cleanHome = preg_replace('/[^0-9]/', '', $whatsappHome);
                                    if (!str_starts_with($cleanHome, '221') && strlen($cleanHome) === 9) {
                                        $cleanHome = '221' . $cleanHome;
                                    }
                                @endphp
                                <a href="https://wa.me/{{ $cleanHome }}?text={{ urlencode('Bonjour, je vous contacte depuis LougaLo.' . "\n\n" . 'Je suis intéressé(e) par votre annonce :' . "\n" . '📦 ' . $pub->title . "\n" . '💰 Prix : ' . number_format($pub->price, 0, ',', ' ') . ' FCFA' . "\n" . '📍 Localisation : ' . $pub->location . "\n\n" . 'Pouvez-vous me donner plus d\'informations ?' . "\n\n" . 'Merci !') }}" 
                                   target="_blank"
                                   class="w-7 h-7 bg-success hover:bg-green-700 text-white rounded-full flex items-center justify-center transition-colors"
                                   onclick="event.stopPropagation()"
                                   title="WhatsApp">
                                    <i class="fab fa-whatsapp text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-6">
                <a href="{{ route('catalogue') }}" class="btn-primary text-white px-6 py-3 rounded-full text-sm font-bold inline-block shadow-lg hover:shadow-xl transition-shadow">
                    <i class="fas fa-th mr-2"></i>
                    Voir Toutes les Annonces
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- How It Works -->
    <section id="services" class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <div class="flex items-center justify-center gap-2 mb-2">
                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span class="text-primary font-bold text-xs uppercase tracking-widest">Comment Ça Marche</span>
                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black mt-1 mb-3 leading-tight">
                    <span class="bg-gradient-to-r from-primary via-blue-600 to-indigo-600 bg-clip-text text-transparent">
                        Simple, Rapide et Efficace
                    </span>
                </h2>
                <p class="text-sm text-gray-600 max-w-2xl mx-auto">
                    Achetez ou vendez en 3 étapes seulement
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="text-center group">
                    <div class="relative inline-block mb-4">
                        <div class="w-16 h-16 gradient-primary rounded-full flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-search text-white text-2xl"></i>
                        </div>
                        <div class="absolute -top-2 -right-2 w-7 h-7 bg-accent rounded-full flex items-center justify-center text-white font-bold text-xs">
                            1
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-dark mb-2">Explorez</h3>
                    <p class="text-gray-600 text-sm">
                        Parcourez les 14 catégories et découvrez des milliers de produits et services locaux
                    </p>
                </div>
                
                <!-- Step 2 -->
                <div class="text-center group">
                    <div class="relative inline-block mb-4">
                        <div class="w-16 h-16 gradient-accent rounded-full flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-phone-alt text-white text-2xl"></i>
                        </div>
                        <div class="absolute -top-2 -right-2 w-7 h-7 bg-secondary rounded-full flex items-center justify-center text-white font-bold text-xs">
                            2
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-dark mb-2">Contactez</h3>
                    <p class="text-gray-600 text-sm">
                        Appelez, envoyez un SMS ou contactez via WhatsApp directement le vendeur
                    </p>
                </div>
                
                <!-- Step 3 -->
                <div class="text-center group">
                    <div class="relative inline-block mb-4">
                        <div class="w-16 h-16 gradient-success rounded-full flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-handshake text-white text-2xl"></i>
                        </div>
                        <div class="absolute -top-2 -right-2 w-7 h-7 bg-accent rounded-full flex items-center justify-center text-white font-bold text-xs">
                            3
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-dark mb-2">Achetez</h3>
                    <p class="text-gray-600 text-sm">
                        Rencontrez le vendeur, négociez et finalisez votre achat en toute confiance
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <div class="flex items-center justify-center gap-2 mb-2">
                    <svg class="w-4 h-4 text-accent" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-accent font-bold text-xs uppercase tracking-widest">Nos Avantages</span>
                    <svg class="w-4 h-4 text-accent" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black mt-1 mb-3 leading-tight">
                    <span class="bg-gradient-to-r from-accent via-orange-600 to-red-500 bg-clip-text text-transparent">
                        Pourquoi Choisir LougaLo ?
                    </span>
                </h2>
                <p class="text-sm text-gray-600 max-w-2xl mx-auto">
                    Une plateforme conçue pour votre succès
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-xl hover:shadow-xl transition-all">
                    <div class="w-14 h-14 gradient-primary rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-gift text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-2">1ère Publication Gratuite</h3>
                    <p class="text-gray-700 text-sm">
                        Inscrivez-vous et publiez votre première annonce sans frais. Testez notre plateforme gratuitement !
                    </p>
                </div>
                
                <!-- Feature 2 -->
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-6 rounded-xl hover:shadow-xl transition-all">
                    <div class="w-14 h-14 gradient-accent rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-comments text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-2">Contact Direct</h3>
                    <p class="text-gray-700 text-sm">
                        Pas d'intermédiaire ! Contactez les vendeurs directement via appel, SMS ou WhatsApp.
                    </p>
                </div>
                
                <!-- Feature 3 -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-xl hover:shadow-xl transition-all">
                    <div class="w-14 h-14 gradient-success rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-map-marked-alt text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-2">100% Local</h3>
                    <p class="text-gray-700 text-sm">
                        Tous les produits et services proviennent de vendeurs locaux de Louga et ses environs.
                    </p>
                </div>
                
                <!-- Feature 4 -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-xl hover:shadow-xl transition-all">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-shield-alt text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-2">Modération Active</h3>
                    <p class="text-gray-700 text-sm">
                        Toutes les annonces sont vérifiées par notre équipe pour garantir la qualité du contenu.
                    </p>
                </div>
                
                <!-- Feature 5 -->
                <div class="bg-gradient-to-br from-pink-50 to-red-100 p-6 rounded-xl hover:shadow-xl transition-all">
                    <div class="w-14 h-14 bg-gradient-to-br from-pink-500 to-red-500 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-mobile-alt text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-2">Mobile-Friendly</h3>
                    <p class="text-gray-700 text-sm">
                        Interface optimisée pour mobile. Naviguez facilement depuis votre smartphone.
                    </p>
                </div>
                
                <!-- Feature 6 -->
                <div class="bg-gradient-to-br from-yellow-50 to-orange-100 p-6 rounded-xl hover:shadow-xl transition-all">
                    <div class="w-14 h-14 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-bolt text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-2">Publication Rapide</h3>
                    <p class="text-gray-700 text-sm">
                        Créez et publiez votre annonce en quelques minutes seulement. C'est simple et intuitif !
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-12 relative overflow-hidden bg-gradient-to-r from-blue-600 via-purple-600 to-violet-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <div class="flex items-center justify-center gap-2 mb-3">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                    </svg>
                    <h2 class="text-2xl sm:text-3xl font-black text-white drop-shadow-2xl">
                        Prêt à Commencer ?
                    </h2>
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                    </svg>
                </div>
                <p class="text-sm text-white mb-8 drop-shadow-lg">
                    Rejoignez des centaines de vendeurs et acheteurs qui font confiance à LougaLo pour leurs transactions locales.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="btn-accent text-white px-8 py-3 rounded-full text-base font-bold shadow-2xl">
                        <i class="fas fa-rocket mr-2"></i>
                        Créer un Compte Vendeur
                    </a>
                    <a href="#categories" class="bg-white text-primary px-8 py-3 rounded-full text-base font-bold hover:bg-gray-100 transition-all shadow-2xl">
                        <i class="fas fa-search mr-2"></i>
                        Parcourir les Annonces
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="apropos" class="bg-dark text-gray-300 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="{{ asset('logo.svg') }}" alt="LougaLo" class="h-8 w-8">
                        <h3 class="text-xl font-bold">
                            <span class="text-primary">Louga</span><span class="text-accent">Lo</span>
                        </h3>
                    </div>
                    <p class="text-gray-400 mb-4 text-sm">
                        La première marketplace locale de Louga. Connectons les vendeurs et acheteurs de notre belle région.
                    </p>
                    <div class="flex space-x-3">
                        <a href="#" class="w-9 h-9 bg-gray-700 hover:bg-primary rounded-full flex items-center justify-center transition-colors">
                            <i class="fab fa-facebook-f text-sm"></i>
                        </a>
                        <a href="#" class="w-9 h-9 bg-gray-700 hover:bg-success rounded-full flex items-center justify-center transition-colors">
                            <i class="fab fa-whatsapp text-sm"></i>
                        </a>
                        <a href="#" class="w-9 h-9 bg-gray-700 hover:bg-accent rounded-full flex items-center justify-center transition-colors">
                            <i class="fab fa-instagram text-sm"></i>
                        </a>
                        <a href="#" class="w-9 h-9 bg-gray-700 hover:bg-primary rounded-full flex items-center justify-center transition-colors">
                            <i class="fab fa-twitter text-sm"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Liens Rapides
                    </h4>
                    <ul class="space-y-2">
                        <li><a href="#categories" class="hover:text-primary transition-colors text-sm"><i class="fas fa-chevron-right text-xs mr-2"></i>Catégories</a></li>
                        <li><a href="#services" class="hover:text-primary transition-colors text-sm"><i class="fas fa-chevron-right text-xs mr-2"></i>Comment ça marche</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-primary transition-colors text-sm"><i class="fas fa-chevron-right text-xs mr-2"></i>Devenir vendeur</a></li>
                        <li><a href="#" class="hover:text-primary transition-colors text-sm"><i class="fas fa-chevron-right text-xs mr-2"></i>Aide & Support</a></li>
                    </ul>
                </div>
                
                <!-- Categories -->
                <div>
                    <h4 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        Catégories Populaires
                    </h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('catalogue', ['category' => 'agriculture']) }}" class="hover:text-accent transition-colors text-sm"><i class="fas fa-seedling text-xs mr-2"></i>Agriculture</a></li>
                        <li><a href="{{ route('catalogue', ['category' => 'commerce']) }}" class="hover:text-accent transition-colors text-sm"><i class="fas fa-shopping-cart text-xs mr-2"></i>Commerce</a></li>
                        <li><a href="{{ route('catalogue', ['category' => 'immobilier']) }}" class="hover:text-accent transition-colors text-sm"><i class="fas fa-home text-xs mr-2"></i>Immobilier</a></li>
                        <li><a href="{{ route('catalogue', ['category' => 'automobile']) }}" class="hover:text-accent transition-colors text-sm"><i class="fas fa-car text-xs mr-2"></i>Automobile</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h4 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Contact
                    </h4>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-primary mt-1 mr-3 text-sm"></i>
                            <span class="text-gray-400 text-sm">Louga, Sénégal</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-phone text-primary mt-1 mr-3 text-sm"></i>
                            <span class="text-gray-400 text-sm">+221 XX XXX XX XX</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-envelope text-primary mt-1 mr-3 text-sm"></i>
                            <span class="text-gray-400 text-sm">contact@lougalo.sn</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fab fa-whatsapp text-success mt-1 mr-3 text-sm"></i>
                            <span class="text-gray-400 text-sm">WhatsApp: +221 XX XXX XX XX</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-6 text-center">
                <p class="text-gray-400 text-sm">
                    &copy; {{ date('Y') }} <span class="text-primary font-semibold">LougaLo</span>. Tous droits réservés. 
                    <span class="mx-2">|</span>
                    <a href="#" class="hover:text-primary transition-colors">Conditions d'utilisation</a>
                    <span class="mx-2">|</span>
                    <a href="#" class="hover:text-primary transition-colors">Politique de confidentialité</a>
                </p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile Menu Toggle with Icon Animation
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        
        mobileMenuBtn.addEventListener('click', function() {
            const isHidden = mobileMenu.classList.contains('hidden');
            
            if (isHidden) {
                mobileMenu.classList.remove('hidden');
                menuIcon.classList.remove('fa-bars');
                menuIcon.classList.add('fa-times');
                // Add slide down animation
                setTimeout(() => {
                    mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
                }, 10);
            } else {
                mobileMenu.style.maxHeight = '0';
                menuIcon.classList.remove('fa-times');
                menuIcon.classList.add('fa-bars');
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, 300);
            }
        });
        
        // Smooth Scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    // Close mobile menu if open
                    if (!mobileMenu.classList.contains('hidden')) {
                        mobileMenu.style.maxHeight = '0';
                        menuIcon.classList.remove('fa-times');
                        menuIcon.classList.add('fa-bars');
                        setTimeout(() => {
                            mobileMenu.classList.add('hidden');
                        }, 300);
                    }
                    
                    // Scroll to target with offset for fixed header
                    const headerOffset = 80;
                    const elementPosition = target.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Active Navigation Link on Scroll
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link, .mobile-nav-link');
        
        function activateNavLink() {
            let scrollY = window.pageYOffset;
            
            sections.forEach(section => {
                const sectionHeight = section.offsetHeight;
                const sectionTop = section.offsetTop - 100;
                const sectionId = section.getAttribute('id');
                
                if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                    navLinks.forEach(link => {
                        link.classList.remove('active');
                        if (link.getAttribute('href') === '#' + sectionId) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        }
        
        window.addEventListener('scroll', activateNavLink);
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const isClickInside = mobileMenuBtn.contains(event.target) || mobileMenu.contains(event.target);
            
            if (!isClickInside && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.style.maxHeight = '0';
                menuIcon.classList.remove('fa-times');
                menuIcon.classList.add('fa-bars');
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, 300);
            }
        });
        
        // Prevent scroll when mobile menu is open (optional)
        mobileMenuBtn.addEventListener('click', function() {
            if (!mobileMenu.classList.contains('hidden')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        });

        // ===============================================
        // BANNER ADS SLIDER
        // ===============================================
        const bannerSlides = document.querySelectorAll('.banner-slide');
        const bannerDots = document.querySelectorAll('.banner-dot');
        const bannerPrev = document.querySelector('.banner-prev');
        const bannerNext = document.querySelector('.banner-next');
        let currentSlide = 0;
        let autoSlideInterval;
        const trackedViews = new Set(); // Pour éviter de tracker plusieurs fois la même pub

        // Fonction pour tracker les vues de publicités
        window.trackAdView = function(adId) {
            if (!trackedViews.has(adId)) {
                trackedViews.add(adId);
                fetch(`/api/advertisements/${adId}/view`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    }
                }).catch(err => console.log('View tracking error:', err));
            }
        };

        // Fonction pour tracker les clics sur publicités
        window.trackAdClick = function(adId) {
            fetch(`/api/advertisements/${adId}/click`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            }).catch(err => console.log('Click tracking error:', err));
        };

        function showBannerSlide(index) {
            // Hide all slides
            bannerSlides.forEach(slide => {
                slide.classList.remove('active');
                slide.classList.add('opacity-0');
            });
            
            // Remove active state from all dots
            bannerDots.forEach(dot => {
                dot.classList.remove('active', 'bg-white', 'w-8');
                dot.classList.add('bg-white/50', 'w-3');
            });
            
            // Show current slide
            bannerSlides[index].classList.add('active');
            bannerSlides[index].classList.remove('opacity-0');
            
            // Activate current dot
            if (bannerDots[index]) {
                bannerDots[index].classList.add('active', 'bg-white', 'w-8');
                bannerDots[index].classList.remove('bg-white/50', 'w-3');
            }

            // Track view for advertisement slides
            const currentSlideEl = bannerSlides[index];
            const adId = currentSlideEl.dataset.adId;
            if (adId) {
                trackAdView(parseInt(adId));
            }
        }

        function nextBannerSlide() {
            currentSlide = (currentSlide + 1) % bannerSlides.length;
            showBannerSlide(currentSlide);
        }

        function prevBannerSlide() {
            currentSlide = (currentSlide - 1 + bannerSlides.length) % bannerSlides.length;
            showBannerSlide(currentSlide);
        }

        // Auto slide every 5 seconds
        function startAutoSlide() {
            autoSlideInterval = setInterval(nextBannerSlide, 5000);
        }

        function stopAutoSlide() {
            clearInterval(autoSlideInterval);
        }

        // Navigation buttons
        bannerNext.addEventListener('click', () => {
            stopAutoSlide();
            nextBannerSlide();
            startAutoSlide();
        });

        bannerPrev.addEventListener('click', () => {
            stopAutoSlide();
            prevBannerSlide();
            startAutoSlide();
        });

        // Dot navigation
        bannerDots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                stopAutoSlide();
                currentSlide = index;
                showBannerSlide(currentSlide);
                startAutoSlide();
            });
        });

        // Pause on hover
        const bannerSlider = document.querySelector('.banner-slider');
        bannerSlider.addEventListener('mouseenter', stopAutoSlide);
        bannerSlider.addEventListener('mouseleave', startAutoSlide);

        // Start auto slide
        startAutoSlide();
    </script>
</body>
</html>

