@extends('layouts.vendeur')

@section('title', 'Nouvelle Publicité')

@section('content')
<style>
    .form-container { max-width: 1400px; margin: 0 auto; }
    .form-label { display: block; font-weight: 500; color: #334155; margin-bottom: 6px; font-size: 13px; }
    .form-label .required { color: #ef4444; }
    .form-input { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; }
    .form-hint { color: #64748b; font-size: 11px; margin-top: 4px; display: block; }
    .error-message { color: #dc2626; font-size: 12px; margin-top: 4px; display: block; }
    
    .main-grid { display: grid; grid-template-columns: 1fr 600px; gap: 20px; }
    .editor-section { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    .preview-section { position: sticky; top: 20px; background: white; border-radius: 10px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    
    #slide-canvas { width: 100%; height: auto; border: 2px solid #e2e8f0; border-radius: 8px; background: #f8fafc; }
    
    .color-palette { display: grid; grid-template-columns: repeat(6, 1fr); gap: 8px; }
    .color-swatch { width: 100%; aspect-ratio: 1; border-radius: 6px; cursor: pointer; border: 3px solid transparent; transition: all 0.2s; }
    .color-swatch:hover, .color-swatch.active { border-color: #F97316; transform: scale(1.1); }
    
    .gradient-palette { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
    .gradient-swatch { width: 100%; height: 80px; border-radius: 6px; cursor: pointer; border: 3px solid transparent; transition: all 0.2s; }
    .gradient-swatch:hover, .gradient-swatch.active { border-color: #F97316; transform: scale(1.05); box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3); }
    
    .template-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; max-height: 400px; overflow-y: auto; }
    .template-item { cursor: pointer; border: 2px solid #e2e8f0; border-radius: 8px; overflow: hidden; transition: all 0.2s; }
    .template-item:hover, .template-item.active { border-color: #F97316; transform: scale(1.05); }
    .template-item img { width: 100%; height: 100px; object-fit: cover; }
    
    .tab-buttons { display: flex; gap: 8px; margin-bottom: 16px; }
    .tab-button { padding: 8px 16px; border: 1px solid #e2e8f0; background: white; border-radius: 6px; cursor: pointer; transition: all 0.2s; }
    .tab-button.active { background: #F97316; color: white; border-color: #F97316; }
    
    #removeImageBtn:hover { background: #dc2626; transform: scale(1.05); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4); }
    
    .price-card { border: 2px solid #e2e8f0; border-radius: 8px; padding: 16px; cursor: pointer; transition: all 0.2s; }
    .price-card:hover, .price-card.selected { border-color: #F97316; background: #fff7ed; }
    .price-card .price { font-size: 24px; font-weight: 700; color: #F97316; }
    .price-card .duration { font-size: 14px; color: #64748b; }
</style>

<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0;">
            <i class="fa-solid fa-megaphone" style="color: #F97316;"></i>
            Créer une Publicité
        </h1>
        <p style="color: #64748b; margin-top: 6px; font-size: 13px;">Concevez votre slide publicitaire avec l'éditeur visuel</p>
    </div>
    <a href="{{ route('vendeur.advertisements.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Retour
    </a>
</div>

<form action="{{ route('vendeur.advertisements.store') }}" method="POST" enctype="multipart/form-data" id="adForm">
    @csrf
    
    <!-- Affichage des erreurs de validation -->
    @if ($errors->any())
        <div style="background: #fee2e2; border: 1px solid #ef4444; border-radius: 8px; padding: 16px; margin-bottom: 24px;">
            <h4 style="color: #991b1b; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                <i class="fa-solid fa-exclamation-circle"></i> Erreurs de validation
            </h4>
            <ul style="margin: 0; padding-left: 20px; color: #991b1b; font-size: 13px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <!-- Choix du mode de création -->
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 24px; border-radius: 12px; margin-bottom: 32px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h3 style="color: white; font-size: 18px; font-weight: 600; margin-bottom: 16px; text-align: center;">
            <i class="fa-solid fa-magic"></i> Choisissez votre mode de création
        </h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <!-- Option 1 : Éditeur personnalisé -->
            <label class="creation-mode-card active" data-mode="editor">
                <input type="radio" name="creation_mode" value="editor" checked style="display: none;">
                <div style="background: rgba(255,255,255,0.95); padding: 20px; border-radius: 8px; cursor: pointer; transition: all 0.3s; border: 3px solid #10b981; height: 100%;">
                    <div style="text-align: center; margin-bottom: 12px;">
                        <i class="fa-solid fa-wand-magic-sparkles" style="font-size: 36px; color: #667eea;"></i>
                    </div>
                    <h4 style="font-size: 16px; font-weight: 600; color: #1e293b; margin-bottom: 8px; text-align: center;">
                        🎨 Créer avec l'éditeur
                    </h4>
                    <p style="font-size: 13px; color: #64748b; text-align: center; margin: 0;">
                        Personnalisez votre slide : background, badges, images décoratives, etc.
                    </p>
                </div>
            </label>
            
            <!-- Option 2 : Upload direct -->
            <label class="creation-mode-card" data-mode="upload">
                <input type="radio" name="creation_mode" value="upload" style="display: none;">
                <div style="background: rgba(255,255,255,0.95); padding: 20px; border-radius: 8px; cursor: pointer; transition: all 0.3s; border: 3px solid transparent; height: 100%;">
                    <div style="text-align: center; margin-bottom: 12px;">
                        <i class="fa-solid fa-cloud-upload-alt" style="font-size: 36px; color: #f59e0b;"></i>
                    </div>
                    <h4 style="font-size: 16px; font-weight: 600; color: #1e293b; margin-bottom: 8px; text-align: center;">
                        📤 Uploader un slide prêt
                    </h4>
                    <p style="font-size: 13px; color: #64748b; text-align: center; margin: 0;">
                        Uploadez directement votre slide déjà créé (1920x280px)
                    </p>
                </div>
            </label>
        </div>
    </div>
    
    <!-- ========== FORMULAIRE MODE UPLOAD (caché par défaut) ========== -->
    <div id="uploadModeForm" style="display: none;">
        <div style="max-width: 800px; margin: 0 auto;">
            <!-- Upload du slide -->
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 24px;">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                    <i class="fa-solid fa-image"></i> Slide publicitaire (1920x280px)
                </h3>
                
                <div style="background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 100%); padding: 32px; border-radius: 8px; border: 2px dashed #0ea5e9; text-align: center;">
                    <i class="fa-solid fa-cloud-upload-alt" style="font-size: 48px; color: #0ea5e9; margin-bottom: 16px;"></i>
                    <h4 style="font-size: 14px; font-weight: 600; color: #0c4a6e; margin-bottom: 8px;">
                        Glissez-déposez votre slide ici ou cliquez pour parcourir
                    </h4>
                    <p style="font-size: 13px; color: #075985; margin-bottom: 16px;">
                        Format : PNG ou JPG | Dimensions : 1920x280 pixels | Max : 5 MB
                    </p>
                    <input type="file" name="ready_slide" id="readySlideInput" accept="image/png,image/jpeg,image/jpg" 
                           style="display: none;">
                    <input type="hidden" name="ready_slide_resized" id="readySlideResized">
                    <button type="button" onclick="document.getElementById('readySlideInput').click()" 
                            style="background: #0ea5e9; color: white; padding: 10px 24px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">
                        <i class="fa-solid fa-folder-open"></i> Choisir un fichier
                    </button>
                    
                    <div id="readySlidePreview" style="margin-top: 20px; display: none;">
                        <img id="readySlideImg" style="max-width: 100%; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                        <p id="readySlideInfo" style="font-size: 12px; color: #64748b; margin-top: 8px;"></p>
                        <button type="button" id="removeReadySlide" 
                                style="background: #ef4444; color: white; padding: 8px 16px; border: none; border-radius: 6px; margin-top: 8px; cursor: pointer;">
                            <i class="fa-solid fa-trash"></i> Supprimer
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Titre (pour admin seulement) -->
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 24px;">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                    <i class="fa-solid fa-tag"></i> Informations administratives
                </h3>
                
                <div style="margin-bottom: 16px;">
                    <label class="form-label">Titre (pour gestion interne) <span class="required">*</span></label>                    <input type="text" name="title" id="titleUploadInput" class="form-input" maxlength="255" 
                           placeholder="Ex: Pub Restaurant - Mars 2025" value="{{ old('title') }}">
                    <small style="color: #64748b; font-size: 12px;">Ce titre n'apparaît pas sur le slide, il sert uniquement pour la gestion</small>
                </div>
                
                <div style="margin-bottom: 16px;">
                    <label class="form-label">Description (optionnelle)</label>
                    <textarea name="description" class="form-input" rows="3" maxlength="500"
                              placeholder="Description pour votre gestion interne...">{{ old('description') }}</textarea>
                    <small style="color: #64748b; font-size: 12px;">Cette description n'apparaît pas sur le slide</small>
                </div>
            </div>
            
            <!-- Durée et Paiement -->
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 24px;">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                    <i class="fa-solid fa-calendar-alt"></i> Durée et Paiement
                </h3>
                
                <div style="margin-bottom: 16px;">
                    <label class="form-label">Durée de diffusion <span class="required">*</span></label>
                    <select name="duration_days" id="durationUploadSelect" class="form-input" required>
                        <option value="">Sélectionner une durée...</option>
                        @foreach($prices as $price)
                            <option value="{{ $price->duration_days }}" 
                                    {{ old('duration_days') == $price->duration_days ? 'selected' : '' }}
                                    data-price="{{ $price->price }}">
                                {{ $price->duration_days }} jours - {{ number_format($price->price, 0, ',', ' ') }} FCFA
                            </option>
                        @endforeach
                    </select>
                    @error('duration_days')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                
                <div style="margin-bottom: 16px;">
                    <label class="form-label">Preuve de paiement <span class="required">*</span></label>
                    
                    <div style="background: #f8fafc; padding: 16px; border-radius: 8px; border: 2px dashed #cbd5e1;">
                        <input type="file" name="payment_proof" id="paymentProofUploadInput" class="form-input" accept="image/*" required>
                        <small style="color: #64748b; font-size: 12px; display: block; margin-top: 8px;">
                            📸 Capture d'écran du paiement mobile money
                        </small>
                        
                        <div id="paymentProofPreview" style="margin-top: 12px; display: none;">
                            <img id="paymentProofImg" style="max-width: 300px; max-height: 200px; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                            <p id="paymentProofInfo" style="font-size: 12px; color: #10b981; margin-top: 6px; font-weight: 500;"></p>
                        </div>
                    </div>
                    
                    @error('payment_proof')<span class="error-message">{{ $message }}</span>@enderror
                </div>
            </div>
            
            <!-- Bouton de soumission -->
            <div style="text-align: center; margin-top: 32px;">
                <button type="submit" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 16px 48px; border: none; border-radius: 12px; font-size: 18px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4); transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 12px;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(245, 158, 11, 0.5)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(245, 158, 11, 0.4)';">
                    <i class="fa-solid fa-cloud-upload-alt" style="font-size: 20px;"></i>
                    <span>Uploader et soumettre</span>
                </button>
                <p style="margin-top: 12px; font-size: 13px; color: #64748b;">
                    <i class="fa-solid fa-info-circle"></i> Votre slide sera vérifié avant publication
                </p>
            </div>
        </div>
    </div>
    
    <!-- ========== FORMULAIRE MODE ÉDITEUR (affiché par défaut) ========== -->
    <div id="editorModeForm">
    <div class="form-container">
        <div class="main-grid">
            <!-- Section Gauche : Formulaire -->
            <div class="editor-section">
                <!-- Informations de base -->
                <div style="margin-bottom: 24px;">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-info-circle"></i> Informations de base
                    </h3>
                    
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Titre de la publicité <span class="required">*</span></label>
                        <input type="text" name="title" id="titleInput" class="form-input" required maxlength="255" 
                               placeholder="Ex: Restaurant Le Délice - Cuisine Africaine Authentique" 
                               value="{{ old('title') }}">
                        @error('title')<span class="error-message">{{ $message }}</span>@enderror
                    </div>
                    
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Description / Slogan <span class="required">*</span></label>
                        
                        <textarea name="description" id="descriptionInput" class="form-input" required rows="4" maxlength="500"
                                  placeholder="Ex: Savourez une cuisine africaine authentique dans un cadre chaleureux...">{{ old('description') }}</textarea>
                        @error('description')<span class="error-message">{{ $message }}</span>@enderror
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label class="form-label">Téléphone <span class="required">*</span></label>
                            <input type="tel" name="phone" class="form-input" required 
                                   placeholder="+225 XX XX XX XX XX" value="{{ old('phone') }}">
                            @error('phone')<span class="error-message">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="form-label">WhatsApp</label>
                            <input type="tel" name="whatsapp" class="form-input" 
                                   placeholder="+225 XX XX XX XX XX" value="{{ old('whatsapp') }}">
                            @error('whatsapp')<span class="error-message">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    
                    <div style="margin-top: 16px;">
                        <label class="form-label">Site web</label>
                        <input type="url" name="website_url" class="form-input" 
                               placeholder="https://www.votre-site.com" value="{{ old('website_url') }}">
                        @error('website_url')<span class="error-message">{{ $message }}</span>@enderror
                    </div>
                </div>
                
                <!-- Logo -->
                <div style="margin-bottom: 24px;">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-image"></i> Logo (Optionnel)
                    </h3>
                    <input type="file" name="logo" id="logoInput" accept="image/*" class="form-input">
                    <span class="form-hint">Format PNG recommandé, fond transparent, max 2 MB</span>
                    @error('logo')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                
                <!-- Éditeur Visuel -->
                <div style="margin-bottom: 24px;">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-palette"></i> Personnalisation du Slide
                    </h3>
                    
                    <!-- Onglets de fond -->
                    <div class="tab-buttons">
                        <button type="button" class="tab-button active" data-tab="color">Couleur Unie</button>
                        <button type="button" class="tab-button" data-tab="gradient">Dégradé</button>
                        <button type="button" class="tab-button" data-tab="template">Images & Templates</button>
                    </div>
                    
                    <!-- Tab: Couleur -->
                    <div id="tab-color" class="tab-content">
                        <label class="form-label">Choisissez une couleur</label>
                        <div class="color-palette">
                            @foreach($colorPalettes as $color)
                                <div class="color-swatch" 
                                     style="background: {{ $color['hex'] }};" 
                                     data-value="{{ $color['hex'] }}"
                                     title="{{ $color['name'] }}"></div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Tab: Dégradé -->
                    <div id="tab-gradient" class="tab-content" style="display: none;">
                        <label class="form-label">Choisissez un dégradé</label>
                        <div class="color-palette">
                            @foreach($gradients as $gradient)
                                <div class="gradient-swatch" 
                                     style="background: {{ $gradient['css'] }};" 
                                     data-value="{{ $gradient['css'] }}"
                                     data-colors="{{ json_encode($gradient['colors']) }}"
                                     title="{{ $gradient['name'] }}"></div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Tab: Templates & Images -->
                    <div id="tab-template" class="tab-content" style="display: none;">
                        <!-- Upload Image Personnalisée -->
                        <div style="background: linear-gradient(135deg, #f0f9ff, #e0f2fe); padding: 20px; border-radius: 12px; margin-bottom: 20px; border: 2px solid #0ea5e9;">
                            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                                <div style="width: 48px; height: 48px; background: #0ea5e9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-cloud-arrow-up" style="font-size: 24px; color: white;"></i>
                                </div>
                                <div>
                                    <h4 style="margin: 0; font-size: 16px; font-weight: 600; color: #0c4a6e;">
                                        📸 Votre Image Personnalisée
                                    </h4>
                                    <p style="margin: 4px 0 0 0; font-size: 13px; color: #075985;">
                                        Uploadez votre propre image de fond (recommandé: 1920x1080px, max 5 MB)
                                    </p>
                                </div>
                            </div>
                            
                            <input type="file" name="cover_image" id="coverInput" accept="image/*" class="form-input" style="margin-bottom: 12px;">
                            
                            <!-- Preview de l'image uploadée -->
                            <div id="imagePreviewContainer" style="display: none;">
                                <div style="position: relative; display: inline-block; border: 3px solid #10b981; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
                                    <img id="imagePreview" src="" alt="Preview" style="max-width: 100%; max-height: 200px; display: block;">
                                    <div style="position: absolute; top: 12px; right: 12px; background: #10b981; color: white; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
                                        ✓ Chargée
                                    </div>
                                </div>
                                <button type="button" id="removeImageBtn" style="margin-top: 12px; padding: 8px 16px; background: #ef4444; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600; transition: all 0.2s;">
                                    <i class="fa-solid fa-trash"></i> Supprimer cette image
                                </button>
                            </div>
                        </div>
                        
                        <!-- Divider -->
                        <div style="display: flex; align-items: center; gap: 12px; margin: 24px 0;">
                            <div style="flex: 1; height: 1px; background: linear-gradient(to right, transparent, #cbd5e1, transparent);"></div>
                            <span style="color: #64748b; font-size: 13px; font-weight: 600;">OU CHOISISSEZ UN TEMPLATE</span>
                            <div style="flex: 1; height: 1px; background: linear-gradient(to right, transparent, #cbd5e1, transparent);"></div>
                        </div>
                        
                        <!-- Templates prédéfinis -->
                        <label class="form-label">Templates prédéfinis</label>
                        @if($templates && count($templates) > 0)
                            <div class="template-grid">
                                @foreach($templates as $category => $categoryTemplates)
                                    @foreach($categoryTemplates as $template)
                                        <div class="template-item" 
                                             data-value="{{ $template['path'] }}"
                                             data-category="{{ $category }}">
                                            <img src="{{ $template['thumbnail'] }}" 
                                                 alt="{{ $template['name'] }}"
                                                 style="width: 100%; height: 100px; object-fit: cover;"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div style="width: 100%; height: 100px; background: linear-gradient(135deg, #e2e8f0, #cbd5e1); display: none; align-items: center; justify-content: center;">
                                                <i class="fa-solid fa-image" style="font-size: 32px; color: #94a3b8;"></i>
                                            </div>
                                            <div style="padding: 8px; background: white;">
                                                <small style="font-size: 11px; color: #64748b;">{{ ucfirst($category) }}</small><br>
                                                <strong style="font-size: 12px;">{{ $template['name'] }}</strong>
                                            </div>
                                        </div>
                                    @endforeach
                                @endforeach
                            </div>
                        @else
                            <div style="padding: 40px; text-align: center; background: #f8fafc; border-radius: 8px; border: 2px dashed #e2e8f0;">
                                <i class="fa-solid fa-images" style="font-size: 48px; color: #cbd5e1; margin-bottom: 12px;"></i>
                                <p style="color: #64748b; margin: 0;">Aucun template disponible pour le moment</p>
                                <small style="color: #94a3b8;">Uploadez votre image personnalisée ci-dessus</small>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Position du logo -->
                    <div style="margin-top: 16px;">
                        <label class="form-label">Position du logo</label>
                        <select id="logoPosition" class="form-input">
                            <option value="left">Gauche</option>
                            <option value="center">Centre</option>
                            <option value="right">Droite</option>
                        </select>
                    </div>
                    
                    <!-- Taille du titre -->
                    <div style="margin-top: 16px;">
                        <label class="form-label">Taille du titre</label>
                        <input type="range" id="titleSize" min="32" max="64" value="48" class="form-input">
                        <span id="titleSizeValue">48px</span>
                    </div>
                    
                    <!-- Overlay sombre -->
                    <div style="margin-top: 16px;">
                        <label style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" id="overlayToggle" checked>
                            Ajouter un overlay sombre (améliore la lisibilité)
                        </label>
                    </div>
                    
                    <!-- Style de mise en page -->
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #e2e8f0;">
                        <label class="form-label">📐 Style de mise en page</label>
                        <select id="layoutStyle" name="layout_style" class="form-input">
                            <option value="default">Par défaut (Logo + Texte)</option>
                            <option value="centered">Centré (Tout au centre)</option>
                            <option value="split">Divisé (Logo à gauche, Texte à droite)</option>
                            <option value="minimal">Minimaliste (Titre + CTA uniquement)</option>
                        </select>
                    </div>
                    
                    <!-- Position du texte -->
                    <div style="margin-top: 16px;">
                        <label class="form-label">📍 Position du contenu</label>
                        <select id="contentPosition" class="form-input">
                            <option value="left">À gauche</option>
                            <option value="center">Au centre</option>
                            <option value="right">À droite</option>
                        </select>
                    </div>
                    
                    <!-- Position du contenu (centré, gauche, droite) -->
                    <div style="margin-top: 16px;">
                        <label class="form-label">📍 Alignement du contenu texte</label>
                        <select id="contentPosition" class="form-input">
                            <option value="left" selected>Aligné à gauche</option>
                            <option value="center">Centré</option>
                            <option value="right">Aligné à droite</option>
                        </select>
                        <span class="form-hint">Position du titre et de la description sur le slide</span>
                    </div>
                    
                    <!-- Badges/Icônes (optionnel) -->
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #e2e8f0;">
                        <label class="form-label">🎯 Badges promotionnels (optionnel)</label>
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-bottom: 12px;">
                            <label style="display: flex; align-items: center; gap: 8px; padding: 8px; background: #f8fafc; border-radius: 6px; cursor: pointer;">
                                <input type="checkbox" class="badge-checkbox" value="new" data-label="Nouveau" data-icon="✨">
                                <span style="font-size: 13px;">✨ Nouveau</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; padding: 8px; background: #f8fafc; border-radius: 6px; cursor: pointer;">
                                <input type="checkbox" class="badge-checkbox" value="promo" data-label="Promo -20%" data-icon="🔥">
                                <span style="font-size: 13px;">🔥 Promo -20%</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; padding: 8px; background: #f8fafc; border-radius: 6px; cursor: pointer;">
                                <input type="checkbox" class="badge-checkbox" value="verified" data-label="Vérifié" data-icon="✓">
                                <span style="font-size: 13px;">✓ Vérifié</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; padding: 8px; background: #f8fafc; border-radius: 6px; cursor: pointer;">
                                <input type="checkbox" class="badge-checkbox" value="delivery" data-label="Livraison" data-icon="🚚">
                                <span style="font-size: 13px;">🚚 Livraison</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Images circulaires (optionnel) -->
                    <div style="margin-top: 16px;">
                        <label class="form-label">🖼️ Images décoratives (optionnel)</label>
                        <input type="file" name="decorative_images[]" id="decorativeImages" accept="image/*" multiple class="form-input">
                        <span class="form-hint" style="display: block; margin-top: 4px;">Max 3 images circulaires (produits, équipe, etc.)</span>
                        <div id="decorativeImagesPreview" style="display: flex; gap: 8px; margin-top: 8px; flex-wrap: wrap;"></div>
                    </div>
                    
                    <!-- Champs cachés pour la config -->
                    <input type="hidden" name="background_type" id="backgroundType" value="color">
                    <input type="hidden" name="background_value" id="backgroundValue" value="#2563EB">
                    <input type="hidden" name="slide_config" id="slideConfig">
                    <input type="hidden" name="icons" id="iconsData" value="[]">
                    <input type="hidden" name="badges" id="badgesData" value="[]">
                </div>
                
                <!-- Durée et Prix -->
                <div style="margin-bottom: 24px;">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-calendar-alt"></i> Durée de diffusion <span class="required">*</span>
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px;">
                        @foreach($prices as $price)
                            <label class="price-card">
                                <input type="radio" name="duration_days" value="{{ $price->duration_days }}" 
                                       required style="display: none;" class="price-radio">
                                <div class="duration">{{ $price->duration_label }}</div>
                                <div class="price">{{ $price->formatted_price }}</div>
                                <small style="color: #64748b;">{{ $price->description }}</small>
                            </label>
                        @endforeach
                    </div>
                    @error('duration_days')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                
                <!-- Preuve de paiement -->
                <div style="margin-bottom: 24px;">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-receipt"></i> Preuve de paiement <span class="required">*</span>
                    </h3>
                    
                    <div style="background: #f8fafc; padding: 16px; border-radius: 8px; border: 2px dashed #cbd5e1;">
                        <input type="file" name="payment_proof" id="paymentProofEditorInput" class="form-input" accept="image/*" required>
                        <small style="color: #64748b; font-size: 12px; display: block; margin-top: 8px;">
                            📸 Capture d'écran du paiement mobile money
                        </small>
                        
                        <div id="paymentProofEditorPreview" style="margin-top: 12px; display: none;">
                            <img id="paymentProofEditorImg" style="max-width: 300px; max-height: 200px; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                            <p id="paymentProofEditorInfo" style="font-size: 12px; color: #10b981; margin-top: 6px; font-weight: 500;"></p>
                        </div>
                    </div>
                    
                    @error('payment_proof')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                
                <!-- Bouton Submit -->
                <button type="submit" style="width: 100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 18px; border: none; border-radius: 12px; font-size: 18px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4); transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 12px;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(102, 126, 234, 0.5)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(102, 126, 234, 0.4)';">
                    <i class="fa-solid fa-wand-magic-sparkles" style="font-size: 20px;"></i>
                    <span>Créer et soumettre ma publicité</span>
                </button>
                <p style="margin-top: 12px; font-size: 13px; color: #64748b; text-align: center;">
                    <i class="fa-solid fa-info-circle"></i> Votre slide sera généré puis vérifié avant publication
                </p>
            </div>
            
            <!-- Section Droite : Prévisualisation -->
            <div class="preview-section">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                    <i class="fa-solid fa-eye"></i> Prévisualisation du Slide
                </h3>
                <p style="color: #64748b; font-size: 12px; margin-bottom: 16px;">
                    Le slide généré mesurera 1920x280 pixels
                </p>
                <canvas id="slide-canvas" width="1920" height="280"></canvas>
                
                <div style="margin-top: 16px; padding: 12px; background: #f8fafc; border-radius: 6px; border-left: 3px solid #3b82f6;">
                    <small style="color: #64748b; display: flex; align-items: start; gap: 8px;">
                        <i class="fa-solid fa-info-circle" style="margin-top: 2px;"></i>
                        <span>Le slide final sera généré automatiquement après validation par l'administration</span>
                    </small>
                </div>
            </div>
        </div>
    </div>
    </div> <!-- Fin editorModeForm -->
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ========== GESTION DU CHOIX DE MODE ==========
    const uploadModeForm = document.getElementById('uploadModeForm');
    const editorModeForm = document.getElementById('editorModeForm');
    const modeCards = document.querySelectorAll('.creation-mode-card');
    
    modeCards.forEach(card => {
        card.addEventListener('click', function() {
            const mode = this.dataset.mode;
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            
            // Mise à jour visuelle des cartes
            modeCards.forEach(c => {
                const div = c.querySelector('div');
                div.style.border = '3px solid transparent';
            });
            this.querySelector('div').style.border = '3px solid #10b981';
            
            // Affichage/masquage des formulaires
            if (mode === 'upload') {
                editorModeForm.style.display = 'none';
                uploadModeForm.style.display = 'block';
                
                // Rendre les champs du mode upload requis et actifs
                if (document.getElementById('titleUploadInput')) {
                    document.getElementById('titleUploadInput').required = true;
                    document.getElementById('titleUploadInput').disabled = false;
                }
                if (document.getElementById('readySlideInput')) {
                    document.getElementById('readySlideInput').required = true;
                    document.getElementById('readySlideInput').disabled = false;
                }
                if (document.getElementById('durationUploadSelect')) {
                    document.getElementById('durationUploadSelect').required = true;
                    document.getElementById('durationUploadSelect').disabled = false;
                }
                if (document.getElementById('paymentProofUploadInput')) {
                    document.getElementById('paymentProofUploadInput').required = true;
                    document.getElementById('paymentProofUploadInput').disabled = false;
                }
                
                // Retirer required des champs éditeur (pour éviter "invalid form control not focusable")
                if (document.getElementById('titleInput')) document.getElementById('titleInput').required = false;
                if (document.getElementById('descriptionInput')) document.getElementById('descriptionInput').required = false;
                if (document.getElementById('paymentProofEditorInput')) document.getElementById('paymentProofEditorInput').required = false;
                
                // Désactiver tous les champs cachés du mode éditeur
                const editorInputs = editorModeForm.querySelectorAll('input, select, textarea');
                editorInputs.forEach(input => {
                    input.disabled = true;
                });
                
            } else {
                editorModeForm.style.display = 'block';
                uploadModeForm.style.display = 'none';
                
                // Rendre les champs éditeur requis
                if (document.getElementById('titleInput')) document.getElementById('titleInput').required = true;
                if (document.getElementById('descriptionInput')) document.getElementById('descriptionInput').required = true;
                if (document.getElementById('paymentProofEditorInput')) document.getElementById('paymentProofEditorInput').required = true;
                
                // Retirer required des champs upload
                if (document.getElementById('titleUploadInput')) document.getElementById('titleUploadInput').required = false;
                if (document.getElementById('readySlideInput')) document.getElementById('readySlideInput').required = false;
                if (document.getElementById('paymentProofUploadInput')) document.getElementById('paymentProofUploadInput').required = false;
                
                // Réactiver tous les champs du mode éditeur
                const editorInputs = editorModeForm.querySelectorAll('input, select, textarea');
                editorInputs.forEach(input => {
                    input.disabled = false;
                });
                
                // Désactiver tous les champs cachés du mode upload
                const uploadInputs = uploadModeForm.querySelectorAll('input, select, textarea');
                uploadInputs.forEach(input => {
                    input.disabled = true;
                });
            }
        });
    });
    
    // ========== INITIALISATION : Désactiver le formulaire upload par défaut ==========
    // Au chargement, on est en mode éditeur, donc on désactive le mode upload
    const uploadInputsInit = uploadModeForm.querySelectorAll('input, select, textarea');
    uploadInputsInit.forEach(input => {
        input.disabled = true;
    });
    
    // ========== GESTION UPLOAD SLIDE PRÊT ==========
    const readySlideInput = document.getElementById('readySlideInput');
    const readySlidePreview = document.getElementById('readySlidePreview');
    const readySlideImg = document.getElementById('readySlideImg');
    const readySlideInfo = document.getElementById('readySlideInfo');
    const removeReadySlide = document.getElementById('removeReadySlide');
    
    if (readySlideInput) {
        readySlideInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Vérifier le type
                if (!file.type.match('image/(png|jpeg|jpg)')) {
                    alert('❌ Format invalide ! Utilisez PNG ou JPG.');
                    this.value = '';
                    return;
                }
                
                // Vérifier la taille (10MB max)
                if (file.size > 10 * 1024 * 1024) {
                    alert('❌ Fichier trop volumineux ! Maximum 10 MB.');
                    this.value = '';
                    return;
                }
                
                // Charger et redimensionner l'image automatiquement à 1920x280
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = new Image();
                    img.onload = function() {
                        // Créer un canvas pour redimensionner
                        const canvas = document.createElement('canvas');
                        canvas.width = 1920;
                        canvas.height = 280;
                        const ctx = canvas.getContext('2d');
                        
                        // Dessiner l'image redimensionnée
                        ctx.drawImage(img, 0, 0, 1920, 280);
                        
                        // Stocker l'image redimensionnée en base64 dans un champ caché
                        const resizedBase64 = canvas.toDataURL('image/png', 0.95);
                        document.getElementById('readySlideResized').value = resizedBase64;
                        
                        // Afficher la prévisualisation
                        if (readySlideImg && readySlideInfo && readySlidePreview) {
                            readySlideImg.src = resizedBase64;
                            
                            // Calculer la taille approximative du fichier redimensionné
                            const resizedSize = Math.round((resizedBase64.length * 3) / 4 / 1024);
                            
                            if (img.width !== 1920 || img.height !== 280) {
                                readySlideInfo.innerHTML = `✅ ${file.name} - Redimensionné de ${img.width}x${img.height}px → <strong>1920x280px</strong> (~${resizedSize} KB)`;
                                readySlideInfo.style.color = '#10b981';
                            } else {
                                readySlideInfo.textContent = `✅ ${file.name} - 1920x280px (~${resizedSize} KB)`;
                                readySlideInfo.style.color = '#10b981';
                            }
                            
                            readySlidePreview.style.display = 'block';
                        }
                    };
                    img.src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
        
        if (removeReadySlide) {
            removeReadySlide.addEventListener('click', function() {
                readySlideInput.value = '';
                document.getElementById('readySlideResized').value = '';
                if (readySlidePreview) {
                    readySlidePreview.style.display = 'none';
                }
            });
        }
    }
    
    // ========== PRÉVISUALISATION PREUVE DE PAIEMENT (MODE UPLOAD) ==========
    const paymentProofInput = document.getElementById('paymentProofUploadInput');
    const paymentProofPreview = document.getElementById('paymentProofPreview');
    const paymentProofImg = document.getElementById('paymentProofImg');
    const paymentProofInfo = document.getElementById('paymentProofInfo');
    
    if (paymentProofInput) {
        paymentProofInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Vérifier le type
                if (!file.type.match('image/')) {
                    alert('❌ Format invalide ! Utilisez une image.');
                    this.value = '';
                    return;
                }
                
                // Vérifier la taille (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    alert('❌ Fichier trop volumineux ! Maximum 5 MB.');
                    this.value = '';
                    return;
                }
                
                // Afficher la prévisualisation
                const reader = new FileReader();
                reader.onload = function(event) {
                    if (paymentProofImg && paymentProofInfo && paymentProofPreview) {
                        paymentProofImg.src = event.target.result;
                        paymentProofInfo.textContent = `✅ ${file.name} (${(file.size / 1024).toFixed(2)} KB)`;
                        paymentProofPreview.style.display = 'block';
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // ========== PRÉVISUALISATION PREUVE DE PAIEMENT (MODE ÉDITEUR) ==========
    const paymentProofEditorInput = document.getElementById('paymentProofEditorInput');
    const paymentProofEditorPreview = document.getElementById('paymentProofEditorPreview');
    const paymentProofEditorImg = document.getElementById('paymentProofEditorImg');
    const paymentProofEditorInfo = document.getElementById('paymentProofEditorInfo');
    
    if (paymentProofEditorInput) {
        paymentProofEditorInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Vérifier le type
                if (!file.type.match('image/')) {
                    alert('❌ Format invalide ! Utilisez une image.');
                    this.value = '';
                    return;
                }
                
                // Vérifier la taille (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    alert('❌ Fichier trop volumineux ! Maximum 5 MB.');
                    this.value = '';
                    return;
                }
                
                // Afficher la prévisualisation
                const reader = new FileReader();
                reader.onload = function(event) {
                    if (paymentProofEditorImg && paymentProofEditorInfo && paymentProofEditorPreview) {
                        paymentProofEditorImg.src = event.target.result;
                        paymentProofEditorInfo.textContent = `✅ ${file.name} (${(file.size / 1024).toFixed(2)} KB)`;
                        paymentProofEditorPreview.style.display = 'block';
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // ========== CODE DU CANVAS (MODE ÉDITEUR) ==========
    const canvas = document.getElementById('slide-canvas');
    const ctx = canvas.getContext('2d');
    
    
    let config = {
        backgroundType: 'color',
        backgroundValue: '#2563EB',
        backgroundImage: null,
        gradientColors: ['#2563EB', '#7C3AED'],
        title: '',
        description: '',
        logoPosition: 'left',
        titleSize: 48,
        titleColor: '#ffffff',
        titleFont: 'Arial',
        titleBold: true,
        titleItalic: false,
        descSize: 24,
        descColor: '#ffffff',
        descFormat: 'paragraph',
        overlay: true,
        logoImage: null,
        layoutStyle: 'default',
        contentPosition: 'left',
        badges: [],
        decorativeImages: []
    };
    
    // Gestion des onglets
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.addEventListener('click', function() {
            console.log('=== CHANGEMENT ONGLET ===');
            console.log('Nouvel onglet:', this.dataset.tab);
            
            document.querySelectorAll('.tab-button').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.style.display = 'none');
            
            this.classList.add('active');
            const tab = this.dataset.tab;
            document.getElementById('tab-' + tab).style.display = 'block';
            
            config.backgroundType = tab;
            document.getElementById('backgroundType').value = tab;
            
            // Sélectionner automatiquement le premier élément de l'onglet
            if (tab === 'color') {
                const firstColor = document.querySelector('.color-swatch');
                if (firstColor) {
                    document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('active'));
                    firstColor.classList.add('active');
                    config.backgroundValue = firstColor.dataset.value;
                    config.backgroundImage = null;
                    config.gradientColors = null;
                    document.getElementById('backgroundValue').value = firstColor.dataset.value;
                    console.log('→ Sélectionné couleur:', config.backgroundValue);
                }
            } else if (tab === 'gradient') {
                const firstGradient = document.querySelector('.gradient-swatch');
                if (firstGradient) {
                    document.querySelectorAll('.gradient-swatch').forEach(s => s.classList.remove('active'));
                    firstGradient.classList.add('active');
                    config.backgroundValue = firstGradient.dataset.value;
                    config.gradientColors = firstGradient.dataset.colors ? JSON.parse(firstGradient.dataset.colors) : ['#2563EB', '#7C3AED'];
                    config.backgroundImage = null;
                    document.getElementById('backgroundValue').value = firstGradient.dataset.value;
                    console.log('→ Sélectionné dégradé:', config.gradientColors);
                }
            } else if (tab === 'template') {
                // Mode template/image : ne rien initialiser
                // L'utilisateur peut soit uploader une image, soit choisir un template
                // Conserver l'image si déjà uploadée
                if (config.backgroundValue !== 'custom' || !config.backgroundImage) {
                    // Désélectionner tous les templates
                    document.querySelectorAll('.template-item').forEach(t => t.classList.remove('active'));
                    if (!config.backgroundImage) {
                        config.backgroundValue = '';
                        config.backgroundImage = null;
                    }
                }
                config.gradientColors = null;
                console.log('→ Mode template/image (attente sélection ou upload)');
            }
            
            renderCanvas();
        });
    });
    
    // Gestion des couleurs
    document.querySelectorAll('.color-swatch').forEach(swatch => {
        swatch.addEventListener('click', function() {
            document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('active'));
            this.classList.add('active');
            
            const color = this.dataset.value;
            config.backgroundType = 'color';
            config.backgroundValue = color;
            // NE PAS effacer backgroundImage - conservé pour référence
            document.getElementById('backgroundType').value = 'color';
            document.getElementById('backgroundValue').value = color;
            renderCanvas();
        });
    });
    
    // Gestion des dégradés
    document.querySelectorAll('.gradient-swatch').forEach(swatch => {
        swatch.addEventListener('click', function() {
            document.querySelectorAll('.gradient-swatch').forEach(s => s.classList.remove('active'));
            this.classList.add('active');
            
            const gradientCss = this.dataset.value;
            config.backgroundType = 'gradient';
            config.backgroundValue = gradientCss;
            config.gradientColors = this.dataset.colors ? JSON.parse(this.dataset.colors) : ['#2563EB', '#7C3AED'];
            // NE PAS effacer backgroundImage - conservé pour référence
            document.getElementById('backgroundType').value = 'gradient';
            document.getElementById('backgroundValue').value = gradientCss;
            renderCanvas();
        });
    });
    
    // Gestion de l'image personnalisée
    const coverInputElement = document.getElementById('coverInput');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    const imagePreview = document.getElementById('imagePreview');
    const removeImageBtn = document.getElementById('removeImageBtn');
    
    if (coverInputElement) {
        coverInputElement.addEventListener('change', function(e) {
            console.log('=== IMAGE PERSO SÉLECTIONNÉE ===');
            const file = e.target.files[0];
            if (file) {
                console.log('Fichier:', file.name, 'Taille:', (file.size / 1024).toFixed(2), 'KB');
                
                const reader = new FileReader();
                reader.onload = function(event) {
                    console.log('Fichier chargé, création de l\'image...');
                    const img = new Image();
                    img.onload = function() {
                        console.log('✅ Image chargée:', img.width, 'x', img.height);
                        console.log('   naturalWidth:', img.naturalWidth, 'naturalHeight:', img.naturalHeight);
                        console.log('   complete:', img.complete);
                        
                        config.backgroundType = 'image';
                        config.backgroundImage = img;
                        config.backgroundValue = 'custom';
                        document.getElementById('backgroundType').value = 'image';
                        document.getElementById('backgroundValue').value = 'custom';
                        
                        // Afficher le preview
                        imagePreview.src = event.target.result;
                        imagePreviewContainer.style.display = 'block';
                        
                        console.log('📦 Config mise à jour:');
                        console.log('   backgroundType:', config.backgroundType);
                        console.log('   backgroundValue:', config.backgroundValue);
                        console.log('   backgroundImage:', config.backgroundImage ? 'SET' : 'NULL');
                        console.log('🎨 Appel renderCanvas() dans 100ms pour assurer le chargement...');
                        
                        // Petit délai pour s'assurer que l'image est bien dans le DOM
                        setTimeout(function() {
                            renderCanvas();
                            console.log('✅ Canvas rendu!');
                        }, 100);
                    };
                    img.onerror = function() {
                        console.error('❌ Erreur lors du chargement de l\'image');
                        alert('Erreur lors du chargement de l\'image. Veuillez réessayer.');
                    };
                    img.src = event.target.result;
                    console.log('📝 Data URL assignée à img.src (longueur:', event.target.result.length, 'caractères)');
                };
                reader.onerror = function() {
                    console.error('❌ Erreur lors de la lecture du fichier');
                    alert('Erreur lors de la lecture du fichier. Veuillez réessayer.');
                };
                reader.readAsDataURL(file);
            } else {
                console.log('⚠️ Aucun fichier sélectionné');
            }
        });
        
        // Bouton pour supprimer l'image
        if (removeImageBtn) {
            removeImageBtn.addEventListener('click', function() {
                console.log('=== SUPPRESSION IMAGE PERSO ===');
                config.backgroundImage = null;
                config.backgroundValue = '';
                coverInputElement.value = '';
                imagePreviewContainer.style.display = 'none';
                document.getElementById('backgroundType').value = 'image';
                document.getElementById('backgroundValue').value = '';
                renderCanvas();
                console.log('✓ Image supprimée');
            });
        }
        
        console.log('✓ Événement Image Perso attaché avec succès');
    } else {
        console.error('✗ Élément coverInput non trouvé!');
    }
    
    // Gestion des templates
    document.querySelectorAll('.template-item').forEach(item => {
        item.addEventListener('click', function() {
            document.querySelectorAll('.template-item').forEach(i => i.classList.remove('active'));
            this.classList.add('active');
            
            const templatePath = this.dataset.value;
            const img = new Image();
            img.crossOrigin = 'anonymous'; // Permet le chargement depuis Unsplash
            img.onload = function() {
                config.backgroundType = 'template';
                config.backgroundImage = img;
                config.backgroundValue = templatePath;
                document.getElementById('backgroundType').value = 'template';
                document.getElementById('backgroundValue').value = templatePath;
                renderCanvas();
            };
            img.onerror = function() {
                console.error('Erreur chargement template:', templatePath);
                alert('Impossible de charger ce template. Veuillez réessayer.');
            };
            // Vérifier si c'est une URL ou un chemin local
            if (templatePath.startsWith('http://') || templatePath.startsWith('https://')) {
                img.src = templatePath; // URL externe
            } else {
                img.src = '{{ asset("") }}' + templatePath; // Chemin local
            }
        });
    });
    
    // Gestion du texte
    document.getElementById('titleInput').addEventListener('input', function() {
        config.title = this.value;
        renderCanvas();
    });
    
    // Gestion de la description
    document.getElementById('descriptionInput').addEventListener('input', function() {
        config.description = this.value;
        renderCanvas();
    });
    
    // Position logo
    const logoPositionEl = document.getElementById('logoPosition');
    if (logoPositionEl) {
        logoPositionEl.addEventListener('change', function() {
            config.logoPosition = this.value;
            renderCanvas();
        });
    }
    
    // Taille titre
    const titleSizeEl = document.getElementById('titleSize');
    if (titleSizeEl) {
        titleSizeEl.addEventListener('change', function() {
            config.titleSize = parseInt(this.value);
            renderCanvas();
        });
    }
    
    // Couleur titre
    const titleColorEl = document.getElementById('titleColor');
    if (titleColorEl) {
        titleColorEl.addEventListener('input', function() {
            config.titleColor = this.value;
            renderCanvas();
        });
    }
    
    // Anciens contrôles de description (désactivés)
    /*
    document.getElementById('descSize').addEventListener('change', function() {
        config.descSize = parseInt(this.value);
        renderCanvas();
    });
    
    document.getElementById('descColor').addEventListener('input', function() {
        config.descColor = this.value;
        renderCanvas();
    });
    
    document.getElementById('descFormat').addEventListener('change', function() {
        config.descFormat = this.value;
        renderCanvas();
    });
    */
    
    // Overlay
    const overlayToggleEl = document.getElementById('overlayToggle');
    if (overlayToggleEl) {
        overlayToggleEl.addEventListener('change', function() {
            config.overlay = this.checked;
            renderCanvas();
        });
    }
    
    // Logo upload
    const logoInputEl = document.getElementById('logoInput');
    if (logoInputEl) {
        logoInputEl.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = new Image();
                    img.onload = function() {
                        config.logoImage = img;
                        renderCanvas();
                    };
                    img.src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Style de mise en page
    const layoutStyleEl = document.getElementById('layoutStyle');
    if (layoutStyleEl) {
        layoutStyleEl.addEventListener('change', function() {
            config.layoutStyle = this.value;
            renderCanvas();
        });
    }
    
    // Position du contenu
    const contentPositionEl = document.getElementById('contentPosition');
    if (contentPositionEl) {
        contentPositionEl.addEventListener('change', function() {
            config.contentPosition = this.value;
            renderCanvas();
        });
    }
    
    // Gestion des badges
    document.querySelectorAll('.badge-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            config.badges = Array.from(document.querySelectorAll('.badge-checkbox:checked'))
                .map(cb => ({
                    value: cb.value,
                    label: cb.dataset.label,
                    icon: cb.dataset.icon
                }));
            document.getElementById('badgesData').value = JSON.stringify(config.badges);
            renderCanvas();
        });
    });
    
    // Gestion des images décoratives
    const decorativeImagesEl = document.getElementById('decorativeImages');
    if (decorativeImagesEl) {
        decorativeImagesEl.addEventListener('change', function(e) {
            const maxSize = 2 * 1024 * 1024; // 2 MB en bytes
            const maxFiles = 3;
            
            // Filtrer les fichiers valides (taille < 2MB)
            const validFiles = Array.from(e.target.files).filter(file => {
                if (file.size > maxSize) {
                alert(`❌ L'image "${file.name}" est trop volumineuse (${(file.size / 1024 / 1024).toFixed(2)} MB). Maximum 2 MB.`);
                return false;
            }
            return true;
        }).slice(0, maxFiles); // Max 3 images
        
        const previewContainer = document.getElementById('decorativeImagesPreview');
        previewContainer.innerHTML = '';
        config.decorativeImages = [];
        
        // Réinitialiser l'input si pas de fichiers valides
        if (validFiles.length === 0) {
            e.target.value = '';
            return;
        }
        
        // Si plus de 3 fichiers sélectionnés, afficher un message
        if (e.target.files.length > maxFiles) {
            alert(`⚠️ Maximum ${maxFiles} images. Les ${maxFiles} premières images valides seront utilisées.`);
        }
        
        validFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(event) {
                const img = new Image();
                img.onload = function() {
                    config.decorativeImages.push(img);
                    
                    // Créer une prévisualisation
                    const preview = document.createElement('div');
                    preview.style.cssText = 'width: 60px; height: 60px; border-radius: 50%; overflow: hidden; border: 2px solid #e2e8f0; position: relative;';
                    preview.innerHTML = `
                        <img src="${event.target.result}" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; bottom: 0; right: 0; background: #10b981; color: white; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px;">✓</div>
                    `;
                    previewContainer.appendChild(preview);
                    
                    if (config.decorativeImages.length === validFiles.length) {
                        renderCanvas();
                    }
                };
                img.src = event.target.result;
            };
            reader.readAsDataURL(file);
        });
        });
    }
    
    // Gestion des prix
    document.querySelectorAll('.price-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.price-card').forEach(card => card.classList.remove('selected'));
            this.closest('.price-card').classList.add('selected');
        });
    });
    
    // Render canvas
    function renderCanvas() {
        console.log('=== RENDER CANVAS ===');
        console.log('Layout:', config.layoutStyle, 'Position:', config.contentPosition);
        console.log('Background Type:', config.backgroundType);
        console.log('Background Value:', config.backgroundValue);
        console.log('Background Image:', config.backgroundImage ? 'Chargée (' + config.backgroundImage.width + 'x' + config.backgroundImage.height + ')' : 'null');
        
        // TEST DIAGNOSTIC FORCÉ
        console.log('🔍 TEST CONDITIONS:');
        console.log('  - backgroundType === "image"?', config.backgroundType === 'image');
        console.log('  - backgroundType === "template"?', config.backgroundType === 'template');
        console.log('  - backgroundImage existe?', !!config.backgroundImage);
        console.log('  - backgroundImage complete?', config.backgroundImage ? config.backgroundImage.complete : 'N/A');
        
        // Clear
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        // Background selon le type
        if (config.backgroundType === 'color' && config.backgroundValue) {
            console.log('→ Rendu couleur unie:', config.backgroundValue);
            ctx.fillStyle = config.backgroundValue;
            ctx.fillRect(0, 0, canvas.width, canvas.height);
        } else if (config.backgroundType === 'gradient' && config.gradientColors && config.gradientColors.length >= 2) {
            console.log('→ Rendu dégradé:', config.gradientColors);
            const gradient = ctx.createLinearGradient(0, 0, canvas.width, 0);
            gradient.addColorStop(0, config.gradientColors[0]);
            gradient.addColorStop(1, config.gradientColors[1]);
            ctx.fillStyle = gradient;
            ctx.fillRect(0, 0, canvas.width, canvas.height);
        } else if ((config.backgroundType === 'image' || config.backgroundType === 'template') && config.backgroundImage) {
            console.log('✅ CONDITION IMAGE VRAIE - Tentative de dessin...');
            console.log('  Image src:', config.backgroundImage.src ? config.backgroundImage.src.substring(0, 100) + '...' : 'NO SRC');
            console.log('  Image naturalWidth:', config.backgroundImage.naturalWidth);
            console.log('  Image naturalHeight:', config.backgroundImage.naturalHeight);
            try {
                ctx.drawImage(config.backgroundImage, 0, 0, canvas.width, canvas.height);
                console.log('✅ Image dessinée avec succès sur le canvas!');
            } catch(e) {
                console.error('❌ ERREUR drawImage:', e.message);
                console.error('   Stack:', e.stack);
                ctx.fillStyle = '#64748b';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
            }
        } else {
            console.log('⚠️ Aucune condition remplie, rendu gris par défaut');
            console.log('  Raisons possibles:');
            if (!config.backgroundImage) console.log('    → backgroundImage est null/undefined');
            if (config.backgroundType !== 'image' && config.backgroundType !== 'template') console.log('    → backgroundType incorrect:', config.backgroundType);
            ctx.fillStyle = '#94a3b8';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
        }
        
        // Overlay
        if (config.overlay) {
            ctx.fillStyle = 'rgba(0, 0, 0, 0.4)';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
        }
        
        // Rendu selon le layout
        switch(config.layoutStyle) {
            case 'centered':
                renderCenteredLayout();
                break;
            case 'split':
                renderSplitLayout();
                break;
            case 'minimal':
                renderMinimalLayout();
                break;
            default:
                renderDefaultLayout();
        }
        
        // Badges promotionnels
        renderBadges();
        
        // Images décoratives circulaires
        renderDecorativeImages();
        
        // Badge "Publicité" (toujours en haut à gauche)
        ctx.fillStyle = 'rgba(255, 255, 255, 0.2)';
        ctx.fillRect(20, 20, 120, 30);
        ctx.fillStyle = '#ffffff';
        ctx.font = '12px Arial';
        ctx.textBaseline = 'middle';
        ctx.fillText('💼 Publicité', 30, 35);
        
        // Sauvegarder la config
        document.getElementById('slideConfig').value = JSON.stringify({
            backgroundType: config.backgroundType,
            backgroundValue: config.backgroundValue,
            logoPosition: config.logoPosition,
            titleSize: config.titleSize,
            titleColor: config.titleColor,
            descSize: config.descSize,
            descColor: config.descColor,
            descFormat: config.descFormat,
            overlay: config.overlay,
            layoutStyle: config.layoutStyle,
            contentPosition: config.contentPosition
        });
    }
    
    // Layout par défaut (Logo + Texte)
    function renderDefaultLayout() {
        // Logo
        if (config.logoImage) {
            const maxLogoHeight = 180;
            const logoRatio = config.logoImage.width / config.logoImage.height;
            const logoHeight = maxLogoHeight;
            const logoWidth = logoHeight * logoRatio;
            
            let logoX = 60;
            if (config.logoPosition === 'center') {
                logoX = (canvas.width / 2) - (logoWidth / 2);
            } else if (config.logoPosition === 'right') {
                logoX = canvas.width - logoWidth - 60;
            }
            
            const logoY = (canvas.height - logoHeight) / 2;
            ctx.drawImage(config.logoImage, logoX, logoY, logoWidth, logoHeight);
        }
        
        // Texte avec couleurs personnalisées
        let textStartX = (config.logoPosition === 'left' && config.logoImage) ? 280 : 60;
        
        // Gérer l'alignement du contenu
        let textAlign = 'left';
        if (config.contentPosition === 'center') {
            textStartX = canvas.width / 2;
            textAlign = 'center';
        } else if (config.contentPosition === 'right') {
            textStartX = canvas.width - 60;
            textAlign = 'right';
        }
        
        ctx.textAlign = textAlign;
        
        // Titre
        ctx.fillStyle = config.titleColor || '#ffffff';
        const titleFontStyle = config.titleBold ? 'bold' : 'normal';
        const titleFontFamily = config.titleFont || 'Arial';
        ctx.font = `${titleFontStyle} ${config.titleSize}px ${titleFontFamily}`;
        ctx.textBaseline = 'top';
        
        if (config.titleItalic) {
            ctx.save();
            ctx.transform(1, 0, -0.2, 1, 0, 0); // Effet italique
        }
        
        ctx.fillText(config.title || 'Votre titre ici', textStartX, 80);
        
        if (config.titleItalic) {
            ctx.restore();
        }
        
        // Description
        const descY = 80 + config.titleSize + 20;
        ctx.font = `${config.descSize}px Arial`;
        ctx.fillStyle = config.descColor || 'rgba(255, 255, 255, 0.9)';
        
        const descText = config.description || 'Votre description ici';
        
        if (config.descFormat === 'paragraph') {
            // Paragraphe simple
            ctx.fillText(descText, textStartX, descY);
        } else {
            // Liste à puces
            const lines = descText.split('\n').filter(line => line.trim());
            const lineHeight = config.descSize + 8;
            let bulletIcon = '•';
            
            if (config.descFormat === 'checkmarks') bulletIcon = '✓';
            else if (config.descFormat === 'arrows') bulletIcon = '→';
            
            lines.forEach((line, index) => {
                const y = descY + (index * lineHeight);
                ctx.fillText(`${bulletIcon} ${line.trim()}`, textStartX, y);
            });
        }
        
        // Réinitialiser l'alignement
        ctx.textAlign = 'left';
        
        // CTA Button
        const buttonX = canvas.width - 320;
        const buttonY = canvas.height - 80;
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(buttonX, buttonY, 260, 50);
        ctx.fillStyle = '#2563EB';
        ctx.font = 'bold 18px Arial';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('Nous Contacter', buttonX + 130, buttonY + 25);
        ctx.textAlign = 'left';
    }
    
    // Layout centré
    function renderCenteredLayout() {
        ctx.textAlign = 'center';
        const centerX = canvas.width / 2;
        
        // Logo centré en haut
        if (config.logoImage) {
            const maxLogoHeight = 120;
            const logoRatio = config.logoImage.width / config.logoImage.height;
            const logoHeight = maxLogoHeight;
            const logoWidth = logoHeight * logoRatio;
            const logoX = centerX - (logoWidth / 2);
            ctx.drawImage(config.logoImage, logoX, 40, logoWidth, logoHeight);
        }
        
        // Titre centré
        ctx.fillStyle = '#ffffff';
        ctx.font = `bold ${config.titleSize}px Arial`;
        ctx.textBaseline = 'top';
        ctx.fillText(config.title || 'Votre titre ici', centerX, config.logoImage ? 170 : 80);
        
        // Description centrée
        ctx.font = '20px Arial';
        ctx.fillStyle = 'rgba(255, 255, 255, 0.9)';
        ctx.fillText(config.description || 'Votre description', centerX, config.logoImage ? 220 : 130);
        
        ctx.textAlign = 'left';
    }
    
    // Layout divisé (Split)
    function renderSplitLayout() {
        const midX = canvas.width / 2;
        
        // Logo à gauche
        if (config.logoImage) {
            const maxLogoHeight = 200;
            const logoRatio = config.logoImage.width / config.logoImage.height;
            const logoHeight = maxLogoHeight;
            const logoWidth = logoHeight * logoRatio;
            const logoX = (midX / 2) - (logoWidth / 2);
            const logoY = (canvas.height - logoHeight) / 2;
            ctx.drawImage(config.logoImage, logoX, logoY, logoWidth, logoHeight);
        }
        
        // Texte à droite
        const textX = midX + 60;
        ctx.fillStyle = '#ffffff';
        ctx.font = `bold ${config.titleSize}px Arial`;
        ctx.textBaseline = 'top';
        ctx.fillText(config.title || 'Votre titre ici', textX, 60);
        
        ctx.font = '22px Arial';
        ctx.fillStyle = 'rgba(255, 255, 255, 0.9)';
        ctx.fillText(config.description || 'Votre description', textX, 120);
        
        // CTA
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(textX, canvas.height - 90, 240, 50);
        ctx.fillStyle = '#2563EB';
        ctx.font = 'bold 18px Arial';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('Contactez-nous', textX + 120, canvas.height - 65);
        ctx.textAlign = 'left';
    }
    
    // Layout minimaliste
    function renderMinimalLayout() {
        ctx.textAlign = 'center';
        const centerX = canvas.width / 2;
        const centerY = canvas.height / 2;
        
        // Grand titre au centre
        ctx.fillStyle = '#ffffff';
        ctx.font = `bold ${config.titleSize + 12}px Arial`;
        ctx.textBaseline = 'middle';
        ctx.fillText(config.title || 'Votre titre ici', centerX, centerY - 20);
        
        // CTA en dessous
        const btnY = centerY + 40;
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(centerX - 150, btnY, 300, 60);
        ctx.fillStyle = '#2563EB';
        ctx.font = 'bold 22px Arial';
        ctx.fillText('Découvrir →', centerX, btnY + 30);
        
        ctx.textAlign = 'left';
    }
    
    // Badges promotionnels
    function renderBadges() {
        if (config.badges.length === 0) return;
        
        const badgeY = 70;
        let badgeX = canvas.width - 20;
        
        config.badges.forEach(badge => {
            const badgeText = badge.icon + ' ' + badge.label;
            ctx.font = 'bold 14px Arial';
            const textWidth = ctx.measureText(badgeText).width;
            const badgeWidth = textWidth + 24;
            
            badgeX -= badgeWidth + 12;
            
            // Background du badge
            ctx.fillStyle = 'rgba(239, 68, 68, 0.9)';
            ctx.beginPath();
            ctx.roundRect(badgeX, badgeY, badgeWidth, 32, 16);
            ctx.fill();
            
            // Texte du badge
            ctx.fillStyle = '#ffffff';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(badgeText, badgeX + badgeWidth/2, badgeY + 16);
            ctx.textAlign = 'left';
        });
    }
    
    // Images décoratives circulaires
    function renderDecorativeImages() {
        if (config.decorativeImages.length === 0) return;
        
        const circleSize = 80;
        const spacing = 12;
        const startX = canvas.width - (config.decorativeImages.length * (circleSize + spacing)) - 20;
        const startY = canvas.height - circleSize - 20;
        
        config.decorativeImages.forEach((img, index) => {
            const x = startX + (index * (circleSize + spacing));
            
            // Cercle blanc en fond
            ctx.save();
            ctx.beginPath();
            ctx.arc(x + circleSize/2, startY + circleSize/2, circleSize/2, 0, Math.PI * 2);
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 3;
            ctx.stroke();
            ctx.clip();
            
            // Image dans le cercle
            ctx.drawImage(img, x, startY, circleSize, circleSize);
            ctx.restore();
        });
    }
    
    // Initial render
    renderCanvas();
    
    // Mettre à jour slide_config avant soumission
    const adForm = document.getElementById('adForm');
    if (adForm) {
        adForm.addEventListener('submit', function(e) {
            // Mettre à jour le champ slide_config avec toute la configuration
            const slideConfigInput = document.getElementById('slideConfig');
            if (slideConfigInput) {
                slideConfigInput.value = JSON.stringify(config);
            }
            
            console.log('📤 Soumission du formulaire avec config:', config);
        });
    }
    
    // Sélectionner la première couleur par défaut au chargement
    const firstColorSwatch = document.querySelector('.color-swatch');
    if (firstColorSwatch) {
        firstColorSwatch.classList.add('active');
    }
    
    // Activer le premier onglet par défaut
    const firstTab = document.querySelector('.tab-button');
    if (firstTab) {
        firstTab.classList.add('active');
    }
    
    // Afficher le premier contenu d'onglet
    const firstTabContent = document.getElementById('tab-color');
    if (firstTabContent) {
        firstTabContent.style.display = 'block';
    }
});
</script>
@endsection
