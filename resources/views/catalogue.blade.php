<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue - LougaLo</title>
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563EB',
                        secondary: '#7C3AED',
                        accent: '#F97316',
                        success: '#10B981'
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .badge { font-size: 11px; padding: 4px 10px; border-radius: 6px; font-weight: 600; }
        .card-hover { transition: all 0.2s ease; border-radius: 10px; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); }
        #mobileMenu { max-height: 0; overflow: hidden; transition: max-height 0.3s ease-in-out; }
        #mobileMenu.show { max-height: 500px; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar unifiée -->
    @include('components.public-navbar')

    <section class="bg-gradient-to-br from-primary via-blue-600 to-secondary py-8 mt-16 sm:mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <h1 class="text-2xl md:text-3xl font-black text-white mb-2">
                    Découvrez <span class="text-yellow-300">{{ $publications->total() }}</span> offres
                </h1>
                <p class="text-blue-100 text-sm">Trouvez ce que vous cherchez parmi nos annonces vérifiées</p>
            </div>

            <form method="GET" action="{{ route('catalogue') }}" class="bg-white rounded-xl shadow-lg p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-2 mb-2">
                    <!-- Recherche -->
                    <div class="lg:col-span-2">
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Que recherchez-vous ?" class="w-full pl-10 pr-3 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                    </div>

                    <!-- Catégorie -->
                    <div>
                        <select name="category" id="categorySelect" onchange="updateSubcategories()" class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Toutes catégories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->emoji }} {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Localisation -->
                    <div>
                        <select name="location" class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Toutes localisations</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc }}" {{ request('location') === $loc ? 'selected' : '' }}>{{ $loc }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                    <!-- Sous-catégorie (dynamique basée sur la catégorie sélectionnée) -->
                    <div id="subcategory-container">
                        <select name="subcategory" id="subcategory" class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Toutes sous-catégories</option>
                        </select>
                    </div>

                    <!-- État -->
                    <div>
                        <select name="condition" class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Tous états</option>
                            @foreach(config('categories.conditions') as $value => $info)
                                <option value="{{ $value }}" {{ request('condition') === $value ? 'selected' : '' }}>{{ $info['label'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Bouton rechercher -->
                    <button type="submit" class="bg-gradient-to-r from-primary to-secondary text-white px-6 py-2.5 rounded-lg text-sm font-semibold hover:shadow-md transition-all">
                        <i class="fas fa-search mr-1"></i>Rechercher
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col md:flex-row items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800 mb-3 md:mb-0">
                <i class="fas fa-list-ul text-primary mr-2 text-base"></i>{{ $publications->total() }} annonce(s) trouvée(s)
            </h2>
            <form method="GET" action="{{ route('catalogue') }}" class="flex items-center space-x-3">
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if(request('location'))
                    <input type="hidden" name="location" value="{{ request('location') }}">
                @endif
                <label class="text-gray-600 font-medium text-sm">Trier par :</label>
                <select name="sort" onchange="this.form.submit()" class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary">
                    <option value="recent" {{ request('sort', 'recent') === 'recent' ? 'selected' : '' }}>Plus récent</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
                    <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Plus populaire</option>
                </select>
            </form>
        </div>

        @if($publications->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 mb-6">
                @foreach($publications as $publication)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100 group">
                        <!-- Image -->
                        <a href="{{ route('catalogue.show', $publication->id) }}" class="block">
                            <div class="relative h-32 bg-gray-100 overflow-hidden">
                                @if($publication->hasImages())
                                    <img 
                                        src="{{ asset('storage/' . $publication->getFirstImageThumb()) }}" 
                                        alt="{{ $publication->title }}" 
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
                                    {{ $publication->category?->emoji }} {{ $publication->category?->name ?? 'Sans catégorie' }}
                                </span>
                                
                                <!-- Badge état -->
                                @if($publication->condition)
                                @php
                                    $conditionInfo = \App\Helpers\CategoryHelper::getConditionInfo($publication->condition);
                                @endphp
                                <span class="absolute top-1 right-1 {{ $conditionInfo['badge_class'] }} backdrop-blur-sm px-1.5 py-0.5 rounded text-xs font-semibold shadow-sm">
                                    {{ $conditionInfo['label'] }}
                                </span>
                                @endif
                            </div>
                        </a>
                        
                        <!-- Contenu -->
                        <div class="p-2">
                            <a href="{{ route('catalogue.show', $publication->id) }}">
                                <h3 class="font-bold text-sm text-dark mb-1 line-clamp-1 group-hover:text-primary transition-colors">
                                    {{ $publication->title }}
                                </h3>
                            </a>
                            
                            <!-- État du produit -->
                            @if($publication->condition)
                            @php
                                $conditionInfo = \App\Helpers\CategoryHelper::getConditionInfo($publication->condition);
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
                                    <span>{{ Str::limit($publication->location, 12) }}</span>
                                </div>
                                <div class="font-bold text-primary text-sm">
                                    {{ number_format($publication->price, 0, ',', ' ') }} F
                                </div>
                            </div>
                            
                            <!-- Icônes de contact -->
                            <div class="flex items-center justify-between pt-1.5 border-t border-gray-100">
                                <div class="flex items-center text-gray-400 text-xs">
                                    <i class="far fa-clock mr-1"></i>
                                    <span>{{ $publication->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="flex gap-2">
                                    <a href="tel:{{ $publication->phone ?? $publication->user->phone }}" 
                                       class="w-7 h-7 bg-primary hover:bg-blue-700 text-white rounded-full flex items-center justify-center transition-colors"
                                       onclick="event.stopPropagation()"
                                       title="Appeler">
                                        <i class="fas fa-phone text-xs"></i>
                                    </a>
                                    @php
                                        $whatsappCat = $publication->whatsapp ?? $publication->phone ?? $publication->user->whatsapp ?? $publication->user->phone;
                                        $cleanCat = preg_replace('/[^0-9]/', '', $whatsappCat);
                                        if (!str_starts_with($cleanCat, '221') && strlen($cleanCat) === 9) {
                                            $cleanCat = '221' . $cleanCat;
                                        }
                                    @endphp
                                    <a href="https://wa.me/{{ $cleanCat }}?text={{ urlencode('Bonjour, je vous contacte depuis LougaLo.' . "\n\n" . 'Je suis intéressé(e) par votre annonce :' . "\n" . '📦 ' . $publication->title . "\n" . '💰 Prix : ' . number_format($publication->price, 0, ',', ' ') . ' FCFA' . "\n" . '📍 Localisation : ' . $publication->location . "\n\n" . 'Pouvez-vous me donner plus d\'informations ?' . "\n\n" . 'Merci !') }}" 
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

            <div class="mt-6">
                {{ $publications->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="bg-white rounded-xl shadow-md p-8 max-w-2xl mx-auto border border-gray-100">
                    <i class="fas fa-search text-gray-300 text-4xl mb-3"></i>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Aucune annonce trouvée</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        @if(request('search'))
                            Aucun résultat pour "<span class="font-semibold text-gray-800">{{ request('search') }}</span>"
                        @else
                            Essayez de modifier vos critères de recherche
                        @endif
                    </p>
                    
                    @if(request('search'))
                        <!-- Suggestions de catégories basées sur le mot-clé recherché -->
                        @php
                            $searchTerm = strtolower(request('search'));
                            $suggestedCategories = collect();
                            
                            // Mapping de mots-clés vers catégories suggérées
                            $keywords = [
                                'téléphone|phone|smartphone|mobile|iphone|samsung|huawei' => [1, 2], // Électronique, Informatique
                                'voiture|auto|véhicule|4x4|car' => [3], // Automobile
                                'moto|scooter|motocyclette' => [3], // Automobile
                                'ordinateur|laptop|pc|macbook|computer' => [2], // Informatique
                                'maison|villa|appartement|logement|residence' => [4], // Immobilier
                                'terrain|parcelle|lot|foncier' => [4], // Immobilier
                                'vêtement|habit|robe|pantalon|chemise|mode|fashion' => [5], // Mode
                                'chaussure|basket|sneaker|sandale' => [5], // Mode
                                'meuble|canapé|lit|table|chaise|armoire' => [6], // Maison
                                'électroménager|frigo|four|machine|cuisinière' => [6], // Maison
                                'semence|engrais|produit agricole|récolte|culture' => [7], // Agriculture
                                'bétail|vache|mouton|chèvre|volaille|poulet' => [7], // Agriculture
                                'service|prestation|assistance|aide' => [8], // Services
                                'emploi|travail|job|recrutement|cv' => [9], // Emploi
                                'livre|manuel|bouquin|roman|bd' => [10], // Éducation
                                'cours|formation|apprentissage|école' => [10], // Éducation
                                'bébé|enfant|jouet|poussette|biberon' => [11], // Enfants
                                'sport|fitness|gym|équipement|ballon' => [12], // Sport
                                'animal|chien|chat|oiseau|poisson' => [13], // Animaux
                            ];
                            
                            foreach ($keywords as $pattern => $categoryIds) {
                                if (preg_match('/\b(' . $pattern . ')\b/i', $searchTerm)) {
                                    $suggestedCategories = $categories->whereIn('id', $categoryIds);
                                    break;
                                }
                            }
                        @endphp
                        
                        @if($suggestedCategories->count() > 0)
                            <div class="mt-6 mb-4">
                                <p class="text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-lightbulb text-yellow-500 mr-1"></i>
                                    Essayez plutôt ces catégories :
                                </p>
                                <div class="flex flex-wrap gap-2 justify-center">
                                    @foreach($suggestedCategories as $cat)
                                        <a href="{{ route('catalogue', ['category' => $cat->id]) }}" 
                                           class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-primary to-blue-600 hover:from-primary-dark hover:to-blue-700 text-white rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                                            <span class="text-lg">{{ $cat->emoji }}</span>
                                            <span>{{ $cat->name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <!-- Si aucune suggestion, afficher toutes les catégories -->
                            <div class="mt-6 mb-4">
                                <p class="text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-th-large text-primary mr-1"></i>
                                    Explorez nos catégories :
                                </p>
                                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">
                                    @foreach($categories->take(8) as $cat)
                                        <a href="{{ route('catalogue', ['category' => $cat->id]) }}" 
                                           class="flex items-center gap-2 px-3 py-2 bg-gray-50 hover:bg-primary hover:text-white border border-gray-200 hover:border-primary rounded-lg text-sm font-medium transition-all">
                                            <span class="text-base">{{ $cat->emoji }}</span>
                                            <span class="text-xs">{{ $cat->name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endif
                    
                    <a href="{{ route('catalogue') }}" class="inline-block bg-gradient-to-r from-primary to-secondary text-white px-5 py-2.5 rounded-lg text-sm font-semibold hover:shadow-md transition-all mt-4">
                        <i class="fas fa-redo mr-1"></i>Réinitialiser les filtres
                    </a>
                </div>
            </div>
        @endif
    </section>

    <footer class="bg-gray-900 text-white mt-12 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex items-center justify-center space-x-2 mb-3">
                <img src="{{ asset('logo.svg') }}" alt="LougaLo" class="h-8 w-8">
                <span class="text-xl font-bold"><span class="text-primary">Louga</span><span class="text-accent">Lo</span></span>
            </div>
            <p class="text-gray-400 text-xs">&copy; {{ date('Y') }} LougaLo. Tous droits réservés.</p>
        </div>
    </footer>

    <script>
        // Gestion des sous-catégories dynamiques
        const categoriesData = @json($categories->map(function($cat) {
            return [
                'id' => $cat->id,
                'subcategories' => $cat->activeSubcategories->map(function($sub) {
                    return [
                        'id' => $sub->id,
                        'name' => $sub->name
                    ];
                })
            ];
        })->keyBy('id'));

        function updateSubcategories() {
            const categoryId = document.getElementById('categorySelect').value;
            const subcategorySelect = document.getElementById('subcategory');
            
            // Vider les options actuelles
            subcategorySelect.innerHTML = '<option value="">Toutes sous-catégories</option>';
            
            // Si une catégorie est sélectionnée, charger ses sous-catégories
            if (categoryId && categoriesData[categoryId]) {
                const subs = categoriesData[categoryId].subcategories;
                if (subs && subs.length > 0) {
                    subs.forEach(sub => {
                        const option = document.createElement('option');
                        option.value = sub.id;
                        option.textContent = sub.name;
                        subcategorySelect.appendChild(option);
                    });
                    
                    // Restaurer la sélection si elle existe
                    const currentSubcategory = '{{ request("subcategory") }}';
                    if (currentSubcategory) {
                        subcategorySelect.value = currentSubcategory;
                    }
                }
            }
        }

        // Charger les sous-catégories au chargement de la page si une catégorie est sélectionnée
        document.addEventListener('DOMContentLoaded', function() {
            updateSubcategories();
        });
    </script>
</body>
</html>
