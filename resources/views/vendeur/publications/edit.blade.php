@extends('layouts.vendeur')

@section('title', 'Modifier la Publication')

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
    .section-title i { color: #F97316; }
    .form-grid { display: grid; gap: 16px; }
    .form-grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; }
    .checkbox-wrapper { display: flex; align-items: center; gap: 10px; padding: 12px; background: #f9fafb; border-radius: 8px; border: 1px solid #e2e8f0; }
    .checkbox-wrapper input[type="checkbox"] { width: 18px; height: 18px; cursor: pointer; accent-color: #F97316; }
    .checkbox-wrapper label { margin: 0; cursor: pointer; font-weight: 500; color: #374151; font-size: 13px; }
    .image-upload-zone { border: 2px dashed #e2e8f0; border-radius: 8px; padding: 30px; text-align: center; background: #f8fafc; cursor: pointer; transition: all 0.2s; }
    .image-upload-zone:hover { border-color: #F97316; background: #fff7ed; }
    .image-previews { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 12px; margin-top: 16px; }
    .image-preview { position: relative; aspect-ratio: 1; border-radius: 8px; overflow: hidden; border: 2px solid #e2e8f0; }
    .image-preview img { width: 100%; height: 100%; object-fit: cover; }
    .image-preview .remove-btn { position: absolute; top: 4px; right: 4px; background: #ef4444; color: white; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; }
    .existing-image { position: relative; }
    .existing-image .checkbox-overlay { position: absolute; top: 8px; left: 8px; background: rgba(0,0,0,0.6); padding: 4px 8px; border-radius: 4px; display: flex; align-items: center; gap: 6px; }
    .existing-image .checkbox-overlay input { margin: 0; accent-color: #10b981; }
    .existing-image .checkbox-overlay label { color: white; font-size: 11px; margin: 0; cursor: pointer; }
</style>

<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-edit" style="color: #F97316; font-size: 24px;"></i>
            Modifier la Publication
        </h1>
        <p style="color: #64748b; margin-top: 6px; font-size: 13px;">{{ $publication->title }}</p>
    </div>
    <a href="{{ route('vendeur.publications.show', $publication) }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Retour
    </a>
</div>

<form action="{{ route('vendeur.publications.update', $publication) }}" method="POST" enctype="multipart/form-data" class="form-container">
    @csrf
    @method('PUT')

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
                <input type="text" name="title" class="form-input" placeholder="Ex: iPhone 13 Pro Max 256GB" required maxlength="255" value="{{ old('title', $publication->title) }}">
                @error('title')<span class="error-message">{{ $message }}</span>@enderror
                <span class="form-hint">Maximum 255 caractères</span>
            </div>

            <!-- Catégorie -->
            <div>
                <label class="form-label">Catégorie <span class="required">*</span></label>
                <select name="category" id="category" class="form-input" required onchange="updateSubcategories()">
                    <option value="">-- Sélectionnez --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category', $publication->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->emoji }} {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <!-- Sous-catégorie -->
            <div id="subcategory-container" style="display: {{ $publication->subcategory_id ? 'block' : 'none' }};">
                <label class="form-label">Type / Détail <span class="required">*</span></label>
                <select name="subcategory" id="subcategory" class="form-input">
                    <option value="">-- Sélectionnez --</option>
                </select>
                @error('subcategory')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <!-- Description -->
            <div>
                <label class="form-label">Description <span class="required">*</span></label>
                <textarea name="description" rows="5" class="form-input" placeholder="Décrivez en détail..." required minlength="50" maxlength="2000">{{ old('description', $publication->description) }}</textarea>
                @error('description')<span class="error-message">{{ $message }}</span>@enderror
                <span class="form-hint">Minimum 50 caractères, maximum 2000</span>
            </div>
        </div>
    </div>

    <!-- Images -->
    <div class="card card-section">
        <h3 class="section-title">
            <i class="fa-solid fa-images"></i>
            Photos (maximum 5)
        </h3>

        @php
            $existingImages = is_string($publication->images) ? json_decode($publication->images, true) : $publication->images ?? [];
        @endphp

        @if(count($existingImages) > 0)
        <div style="margin-bottom: 16px;">
            <p style="font-size: 13px; color: #64748b; margin-bottom: 12px;">Images actuelles (décochez pour supprimer) :</p>
            <div class="image-previews">
                @foreach($existingImages as $image)
                <div class="image-preview existing-image">
                    <img src="{{ asset('storage/' . $image) }}" alt="Image">
                    <div class="checkbox-overlay">
                        <input type="checkbox" name="existing_images[]" value="{{ $image }}" id="keep_{{ md5($image) }}" checked>
                        <label for="keep_{{ md5($image) }}">Garder</label>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        
        @if(count($existingImages) < 5)
        <div class="image-upload-zone" onclick="document.getElementById('images').click()">
            <i class="fa-solid fa-cloud-upload" style="font-size: 48px; color: #cbd5e1; margin-bottom: 12px;"></i>
            <p style="font-weight: 600; color: #475569; margin-bottom: 4px;">Ajouter de nouvelles images</p>
            <p style="font-size: 12px; color: #94a3b8;">JPG, PNG ou WebP • Max 5MB par image • Max {{ 5 - count($existingImages) }} image(s)</p>
        </div>
        <input type="file" id="images" name="images[]" multiple accept="image/*" style="display: none;" onchange="previewImages(event)">
        <div id="image-previews" class="image-previews"></div>
        @endif
        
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
                <input type="number" name="price" class="form-input" placeholder="Ex: 50000" min="0" step="100" value="{{ old('price', $publication->price) }}">
                @error('price')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="form-label">Type de prix <span class="required">*</span></label>
                <select name="price_type" class="form-input" required>
                    <option value="fixed" {{ old('price_type', $publication->price_type) == 'fixed' ? 'selected' : '' }}>Prix fixe</option>
                    <option value="negotiable" {{ old('price_type', $publication->price_type) == 'negotiable' ? 'selected' : '' }}>Négociable</option>
                    <option value="on_quote" {{ old('price_type', $publication->price_type) == 'on_quote' ? 'selected' : '' }}>Sur devis</option>
                </select>
            </div>

            <div>
                <label class="form-label">Localisation <span class="required">*</span></label>
                <input type="text" name="location" class="form-input" placeholder="Ex: Centre-ville, Keur Serigne..." required value="{{ old('location', $publication->location) }}">
                @error('location')<span class="error-message">{{ $message }}</span>@enderror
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
                    <option value="new" {{ old('condition', $publication->condition) == 'new' ? 'selected' : '' }}>Neuf</option>
                    <option value="used" {{ old('condition', $publication->condition) == 'used' ? 'selected' : '' }}>Occasion</option>
                    <option value="refurbished" {{ old('condition', $publication->condition) == 'refurbished' ? 'selected' : '' }}>Reconditionné</option>
                </select>
            </div>

            <div>
                <label class="form-label">Disponibilité <span class="required">*</span></label>
                <select name="availability" class="form-input" required>
                    <option value="available_now" {{ old('availability', $publication->availability) == 'available_now' ? 'selected' : '' }}>Disponible immédiatement</option>
                    <option value="in_stock" {{ old('availability', $publication->availability) == 'in_stock' ? 'selected' : '' }}>En stock</option>
                    <option value="on_order" {{ old('availability', $publication->availability) == 'on_order' ? 'selected' : '' }}>Sur commande</option>
                </select>
            </div>

            <div class="checkbox-wrapper">
                <input type="checkbox" name="delivery_available" id="delivery" {{ old('delivery_available', $publication->delivery_available) ? 'checked' : '' }}>
                <label for="delivery">Livraison possible</label>
            </div>
        </div>
    </div>

    <!-- Info Tarification (non modifiable) -->
    <div class="card" style="background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 100%); border: 2px solid #F97316; padding: 20px;">
        <h3 style="font-size: 15px; font-weight: 600; color: #9a3412; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-info-circle"></i>
            Informations Tarification (lecture seule)
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 12px;">
            <div style="background: white; padding: 12px; border-radius: 8px; border: 1px solid #fed7aa;">
                <p style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0 0 4px 0;">Type</p>
                <p style="font-size: 14px; font-weight: 700; color: #9a3412; margin: 0;">
                    @if($publication->is_free)
                        🎁 Gratuit
                    @else
                        💳 Payant
                    @endif
                </p>
            </div>
            
            <div style="background: white; padding: 12px; border-radius: 8px; border: 1px solid #fed7aa;">
                <p style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0 0 4px 0;">Durée</p>
                <p style="font-size: 14px; font-weight: 700; color: #9a3412; margin: 0;">
                    {{ $publication->duration_days ?? 30 }} jours
                </p>
            </div>
            
            @if(!$publication->is_free)
            <div style="background: white; padding: 12px; border-radius: 8px; border: 1px solid #fed7aa;">
                <p style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0 0 4px 0;">Forfait</p>
                <p style="font-size: 14px; font-weight: 700; color: #9a3412; margin: 0;">
                    @php
                        $tarifs = [30 => 'Économique', 45 => 'Standard', 60 => 'Avancé', 90 => 'Premium'];
                        $tarifName = $tarifs[$publication->duration_days] ?? 'Standard';
                    @endphp
                    {{ $tarifName }}
                    @if($publication->is_premium) ⭐ @endif
                </p>
            </div>
            @endif
            
            @if($publication->expires_at)
            <div style="background: white; padding: 12px; border-radius: 8px; border: 1px solid #fed7aa;">
                <p style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0 0 4px 0;">Expire le</p>
                <p style="font-size: 14px; font-weight: 700; color: #9a3412; margin: 0;">
                    {{ $publication->expires_at->format('d/m/Y') }}
                </p>
            </div>
            @endif
        </div>
        
        <div style="padding: 10px; background: white; border-radius: 6px; font-size: 12px; color: #64748b; border: 1px dashed #fed7aa;">
            <i class="fa-solid fa-lock" style="color: #F97316;"></i>
            Les informations de tarification ne peuvent pas être modifiées.
        </div>
    </div>

    <!-- Boutons -->
    <div style="display: flex; gap: 12px; justify-content: flex-end;">
        <a href="{{ route('vendeur.publications.show', $publication) }}" class="btn btn-secondary">
            <i class="fa-solid fa-times"></i>
            Annuler
        </a>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-check"></i>
            Mettre à jour
        </button>
    </div>
</form>

<script>
// Données des catégories et sous-catégories depuis la BDD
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

// Mettre à jour les sous-catégories
function updateSubcategories() {
    const categoryId = document.getElementById('category').value;
    const subcategoryContainer = document.getElementById('subcategory-container');
    const subcategorySelect = document.getElementById('subcategory');
    
    subcategorySelect.innerHTML = '<option value="">-- Sélectionnez --</option>';
    
    if (categoryId && categoriesData[categoryId]) {
        const subs = categoriesData[categoryId].subcategories;
        
        if (subs && subs.length > 0) {
            subcategoryContainer.style.display = 'block';
            
            subs.forEach(sub => {
                const option = document.createElement('option');
                option.value = sub.id;
                option.textContent = sub.name;
                subcategorySelect.appendChild(option);
            });
            
            // Restaurer la valeur sélectionnée si elle existe
            const currentSubcategory = '{{ old("subcategory", $publication->subcategory_id) }}';
            if (currentSubcategory) {
                subcategorySelect.value = currentSubcategory;
            }
            
            subcategorySelect.required = true;
        } else {
            subcategoryContainer.style.display = 'none';
            subcategorySelect.required = false;
        }
    } else {
        subcategoryContainer.style.display = 'none';
        subcategorySelect.required = false;
    }
}

    // Prévisualiser les nouvelles images
    let selectedFiles = [];
    
    function previewImages(event) {
        const files = Array.from(event.target.files);
        const existingCount = {{ count($existingImages) }};
        const maxNew = 5 - existingCount;
        
        if (files.length > maxNew) {
            alert(`Vous ne pouvez ajouter que ${maxNew} image(s) supplémentaire(s).`);
            return;
        }
        
        selectedFiles = files;
        const previewContainer = document.getElementById('image-previews');
        previewContainer.innerHTML = '';
        
        files.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'image-preview';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="Aperçu ${index + 1}">
                    <button type="button" class="remove-btn" onclick="removeNewImage(${index})">
                        <i class="fa-solid fa-times"></i>
                    </button>
                `;
                previewContainer.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }

    // Retirer une nouvelle image
    function removeNewImage(index) {
        selectedFiles.splice(index, 1);
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        document.getElementById('images').files = dataTransfer.files;
        
        // Refresh preview
        const event = new Event('change');
        document.getElementById('images').dispatchEvent(event);
    }

    // Initialiser au chargement
    document.addEventListener('DOMContentLoaded', function() {
        updateSubcategories();
    });
</script>

@endsection
