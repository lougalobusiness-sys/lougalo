@extends('layouts.gestionnaire')

@section('title', 'Éditer Publication')

@section('styles')
<style>
    .form-container { max-width: 900px; margin: 0 auto; }
    .form-label { display: block; font-weight: 500; color: #334155; margin-bottom: 6px; font-size: 13px; }
    .form-label .required { color: #ef4444; }
    .form-input { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif; }
    .form-hint { color: #64748b; font-size: 11px; margin-top: 4px; display: block; }
    .error-message { color: #dc2626; font-size: 12px; margin-top: 4px; display: block; }
    .card-section { background: white; border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px; padding: 20px; }
    .section-title { font-size: 15px; font-weight: 600; color: #1e293b; margin: 0 0 16px 0; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 8px; }
    .section-title i { color: #6366F1; }
    .form-grid { display: grid; gap: 16px; }
    .form-grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; }
    .checkbox-wrapper { display: flex; align-items: center; gap: 10px; padding: 12px; background: #f9fafb; border-radius: 8px; border: 1px solid #e2e8f0; }
    .checkbox-wrapper input[type="checkbox"] { width: 18px; height: 18px; cursor: pointer; accent-color: #6366F1; }
    .checkbox-wrapper label { margin: 0; cursor: pointer; font-weight: 500; color: #374151; font-size: 13px; }
    .image-upload-zone { border: 2px dashed #e2e8f0; border-radius: 8px; padding: 30px; text-align: center; background: #f8fafc; cursor: pointer; transition: all 0.2s; }
    .image-upload-zone:hover { border-color: #6366F1; background: #f5f3ff; }
    .image-previews { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 12px; margin-top: 16px; }
    .image-preview { position: relative; aspect-ratio: 1; border-radius: 8px; overflow: hidden; border: 2px solid #e2e8f0; }
    .image-preview img { width: 100%; height: 100%; object-fit: cover; }
    .image-preview .remove-btn { position: absolute; top: 4px; right: 4px; background: #ef4444; color: white; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; font-size: 12px; }
    .existing-image { position: relative; }
    .existing-image .checkbox-overlay { position: absolute; top: 8px; left: 8px; background: rgba(255,255,255,0.9); padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; }
    .btn-primary { background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%); color: white; padding: 12px 24px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
    .btn-primary:hover { opacity: 0.9; }
    .btn-secondary { background: #f1f5f9; color: #475569; padding: 12px 20px; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
</style>
@endsection

@section('content')
<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-edit" style="color: #6366F1; font-size: 24px;"></i>
            Éditer la Publication
        </h1>
        <p style="color: #64748b; margin-top: 6px; font-size: 13px;">Modifiez les informations ci-dessous</p>
    </div>
    <a href="{{ route('gestionnaire.publications.show', $publication) }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Retour
    </a>
</div>

<form action="{{ route('gestionnaire.publications.update', $publication) }}" method="POST" enctype="multipart/form-data" class="form-container">
    @csrf
    @method('PUT')

    <!-- Informations de base -->
    <div class="card-section">
        <h3 class="section-title">
            <i class="fa-solid fa-info-circle"></i>
            Informations de Base
        </h3>
        
        <div class="form-grid">
            <!-- Titre -->
            <div>
                <label class="form-label">Titre <span class="required">*</span></label>
                <input type="text" name="title" class="form-input" placeholder="Ex: iPhone 13 Pro Max 256GB" required maxlength="255" value="{{ old('title', $publication->title) }}">
                @error('title')<span class="error-message">{{ $message }}</span>@enderror
                <span class="form-hint">Maximum 255 caractères</span>
            </div>

            <!-- Description -->
            <div>
                <label class="form-label">Description <span class="required">*</span></label>
                <textarea name="description" class="form-input" rows="6" placeholder="Décrivez votre article en détail..." required minlength="50" maxlength="2000">{{ old('description', $publication->description) }}</textarea>
                @error('description')<span class="error-message">{{ $message }}</span>@enderror
                <span class="form-hint">Minimum 50 caractères, maximum 2000</span>
            </div>
        </div>
    </div>

    <!-- Catégorie -->
    <div class="card-section">
        <h3 class="section-title">
            <i class="fa-solid fa-tag"></i>
            Catégorie
        </h3>
        
        <div class="form-grid-2">
            <!-- Catégorie -->
            <div>
                <label class="form-label">Catégorie <span class="required">*</span></label>
                <select name="category" id="category" class="form-input" required onchange="updateSubcategories()">
                    <option value="">-- Sélectionnez --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" 
                            {{ old('category', $publication->category_id) == $category->id ? 'selected' : '' }} 
                            data-subcategories="{{ json_encode($category->activeSubcategories) }}">
                            {{ $category->emoji }} {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <!-- Sous-catégorie -->
            <div id="subcategory-container">
                <label class="form-label">Type / Détail</label>
                <select name="subcategory" id="subcategory" class="form-input">
                    <option value="">-- Sélectionnez --</option>
                </select>
                @error('subcategory')<span class="error-message">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>

    <!-- Localisation et Prix -->
    <div class="card-section">
        <h3 class="section-title">
            <i class="fa-solid fa-map-marker-alt"></i>
            Localisation et Prix
        </h3>
        
        <div class="form-grid-2">
            <!-- Localisation -->
            <div>
                <label class="form-label">Localisation <span class="required">*</span></label>
                <input type="text" name="location" class="form-input" placeholder="Ex: Louga Centre" required value="{{ old('location', $publication->location) }}">
                @error('location')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <!-- Prix -->
            <div>
                <label class="form-label">Prix (FCFA)</label>
                <input type="number" name="price" class="form-input" placeholder="Ex: 50000" min="0" step="100" value="{{ old('price', $publication->price) }}">
                @error('price')<span class="error-message">{{ $message }}</span>@enderror
                <span class="form-hint">Laissez vide si "Sur devis"</span>
            </div>

            <!-- Type de prix -->
            <div>
                <label class="form-label">Type de prix <span class="required">*</span></label>
                <select name="price_type" class="form-input" required>
                    <option value="fixed" {{ old('price_type', $publication->price_type) == 'fixed' ? 'selected' : '' }}>Prix fixe</option>
                    <option value="negotiable" {{ old('price_type', $publication->price_type) == 'negotiable' ? 'selected' : '' }}>Négociable</option>
                    <option value="on_quote" {{ old('price_type', $publication->price_type) == 'on_quote' ? 'selected' : '' }}>Sur devis</option>
                </select>
                @error('price_type')<span class="error-message">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>

    <!-- Détails du Produit -->
    <div class="card-section">
        <h3 class="section-title">
            <i class="fa-solid fa-box"></i>
            Détails du Produit
        </h3>
        
        <div class="form-grid-2">
            <!-- État -->
            <div>
                <label class="form-label">État <span class="required">*</span></label>
                <select name="condition" class="form-input" required>
                    <option value="new" {{ old('condition', $publication->condition) == 'new' ? 'selected' : '' }}>Neuf</option>
                    <option value="used" {{ old('condition', $publication->condition) == 'used' ? 'selected' : '' }}>Occasion</option>
                    <option value="refurbished" {{ old('condition', $publication->condition) == 'refurbished' ? 'selected' : '' }}>Reconditionné</option>
                </select>
                @error('condition')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <!-- Disponibilité -->
            <div>
                <label class="form-label">Disponibilité <span class="required">*</span></label>
                <select name="availability" class="form-input" required>
                    <option value="in_stock" {{ old('availability', $publication->availability) == 'in_stock' ? 'selected' : '' }}>En stock</option>
                    <option value="on_order" {{ old('availability', $publication->availability) == 'on_order' ? 'selected' : '' }}>Sur commande</option>
                    <option value="available_now" {{ old('availability', $publication->availability) == 'available_now' ? 'selected' : '' }}>Disponible maintenant</option>
                </select>
                @error('availability')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <!-- Marque -->
            <div>
                <label class="form-label">Marque</label>
                <input type="text" name="brand" class="form-input" placeholder="Ex: Samsung, Apple, HP..." maxlength="100" value="{{ old('brand', $publication->brand) }}">
                @error('brand')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <!-- Livraison -->
            <div>
                <div class="checkbox-wrapper">
                    <input type="checkbox" name="delivery_available" id="delivery_available" {{ old('delivery_available', $publication->delivery_available) ? 'checked' : '' }}>
                    <label for="delivery_available">Livraison disponible</label>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact -->
    <div class="card-section">
        <h3 class="section-title">
            <i class="fa-solid fa-phone"></i>
            Informations de Contact
        </h3>
        
        <div class="form-grid-2">
            <!-- Téléphone -->
            <div>
                <label class="form-label">Téléphone <span class="required">*</span></label>
                <input type="tel" name="phone" class="form-input" placeholder="Ex: 77 123 45 67" required maxlength="20" value="{{ old('phone', $publication->phone) }}">
                @error('phone')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <!-- WhatsApp -->
            <div>
                <label class="form-label">WhatsApp</label>
                <input type="tel" name="whatsapp" class="form-input" placeholder="Ex: 77 123 45 67" maxlength="20" value="{{ old('whatsapp', $publication->whatsapp) }}">
                @error('whatsapp')<span class="error-message">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>

    <!-- Images -->
    <div class="card-section">
        <h3 class="section-title">
            <i class="fa-solid fa-images"></i>
            Photos (1 à 5 images)
        </h3>
        
        <!-- Images existantes -->
        @php
            $existingImages = is_string($publication->images) ? json_decode($publication->images, true) : $publication->images ?? [];
        @endphp
        
        @if(count($existingImages) > 0)
        <div style="margin-bottom: 20px;">
            <label class="form-label">Images actuelles (cochez pour conserver)</label>
            <div class="image-previews">
                @foreach($existingImages as $index => $image)
                <div class="image-preview existing-image">
                    <img src="{{ asset('storage/' . $image) }}" alt="Image {{ $index + 1 }}">
                    <div class="checkbox-overlay">
                        <input type="checkbox" name="existing_images[]" value="{{ $image }}" id="img_{{ $index }}" checked>
                        <label for="img_{{ $index }}" style="margin: 0; cursor: pointer;">✓</label>
                    </div>
                </div>
                @endforeach
            </div>
            <span class="form-hint">Décochez les images que vous souhaitez supprimer</span>
        </div>
        @endif
        
        <!-- Ajouter nouvelles images -->
        <div>
            <label for="images" class="image-upload-zone">
                <i class="fa-solid fa-cloud-upload" style="font-size: 36px; color: #6366F1; margin-bottom: 12px;"></i>
                <p style="font-weight: 600; color: #1e293b; margin: 0 0 6px 0;">Ajouter de nouvelles images</p>
                <p style="color: #64748b; font-size: 12px; margin: 0;">JPG, PNG ou WebP • Max 5 MB par image • Max 5 images au total</p>
            </label>
            <input type="file" id="images" name="images[]" multiple accept="image/jpeg,image/jpg,image/png,image/webp" style="display: none;" onchange="previewNewImages(event)">
            @error('images')<span class="error-message">{{ $message }}</span>@enderror
            @error('images.*')<span class="error-message">{{ $message }}</span>@enderror
            
            <div id="new-image-previews" class="image-previews"></div>
        </div>
    </div>

    <!-- Info Tarification (non modifiable) -->
    <div class="card card-section" style="background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border: 2px solid #0ea5e9;">
        <h3 class="section-title" style="color: #0369a1;">
            <i class="fa-solid fa-info-circle"></i>
            Informations Tarification (lecture seule)
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
            <div style="background: white; padding: 14px; border-radius: 8px; border: 1px solid #bae6fd;">
                <p style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0 0 6px 0;">Type</p>
                <p style="font-size: 14px; font-weight: 700; color: #0369a1; margin: 0;">
                    @if($publication->is_free)
                        🎁 Gratuit
                    @else
                        💳 Payant
                    @endif
                </p>
            </div>
            
            <div style="background: white; padding: 14px; border-radius: 8px; border: 1px solid #bae6fd;">
                <p style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0 0 6px 0;">Durée</p>
                <p style="font-size: 14px; font-weight: 700; color: #0369a1; margin: 0;">
                    {{ $publication->duration_days ?? 30 }} jours
                </p>
            </div>
            
            @if(!$publication->is_free)
            <div style="background: white; padding: 14px; border-radius: 8px; border: 1px solid #bae6fd;">
                <p style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0 0 6px 0;">Forfait</p>
                <p style="font-size: 14px; font-weight: 700; color: #0369a1; margin: 0;">
                    @php
                        $tarifs = [30 => 'Économique', 45 => 'Standard', 60 => 'Avancé', 90 => 'Premium'];
                        $tarifName = $tarifs[$publication->duration_days] ?? 'Standard';
                    @endphp
                    {{ $tarifName }}
                    @if($publication->is_premium) ⭐ @endif
                </p>
            </div>
            @endif
            
            @if($publication->published_at)
            <div style="background: white; padding: 14px; border-radius: 8px; border: 1px solid #bae6fd;">
                <p style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0 0 6px 0;">Publié le</p>
                <p style="font-size: 14px; font-weight: 700; color: #0369a1; margin: 0;">
                    {{ $publication->published_at->format('d/m/Y') }}
                </p>
            </div>
            @endif
            
            @if($publication->expires_at)
            <div style="background: white; padding: 14px; border-radius: 8px; border: 1px solid #bae6fd;">
                <p style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0 0 6px 0;">Expire le</p>
                <p style="font-size: 14px; font-weight: 700; color: #0369a1; margin: 0;">
                    {{ $publication->expires_at->format('d/m/Y') }}
                </p>
            </div>
            @endif
        </div>
        
        <div style="margin-top: 12px; padding: 12px; background: #ffffff; border-radius: 6px; font-size: 12px; color: #64748b; border: 1px dashed #bae6fd;">
            <i class="fa-solid fa-lock" style="color: #0ea5e9;"></i>
            <strong>Note :</strong> Ces informations de tarification ne peuvent pas être modifiées après création. Seuls les détails de la publication (titre, description, images, etc.) peuvent être mis à jour.
        </div>
    </div>

    <!-- Boutons -->
    <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px;">
        <a href="{{ route('gestionnaire.publications.show', $publication) }}" class="btn-secondary">
            <i class="fa-solid fa-times"></i>
            Annuler
        </a>
        <button type="submit" class="btn-primary">
            <i class="fa-solid fa-save"></i>
            Enregistrer les modifications
        </button>
    </div>
</form>
@endsection

@section('scripts')
<script>
// Gestion des sous-catégories
function updateSubcategories() {
    const categorySelect = document.getElementById('category');
    const subcategoryContainer = document.getElementById('subcategory-container');
    const subcategorySelect = document.getElementById('subcategory');
    
    const selectedOption = categorySelect.options[categorySelect.selectedIndex];
    const currentSubcategoryId = {{ $publication->subcategory_id ?? 'null' }};
    
    if (selectedOption.value) {
        const subcategories = JSON.parse(selectedOption.getAttribute('data-subcategories') || '[]');
        
        // Vider les options
        subcategorySelect.innerHTML = '<option value="">-- Sélectionnez --</option>';
        
        if (subcategories.length > 0) {
            subcategories.forEach(sub => {
                const option = document.createElement('option');
                option.value = sub.id;
                option.textContent = sub.name;
                if (sub.id === currentSubcategoryId) {
                    option.selected = true;
                }
                subcategorySelect.appendChild(option);
            });
            subcategoryContainer.style.display = 'block';
        } else {
            subcategoryContainer.style.display = 'none';
        }
    } else {
        subcategoryContainer.style.display = 'none';
    }
}

// Preview des nouvelles images
let selectedFiles = [];

function previewNewImages(event) {
    const files = Array.from(event.target.files);
    const previewContainer = document.getElementById('new-image-previews');
    
    // Compter les images existantes cochées
    const existingChecked = document.querySelectorAll('input[name="existing_images[]"]:checked').length;
    const totalImages = existingChecked + files.length;
    
    if (totalImages > 5) {
        alert('Vous ne pouvez avoir que 5 images maximum au total.');
        event.target.value = '';
        return;
    }
    
    selectedFiles = files;
    previewContainer.innerHTML = '';
    
    files.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'image-preview';
            div.innerHTML = `
                <img src="${e.target.result}" alt="Nouvelle ${index + 1}">
                <button type="button" class="remove-btn" onclick="removeNewImage(${index})">×</button>
            `;
            previewContainer.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}

function removeNewImage(index) {
    selectedFiles.splice(index, 1);
    
    const dt = new DataTransfer();
    selectedFiles.forEach(file => dt.items.add(file));
    document.getElementById('images').files = dt.files;
    
    const event = { target: { files: selectedFiles } };
    previewNewImages(event);
}

// Charger les sous-catégories au chargement
document.addEventListener('DOMContentLoaded', function() {
    updateSubcategories();
});
</script>
@endsection
