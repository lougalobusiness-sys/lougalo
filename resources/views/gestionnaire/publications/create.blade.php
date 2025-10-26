@extends('layouts.gestionnaire')

@section('title', 'Nouvelle Publication')

@section('content')
<style>
    .form-container { max-width: 900px; }
    .form-label { display: block; font-weight: 500; color: #334155; margin-bottom: 6px; font-size: 13px; }
    .form-label .required { color: #ef4444; }
    .form-input { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif; }
    .form-hint { color: #64748b; font-size: 11px; margin-top: 4px; display: block; }
    .error-message { color: #dc2626; font-size: 12px; margin-top: 4px; display: block; }
    .card-section { margin-bottom: 20px; padding: 20px; }
    .section-title { font-size: 15px; font-weight: 600; color: #1e293b; margin: 0 0 16px 0; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 8px; }
    .section-title i { color: #6366F1; }
    .form-grid { display: grid; gap: 16px; }
    .form-grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; }
    .checkbox-wrapper { display: flex; align-items: center; gap: 10px; padding: 12px; background: #f9fafb; border-radius: 8px; border: 1px solid #e2e8f0; }
    .checkbox-wrapper input[type="checkbox"] { width: 18px; height: 18px; cursor: pointer; accent-color: #6366F1; }
    .checkbox-wrapper label { margin: 0; cursor: pointer; font-weight: 500; color: #374151; font-size: 13px; }
    .image-upload-zone { border: 2px dashed #e2e8f0; border-radius: 8px; padding: 30px; text-align: center; background: #f8fafc; cursor: pointer; transition: all 0.3s; }
    .image-upload-zone:hover { border-color: #6366F1; background: #f5f3ff; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(99, 102, 241, 0.1); }
    .image-previews { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 12px; margin-top: 16px; }
    .image-preview { position: relative; aspect-ratio: 1; border-radius: 8px; overflow: hidden; border: 2px solid #e2e8f0; }
    .image-preview img { width: 100%; height: 100%; object-fit: cover; }
    .image-preview .remove-btn { position: absolute; top: 4px; right: 4px; background: #ef4444; color: white; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; }
    
    /* Boutons */
    .btn { 
        padding: 12px 24px; 
        border-radius: 8px; 
        font-size: 14px; 
        font-weight: 600; 
        cursor: pointer; 
        border: none; 
        display: inline-flex; 
        align-items: center; 
        gap: 8px; 
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-primary { 
        background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%); 
        color: white; 
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }
    .btn-primary:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    }
    .btn-secondary { 
        background: #f1f5f9; 
        color: #475569; 
        border: 1px solid #e2e8f0;
    }
    .btn-secondary:hover { 
        background: #e2e8f0; 
        color: #1e293b;
    }
    
    /* Cartes tarifaires */
    .tarif-card {
        transition: all 0.3s ease;
    }
    .tarif-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15) !important;
    }
    .tarif-option input[type="radio"]:checked + .tarif-card {
        border-color: #6366F1 !important;
        background: #f5f3ff !important;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2) !important;
    }
    
    /* Cartes forfaits */
    .forfait-card label {
        transition: all 0.3s ease;
    }
    .forfait-card label:hover {
        transform: scale(1.02);
        box-shadow: 0 2px 8px rgba(99, 102, 241, 0.1) !important;
    }
    .forfait-card input[type="radio"]:checked + label {
        border-color: #6366F1 !important;
        background: #f5f3ff !important;
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3) !important;
    }
    
    /* Alert styles */
    .alert-success {
        animation: slideIn 0.3s ease;
    }
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-plus-circle" style="color: #6366F1; font-size: 24px;"></i>
            Nouvelle Publication
        </h1>
        <p style="color: #64748b; margin-top: 6px; font-size: 13px;">Remplissez le formulaire ci-dessous</p>
    </div>
    <a href="{{ route('gestionnaire.publications.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Retour
    </a>
</div>

<form action="{{ route('gestionnaire.publications.store') }}" method="POST" enctype="multipart/form-data" class="form-container">
    @csrf

    {{-- AFFICHAGE DES ERREURS GLOBALES --}}
    @if($errors->any())
        <div style="background: #fee2e2; border-left: 4px solid #ef4444; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <div style="display: flex; align-items: flex-start; gap: 12px;">
                <i class="fa-solid fa-exclamation-circle" style="color: #dc2626; font-size: 24px;"></i>
                <div style="flex: 1;">
                    <h4 style="color: #991b1b; margin: 0 0 8px 0; font-size: 16px; font-weight: 700;">❌ Erreurs de validation</h4>
                    <ul style="margin: 0; padding-left: 20px; color: #991b1b;">
                        @foreach($errors->all() as $error)
                            <li style="margin-bottom: 4px;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fee2e2; border-left: 4px solid #ef4444; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <i class="fa-solid fa-exclamation-circle" style="color: #dc2626; font-size: 24px;"></i>
                <p style="margin: 0; color: #991b1b; font-weight: 600;">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Propriétaire (optionnel) -->
    <div class="card card-section">
        <h3 class="section-title">
            <i class="fa-solid fa-user"></i>
            Propriétaire de la Publication
        </h3>
        <div class="form-grid">
            <div>
                <label class="form-label">Créer pour <span class="form-hint">(Optionnel)</span></label>
                <select name="user_id" id="user_id" class="form-input">
                    <option value="">-- Moi-même (Gestionnaire) --</option>
                    @foreach($vendeurs as $vendeur)
                        <option value="{{ $vendeur->id }}" {{ old('user_id') == $vendeur->id ? 'selected' : '' }}>
                            👤 {{ $vendeur->name }} ({{ $vendeur->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')<span class="error-message">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>

    <!-- Type de Publication et Tarification -->
    <div class="card card-section" id="tarif-section" style="display: none;">
        <h3 class="section-title">
            <i class="fa-solid fa-money-bill"></i>
            Type de Publication
        </h3>
        
        <!-- Message 1ère publication -->
        <div class="alert alert-success" id="first-pub-notice" style="display: none; background: #ecfdf5; border: 1px solid #10b981; padding: 16px; border-radius: 8px; margin-bottom: 16px;">
            <p style="margin: 0; color: #065f46; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-gift" style="font-size: 20px;"></i>
                <strong>Première publication gratuite</strong> - Cette publication sera gratuite et valable 30 jours.
            </p>
        </div>
        
        <!-- Choix Gratuit/Payant -->
        <div id="tarif-choice" style="display: none;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; margin-bottom: 20px;">
                <!-- Option Gratuit -->
                <div class="tarif-option">
                    <input type="radio" name="is_free" value="1" id="free" checked style="display: none;">
                    <label for="free" class="tarif-card" style="display: block; padding: 20px; border: 2px solid #e2e8f0; border-radius: 12px; cursor: pointer; transition: all 0.3s; text-align: center;">
                        <div style="font-size: 40px; margin-bottom: 10px;">🎁</div>
                        <h4 style="font-size: 16px; font-weight: 600; color: #1e293b; margin: 0 0 8px 0;">Publication Gratuite</h4>
                        <p style="color: #64748b; font-size: 13px; margin: 0 0 12px 0;">30 jours de visibilité</p>
                        <div style="font-size: 20px; font-weight: 700; color: #10b981;">0 FCFA</div>
                    </label>
                </div>
                
                <!-- Option Payant -->
                <div class="tarif-option">
                    <input type="radio" name="is_free" value="0" id="paid" style="display: none;">
                    <label for="paid" class="tarif-card" style="display: block; padding: 20px; border: 2px solid #e2e8f0; border-radius: 12px; cursor: pointer; transition: all 0.3s; text-align: center;">
                        <div style="font-size: 40px; margin-bottom: 10px;">💳</div>
                        <h4 style="font-size: 16px; font-weight: 600; color: #1e293b; margin: 0 0 8px 0;">Publication Payante</h4>
                        <p style="color: #64748b; font-size: 13px; margin: 0 0 12px 0;">Le vendeur devra payer</p>
                        <div style="font-size: 14px; font-weight: 600; color: #6366F1;">Choisir forfait</div>
                    </label>
                </div>
            </div>
            
            <!-- Choix du forfait si payant -->
            <div id="forfait-choice" style="display: none;">
                <h4 style="font-size: 15px; font-weight: 600; color: #1e293b; margin-bottom: 16px;">
                    <i class="fa-solid fa-calendar-days"></i> Choisir le forfait
                </h4>
                <div class="forfaits-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px;">
                    @foreach($tarifs as $jours => $forfait)
                    <div class="forfait-card">
                        <input type="radio" name="duration_days" value="{{ $jours }}" id="forfait-{{ $jours }}" style="display: none;">
                        <label for="forfait-{{ $jours }}" style="display: block; padding: 16px; border: 2px solid #e2e8f0; border-radius: 10px; cursor: pointer; transition: all 0.3s; text-align: center;">
                            <div style="font-size: 14px; font-weight: 600; color: #6366F1; margin-bottom: 6px;">{{ $forfait['nom'] }}</div>
                            <div style="font-size: 12px; color: #64748b; margin-bottom: 10px;">{{ $forfait['desc'] }}</div>
                            <div style="font-size: 18px; font-weight: 700; color: #1e293b;">{{ $forfait['prix'] }} <small style="font-size: 12px; font-weight: 400;">FCFA</small></div>
                            @if($jours == 90)
                            <div style="margin-top: 6px; background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%); color: white; font-size: 10px; padding: 3px 8px; border-radius: 12px; display: inline-block;">⭐ PREMIUM</div>
                            @endif
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Informations de base -->
    <div class="card card-section">
        <h3 class="section-title">
            <i class="fa-solid fa-info-circle"></i>
            Informations de Base
        </h3>
        
        <div class="form-grid">
            <!-- Titre -->
            <div>
                <label class="form-label">Titre <span class="required">*</span></label>
                <input type="text" name="title" class="form-input" placeholder="Ex: iPhone 13 Pro Max 256GB" required maxlength="255" value="{{ old('title') }}">
                @error('title')<span class="error-message">{{ $message }}</span>@enderror
                <span class="form-hint">Maximum 255 caractères</span>
            </div>

            <!-- Catégorie -->
            <div>
                <label class="form-label">Catégorie <span class="required">*</span></label>
                <select name="category" id="category" class="form-input" required onchange="updateSubcategories()">
                    <option value="">-- Sélectionnez --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->emoji }} {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <!-- Sous-catégorie -->
            <div id="subcategory-container" style="display: none;">
                <label class="form-label">Type / Détail <span class="required">*</span></label>
                <select name="subcategory" id="subcategory" class="form-input">
                    <option value="">-- Sélectionnez --</option>
                </select>
                @error('subcategory')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <!-- Description -->
            <div>
                <label class="form-label">Description <span class="required">*</span></label>
                <textarea name="description" rows="5" class="form-input" placeholder="Décrivez en détail..." required minlength="50" maxlength="2000">{{ old('description') }}</textarea>
                @error('description')<span class="error-message">{{ $message }}</span>@enderror
                <span class="form-hint">Minimum 50 caractères, maximum 2000</span>
            </div>
        </div>
    </div>

    <!-- Images -->
    <div class="card card-section">
        <h3 class="section-title">
            <i class="fa-solid fa-images"></i>
            Photos (1 à 5 images) <span class="required">*</span>
        </h3>
        
        <label for="images" id="upload-label" class="image-upload-zone" style="display: block; cursor: pointer;">
            <i class="fa-solid fa-cloud-upload" style="font-size: 48px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
            <p style="font-weight: 600; color: #475569; margin-bottom: 4px;">📸 Cliquez ici pour sélectionner vos images</p>
            <p style="font-size: 12px; color: #94a3b8;">JPG, PNG ou WebP • Max 5MB par image • Minimum 1 image requise</p>
        </label>
        <input type="file" id="images" name="images[]" multiple accept="image/jpeg,image/jpg,image/png,image/webp" style="display: none;" onchange="previewImages(event)" required>
        <div id="image-previews" class="image-previews"></div>
        <p id="images-count" style="margin-top: 8px; font-size: 12px; color: #64748b; display: none;">
            <i class="fa-solid fa-check-circle" style="color: #10b981;"></i> 
            <span id="count-text"></span>
        </p>
        @error('images')<span class="error-message">{{ $message }}</span>@enderror
        @error('images.*')<span class="error-message">{{ $message }}</span>@enderror
    </div>

    <!-- Prix et localisation -->
    <div class="card card-section">
        <h3 class="section-title">
            <i class="fa-solid fa-tag"></i>
            Prix et Localisation
        </h3>
        
        <div class="form-grid-2">
            <div>
                <label class="form-label">Prix (FCFA)</label>
                <input type="number" name="price" class="form-input" placeholder="Ex: 50000" min="0" step="100" value="{{ old('price') }}">
                @error('price')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="form-label">Type de prix <span class="required">*</span></label>
                <select name="price_type" class="form-input" required>
                    <option value="fixed" {{ old('price_type') == 'fixed' ? 'selected' : '' }}>Prix fixe</option>
                    <option value="negotiable" {{ old('price_type') == 'negotiable' ? 'selected' : '' }}>Négociable</option>
                    <option value="on_quote" {{ old('price_type') == 'on_quote' ? 'selected' : '' }}>Sur devis</option>
                </select>
            </div>

            <div>
                <label class="form-label">Localisation <span class="required">*</span></label>
                <input type="text" name="location" class="form-input" placeholder="Ex: Louga Centre" required value="{{ old('location', 'Louga') }}">
                @error('location')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="form-label">Marque</label>
                <input type="text" name="brand" class="form-input" placeholder="Ex: Samsung, Apple..." maxlength="100" value="{{ old('brand') }}">
                @error('brand')<span class="error-message">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>

    <!-- Détails -->
    <div class="card card-section">
        <h3 class="section-title">
            <i class="fa-solid fa-list-check"></i>
            Détails Complémentaires
        </h3>
        
        <div class="form-grid-2">
            <div>
                <label class="form-label">État <span class="required">*</span></label>
                <select name="condition" class="form-input" required>
                    <option value="new" {{ old('condition') == 'new' ? 'selected' : '' }}>Neuf</option>
                    <option value="used" {{ old('condition') == 'used' ? 'selected' : '' }}>Occasion</option>
                    <option value="refurbished" {{ old('condition') == 'refurbished' ? 'selected' : '' }}>Reconditionné</option>
                </select>
            </div>

            <div>
                <label class="form-label">Disponibilité <span class="required">*</span></label>
                <select name="availability" class="form-input" required>
                    <option value="available_now" {{ old('availability') == 'available_now' ? 'selected' : '' }}>Disponible immédiatement</option>
                    <option value="in_stock" {{ old('availability') == 'in_stock' ? 'selected' : '' }}>En stock</option>
                    <option value="on_order" {{ old('availability') == 'on_order' ? 'selected' : '' }}>Sur commande</option>
                </select>
            </div>

            <div class="checkbox-wrapper">
                <input type="checkbox" name="delivery_available" id="delivery" {{ old('delivery_available') ? 'checked' : '' }}>
                <label for="delivery">Livraison possible</label>
            </div>
        </div>
    </div>

    <!-- Contact (optionnel pour gestionnaire) -->
    <div class="card card-section">
        <h3 class="section-title">
            <i class="fa-solid fa-phone"></i>
            Contact (optionnel)
        </h3>
        
        <div class="form-grid-2">
            <div>
                <label class="form-label">Téléphone</label>
                <input type="tel" name="phone" class="form-input" placeholder="Ex: 77 123 45 67" maxlength="20" value="{{ old('phone', Auth::user()->phone) }}">
                @error('phone')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="form-label">WhatsApp</label>
                <input type="tel" name="whatsapp" class="form-input" placeholder="Ex: 77 123 45 67" maxlength="20" value="{{ old('whatsapp', Auth::user()->whatsapp) }}">
                @error('whatsapp')<span class="error-message">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>

    <!-- Validation immédiate -->
    <div class="card card-section">
        <div class="checkbox-wrapper" style="background: #f0fdf4; border-color: #10b981;">
            <input type="checkbox" name="validate_immediately" id="validate_immediately" {{ old('validate_immediately') ? 'checked' : '' }}>
            <label for="validate_immediately">
                ✅ Valider et publier immédiatement (30 jours)
            </label>
        </div>
    </div>

    <!-- Boutons -->
    <div class="card card-section">
        <div style="display: flex; gap: 12px; justify-content: flex-end; flex-wrap: wrap;">
            <a href="{{ route('gestionnaire.publications.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-times"></i>
                Annuler
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-check"></i>
                Créer la Publication
            </button>
        </div>
    </div>
</form>

<script>
// Données des catégories et sous-catégories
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
    const categoryId = document.getElementById('category').value;
    const container = document.getElementById('subcategory-container');
    const select = document.getElementById('subcategory');
    
    select.innerHTML = '<option value="">-- Sélectionnez --</option>';
    
    if (categoryId && categoriesData[categoryId]) {
        const subs = categoriesData[categoryId].subcategories;
        
        if (subs && subs.length > 0) {
            container.style.display = 'block';
            
            subs.forEach(sub => {
                const option = document.createElement('option');
                option.value = sub.id;
                option.textContent = sub.name;
                select.appendChild(option);
            });
            select.required = true;
        } else {
            container.style.display = 'none';
            select.required = false;
        }
    } else {
        container.style.display = 'none';
        select.required = false;
    }
}

function previewImages(event) {
    const container = document.getElementById('image-previews');
    container.innerHTML = '';
    const files = Array.from(event.target.files);
    
    // Vérifier le nombre de fichiers
    if (files.length === 0) {
        return;
    }
    
    if (files.length > 5) {
        alert('⚠️ Vous ne pouvez sélectionner que 5 images maximum.\nSeules les 5 premières seront utilisées.');
    }
    
    const validFiles = files.slice(0, 5);
    
    validFiles.forEach((file, index) => {
        // Vérifier le type de fichier
        if (!file.type.match('image/(jpeg|jpg|png|webp)')) {
            alert(`⚠️ Le fichier "${file.name}" n'est pas une image valide.\nFormats acceptés: JPG, PNG, WebP`);
            return;
        }
        
        // Vérifier la taille (5MB max)
        if (file.size > 5 * 1024 * 1024) {
            alert(`⚠️ Le fichier "${file.name}" est trop volumineux (${(file.size / 1024 / 1024).toFixed(2)} MB).\nTaille maximum: 5 MB`);
            return;
        }
        
        const reader = new FileReader();
        reader.onload = (e) => {
            const div = document.createElement('div');
            div.className = 'image-preview';
            div.innerHTML = `
                <img src="${e.target.result}" alt="Preview ${index + 1}">
                <button type="button" class="remove-btn" onclick="removeImage(${index})">×</button>
            `;
            container.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
    
    // Afficher un message de confirmation
    const countEl = document.getElementById('images-count');
    const countText = document.getElementById('count-text');
    if (validFiles.length > 0) {
        countEl.style.display = 'block';
        countText.textContent = `${validFiles.length} image(s) sélectionnée(s)`;
    } else {
        countEl.style.display = 'none';
    }
    
    console.log(`✅ ${validFiles.length} image(s) sélectionnée(s)`);
}

function removeImage(index) {
    const input = document.getElementById('images');
    const dt = new DataTransfer();
    const files = Array.from(input.files);
    files.splice(index, 1);
    files.forEach(file => dt.items.add(file));
    input.files = dt.files;
    previewImages({ target: input });
    
    // Mettre à jour le compteur
    const countEl = document.getElementById('images-count');
    const countText = document.getElementById('count-text');
    if (files.length - 1 > 0) {
        countEl.style.display = 'block';
        countText.textContent = `${files.length - 1} image(s) sélectionnée(s)`;
    } else {
        countEl.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('category').value) {
        updateSubcategories();
        const old = '{{ old("subcategory") }}';
        if (old) document.getElementById('subcategory').value = old;
    }
    
    // Gestion de la section tarification
    const userSelect = document.getElementById('user_id');
    const tarifSection = document.getElementById('tarif-section');
    const firstPubNotice = document.getElementById('first-pub-notice');
    const tarifChoice = document.getElementById('tarif-choice');
    const forfaitChoice = document.getElementById('forfait-choice');
    
    // Fonction pour gérer l'affichage de la tarification
    function handleUserChange() {
        const userId = userSelect.value;
        
        if (userId) {
            // Publication pour un vendeur spécifique
            tarifSection.style.display = 'block';
            
            // Vérifier via AJAX si c'est la 1ère publication
            fetch(`/gestionnaire/check-first-publication/${userId}`)
                .then(r => r.json())
                .then(data => {
                    if (data.isFirst) {
                        // 1ère publication = Gratuit automatique
                        firstPubNotice.style.display = 'block';
                        tarifChoice.style.display = 'none';
                    } else {
                        // Publication suivante = Choix gratuit/payant
                        firstPubNotice.style.display = 'none';
                        tarifChoice.style.display = 'block';
                    }
                })
                .catch(err => {
                    console.error('Erreur AJAX:', err);
                    // En cas d'erreur, afficher le choix
                    tarifChoice.style.display = 'block';
                    firstPubNotice.style.display = 'none';
                });
        } else {
            // Publication pour le gestionnaire lui-même
            tarifSection.style.display = 'block';
            firstPubNotice.style.display = 'none';
            tarifChoice.style.display = 'block';
        }
    }
    
    // Écouteur sur le changement d'utilisateur
    userSelect.addEventListener('change', handleUserChange);
    
    // 🔥 CORRECTION BUG : Déclencher automatiquement au chargement
    // Quand "Moi-même" est sélectionné par défaut, activer la section tarif
    handleUserChange();
    
    // Gestion des radio buttons gratuit/payant
    const radioFree = document.getElementById('free');
    const radioPaid = document.getElementById('paid');
    
    document.querySelectorAll('input[name="is_free"]').forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === '0') {
                // Payant sélectionné
                forfaitChoice.style.display = 'block';
                // Sélectionner le premier forfait par défaut
                document.getElementById('forfait-30').checked = true;
            } else {
                // Gratuit sélectionné
                forfaitChoice.style.display = 'none';
            }
            
            // Effet visuel sur les cartes
            updateTarifCardStyles();
        });
    });
    
    // Gestion des radio buttons forfaits
    document.querySelectorAll('input[name="duration_days"]').forEach(radio => {
        radio.addEventListener('change', updateForfaitCardStyles);
    });
    
    // Initialiser les styles si un choix est déjà fait (old values)
    updateTarifCardStyles();
    updateForfaitCardStyles();
});

// Fonction pour mettre à jour les styles des cartes tarifaires
function updateTarifCardStyles() {
    document.querySelectorAll('.tarif-option label').forEach(label => {
        const input = label.previousElementSibling || label.querySelector('input');
        if (input && input.checked) {
            label.style.borderColor = '#6366F1';
            label.style.background = '#f5f3ff';
            label.style.boxShadow = '0 4px 12px rgba(99, 102, 241, 0.2)';
        } else {
            label.style.borderColor = '#e2e8f0';
            label.style.background = 'white';
            label.style.boxShadow = 'none';
        }
    });
}

// Fonction pour mettre à jour les styles des cartes forfaits
function updateForfaitCardStyles() {
    document.querySelectorAll('.forfait-card label').forEach(label => {
        const input = label.previousElementSibling || label.querySelector('input');
        if (input && input.checked) {
            label.style.borderColor = '#6366F1';
            label.style.background = '#f5f3ff';
            label.style.transform = 'scale(1.05)';
            label.style.boxShadow = '0 4px 12px rgba(99, 102, 241, 0.3)';
        } else {
            label.style.borderColor = '#e2e8f0';
            label.style.background = 'white';
            label.style.transform = 'scale(1)';
            label.style.boxShadow = 'none';
        }
    });
}

</script>
@endsection
