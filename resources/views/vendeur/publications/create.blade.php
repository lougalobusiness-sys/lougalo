@extends('layouts.vendeur')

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
    .image-preview .remove-btn { position: absolute; top: 4px; right: 4px; background: #ef4444; color: white; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; }
</style>

<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-plus-circle" style="color: #F97316; font-size: 24px;"></i>
            Nouvelle Publication
        </h1>
        <p style="color: #64748b; margin-top: 6px; font-size: 13px;">Remplissez le formulaire ci-dessous</p>
    </div>
    <a href="{{ route('vendeur.dashboard') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Retour
    </a>
</div>

@php
    $isFirstPublication = App\Models\Publication::where('user_id', Auth::id())->count() === 0;
@endphp

@if($isFirstPublication)
<div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 16px 20px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; gap: 14px;">
    <div style="width: 44px; height: 44px; background: rgba(255, 255, 255, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
        <i class="fa-solid fa-gift" style="font-size: 20px;"></i>
    </div>
    <div>
        <h3 style="font-size: 15px; font-weight: 700; margin: 0 0 4px 0;">🎉 Première publication GRATUITE !</h3>
        <p style="margin: 0; opacity: 0.95; font-size: 13px;">Validation automatique et mise en ligne immédiate !</p>
    </div>
</div>
@endif

<form action="{{ route('vendeur.publications.store') }}" method="POST" enctype="multipart/form-data" class="form-container">
    @csrf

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
            Photos (maximum 5)
        </h3>
        
        <div class="image-upload-zone" onclick="document.getElementById('images').click()">
            <i class="fa-solid fa-cloud-upload" style="font-size: 48px; color: #cbd5e1; margin-bottom: 12px;"></i>
            <p style="font-weight: 600; color: #475569; margin-bottom: 4px;">Cliquez pour sélectionner des images</p>
            <p style="font-size: 12px; color: #94a3b8;">JPG, PNG ou WebP • Max 5MB par image</p>
        </div>
        <input type="file" id="images" name="images[]" multiple accept="image/*" style="display: none;" onchange="previewImages(event)" required>
        <div id="image-previews" class="image-previews"></div>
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
                <input type="text" name="location" class="form-input" placeholder="Ex: Centre-ville, Keur Serigne..." required value="{{ old('location') }}">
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

    <!-- Boutons -->
    <div class="card card-section">
        <div style="display: flex; gap: 12px; justify-content: flex-end; flex-wrap: wrap;">
            <a href="{{ route('vendeur.dashboard') }}" class="btn btn-secondary">
                <i class="fa-solid fa-times"></i>
                Annuler
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-check"></i>
                {{ $isFirstPublication ? 'Publier Gratuitement' : 'Créer la Publication' }}
            </button>
        </div>

        @if(!$isFirstPublication)
        <div style="margin-top: 16px; padding: 14px; background: #fffbeb; border: 1px solid #fbbf24; border-radius: 8px; display: flex; gap: 10px;">
            <i class="fa-solid fa-info-circle" style="color: #f59e0b; font-size: 18px;"></i>
            <div style="font-size: 13px; color: #92400e;">
                <strong>Information :</strong> Cette publication sera en attente de paiement avant mise en ligne.
            </div>
        </div>
        @endif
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
    const files = Array.from(event.target.files).slice(0, 5);
    
    files.forEach((file, index) => {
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
}

function removeImage(index) {
    const input = document.getElementById('images');
    const dt = new DataTransfer();
    const files = Array.from(input.files);
    files.splice(index, 1);
    files.forEach(file => dt.items.add(file));
    input.files = dt.files;
    previewImages({ target: input });
}

document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('category').value) {
        updateSubcategories();
        const old = '{{ old("subcategory") }}';
        if (old) document.getElementById('subcategory').value = old;
    }
});
</script>
@endsection
