# Images Templates pour Publicités

## Structure des Dossiers

```
public/images/ad-templates/
├── restaurant/
│   ├── restaurant-1.jpg (1920x1080)
│   ├── restaurant-2.jpg
│   └── thumbs/
│       ├── restaurant-1.jpg (300x200)
│       └── restaurant-2.jpg
│
├── commerce/
│   ├── shop-1.jpg
│   └── thumbs/
│
├── immobilier/
├── automobile/
├── agriculture/
└── default/
```

## Sources d'Images Recommandées

### Sites de Photos Gratuites
- **Unsplash** : https://unsplash.com/
- **Pexels** : https://www.pexels.com/
- **Pixabay** : https://pixabay.com/

### Mots-clés de Recherche

**Restaurant** :
- "restaurant kitchen", "food plating", "dining room", "cafe interior"

**Commerce** :
- "shopping store", "retail shop", "supermarket", "clothing store"

**Immobilier** :
- "modern house", "apartment interior", "office building", "land property"

**Automobile** :
- "luxury car", "garage mechanic", "motorcycle", "car dealer"

**Agriculture** :
- "farm field", "livestock", "harvest", "agricultural produce"

## Format des Images

### Images Principales
- **Dimensions** : 1920x1080px minimum
- **Format** : JPG ou PNG
- **Taille max** : 500KB (optimisées)

### Thumbnails
- **Dimensions** : 300x200px
- **Format** : JPG
- **Taille max** : 50KB

## Licence

Toutes les images doivent être :
- **Gratuites** pour usage commercial
- **Sans attribution** requise (préférable)
- **Haute qualité** professionnelle

## Comment Ajouter une Image

1. Télécharger l'image depuis Unsplash/Pexels
2. Renommer (ex: `restaurant-5.jpg`)
3. Placer dans le dossier de catégorie
4. Créer un thumbnail (300x200px) dans `/thumbs/`
5. Ajouter l'entrée dans `config/ad-templates.php`

## Optimisation

Utiliser un outil comme **TinyPNG** ou **ImageOptim** pour réduire la taille sans perte de qualité.
