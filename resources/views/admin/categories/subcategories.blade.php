@extends('layouts.admin')

@section('title', 'Sous-catégories')
@section('page-title', 'Sous-catégories')

@section('styles')
<style>
    * {
        font-family: 'Inter', sans-serif;
    }

    .page-container {
        padding: 16px;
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

    .header-section {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .header-emoji {
        font-size: 40px;
    }

    .header-title {
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
    }

    .header-slug {
        font-size: 11px;
        color: #64748b;
        background: #f8fafc;
        padding: 4px 8px;
        border-radius: 4px;
        font-family: monospace;
        margin-top: 4px;
        display: inline-block;
    }

    .btn-edit-category {
        padding: 8px 14px;
        background: #f1f5f9;
        color: #475569;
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

    .btn-edit-category:hover {
        background: #e2e8f0;
    }

    .grid-layout {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 16px;
    }

    @media (max-width: 1024px) {
        .grid-layout {
            grid-template-columns: 1fr;
        }
    }

    .form-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px;
        position: sticky;
        top: 16px;
        height: fit-content;
    }

    .form-title {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-group {
        margin-bottom: 14px;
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

    .btn {
        padding: 8px 16px;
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
        width: 100%;
        justify-content: center;
    }

    .btn-primary {
        background: #10B981;
        color: #fff;
    }

    .btn-primary:hover {
        background: #059669;
    }

    .list-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .list-header {
        background: #f8fafc;
        padding: 12px 16px;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .subcat-item {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: background 0.2s;
    }

    .subcat-item:hover {
        background: #f8fafc;
    }

    .subcat-item:last-child {
        border-bottom: none;
    }

    .subcat-info {
        flex: 1;
    }

    .subcat-name {
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 2px;
    }

    .subcat-meta {
        font-size: 11px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .subcat-actions {
        display: flex;
        gap: 6px;
    }

    .action-btn {
        padding: 6px 10px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .action-btn.edit {
        background: #e0e7ff;
        color: #4338ca;
    }

    .action-btn.edit:hover {
        background: #c7d2fe;
    }

    .action-btn.delete {
        background: #fee2e2;
        color: #991b1b;
    }

    .action-btn.delete:hover {
        background: #fecaca;
    }

    .badge {
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .badge.success {
        background: #d1fae5;
        color: #065f46;
    }

    .badge.danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 48px;
        color: #e2e8f0;
        margin-bottom: 12px;
    }

    /* Modal */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .modal.active {
        display: flex;
    }

    .modal-content {
        background: #fff;
        border-radius: 12px;
        max-width: 500px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
    }

    .modal-header {
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .modal-title {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
    }

    .modal-close {
        width: 32px;
        height: 32px;
        border: none;
        background: #f1f5f9;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        transition: all 0.2s;
    }

    .modal-close:hover {
        background: #e2e8f0;
    }

    .modal-body {
        padding: 20px;
    }

    .modal-footer {
        padding: 16px 20px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

    .btn-modal {
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .btn-modal.primary {
        background: #2563EB;
        color: #fff;
    }

    .btn-modal.primary:hover {
        background: #1d4ed8;
    }

    .btn-modal.secondary {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-modal.secondary:hover {
        background: #e2e8f0;
    }
</style>
@endsection

@section('content')
<div class="page-container">
    <a href="{{ route('admin.categories.index') }}" class="back-btn">
        <i class="fa-solid fa-arrow-left"></i> Retour aux catégories
    </a>

    <!-- Header -->
    <div class="header-section">
        <div class="header-left">
            @if($category->emoji)
                <span class="header-emoji">{{ $category->emoji }}</span>
            @endif
            <div>
                <div class="header-title">Sous-catégories : {{ $category->name }}</div>
                <span class="header-slug">{{ $category->slug }}</span>
            </div>
        </div>
        <a href="{{ route('admin.categories.edit', $category) }}" class="btn-edit-category">
            <i class="fa-solid fa-pen"></i> Modifier la catégorie
        </a>
    </div>

    <!-- Grid Layout -->
    <div class="grid-layout">
        <!-- Formulaire (gauche) -->
        <div class="form-card">
            <div class="form-title">
                <i class="fa-solid fa-plus-circle" style="color: #10B981;"></i>
                Nouvelle Sous-catégorie
            </div>

            <form action="{{ route('admin.categories.subcategories.store', $category) }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">
                        Nom <span class="required">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           value="{{ old('name') }}"
                           class="form-input @error('name') error @enderror"
                           placeholder="Ex: Vente de Bétail"
                           required>
                    @error('name')
                        <p class="form-error"><i class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" 
                              rows="2"
                              class="form-input"
                              style="resize: none;"
                              placeholder="Description optionnelle...">{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Ordre d'affichage</label>
                    <input type="number" 
                           name="order" 
                           value="{{ old('order', 0) }}"
                           min="0"
                           class="form-input">
                    <p class="form-hint">Plus petit = affiché en premier</p>
                </div>

                <div class="form-group">
                    <label class="checkbox-wrapper">
                        <input type="checkbox" 
                               name="is_active" 
                               value="1" 
                               {{ old('is_active', true) ? 'checked' : '' }}
                               class="checkbox">
                        <span style="font-size: 13px; color: #334155;">
                            <i class="fa-solid fa-check-circle" style="color: #10B981;"></i>
                            <strong>Active</strong>
                        </span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Ajouter la sous-catégorie
                </button>
            </form>
        </div>

        <!-- Liste (droite) -->
        <div class="list-card">
            <div class="list-header">
                <span>{{ $category->subcategories->count() }} sous-catégorie(s)</span>
            </div>

            @forelse($category->subcategories as $subcategory)
            <div class="subcat-item">
                <div class="subcat-info">
                    <div class="subcat-name">{{ $subcategory->name }}</div>
                    <div class="subcat-meta">
                        <span>Ordre: {{ $subcategory->order }}</span>
                        <span>•</span>
                        <span>{{ $subcategory->publications_count }} publication(s)</span>
                        <span>•</span>
                        @if($subcategory->is_active)
                            <span class="badge success">Actif</span>
                        @else
                            <span class="badge danger">Inactif</span>
                        @endif
                    </div>
                </div>
                <div class="subcat-actions">
                    <button type="button" 
                            class="action-btn edit"
                            onclick="openEditModal({{ $subcategory->id }}, '{{ addslashes($subcategory->name) }}', '{{ addslashes($subcategory->description ?? '') }}', {{ $subcategory->order }}, {{ $subcategory->is_active ? 'true' : 'false' }})"
                            title="Modifier">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <form action="{{ route('admin.subcategories.destroy', $subcategory) }}" 
                          method="POST" 
                          style="display: inline;"
                          onsubmit="return confirm('Supprimer cette sous-catégorie ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="action-btn delete"
                                title="Supprimer">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <i class="fa-solid fa-list"></i>
                <p>Aucune sous-catégorie pour le moment</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal Edition -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-title">Modifier la sous-catégorie</div>
            <button type="button" class="modal-close" onclick="closeEditModal()">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">
                        Nom <span class="required">*</span>
                    </label>
                    <input type="text" 
                           id="editName"
                           name="name" 
                           class="form-input"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea id="editDescription"
                              name="description" 
                              rows="2"
                              class="form-input"
                              style="resize: none;"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Ordre d'affichage</label>
                    <input type="number" 
                           id="editOrder"
                           name="order" 
                           min="0"
                           class="form-input">
                </div>

                <div class="form-group">
                    <label class="checkbox-wrapper">
                        <input type="checkbox" 
                               id="editIsActive"
                               name="is_active" 
                               value="1"
                               class="checkbox">
                        <span style="font-size: 13px; color: #334155;">
                            <strong>Active</strong>
                        </span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal secondary" onclick="closeEditModal()">
                    <i class="fa-solid fa-times"></i> Annuler
                </button>
                <button type="submit" class="btn-modal primary">
                    <i class="fa-solid fa-save"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, name, description, order, isActive) {
    const modal = document.getElementById('editModal');
    const form = document.getElementById('editForm');
    
    form.action = '/admin/subcategories/' + id;
    document.getElementById('editName').value = name;
    document.getElementById('editDescription').value = description;
    document.getElementById('editOrder').value = order;
    document.getElementById('editIsActive').checked = isActive;
    
    modal.classList.add('active');
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    modal.classList.remove('active');
}

// Fermer le modal en cliquant sur le fond
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});

// Fermer avec Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeEditModal();
    }
});
</script>
@endsection
