@extends('layouts.vendeur')

@section('title', 'Modifier la Publicité')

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
    
    .tab-buttons { display: flex; gap: 8px; margin-bottom: 16px; }
    .tab-button { padding: 8px 16px; border: 1px solid #e2e8f0; background: white; border-radius: 6px; cursor: pointer; transition: all 0.2s; }
    .tab-button.active { background: #F97316; color: white; border-color: #F97316; }
</style>

<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0;">
            <i class="fa-solid fa-edit" style="color: #F97316;"></i>
            Modifier la Publicité
        </h1>
        <p style="color: #64748b; margin-top: 6px; font-size: 13px;">{{ $advertisement->title }}</p>
    </div>
    <a href="{{ route('vendeur.advertisements.show', $advertisement) }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Retour
    </a>
</div>

@if($advertisement->status === 'rejected')
    <div style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #ef4444;">
        <strong><i class="fa-solid fa-exclamation-circle"></i> Publicité rejetée :</strong>
        <p style="margin: 8px 0 0 0;">{{ $advertisement->rejection_reason }}</p>
    </div>
@endif

<form action="{{ route('vendeur.advertisements.update', $advertisement) }}" method="POST" enctype="multipart/form-data" id="adForm">
    @csrf
    @method('PUT')
    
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
                        <input type="text" name="title" class="form-input" required maxlength="255" 
                               value="{{ old('title', $advertisement->title) }}">
                        @error('title')<span class="error-message">{{ $message }}</span>@enderror
                    </div>
                    
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Description / Slogan <span class="required">*</span></label>
                        <textarea name="description" class="form-input" rows="3" required maxlength="500">{{ old('description', $advertisement->description) }}</textarea>
                        @error('description')<span class="error-message">{{ $message }}</span>@enderror
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label class="form-label">Téléphone <span class="required">*</span></label>
                            <input type="tel" name="phone" class="form-input" required 
                                   value="{{ old('phone', $advertisement->phone) }}">
                            @error('phone')<span class="error-message">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="form-label">WhatsApp</label>
                            <input type="tel" name="whatsapp" class="form-input" 
                                   value="{{ old('whatsapp', $advertisement->whatsapp) }}">
                            @error('whatsapp')<span class="error-message">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    
                    <div style="margin-top: 16px;">
                        <label class="form-label">Site web</label>
                        <input type="url" name="website_url" class="form-input" 
                               value="{{ old('website_url', $advertisement->website_url) }}">
                        @error('website_url')<span class="error-message">{{ $message }}</span>@enderror
                    </div>
                </div>
                
                <!-- Logo -->
                <div style="margin-bottom: 24px;">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-image"></i> Logo
                    </h3>
                    @if($advertisement->logo_path)
                        <div style="margin-bottom: 12px;">
                            <img src="{{ asset('storage/' . $advertisement->logo_path) }}" 
                                 style="max-width: 150px; border: 2px solid #e2e8f0; border-radius: 6px;">
                            <p style="color: #64748b; font-size: 12px; margin-top: 4px;">Logo actuel</p>
                        </div>
                    @endif
                    <input type="file" name="logo" id="logoInput" accept="image/*" class="form-input">
                    <span class="form-hint">Laissez vide pour conserver le logo actuel</span>
                    @error('logo')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                
                <!-- Personnalisation simplifiée pour modification -->
                <div style="margin-bottom: 24px;">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-palette"></i> Configuration du Slide
                    </h3>
                    <p style="color: #64748b; font-size: 13px; margin-bottom: 16px;">
                        La configuration visuelle sera conservée. Vous pouvez uniquement modifier les textes et images.
                    </p>
                    
                    <!-- Champs cachés pour conserver la config -->
                    <input type="hidden" name="background_type" value="{{ $advertisement->background_type }}">
                    <input type="hidden" name="background_value" value="{{ $advertisement->background_value }}">
                    <input type="hidden" name="slide_config" value="{{ json_encode($advertisement->slide_config) }}">
                    <input type="hidden" name="icons" value="{{ json_encode($advertisement->icons) }}">
                    <input type="hidden" name="layout_style" value="{{ $advertisement->layout_style }}">
                </div>
                
                <!-- Note sur la durée -->
                <div style="margin-bottom: 24px; padding: 16px; background: #f8fafc; border-radius: 8px; border-left: 3px solid #3b82f6;">
                    <p style="color: #64748b; font-size: 13px; margin: 0;">
                        <i class="fa-solid fa-info-circle"></i>
                        <strong>Durée et prix :</strong> {{ $advertisement->duration_days }} jour(s) - {{ number_format($advertisement->price_paid, 0, ',', ' ') }} FCFA
                        <br><small>(Non modifiable après création)</small>
                    </p>
                </div>
                
                <!-- Bouton Submit -->
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; font-size: 16px;">
                    <i class="fa-solid fa-save"></i>
                    Enregistrer les modifications
                </button>
            </div>
            
            <!-- Section Droite : Aperçu actuel -->
            <div class="preview-section">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                    <i class="fa-solid fa-eye"></i> Aperçu Actuel
                </h3>
                
                @if($advertisement->generated_slide_path)
                    <div style="border: 2px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
                        <img src="{{ asset('storage/' . $advertisement->generated_slide_path) }}" 
                             style="width: 100%; display: block;">
                    </div>
                    <p style="color: #64748b; font-size: 12px; margin-top: 12px; text-align: center;">
                        Le slide sera régénéré après validation de vos modifications
                    </p>
                @else
                    <div style="padding: 40px 20px; background: #f8fafc; border: 2px dashed #e2e8f0; border-radius: 8px; text-align: center;">
                        <i class="fa-solid fa-image" style="font-size: 48px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                        <p style="color: #64748b; font-size: 13px; margin: 0;">
                            Le slide sera généré après validation
                        </p>
                    </div>
                @endif
                
                <!-- Infos de la publicité -->
                <div style="margin-top: 20px; padding: 16px; background: #f8fafc; border-radius: 8px;">
                    <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 12px; color: #1e293b;">
                        Informations
                    </h4>
                    <div style="display: grid; gap: 8px; font-size: 12px; color: #64748b;">
                        <div><strong>Statut :</strong> 
                            <span style="padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500; 
                                        background: {{ $advertisement->status_badge['bg'] }}; color: {{ $advertisement->status_badge['color'] }};">
                                {{ $advertisement->status_badge['label'] }}
                            </span>
                        </div>
                        <div><strong>Créée le :</strong> {{ $advertisement->created_at->format('d/m/Y à H:i') }}</div>
                        <div><strong>Durée :</strong> {{ $advertisement->duration_days }} jour(s)</div>
                        <div><strong>Prix :</strong> {{ number_format($advertisement->price_paid, 0, ',', ' ') }} FCFA</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
