<!DOCTYPE HTML>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $publication->title }} - LougaLo</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563EB',
                        secondary: '#7C3AED',
                        accent: '#F97316',
                        success: '#10B981',
                        dark: '#1F2937'
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .thumbnail { cursor: pointer; transition: all 0.2s; }
        .thumbnail.active { border-color: #2563EB !important; }
        .thumbnail:hover { border-color: #60A5FA; }
        #mobileMenu { max-height: 0; overflow: hidden; transition: max-height 0.3s ease-in-out; }
        #mobileMenu.show { max-height: 500px; }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Navbar unifiée -->
    @include('components.public-navbar')

    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-200 mt-16 sm:mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <div class="flex items-center space-x-2 text-sm text-gray-600">
                <a href="{{ route('accueil') }}" class="hover:text-primary transition-colors">
                    <i class="fas fa-home mr-1"></i>Accueil
                </a>
                <i class="fas fa-chevron-right text-xs"></i>
                <a href="{{ route('catalogue') }}" class="hover:text-primary transition-colors">Catalogue</a>
                @if($publication->category)
                    <i class="fas fa-chevron-right text-xs"></i>
                    <a href="{{ route('catalogue', ['category' => $publication->category->id]) }}" class="hover:text-primary transition-colors">
                        {{ $publication->category->emoji }} {{ $publication->category->name }}
                    </a>
                @endif
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-800 font-semibold truncate">{{ Str::limit($publication->title, 30) }}</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <!-- Back Button -->
        <div class="mb-3">
            <a href="{{ route('catalogue') }}" class="inline-flex items-center text-primary hover:text-blue-700 font-semibold transition-colors text-sm">
                <i class="fas fa-arrow-left mr-2"></i>
                <span>Retour au catalogue</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            
            <!-- Left Column - Images & Details -->
            <div class="lg:col-span-2 space-y-4">
                
                <!-- Image Gallery -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100">
                    @if($publication->hasImages())
                        @php 
                            $images = $publication->getImagesArray();
                            $mediumImages = $publication->getImagesByVersion('medium');
                            $originalImages = $publication->getImagesByVersion('original');
                            $thumbImages = $publication->getImagesByVersion('thumb');
                        @endphp
                        <div class="relative bg-gray-100 group cursor-pointer">
                            <img id="mainImage" src="{{ asset('storage/' . $mediumImages[0]) }}" alt="{{ $publication->title }}" class="w-full h-72 object-cover">
                            
                            <!-- Zoom Indicator -->
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-200 flex items-center justify-center pointer-events-none">
                                <div class="bg-white bg-opacity-90 px-4 py-2 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"></path>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-700">Cliquez pour agrandir</span>
                                </div>
                            </div>
                            
                            <!-- Badges -->
                            <div class="absolute top-3 right-3 flex flex-col gap-1.5">
                                @if($publication->is_premium)
                                    <span class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-2.5 py-1 rounded-full text-xs font-bold shadow-lg">
                                        <i class="fas fa-star mr-1"></i>Premium
                                    </span>
                                @elseif($publication->created_at->diffInHours(now()) < 24)
                                    <span class="bg-gradient-to-r from-green-400 to-success text-white px-2.5 py-1 rounded-full text-xs font-bold shadow-lg">
                                        <i class="fas fa-sparkles mr-1"></i>Nouveau
                                    </span>
                                @endif
                                @if($publication->condition)
                                    @php $conditionInfo = \App\Helpers\CategoryHelper::getConditionInfo($publication->condition); @endphp
                                    <span class="{{ str_replace('bg-', 'bg-gradient-to-r from-', $conditionInfo['badge_class']) }} to-opacity-80 text-white px-2.5 py-1 rounded-full text-xs font-bold shadow-lg">
                                        <i class="fas {{ $conditionInfo['icon'] }} mr-1"></i>{{ $conditionInfo['label'] }}
                                    </span>
                                @endif
                            </div>
                            
                            <!-- Navigation Arrows -->
                            @if(count($images) > 1)
                                <button class="absolute left-3 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-gray-800 w-9 h-9 rounded-full shadow-lg flex items-center justify-center transition-all hover:scale-110" onclick="previousImage()">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button class="absolute right-3 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-gray-800 w-9 h-9 rounded-full shadow-lg flex items-center justify-center transition-all hover:scale-110" onclick="nextImage()">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                                
                                <!-- Image Counter -->
                                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 bg-black/70 text-white px-2.5 py-1 rounded-full text-xs font-semibold">
                                    <span id="currentImageIndex">1</span> / {{ count($images) }}
                                </div>
                            @endif
                        </div>

                        <!-- Thumbnails -->
                        @if(count($images) > 1)
                            <div class="p-3 flex gap-2 overflow-x-auto bg-gray-50">
                                @foreach($thumbImages as $index => $thumbImage)
                                    <img src="{{ asset('storage/' . $thumbImage) }}" 
                                         class="thumbnail w-16 h-16 object-cover border-2 rounded-lg cursor-pointer transition-all hover:scale-105 {{ $index === 0 ? 'active border-primary ring-2 ring-primary' : 'border-gray-200' }}"
                                         onclick="changeImage(this, {{ $index }})"
                                         data-index="{{ $index }}">
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="w-full h-72 bg-gradient-to-br from-gray-100 via-gray-200 to-gray-300 flex flex-col items-center justify-center">
                            <i class="fas fa-image text-gray-400 text-5xl mb-3"></i>
                            <p class="text-gray-500 font-semibold">Aucune image disponible</p>
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="bg-white rounded-lg shadow-md p-4 border border-gray-100">
                    <!-- Title & Category -->
                    <div class="mb-3">
                        <div class="flex items-center gap-2 mb-2 flex-wrap">
                            <span class="inline-flex items-center bg-gradient-to-r from-blue-50 to-blue-100 text-primary px-2.5 py-1 rounded-full text-sm font-bold border border-blue-200">
                                <span class="text-lg mr-1.5">{{ $publication->category?->emoji }}</span>
                                {{ $publication->category?->name ?? 'Sans catégorie' }}
                            </span>
                            @if($publication->subcategory)
                                <span class="inline-flex items-center bg-gray-100 text-gray-700 px-2.5 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-tag mr-1"></i>
                                    {{ $publication->subcategory->name }}
                                </span>
                            @endif
                        </div>
                        <h1 class="text-2xl font-bold text-dark leading-tight">{{ $publication->title }}</h1>
                    </div>

                    <!-- Meta Info -->
                    <div class="flex flex-wrap items-center gap-3 text-sm text-gray-600 mb-4 pb-4 border-b border-gray-200">
                        <span class="flex items-center">
                            <i class="far fa-clock mr-1.5 text-primary"></i>
                            <span class="font-medium">
                                @if($publication->published_at)
                                    {{ $publication->published_at->locale('fr')->diffForHumans() }}
                                @else
                                    {{ $publication->created_at->locale('fr')->diffForHumans() }}
                                @endif
                            </span>
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-eye mr-1.5 text-primary"></i>
                            <span class="font-medium">{{ $publication->views ?? 0 }} vues</span>
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-1.5 text-accent"></i>
                            <span class="font-medium">{{ $publication->location }}</span>
                        </span>
                    </div>

                    <!-- Price -->
                    <div class="mb-4">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-primary rounded-lg p-3">
                            <p class="text-xs text-gray-600 mb-1">Prix</p>
                            <div class="text-3xl font-black text-primary">
                                {{ number_format($publication->price, 0, ',', ' ') }}
                                <span class="text-xl">FCFA</span>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <h2 class="text-lg font-bold text-dark mb-2 flex items-center">
                            <i class="fas fa-align-left mr-2 text-primary"></i>
                            Description
                        </h2>
                        <p class="text-gray-700 text-sm leading-relaxed whitespace-pre-line">{{ $publication->description }}</p>
                    </div>

                    <!-- Additional Details -->
                    @if($publication->brand)
                        <div class="pt-4 border-t border-gray-200">
                            <h3 class="text-base font-bold text-dark mb-3 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-primary"></i>
                                Détails supplémentaires
                            </h3>
                            <div class="grid grid-cols-2 gap-2">
                                <div class="bg-gray-50 rounded-lg p-2.5">
                                    <p class="text-xs text-gray-500 mb-1">Marque</p>
                                    <p class="font-semibold text-dark text-sm">{{ $publication->brand }}</p>
                                </div>
                                @if($publication->condition)
                                    @php $conditionInfo = \App\Helpers\CategoryHelper::getConditionInfo($publication->condition); @endphp
                                    <div class="bg-gray-50 rounded-lg p-2.5">
                                        <p class="text-xs text-gray-500 mb-1">État</p>
                                        <p class="font-semibold text-dark text-sm">
                                            <i class="fas {{ $conditionInfo['icon'] }} mr-1"></i>
                                            {{ $conditionInfo['label'] }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

            </div>

            <!-- Right Column - Seller Info & Contact -->
            <div class="space-y-4">
                
                <!-- Seller Card -->
                <div class="bg-white rounded-lg shadow-md p-4 border border-gray-100 sticky top-24">
                    <h3 class="text-base font-bold text-dark mb-3 flex items-center">
                        <i class="fas fa-user-circle mr-2 text-primary"></i>
                        Informations Vendeur
                    </h3>
                    
                    <div class="flex items-center mb-4 p-3 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-secondary rounded-full flex items-center justify-center text-white font-bold text-lg mr-3 shadow-lg">
                            {{ strtoupper(substr($publication->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-bold text-dark text-base">{{ $publication->user->name }}</p>
                            <p class="text-xs text-gray-600 flex items-center">
                                <i class="far fa-calendar-alt mr-1"></i>
                                Membre depuis {{ $publication->user->created_at->locale('fr')->format('M Y') }}
                            </p>
                        </div>
                    </div>

                    <!-- Contact Buttons -->
                    <div class="space-y-2">
                        <a href="tel:{{ $publication->phone ?? $publication->user->phone }}" 
                           class="w-full bg-gradient-to-r from-primary to-blue-600 hover:from-blue-600 hover:to-primary text-white py-3 rounded-lg font-bold transition-all flex items-center justify-center gap-2 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 text-sm">
                            <i class="fas fa-phone-alt"></i>
                            <span>Appeler Maintenant</span>
                        </a>
                        
                        @php
                            $whatsappNumber = $publication->whatsapp ?? $publication->phone ?? $publication->user->whatsapp ?? $publication->user->phone;
                            $cleanNumber = preg_replace('/[^0-9]/', '', $whatsappNumber);
                            if (!str_starts_with($cleanNumber, '221') && strlen($cleanNumber) === 9) {
                                $cleanNumber = '221' . $cleanNumber;
                            }
                        @endphp
                        
                        <a href="https://wa.me/{{ $cleanNumber }}?text={{ urlencode('Bonjour, je vous contacte depuis LougaLo.' . "\n\n" . 'Je suis intéressé(e) par votre annonce :' . "\n" . '📦 ' . $publication->title . "\n" . '💰 Prix : ' . number_format($publication->price, 0, ',', ' ') . ' FCFA' . "\n" . '📍 Localisation : ' . $publication->location . "\n\n" . 'Pouvez-vous me donner plus d\'informations ?' . "\n\n" . 'Merci !') }}" 
                           target="_blank"
                           class="w-full bg-gradient-to-r from-success to-green-600 hover:from-green-600 hover:to-success text-white py-3 rounded-lg font-bold transition-all flex items-center justify-center gap-2 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 text-sm">
                            <i class="fab fa-whatsapp text-lg"></i>
                            <span>WhatsApp</span>
                        </a>
                        
                        <a href="sms:{{ $publication->phone ?? $publication->user->phone }}?body={{ urlencode('Bonjour, je suis intéressé par: ' . $publication->title) }}" 
                           class="w-full bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-600 text-white py-3 rounded-lg font-bold transition-all flex items-center justify-center gap-2 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 text-sm">
                            <i class="fas fa-comment-dots"></i>
                            <span>Envoyer un SMS</span>
                        </a>
                    </div>

                    <!-- Safety Tips -->
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border-l-4 border-yellow-400 p-3 rounded-lg">
                            <p class="text-xs text-yellow-800 font-bold mb-2 flex items-center">
                                <i class="fas fa-shield-alt mr-1.5"></i>
                                Conseils de sécurité
                            </p>
                            <ul class="text-xs text-yellow-700 space-y-1.5">
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle mr-1.5 mt-0.5 text-yellow-600"></i>
                                    <span>Rencontrez le vendeur en personne dans un lieu public</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle mr-1.5 mt-0.5 text-yellow-600"></i>
                                    <span>Vérifiez soigneusement le produit avant paiement</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-times-circle mr-1.5 mt-0.5 text-red-600"></i>
                                    <span>Ne payez jamais à l'avance sans voir le produit</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- Similar Products -->
        @if($similaires && count($similaires) > 0)
        <div class="mt-4">
            <h2 class="text-lg font-bold text-dark mb-3">Annonces similaires</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3">
                @foreach($similaires as $sim)
                <a href="{{ route('catalogue.show', $sim->id) }}" class="bg-white rounded-lg shadow-md border border-gray-100 overflow-hidden hover:shadow-lg transition-all group">
                    <div class="relative h-28 bg-gray-100 overflow-hidden">
                        @if($sim->hasImages())
                            <img src="{{ asset('storage/' . $sim->getFirstImage()) }}" alt="{{ $sim->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-image text-gray-300 text-2xl"></i>
                            </div>
                        @endif
                        @if($sim->condition)
                            <span class="absolute top-1 right-1 {{ $sim->condition === 'neuf' ? 'bg-success/90' : 'bg-orange-500/90' }} text-white px-1.5 py-0.5 rounded text-xs font-semibold">
                                {{ $sim->condition === 'neuf' ? 'Neuf' : 'Occasion' }}
                            </span>
                        @endif
                    </div>
                    <div class="p-2">
                        <h3 class="font-bold text-sm text-dark mb-1 line-clamp-1">{{ $sim->title }}</h3>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">
                                <i class="fas fa-map-marker-alt mr-1"></i>{{ Str::limit($sim->location, 12) }}
                            </span>
                            <span class="font-bold text-primary text-sm">{{ number_format($sim->price, 0, ',', ' ') }} F</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>

    <!-- Footer -->
    <footer class="bg-dark text-gray-300 py-6 mt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="flex items-center justify-center space-x-2 mb-2">
                    <img src="{{ asset('logo.svg') }}" alt="LougaLo" class="h-7 w-7">
                    <span class="text-lg font-bold">
                        <span class="text-primary">Louga</span><span class="text-accent">Lo</span>
                    </span>
                </div>
                <p class="text-gray-400 text-sm mb-2">
                    La marketplace locale de Louga
                </p>
                <p class="text-gray-500 text-xs">
                    &copy; {{ date('Y') }} LougaLo. Tous droits réservés.
                </p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Image Gallery
        @if($publication->hasImages() && count($publication->getImagesArray()) > 1)
        const mediumImages = @json($mediumImages);
        const originalImages = @json($originalImages);
        let currentIndex = 0;
        const mainImage = document.getElementById('mainImage');
        const thumbnails = document.querySelectorAll('.thumbnail');

        function changeImage(thumbnail, index) {
            currentIndex = index;
            mainImage.src = `{{ asset('storage') }}/${mediumImages[index]}`;
            
            // Update counter
            const counter = document.getElementById('currentImageIndex');
            if (counter) counter.textContent = index + 1;
            
            thumbnails.forEach(thumb => {
                thumb.classList.remove('active', 'border-primary', 'ring-2', 'ring-primary');
                thumb.classList.add('border-gray-200');
            });
            
            thumbnail.classList.add('active', 'border-primary', 'ring-2', 'ring-primary');
            thumbnail.classList.remove('border-gray-200');
        }

        function previousImage() {
            currentIndex = (currentIndex - 1 + mediumImages.length) % mediumImages.length;
            mainImage.src = `{{ asset('storage') }}/${mediumImages[currentIndex]}`;
            updateActiveThumbnail();
        }

        function nextImage() {
            currentIndex = (currentIndex + 1) % mediumImages.length;
            mainImage.src = `{{ asset('storage') }}/${mediumImages[currentIndex]}`;
            updateActiveThumbnail();
        }

        function updateActiveThumbnail() {
            // Update counter
            const counter = document.getElementById('currentImageIndex');
            if (counter) counter.textContent = currentIndex + 1;
            
            thumbnails.forEach((thumb, index) => {
                if (index === currentIndex) {
                    thumb.classList.add('active', 'border-primary', 'ring-2', 'ring-primary');
                    thumb.classList.remove('border-gray-200');
                } else {
                    thumb.classList.remove('active', 'border-primary', 'ring-2', 'ring-primary');
                    thumb.classList.add('border-gray-200');
                }
            });
        }

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowLeft') previousImage();
            if (e.key === 'ArrowRight') nextImage();
        });
        @endif
    </script>

    <!-- Image Lightbox Modal -->
    <div id="imageLightbox" class="hidden fixed inset-0 bg-black bg-opacity-95 z-50 flex items-center justify-center">
        <div class="relative w-full h-full flex items-center justify-center p-4">
            <!-- Close Button -->
            <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white hover:text-gray-300 z-10">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <!-- Navigation Arrows -->
            @if($publication->hasImages() && count($publication->getImagesArray()) > 1)
            <button onclick="previousLightboxImage()" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-3 rounded-full hover:bg-opacity-75 z-10">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button onclick="nextLightboxImage()" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-3 rounded-full hover:bg-opacity-75 z-10">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
            @endif

            <!-- Zoom Controls -->
            <div class="absolute top-4 left-4 flex flex-col space-y-2 z-10">
                <button onclick="zoomIn()" class="bg-black bg-opacity-50 text-white p-3 rounded-full hover:bg-opacity-75">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
                <button onclick="zoomOut()" class="bg-black bg-opacity-50 text-white p-3 rounded-full hover:bg-opacity-75">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                    </svg>
                </button>
                <button onclick="resetZoom()" class="bg-black bg-opacity-50 text-white p-3 rounded-full hover:bg-opacity-75">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </button>
            </div>

            <!-- Image Counter -->
            @if($publication->hasImages() && count($publication->getImagesArray()) > 1)
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-black bg-opacity-50 text-white px-4 py-2 rounded-full z-10">
                <span id="lightboxCounter">1</span> / {{ count($publication->getImagesArray()) }}
            </div>
            @endif

            <!-- Main Lightbox Image -->
            <div id="imageWrapper" class="flex items-center justify-center">
                <img id="lightboxImage" src="" alt="Image en grand" class="max-w-[90vw] max-h-[85vh] w-auto h-auto object-contain transition-transform duration-200" style="transform: scale(1);" draggable="false">
            </div>
        </div>
    </div>

    <script>
        let zoomLevel = 1;
        let lightboxIndex = 0;
        const lightbox = document.getElementById('imageLightbox');
        const lightboxImage = document.getElementById('lightboxImage');
        const lightboxCounter = document.getElementById('lightboxCounter');
        let isDragging = false;
        let startX, startY, scrollLeft, scrollTop;

        // Open lightbox when clicking on main image
        @if($publication->hasImages())
        document.getElementById('mainImage').addEventListener('click', function() {
            openLightbox(currentIndex);
        });

        // Open lightbox when clicking on thumbnails
        thumbnails.forEach((thumb, index) => {
            thumb.addEventListener('click', function() {
                openLightbox(index);
            });
        });
        @endif

        function openLightbox(index) {
            lightboxIndex = index;
            lightboxImage.src = `{{ asset('storage') }}/${originalImages[lightboxIndex]}`;
            lightbox.classList.remove('hidden');
            resetZoom();
            updateLightboxCounter();
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        }

        function closeLightbox() {
            lightbox.classList.add('hidden');
            document.body.style.overflow = ''; // Restore scrolling
            resetZoom();
        }

        function zoomIn() {
            zoomLevel = Math.min(zoomLevel + 0.25, 3); // Max 3x zoom
            lightboxImage.style.transform = `scale(${zoomLevel})`;
            updateImageWrapperScroll();
        }

        function zoomOut() {
            zoomLevel = Math.max(zoomLevel - 0.25, 0.5); // Min 0.5x zoom
            lightboxImage.style.transform = `scale(${zoomLevel})`;
            updateImageWrapperScroll();
        }

        function resetZoom() {
            zoomLevel = 1;
            lightboxImage.style.transform = 'scale(1)';
            updateImageWrapperScroll();
        }

        function updateImageWrapperScroll() {
            const imageWrapper = document.getElementById('imageWrapper');
            if (zoomLevel > 1) {
                imageWrapper.classList.add('overflow-auto');
                imageWrapper.classList.remove('overflow-hidden');
                lightboxImage.style.cursor = 'grab';
            } else {
                imageWrapper.classList.remove('overflow-auto');
                imageWrapper.classList.add('overflow-hidden');
                lightboxImage.style.cursor = 'default';
            }
        }

        @if($publication->hasImages() && count($publication->getImagesArray()) > 1)
        function previousLightboxImage() {
            lightboxIndex = (lightboxIndex - 1 + originalImages.length) % originalImages.length;
            lightboxImage.src = `{{ asset('storage') }}/${originalImages[lightboxIndex]}`;
            resetZoom();
            updateLightboxCounter();
        }

        function nextLightboxImage() {
            lightboxIndex = (lightboxIndex + 1) % originalImages.length;
            lightboxImage.src = `{{ asset('storage') }}/${originalImages[lightboxIndex]}`;
            resetZoom();
            updateLightboxCounter();
        }

        function updateLightboxCounter() {
            if (lightboxCounter) {
                lightboxCounter.textContent = lightboxIndex + 1;
            }
        }
        @endif

        // Close lightbox with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) {
                closeLightbox();
            }
            @if($publication->hasImages() && count($publication->getImagesArray()) > 1)
            if (!lightbox.classList.contains('hidden')) {
                if (e.key === 'ArrowLeft') previousLightboxImage();
                if (e.key === 'ArrowRight') nextLightboxImage();
            }
            @endif
        });

        // Close lightbox when clicking on background
        lightbox.addEventListener('click', function(e) {
            if (e.target === lightbox || e.target === lightbox.firstElementChild || e.target.id === 'imageWrapper') {
                closeLightbox();
            }
        });

        // Pan/drag functionality when zoomed
        const imageWrapper = document.getElementById('imageWrapper');
        
        lightboxImage.addEventListener('mousedown', function(e) {
            if (zoomLevel > 1) {
                isDragging = true;
                startX = e.clientX;
                startY = e.clientY;
                scrollLeft = imageWrapper.scrollLeft;
                scrollTop = imageWrapper.scrollTop;
                lightboxImage.style.cursor = 'grabbing';
                e.preventDefault();
            }
        });

        document.addEventListener('mouseup', function() {
            isDragging = false;
            if (zoomLevel > 1) {
                lightboxImage.style.cursor = 'grab';
            } else {
                lightboxImage.style.cursor = 'default';
            }
        });

        document.addEventListener('mousemove', function(e) {
            if (!isDragging || zoomLevel <= 1) return;
            e.preventDefault();
            
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            
            imageWrapper.scrollLeft = scrollLeft - dx;
            imageWrapper.scrollTop = scrollTop - dy;
        });

        // Mouse wheel zoom
        lightboxImage.addEventListener('wheel', function(e) {
            e.preventDefault();
            if (e.deltaY < 0) {
                zoomIn();
            } else {
                zoomOut();
            }
        });
    </script>

</body>
</html>
