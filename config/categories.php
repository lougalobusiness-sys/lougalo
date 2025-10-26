<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Catégories et Sous-catégories
    |--------------------------------------------------------------------------
    |
    | Configuration centralisée pour toutes les catégories du site
    |
    */

    'categories' => [
        'agriculture' => [
            'name' => 'Agriculture & Élevage',
            'icon' => 'fa-seedling',
            'emoji' => '🌾',
            'color' => 'gradient-success',
            'badge_color' => 'bg-green-50 text-success',
            'subcategories' => [
                'betail' => 'Bétail',
                'volaille' => 'Volaille',
                'cultures' => 'Cultures',
                'fruits_legumes' => 'Fruits & Légumes',
                'materiel_agricole' => 'Matériel agricole',
                'autres_agriculture' => 'Autres',
            ],
        ],

        'automobile' => [
            'name' => 'Automobile',
            'icon' => 'fa-car',
            'emoji' => '🚗',
            'color' => 'bg-gradient-to-br from-red-500 to-pink-500',
            'badge_color' => 'bg-red-50 text-red-600',
            'subcategories' => [
                'vehicules_vente' => 'Véhicules à vendre',
                'vehicules_location' => 'Location de véhicules',
                'motos_scooters' => 'Motos & Scooters',
                'pieces_detachees' => 'Pièces détachées',
                'accessoires_auto' => 'Accessoires',
                'reparation_auto' => 'Réparation & Entretien',
            ],
        ],

        'immobilier' => [
            'name' => 'Immobilier',
            'icon' => 'fa-home',
            'emoji' => '🏠',
            'color' => 'gradient-primary',
            'badge_color' => 'bg-blue-50 text-primary',
            'subcategories' => [
                'vente_maison' => 'Vente maison/villa',
                'vente_appartement' => 'Vente appartement',
                'vente_terrain' => 'Vente terrain',
                'location_maison' => 'Location maison',
                'location_appartement' => 'Location appartement',
                'location_bureau' => 'Location bureau/local',
            ],
        ],

        'electronique' => [
            'name' => 'Électronique & High-Tech',
            'icon' => 'fa-laptop',
            'emoji' => '📱',
            'color' => 'bg-gradient-to-br from-indigo-500 to-blue-500',
            'badge_color' => 'bg-indigo-50 text-indigo-600',
            'subcategories' => [
                'telephones' => 'Téléphones',
                'ordinateurs_portables' => 'Ordinateurs portables',
                'ordinateurs_bureau' => 'Ordinateurs de bureau',
                'tablettes' => 'Tablettes',
                'accessoires_telephone' => 'Accessoires téléphone',
                'accessoires_informatique' => 'Accessoires informatique',
            ],
        ],

        'electromenager' => [
            'name' => 'Électroménager',
            'icon' => 'fa-blender',
            'emoji' => '🔌',
            'color' => 'bg-gradient-to-br from-cyan-500 to-blue-500',
            'badge_color' => 'bg-cyan-50 text-cyan-600',
            'subcategories' => [
                'refrigerateurs' => 'Réfrigérateurs & Congélateurs',
                'cuisinieres' => 'Cuisinières & Fours',
                'machines_laver' => 'Machines à laver',
                'climatiseurs' => 'Climatiseurs & Ventilateurs',
                'televisions' => 'Télévisions',
                'petits_electromenagers' => 'Petits électroménagers',
            ],
        ],

        'mode' => [
            'name' => 'Mode & Beauté',
            'icon' => 'fa-tshirt',
            'emoji' => '👔',
            'color' => 'bg-gradient-to-br from-purple-500 to-pink-500',
            'badge_color' => 'bg-purple-50 text-purple-600',
            'subcategories' => [
                'vetements_homme' => 'Vêtements homme',
                'vetements_femme' => 'Vêtements femme',
                'vetements_enfant' => 'Vêtements enfant',
                'chaussures' => 'Chaussures',
                'bijoux_accessoires' => 'Bijoux & Accessoires',
                'cosmetiques' => 'Cosmétiques & Parfums',
            ],
        ],

        'hotellerie' => [
            'name' => 'Hôtellerie & Restauration',
            'icon' => 'fa-utensils',
            'emoji' => '🍽️',
            'color' => 'gradient-accent',
            'badge_color' => 'bg-orange-50 text-accent',
            'subcategories' => [
                'hotels' => 'Hôtels',
                'auberges' => 'Auberges',
                'restaurants' => 'Restaurants',
                'fast_food' => 'Fast-food',
                'patisserie' => 'Pâtisserie & Boulangerie',
                'traiteur' => 'Traiteur',
            ],
        ],

        'education' => [
            'name' => 'Éducation & Formation',
            'icon' => 'fa-graduation-cap',
            'emoji' => '📚',
            'color' => 'bg-gradient-to-br from-purple-500 to-pink-500',
            'badge_color' => 'bg-purple-50 text-purple-600',
            'subcategories' => [
                'cours_particuliers' => 'Cours particuliers',
                'formation_professionnelle' => 'Formation professionnelle',
                'langues' => 'Cours de langues',
                'informatique' => 'Cours informatique',
                'soutien_scolaire' => 'Soutien scolaire',
                'autres_formations' => 'Autres formations',
            ],
        ],

        'construction' => [
            'name' => 'Construction & Travaux',
            'icon' => 'fa-hard-hat',
            'emoji' => '🏗️',
            'color' => 'bg-gradient-to-br from-yellow-500 to-orange-500',
            'badge_color' => 'bg-yellow-50 text-yellow-600',
            'subcategories' => [
                'maconnerie' => 'Maçonnerie',
                'plomberie' => 'Plomberie',
                'electricite' => 'Électricité',
                'menuiserie' => 'Menuiserie',
                'peinture' => 'Peinture',
                'materiaux_construction' => 'Matériaux de construction',
            ],
        ],

        'transport' => [
            'name' => 'Transport & Logistique',
            'icon' => 'fa-truck',
            'emoji' => '🚌',
            'color' => 'bg-gradient-to-br from-gray-600 to-gray-800',
            'badge_color' => 'bg-gray-50 text-gray-600',
            'subcategories' => [
                'transport_personnes' => 'Transport de personnes',
                'transport_marchandises' => 'Transport de marchandises',
                'demenagement' => 'Déménagement',
                'livraison_express' => 'Livraison express',
                'location_vehicules' => 'Location de véhicules',
            ],
        ],

        'evenementiel' => [
            'name' => 'Événementiel',
            'icon' => 'fa-calendar-alt',
            'emoji' => '🎉',
            'color' => 'bg-gradient-to-br from-teal-500 to-cyan-500',
            'badge_color' => 'bg-teal-50 text-teal-600',
            'subcategories' => [
                'mariages' => 'Mariages',
                'anniversaires' => 'Anniversaires',
                'sonorisation' => 'Sonorisation & DJ',
                'animation' => 'Animation',
                'decoration' => 'Décoration',
                'traiteur_evenementiel' => 'Traiteur événementiel',
            ],
        ],

        'services' => [
            'name' => 'Services Divers',
            'icon' => 'fa-tools',
            'emoji' => '🔧',
            'color' => 'gradient-success',
            'badge_color' => 'bg-green-50 text-success',
            'subcategories' => [
                'menage' => 'Ménage & Nettoyage',
                'garde_enfants' => 'Garde d\'enfants',
                'coiffure' => 'Coiffure & Esthétique',
                'soins_domicile' => 'Soins à domicile',
                'jardinage' => 'Jardinage & Entretien',
                'autres_services' => 'Autres services',
            ],
        ],

        'sante' => [
            'name' => 'Santé & Bien-être',
            'icon' => 'fa-heartbeat',
            'emoji' => '⚕️',
            'color' => 'bg-gradient-to-br from-pink-500 to-red-500',
            'badge_color' => 'bg-pink-50 text-pink-600',
            'subcategories' => [
                'pharmacies' => 'Pharmacies',
                'cliniques' => 'Cliniques & Centres de santé',
                'laboratoires' => 'Laboratoires d\'analyse',
                'materiel_medical' => 'Matériel médical',
                'soins_traditionnels' => 'Soins traditionnels',
            ],
        ],

        'loisirs' => [
            'name' => 'Loisirs & Divertissement',
            'icon' => 'fa-futbol',
            'emoji' => '⚽',
            'color' => 'bg-gradient-to-br from-green-500 to-emerald-500',
            'badge_color' => 'bg-green-50 text-green-600',
            'subcategories' => [
                'sport' => 'Sport & Fitness',
                'jeux_jouets' => 'Jeux & Jouets',
                'musique' => 'Instruments de musique',
                'livres' => 'Livres & Magazines',
                'art' => 'Art & Collection',
            ],
        ],

        'artisanat' => [
            'name' => 'Artisanat',
            'icon' => 'fa-hammer',
            'emoji' => '🛠️',
            'color' => 'bg-gradient-to-br from-yellow-500 to-orange-500',
            'badge_color' => 'bg-yellow-50 text-yellow-600',
            'subcategories' => [
                'artisanat_local' => 'Artisanat local',
                'bijouterie' => 'Bijouterie artisanale',
                'menuiserie_art' => 'Menuiserie artistique',
                'tissage' => 'Tissage & Couture',
                'poterie' => 'Poterie & Céramique',
                'autres_artisanat' => 'Autres',
            ],
        ],

        'autres' => [
            'name' => 'Autres',
            'icon' => 'fa-ellipsis-h',
            'emoji' => '📦',
            'color' => 'bg-gradient-to-br from-gray-500 to-gray-600',
            'badge_color' => 'bg-gray-50 text-gray-600',
            'subcategories' => [
                'animaux' => 'Animaux de compagnie',
                'plantes' => 'Plantes & Jardinage',
                'fournitures_bureau' => 'Fournitures de bureau',
                'autres_produits' => 'Autres produits',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | États des produits
    |--------------------------------------------------------------------------
    */

    'conditions' => [
        'new' => [
            'label' => 'Neuf',
            'badge_class' => 'bg-green-100 text-green-700',
            'icon' => 'fa-sparkles',
        ],
        'used' => [
            'label' => 'Occasion',
            'badge_class' => 'bg-orange-100 text-orange-700',
            'icon' => 'fa-recycle',
        ],
        'refurbished' => [
            'label' => 'Reconditionné',
            'badge_class' => 'bg-blue-100 text-blue-700',
            'icon' => 'fa-tools',
        ],
    ],

];
