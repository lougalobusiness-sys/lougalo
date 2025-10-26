@extends('layouts.admin')

@section('title', 'Nouvelle Catégorie')
@section('page-title', 'Nouvelle Catégorie')

@section('styles')
<style>
    * {
        font-family: 'Inter', sans-serif;
    }

    .page-container {
        padding: 16px;
        max-width: 900px;
        margin: 0 auto;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #64748b;
        font-size: 13px;
        text-decoration: none;
        margin-bottom: 16px;
        transition: color 0.2s;
    }

    .back-btn:hover {
        color: #2563EB;
    }

    .form-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }

    .form-label .required {
        color: #dc2626;
    }

    .form-input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        color: #0f172a;
        transition: all 0.2s;
    }

    .form-input:focus {
        outline: none;
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-input.error {
        border-color: #dc2626;
    }

    .form-hint {
        font-size: 11px;
        color: #64748b;
        margin-top: 4px;
    }

    .form-error {
        color: #dc2626;
        font-size: 11px;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .input-with-icon {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .input-with-icon .form-input {
        padding-left: 36px;
    }

    .color-input-group {
        display: flex;
        gap: 8px;
    }

    .color-picker {
        width: 48px;
        height: 38px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        cursor: pointer;
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    .checkbox {
        width: 18px;
        height: 18px;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        cursor: pointer;
    }

    .checkbox:checked {
        background: #10B981;
        border-color: #10B981;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        padding-top: 16px;
        border-top: 1px solid #e2e8f0;
        margin-top: 20px;
    }

    .btn {
        padding: 8px 20px;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-primary {
        background: #10B981;
        color: #fff;
    }

    .btn-primary:hover {
        background: #059669;
    }

    .btn-secondary {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-secondary:hover {
        background: #e2e8f0;
    }

    .preview-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px;
        margin-top: 16px;
    }

    .preview-header {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .preview-content {
        background: #fff;
        border: 2px dashed #cbd5e1;
        border-radius: 8px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .preview-emoji {
        font-size: 32px;
    }

    .preview-icon {
        font-size: 18px;
    }

    .preview-name {
        font-size: 15px;
        font-weight: 600;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .preview-desc {
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
    }
</style>
@endsection

@section('content')
<div class="page-container">
    <a href="{{ route('admin.categories.index') }}" class="back-btn">
        <i class="fa-solid fa-arrow-left"></i> Retour aux catégories
    </a>

    <a href="{{ route('admin.categories.index') }}" class="back-btn">
        <i class="fa-solid fa-arrow-left"></i> Retour aux catégories
    </a>

    <form action="{{ route('admin.categories.store') }}" method="POST" class="form-card">
        @csrf

        <!-- Nom -->
        <div class="form-group">
            <label class="form-label">
                Nom de la catégorie <span class="required">*</span>
            </label>
            <input type="text" 
                   name="name" 
                   value="{{ old('name') }}"
                   class="form-input @error('name') error @enderror"
                   placeholder="Ex: Agriculture & Élevage"
                   required>
            @error('name')
                <p class="form-error"><i class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
            @enderror
            <p class="form-hint">Le slug sera généré automatiquement</p>
        </div>

        <div class="grid-2">
            <!-- Icône Font Awesome -->
            <div class="form-group">
                <label class="form-label">Icône Font Awesome</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-icons input-icon"></i>
                    <input type="text" 
                           name="icon" 
                           value="{{ old('icon') }}"
                           class="form-input"
                           placeholder="Ex: fa-seedling">
                </div>
                <p class="form-hint">
                    Recherche : <a href="https://fontawesome.com/icons" target="_blank" style="color: #2563EB;">fontawesome.com/icons</a>
                </p>
            </div>

            <!-- Emoji -->
            <div class="form-group">
                <label class="form-label">Emoji</label>
                <input type="text" 
                       name="emoji" 
                       value="{{ old('emoji') }}"
                       class="form-input"
                       style="font-size: 20px;"
                       placeholder="Ex: 🌾"
                       maxlength="10">
                <p class="form-hint">Emoji représentatif de la catégorie</p>
            </div>
        </div>

        <div class="grid-2">
            <!-- Couleur -->
            <div class="form-group">
                <label class="form-label">Couleur (Hex)</label>
                <div class="color-input-group">
                    <input type="color" 
                           id="colorPicker"
                           value="{{ old('color', '#10B981') }}"
                           class="color-picker">
                    <input type="text" 
                           name="color" 
                           id="colorHex"
                           value="{{ old('color', '#10B981') }}"
                           class="form-input"
                           style="font-family: monospace;"
                           placeholder="#10B981">
                </div>
                <p class="form-hint">Couleur pour l'icône et les badges</p>
            </div>

            <!-- Couleur badge -->
            <div class="form-group">
                <label class="form-label">Couleur du badge</label>
                <select name="badge_color" class="form-input">
                    <option value="">-- Choisir --</option>
                    <option value="green" {{ old('badge_color') == 'green' ? 'selected' : '' }}>🟢 Vert</option>
                    <option value="blue" {{ old('badge_color') == 'blue' ? 'selected' : '' }}>🔵 Bleu</option>
                    <option value="red" {{ old('badge_color') == 'red' ? 'selected' : '' }}>🔴 Rouge</option>
                    <option value="yellow" {{ old('badge_color') == 'yellow' ? 'selected' : '' }}>🟡 Jaune</option>
                    <option value="purple" {{ old('badge_color') == 'purple' ? 'selected' : '' }}>🟣 Violet</option>
                    <option value="orange" {{ old('badge_color') == 'orange' ? 'selected' : '' }}>🟠 Orange</option>
                    <option value="pink" {{ old('badge_color') == 'pink' ? 'selected' : '' }}>🩷 Rose</option>
                    <option value="gray" {{ old('badge_color') == 'gray' ? 'selected' : '' }}>⚫ Gris</option>
                </select>
                <p class="form-hint">Couleur d'arrière-plan du badge</p>
            </div>
        </div>

        <!-- Description -->
        <div class="form-group">
            <label class="form-label">Description (optionnelle)</label>
            <textarea name="description" 
                      rows="3"
                      class="form-input"
                      style="resize: none;"
                      placeholder="Description courte de la catégorie...">{{ old('description') }}</textarea>
            <p class="form-hint">Maximum 500 caractères</p>
        </div>

        <!-- Ordre d'affichage -->
        <div class="form-group">
            <label class="form-label">Ordre d'affichage</label>
            <input type="number" 
                   name="order" 
                   value="{{ old('order', 0) }}"
                   min="0"
                   class="form-input">
            <p class="form-hint">Plus petit = affiché en premier (0 = tout en haut)</p>
        </div>

        <!-- Statut -->
        <div class="form-group">
            <label class="checkbox-wrapper">
                <input type="checkbox" 
                       name="is_active" 
                       value="1" 
                       {{ old('is_active', true) ? 'checked' : '' }}
                       class="checkbox">
                <span style="font-size: 13px; color: #334155;">
                    <i class="fa-solid fa-check-circle" style="color: #10B981;"></i>
                    <strong>Catégorie active</strong> (visible sur le site)
                </span>
            </label>
        </div>

        <!-- Boutons -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Créer la Catégorie
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-times"></i> Annuler
            </a>
        </div>
    </form>

    <!-- Aperçu en temps réel -->
    <div class="preview-card">
        <div class="preview-header">
            <i class="fa-solid fa-eye"></i> Aperçu de la catégorie
        </div>
        <div class="preview-content">
            <span id="previewEmoji" class="preview-emoji">🌾</span>
            <div>
                <div class="preview-name">
                    <i id="previewIcon" class="fa-solid fa-seedling preview-icon" style="color: #10B981"></i>
                    <span id="previewName">Nom de la catégorie</span>
                </div>
                <p id="previewDescription" class="preview-desc">Description de la catégorie</p>
            </div>
        </div>
    </div>
</div>

<script>
// Synchroniser le color picker avec le champ texte
document.getElementById('colorPicker').addEventListener('input', function() {
    document.getElementById('colorHex').value = this.value;
    document.getElementById('previewIcon').style.color = this.value;
});

document.getElementById('colorHex').addEventListener('input', function() {
    document.getElementById('colorPicker').value = this.value;
    document.getElementById('previewIcon').style.color = this.value;
});

// Aperçu en temps réel
document.querySelector('input[name="name"]').addEventListener('input', function() {
    document.getElementById('previewName').textContent = this.value || 'Nom de la catégorie';
});

document.querySelector('input[name="emoji"]').addEventListener('input', function() {
    document.getElementById('previewEmoji').textContent = this.value || '🌾';
});

document.querySelector('input[name="icon"]').addEventListener('input', function() {
    const icon = document.getElementById('previewIcon');
    icon.className = 'fa-solid ' + (this.value || 'fa-seedling') + ' preview-icon';
});

document.querySelector('textarea[name="description"]').addEventListener('input', function() {
    document.getElementById('previewDescription').textContent = this.value || 'Description de la catégorie';
});
</script>
@endsection

