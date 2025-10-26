<?php

namespace App\Services;

use App\Models\Advertisement;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SlideGeneratorService
{
    protected $width = 1920;
    protected $height = 280;
    protected $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Générer le slide publicitaire
     */
    public function generate(Advertisement $ad)
    {
        Log::info('🎨 ========== DÉBUT GÉNÉRATION SLIDE ==========');
        Log::info('Ad ID: ' . $ad->id . ' | Titre: ' . $ad->title);
        
        // Créer l'image de base
        $canvas = $this->manager->create($this->width, $this->height);

        // Log de la configuration
        Log::info('=== GENERATION SLIDE ===', [
            'ad_id' => $ad->id,
            'layout_style_db' => $ad->layout_style,
            'slide_config' => $ad->slide_config,
            'badges' => $ad->badges,
            'decorative_images' => $ad->decorative_images
        ]);

        // 1. Appliquer l'arrière-plan
        $this->applyBackground($canvas, $ad);

        // 2. Ajouter un overlay sombre si nécessaire (pour lisibilité)
        if ($ad->slide_config['overlay'] ?? false) {
            $this->addOverlay($canvas);
        }

        // 3. Appliquer le layout selon la config
        // Priorité: champ layout_style DB > slide_config['layoutStyle'] > 'default'
        $layoutStyle = $ad->layout_style ?? $ad->slide_config['layoutStyle'] ?? 'default';
        
        Log::info('Layout style sélectionné: ' . $layoutStyle);
        
        switch($layoutStyle) {
            case 'centered':
                $this->renderCenteredLayout($canvas, $ad);
                break;
            case 'split':
                $this->renderSplitLayout($canvas, $ad);
                break;
            case 'minimal':
                $this->renderMinimalLayout($canvas, $ad);
                break;
            default:
                $this->renderDefaultLayout($canvas, $ad);
        }
        
        // 4. Ajouter les badges promotionnels (si présents)
        if (!empty($ad->badges)) {
            $this->addBadges($canvas, $ad->badges);
        }
        
        // 5. Ajouter les images décoratives (si présentes)
        $this->addDecorativeImages($canvas, $ad);
        
        // 6. Ajouter les contacts (téléphone, WhatsApp) dans le PNG
        $this->addContacts($canvas, $ad);
        
        // 7. Badge "Publicité" (toujours présent)
        $this->addAdvertisementBadge($canvas);

        // Sauvegarder l'image
        $filename = 'slide_' . $ad->id . '_' . time() . '.png';
        $path = 'advertisements/slides/' . $filename;
        
        Storage::disk('public')->put($path, (string) $canvas->toPng());

        return $path;
    }

    /**
     * Appliquer l'arrière-plan
     */
    protected function applyBackground($canvas, Advertisement $ad)
    {
        $bgType = $ad->background_type ?? 'gradient';
        $bgValue = $ad->background_value;

        Log::info('SlideGenerator - Applying background', [
            'type' => $bgType,
            'value' => $bgValue,
            'ad_id' => $ad->id
        ]);

        switch ($bgType) {
            case 'color':
                // Couleur unie
                Log::info('Applying solid color: ' . $bgValue);
                $canvas->fill($bgValue);
                break;

            case 'gradient':
                // Dégradé (on crée un effet avec deux couleurs)
                Log::info('Applying gradient: ' . $bgValue);
                $this->applyGradient($canvas, $bgValue);
                break;

            case 'image':
            case 'template':
                // Image personnalisée ou template
                Log::info('Applying image/template: ' . $bgValue);
                $this->applyImageBackground($canvas, $bgValue);
                break;

            default:
                // Par défaut: dégradé bleu
                Log::warning('Unknown background type, using default gradient');
                $this->applyGradient($canvas, 'linear-gradient(135deg, #2563EB, #7C3AED)');
        }
    }

    /**
     * Appliquer un dégradé
     */
    protected function applyGradient($canvas, $gradientValue)
    {
        // Parser le gradient value pour extraire les couleurs
        preg_match_all('/#[0-9A-Fa-f]{6}/', $gradientValue, $matches);
        $colors = $matches[0] ?? ['#2563EB', '#7C3AED'];

        $color1 = $colors[0] ?? '#2563EB';
        $color2 = $colors[1] ?? '#7C3AED';

        // Créer un effet de dégradé horizontal
        for ($x = 0; $x < $this->width; $x++) {
            $ratio = $x / $this->width;
            $color = $this->interpolateColor($color1, $color2, $ratio);
            
            $canvas->drawRectangle($x, 0, function ($rectangle) use ($color) {
                $rectangle->size(1, $this->height);
                $rectangle->background($color);
            });
        }
    }

    /**
     * Interpoler entre deux couleurs
     */
    protected function interpolateColor($color1, $color2, $ratio)
    {
        $c1 = $this->hexToRgb($color1);
        $c2 = $this->hexToRgb($color2);

        $r = round($c1['r'] + ($c2['r'] - $c1['r']) * $ratio);
        $g = round($c1['g'] + ($c2['g'] - $c1['g']) * $ratio);
        $b = round($c1['b'] + ($c2['b'] - $c1['b']) * $ratio);

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }

    /**
     * Convertir hex en RGB
     */
    protected function hexToRgb($hex)
    {
        $hex = ltrim($hex, '#');
        return [
            'r' => hexdec(substr($hex, 0, 2)),
            'g' => hexdec(substr($hex, 2, 2)),
            'b' => hexdec(substr($hex, 4, 2)),
        ];
    }

    /**
     * Appliquer une image en arrière-plan
     * Supporte les chemins locaux et les URLs distantes
     */
    protected function applyImageBackground($canvas, $imagePath)
    {
        try {
            // Vérifier si c'est une URL ou un chemin local
            if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
                // C'est une URL - télécharger d'abord le contenu
                Log::info('Downloading image from URL: ' . $imagePath);
                
                // Télécharger l'image avec file_get_contents
                $imageContent = @file_get_contents($imagePath);
                
                if ($imageContent === false) {
                    throw new \Exception('Unable to download image from URL');
                }
                
                // Créer l'image depuis le contenu téléchargé
                $bgImage = $this->manager->read($imageContent);
                
            } else {
                // C'est un chemin local stocké dans storage/app/public
                Log::info('Loading local image: ' . $imagePath);
                
                // Essayer d'abord depuis storage/app/public (pour les fichiers uploadés)
                $fullPath = storage_path('app/public/' . $imagePath);
                
                if (!file_exists($fullPath)) {
                    // Fallback: essayer depuis public/ (pour les templates)
                    $fullPath = public_path($imagePath);
                    Log::info('Trying public path instead: ' . $fullPath);
                }
                
                if (!file_exists($fullPath)) {
                    throw new \Exception('Image file not found: ' . $imagePath);
                }
                
                $bgImage = $this->manager->read($fullPath);
            }
            
            // Redimensionner pour couvrir toute la surface
            $bgImage->cover($this->width, $this->height);
            
            // Appliquer un flou léger pour l'effet professionnel
            $bgImage->blur(5);
            
            // Placer l'image sur le canvas
            $canvas->place($bgImage, 'top-left');
            
            Log::info('Image background applied successfully');
            
        } catch (\Exception $e) {
            // Si l'image échoue, utiliser un dégradé par défaut
            Log::warning("Erreur chargement image background: " . $e->getMessage());
            Log::info('Falling back to default blue color');
            $canvas->fill('#2563EB');
        }
    }

    /**
     * Ajouter un overlay sombre
     */
    protected function addOverlay($canvas)
    {
        $canvas->drawRectangle(0, 0, function ($rectangle) {
            $rectangle->size($this->width, $this->height);
            $rectangle->background('rgba(0, 0, 0, 0.4)');
            // Pas de bordure nécessaire pour un overlay
        });
    }

    /**
     * Générer une prévisualisation rapide (thumbnail)
     */
    public function generateThumbnail(Advertisement $ad)
    {
        $thumbnail = $this->manager->create(640, 93); // Ratio 1920:280

        // Version simplifiée pour prévisualisation
        $this->applyBackground($thumbnail, $ad);

        $filename = 'thumb_' . $ad->id . '_' . time() . '.jpg';
        $path = 'advertisements/thumbs/' . $filename;
        
        Storage::disk('public')->put($path, (string) $thumbnail->toJpeg(80));

        return $path;
    }
    
    /**
     * Layout par défaut (Logo + Texte à gauche/centre/droite)
     */
    protected function renderDefaultLayout($canvas, Advertisement $ad)
    {
        Log::info('>>> renderDefaultLayout appelée');
        
        $contentPosition = $ad->slide_config['contentPosition'] ?? 'left';
        $logoPosition = $ad->slide_config['logoPosition'] ?? 'left';
        
        Log::info('Positions:', ['content' => $contentPosition, 'logo' => $logoPosition]);
        
        // Logo
        if ($ad->logo_path) {
            Log::info('Ajout logo en position: ' . $logoPosition);
            $this->addLogo($canvas, $ad, $logoPosition);
        }
        
        // Texte (Titre + Description)
        Log::info('Ajout texte en position: ' . $contentPosition);
        $this->addText($canvas, $ad, $contentPosition, $ad->logo_path ? $logoPosition : null);
        
        // CTA Button
        Log::info('Ajout bouton CTA');
        $this->addCTAButton($canvas, $ad);
        
        Log::info('<<< renderDefaultLayout terminée');
    }
    
    /**
     * Layout centré
     */
    protected function renderCenteredLayout($canvas, Advertisement $ad)
    {
        $centerX = $this->width / 2;
        
        // Logo centré en haut
        if ($ad->logo_path) {
            try {
                $logoImg = $this->manager->read(Storage::disk('public')->path($ad->logo_path));
                $maxHeight = 120;
                $logoImg->scaleDown(height: $maxHeight);
                $logoX = $centerX - ($logoImg->width() / 2);
                $canvas->place($logoImg, 'top-left', $logoX, 40);
            } catch (\Exception $e) {
                Log::warning("Erreur chargement logo: " . $e->getMessage());
            }
        }
        
        // Titre centré
        $titleY = $ad->logo_path ? 170 : 100;
        $this->drawCenteredText($canvas, $ad->title, $titleY, 48, '#ffffff', true);
        
        // Description centrée
        $this->drawCenteredText($canvas, $ad->description, $titleY + 60, 20, 'rgba(255, 255, 255, 0.9)', false);
    }
    
    /**
     * Layout divisé (Split - Logo à gauche, texte à droite)
     */
    protected function renderSplitLayout($canvas, Advertisement $ad)
    {
        $midX = $this->width / 2;
        
        // Logo à gauche (centré dans la moitié gauche)
        if ($ad->logo_path) {
            try {
                $logoImg = $this->manager->read(Storage::disk('public')->path($ad->logo_path));
                $maxHeight = 200;
                $logoImg->scaleDown(height: $maxHeight);
                $logoX = ($midX / 2) - ($logoImg->width() / 2);
                $logoY = ($this->height - $logoImg->height()) / 2;
                $canvas->place($logoImg, 'top-left', $logoX, $logoY);
            } catch (\Exception $e) {
                Log::warning("Erreur chargement logo: " . $e->getMessage());
            }
        }
        
        // Texte à droite
        $textX = $midX + 60;
        $this->drawText($canvas, $ad->title, $textX, 60, 48, '#ffffff', true);
        $this->drawText($canvas, $ad->description, $textX, 130, 22, 'rgba(255, 255, 255, 0.9)', false);
        
        // CTA à droite
        $this->drawButton($canvas, 'Contactez-nous', $textX, $this->height - 90, 240, 50);
    }
    
    /**
     * Layout minimaliste (Grand titre + CTA)
     */
    protected function renderMinimalLayout($canvas, Advertisement $ad)
    {
        $centerX = $this->width / 2;
        $centerY = $this->height / 2;
        
        // Grand titre au centre
        $this->drawCenteredText($canvas, $ad->title, $centerY - 20, 60, '#ffffff', true);
        
        // CTA en dessous
        $btnY = $centerY + 50;
        $this->drawButton($canvas, 'Découvrir →', $centerX - 150, $btnY, 300, 60);
    }
    
    /**
     * Ajouter le logo selon la position
     */
    protected function addLogo($canvas, Advertisement $ad, $position = 'left')
    {
        try {
            $logoImg = $this->manager->read(Storage::disk('public')->path($ad->logo_path));
            $maxHeight = 180;
            $logoImg->scaleDown(height: $maxHeight);
            
            $logoX = 60;
            if ($position === 'center') {
                $logoX = ($this->width / 2) - ($logoImg->width() / 2);
            } elseif ($position === 'right') {
                $logoX = $this->width - $logoImg->width() - 60;
            }
            
            $logoY = ($this->height - $logoImg->height()) / 2;
            $canvas->place($logoImg, 'top-left', $logoX, $logoY);
            
        } catch (\Exception $e) {
            Log::warning("Erreur chargement logo: " . $e->getMessage());
        }
    }
    
    /**
     * Ajouter le texte (titre + description) selon la position
     */
    protected function addText($canvas, Advertisement $ad, $contentPosition = 'left', $logoPosition = null)
    {
        Log::info('🔤 addText() appelée', [
            'contentPosition' => $contentPosition,
            'logoPosition' => $logoPosition,
            'title' => $ad->title,
            'description' => $ad->description
        ]);
        
        $textX = 60;
        
        // Ajuster X selon la position du contenu et du logo
        if ($logoPosition === 'left' && $contentPosition === 'left') {
            $textX = 280; // Après le logo
        } elseif ($contentPosition === 'center') {
            // Texte centré géré différemment
            Log::info('Texte CENTRÉ - drawCenteredText pour titre et description');
            $this->drawCenteredText($canvas, $ad->title, 80, 48, '#ffffff', true);
            $this->drawCenteredText($canvas, $ad->description, 150, 24, 'rgba(255, 255, 255, 0.9)', false);
            return;
        } elseif ($contentPosition === 'right') {
            $textX = $this->width - 600; // À droite
        }
        
        Log::info("Texte ALIGNÉ À GAUCHE à X={$textX}");
        
        // Titre
        $this->drawText($canvas, $ad->title, $textX, 80, 48, '#ffffff', true);
        
        // Description
        $this->drawText($canvas, $ad->description, $textX, 150, 24, 'rgba(255, 255, 255, 0.9)', false);
    }
    
    /**
     * Dessiner du texte aligné à gauche
     */
    protected function drawText($canvas, $text, $x, $y, $size, $color, $bold = false)
    {
        // Utiliser text() pour écrire
        $canvas->text($text, $x, $y, function ($font) use ($size, $color, $bold) {
            $fontPath = $bold ? 'C:/Windows/Fonts/arialbd.ttf' : 'C:/Windows/Fonts/arial.ttf';
            if (file_exists($fontPath)) {
                $font->filename($fontPath);
            }
            $font->size($size);
            $font->color($color);
            $font->align('left');
            $font->valign('top');
        });
    }
    
    /**
     * Dessiner du texte centré
     */
    protected function drawCenteredText($canvas, $text, $y, $size, $color, $bold = false)
    {
        $centerX = $this->width / 2;
        
        $canvas->text($text, $centerX, $y, function ($font) use ($size, $color, $bold) {
            $fontPath = $bold ? 'C:/Windows/Fonts/arialbd.ttf' : 'C:/Windows/Fonts/arial.ttf';
            if (file_exists($fontPath)) {
                $font->filename($fontPath);
            }
            $font->size($size);
            $font->color($color);
            $font->align('center');
            $font->valign('top');
        });
    }
    
    /**
     * Ajouter un bouton CTA
     */
    protected function addCTAButton($canvas, Advertisement $ad)
    {
        $buttonX = $this->width - 320;
        $buttonY = $this->height - 80;
        $this->drawButton($canvas, 'Nous Contacter', $buttonX, $buttonY, 260, 50);
    }
    
    /**
     * Dessiner un bouton
     */
    protected function drawButton($canvas, $text, $x, $y, $width, $height)
    {
        // Background blanc
        $canvas->drawRectangle($x, $y, function ($rectangle) use ($width, $height) {
            $rectangle->size($width, $height);
            $rectangle->background('#ffffff');
        });
        
        // Texte bleu centré
        $canvas->text($text, $x + ($width / 2), $y + ($height / 2), function ($font) {
            $fontPath = 'C:/Windows/Fonts/arialbd.ttf';
            if (file_exists($fontPath)) {
                $font->filename($fontPath);
            }
            $font->size(18);
            $font->color('#2563EB');
            $font->align('center');
            $font->valign('middle');
        });
    }
    
    /**
     * Ajouter les badges promotionnels
     */
    protected function addBadges($canvas, $badges)
    {
        Log::info('=== AJOUT BADGES ===');
        Log::info('Badges reçus:', ['badges' => $badges, 'type' => gettype($badges), 'count' => is_array($badges) ? count($badges) : 'N/A']);
        
        if (empty($badges) || !is_array($badges)) {
            Log::warning('Pas de badges à ajouter ou format incorrect');
            return;
        }
        
        $badgeY = 20;
        $badgeX = $this->width - 20;
        
        $badgeColors = [
            'new' => '#3b82f6',         // Bleu
            'promo' => '#ef4444',       // Rouge
            'verified' => '#10b981',    // Vert
            'delivery' => '#f59e0b'     // Orange
        ];
        
        $badgeIcons = [
            'new' => '★',               // Étoile
            'promo' => '%',             // Pourcent
            'verified' => '✓',          // Check
            'delivery' => '→'           // Flèche
        ];
        
        foreach ($badges as $badge) {
            $badgeValue = $badge['value'] ?? 'new';
            $badgeLabel = $badge['label'] ?? 'INFO';
            $badgeColor = $badgeColors[$badgeValue] ?? '#6b7280';
            $badgeIcon = $badgeIcons[$badgeValue] ?? '';
            
            Log::info("Dessin badge: {$badgeLabel} ({$badgeValue}) à position X={$badgeX}");
            
            // Texte complet avec icône
            $fullText = $badgeIcon . ' ' . strtoupper($badgeLabel);
            
            // Largeur du badge
            $badgeWidth = (strlen($fullText) * 9) + 20;
            $badgeX -= $badgeWidth + 10;
            
            // Background du badge
            $canvas->drawRectangle($badgeX, $badgeY, function ($rectangle) use ($badgeWidth, $badgeColor) {
                $rectangle->size($badgeWidth, 32);
                $rectangle->background($badgeColor);
            });
            
            // Texte blanc en gras
            $canvas->text($fullText, $badgeX + ($badgeWidth / 2), $badgeY + 16, function ($font) {
                $fontPath = 'C:/Windows/Fonts/arialbd.ttf';
                if (file_exists($fontPath)) {
                    $font->filename($fontPath);
                }
                $font->size(13);
                $font->color('#ffffff');
                $font->align('center');
                $font->valign('middle');
            });
        }
    }
    
    /**
     * Ajouter les images décoratives circulaires
     */
    protected function addDecorativeImages($canvas, Advertisement $ad)
    {
        // Les images décoratives sont uploadées séparément
        $decorativeImages = $ad->decorative_images ?? [];
        
        if (empty($decorativeImages) || !is_array($decorativeImages)) {
            Log::info('Pas d\'images décoratives à ajouter');
            return;
        }
        
        Log::info('Ajout de ' . count($decorativeImages) . ' images décoratives');
        
        $circleSize = 80;
        $spacing = 12;
        $startX = $this->width - (count($decorativeImages) * ($circleSize + $spacing)) - 20;
        $startY = $this->height - $circleSize - 20;
        
        foreach ($decorativeImages as $index => $imagePath) {
            try {
                Log::info("Chargement image décorative: {$imagePath}");
                
                // Charger l'image depuis storage/app/public
                $fullPath = storage_path('app/public/' . $imagePath);
                
                if (!file_exists($fullPath)) {
                    Log::warning("Image décorative non trouvée: {$fullPath}");
                    continue;
                }
                
                $img = $this->manager->read($fullPath);
                
                // Redimensionner en carré
                $img->cover($circleSize, $circleSize);
                
                // Créer un masque circulaire blanc
                $circle = $this->manager->create($circleSize, $circleSize);
                $circle->drawCircle($circleSize / 2, $circleSize / 2, function ($circleShape) use ($circleSize) {
                    $circleShape->radius($circleSize / 2);
                    $circleShape->background('#ffffff');
                });
                
                // Positionner l'image sur le canvas
                $x = $startX + ($index * ($circleSize + $spacing));
                
                // Placer l'image carrée (elle sera visible comme un carré avec bordure circulaire par-dessus)
                $canvas->place($img, 'top-left', $x, $startY);
                
                // Dessiner un cercle blanc par-dessus comme bordure
                $canvas->drawCircle($x + ($circleSize / 2), $startY + ($circleSize / 2), function ($circleShape) use ($circleSize) {
                    $circleShape->radius(($circleSize / 2) - 2);
                    $circleShape->background('transparent');
                    $circleShape->border('#ffffff', 3);
                });
                
                Log::info("Image décorative ajoutée à x={$x}, y={$startY}");
                
            } catch (\Exception $e) {
                Log::warning("Erreur chargement image décorative {$imagePath}: " . $e->getMessage());
            }
        }
    }
    
    /**
     * Ajouter les contacts (téléphone, WhatsApp) en bas du slide
     */
    protected function addContacts($canvas, Advertisement $ad)
    {
        $startY = $this->height - 50; // 50px du bas
        $startX = 60;
        $spacing = 15;
        
        // Téléphone (toujours présent)
        if ($ad->phone) {
            // Badge téléphone avec fond vert
            $phoneWidth = 200;
            $canvas->drawRectangle($startX, $startY, function ($rectangle) use ($phoneWidth) {
                $rectangle->size($phoneWidth, 40);
                $rectangle->background('#10b981'); // Vert
            });
            
            // Bordure arrondie simulée avec rectangle blanc intérieur
            $canvas->drawRectangle($startX + 2, $startY + 2, function ($rectangle) use ($phoneWidth) {
                $rectangle->size($phoneWidth - 4, 36);
                $rectangle->background('#10b981');
            });
            
            // Texte "TEL:" en petit
            $canvas->text('TEL:', $startX + 15, $startY + 20, function ($font) {
                $fontPath = 'C:/Windows/Fonts/arialbd.ttf';
                if (file_exists($fontPath)) {
                    $font->filename($fontPath);
                }
                $font->size(12);
                $font->color('#ffffff');
                $font->align('left');
                $font->valign('middle');
            });
            
            // Numéro de téléphone
            $canvas->text($ad->phone, $startX + 50, $startY + 20, function ($font) {
                $fontPath = 'C:/Windows/Fonts/arialbd.ttf';
                if (file_exists($fontPath)) {
                    $font->filename($fontPath);
                }
                $font->size(16);
                $font->color('#ffffff');
                $font->align('left');
                $font->valign('middle');
            });
            
            $startX += $phoneWidth + $spacing;
        }
        
        // WhatsApp (si présent)
        if ($ad->whatsapp) {
            $whatsappWidth = 160;
            $canvas->drawRectangle($startX, $startY, function ($rectangle) use ($whatsappWidth) {
                $rectangle->size($whatsappWidth, 40);
                $rectangle->background('#25D366'); // Vert WhatsApp officiel
            });
            
            $canvas->drawRectangle($startX + 2, $startY + 2, function ($rectangle) use ($whatsappWidth) {
                $rectangle->size($whatsappWidth - 4, 36);
                $rectangle->background('#25D366');
            });
            
            $canvas->text('WhatsApp', $startX + ($whatsappWidth / 2), $startY + 20, function ($font) {
                $fontPath = 'C:/Windows/Fonts/arialbd.ttf';
                if (file_exists($fontPath)) {
                    $font->filename($fontPath);
                }
                $font->size(16);
                $font->color('#ffffff');
                $font->align('center');
                $font->valign('middle');
            });
        }
    }
    
    /**
     * Badge "Publicité" standard en haut à gauche
     */
    protected function addAdvertisementBadge($canvas)
    {
        $badgeX = 20;
        $badgeY = 20;

        // Rectangle du badge orange
        $canvas->drawRectangle($badgeX, $badgeY, function ($rectangle) {
            $rectangle->size(100, 30);
            $rectangle->background('#f97316'); // Orange
        });

        // Texte "PUBLICITE"
        $canvas->text('PUBLICITE', $badgeX + 50, $badgeY + 15, function ($font) {
            $fontPath = 'C:/Windows/Fonts/arialbd.ttf';
            if (file_exists($fontPath)) {
                $font->filename($fontPath);
            }
            $font->size(12);
            $font->color('#ffffff');
            $font->align('center');
            $font->valign('middle');
        });
    }
}
