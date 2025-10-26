@extends('layouts.admin')

@section('title', 'Modifier un utilisateur')
@section('page-title', 'Modifier l\'utilisateur')

@section('styles')
<style>
    .breadcrumb-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.2s;
        padding: 8px 12px;
        border-radius: 6px;
    }

    .breadcrumb-link:hover {
        color: #2563EB;
        background: #f1f5f9;
    }

    .form-container {
        max-width: 800px;
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 24px;
    }

    .user-header {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px;
        background: #f8fafc;
        border-radius: 8px;
        margin-bottom: 24px;
    }

    .user-avatar {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
        color: #fff;
    }

    .user-info h2 {
        font-size: 18px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .user-meta {
        display: flex;
        gap: 12px;
        align-items: center;
        font-size: 12px;
        color: #64748b;
    }

    .form-section {
        margin-bottom: 24px;
    }

    .section-title {
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #334155;
        margin-bottom: 6px;
    }

    .form-label .required {
        color: #ef4444;
    }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        padding: 10px 12px;
        font-size: 13px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-input.error,
    .form-select.error,
    .form-textarea.error {
        border-color: #ef4444;
    }

    .form-error {
        display: block;
        font-size: 12px;
        color: #ef4444;
        margin-top: 4px;
    }

    .form-hint {
        display: block;
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
    }

    .form-checkbox {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px;
        background: #f8fafc;
        border-radius: 6px;
        cursor: pointer;
    }

    .form-checkbox input {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .form-checkbox label {
        font-size: 13px;
        font-weight: 500;
        color: #334155;
        cursor: pointer;
        margin: 0;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 24px;
        padding-top: 24px;
        border-top: 1px solid #e2e8f0;
    }

    .btn {
        padding: 10px 24px;
        font-size: 13px;
        font-weight: 500;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-primary {
        background: #2563EB;
        color: #fff;
    }

    .btn-primary:hover {
        background: #1d4ed8;
    }

    .btn-secondary {
        background: #f1f5f9;
        color: #64748b;
    }

    .btn-secondary:hover {
        background: #e2e8f0;
    }

    .btn-danger {
        background: #ef4444;
        color: #fff;
    }

    .btn-danger:hover {
        background: #dc2626;
    }

    .role-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .role-badge.admin {
        background: #dbeafe;
        color: #2563eb;
    }

    .role-badge.gestionnaire {
        background: #ede9fe;
        color: #7c3aed;
    }

    .role-badge.vendeur {
        background: #fed7aa;
        color: #ea580c;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-badge.active {
        background: #d1fae5;
        color: #065f46;
    }

    .status-badge.inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<x-validation-errors />

<!-- Breadcrumb / Back Link -->
<div style="margin-bottom: 20px;">
    <a href="{{ route('admin.users.index') }}" class="breadcrumb-link">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Retour à la liste des utilisateurs</span>
    </a>
</div>

<div class="form-container">
    <!-- En-tête utilisateur -->
    <div class="user-header">
        <div class="user-avatar">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div class="user-info">
            <h2>{{ $user->name }}</h2>
            <div class="user-meta">
                <span class="role-badge {{ $user->role }}">{{ ucfirst($user->role) }}</span>
                <span class="status-badge {{ $user->is_active ? 'active' : 'inactive' }}">
                    {{ $user->is_active ? 'Actif' : 'Inactif' }}
                </span>
                <span>
                    <i class="fa-solid fa-calendar"></i>
                    Inscrit {{ $user->created_at->diffForHumans() }}
                </span>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Informations de base -->
        <div class="form-section">
            <h3 class="section-title">
                <i class="fa-solid fa-user"></i> Informations de base
            </h3>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">
                        Nom complet <span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        class="form-input @error('name') error @enderror" 
                        value="{{ old('name', $user->name) }}"
                        placeholder="Ex: Amadou Diallo"
                        required
                    >
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Email <span class="required">*</span>
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        class="form-input @error('email') error @enderror" 
                        value="{{ old('email', $user->email) }}"
                        placeholder="Ex: amadou@example.com"
                        required
                    >
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Téléphone <span class="required">*</span>
                    </label>
                    <input 
                        type="tel" 
                        name="phone" 
                        class="form-input @error('phone') error @enderror" 
                        value="{{ old('phone', $user->phone) }}"
                        placeholder="Ex: 77 123 45 67"
                        required
                    >
                    @error('phone')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">WhatsApp</label>
                    <input 
                        type="tel" 
                        name="whatsapp" 
                        class="form-input @error('whatsapp') error @enderror" 
                        value="{{ old('whatsapp', $user->whatsapp) }}"
                        placeholder="Ex: 77 123 45 67"
                    >
                    @error('whatsapp')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label class="form-label">Adresse</label>
                    <input 
                        type="text" 
                        name="address" 
                        class="form-input @error('address') error @enderror" 
                        value="{{ old('address', $user->address) }}"
                        placeholder="Ex: Louga, Quartier Grand Louga"
                    >
                    @error('address')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Rôle et permissions -->
        <div class="form-section">
            <h3 class="section-title">
                <i class="fa-solid fa-shield"></i> Rôle et permissions
            </h3>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">
                        Rôle <span class="required">*</span>
                    </label>
                    <select 
                        name="role" 
                        id="roleSelect"
                        class="form-select @error('role') error @enderror"
                        required
                        onchange="toggleCategoryField()"
                    >
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrateur</option>
                        <option value="gestionnaire" {{ old('role', $user->role) == 'gestionnaire' ? 'selected' : '' }}>Gestionnaire</option>
                        <option value="vendeur" {{ old('role', $user->role) == 'vendeur' ? 'selected' : '' }}>Vendeur</option>
                    </select>
                    @error('role')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" id="categoryField" style="display: none;">
                    <label class="form-label">Catégorie spécialisée</label>
                    <select 
                        name="category" 
                        class="form-select @error('category') error @enderror"
                    >
                        <option value="">Toutes catégories</option>
                        <option value="vehicules" {{ old('category', $user->category) == 'vehicules' ? 'selected' : '' }}>Véhicules</option>
                        <option value="immobilier" {{ old('category', $user->category) == 'immobilier' ? 'selected' : '' }}>Immobilier</option>
                        <option value="electronique" {{ old('category', $user->category) == 'electronique' ? 'selected' : '' }}>Électronique</option>
                        <option value="mode" {{ old('category', $user->category) == 'mode' ? 'selected' : '' }}>Mode & Beauté</option>
                        <option value="maison" {{ old('category', $user->category) == 'maison' ? 'selected' : '' }}>Maison & Jardin</option>
                        <option value="services" {{ old('category', $user->category) == 'services' ? 'selected' : '' }}>Services</option>
                        <option value="autres" {{ old('category', $user->category) == 'autres' ? 'selected' : '' }}>Autres</option>
                    </select>
                    @error('category')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                    <span class="form-hint">Catégorie principale si vendeur spécialisé (optionnel)</span>
                </div>

                <div class="form-group full-width">
                    <div class="form-checkbox">
                        <input 
                            type="checkbox" 
                            id="is_active" 
                            name="is_active" 
                            value="1"
                            {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                        >
                        <label for="is_active">
                            Compte actif
                            <span class="form-hint" style="display: inline; margin-left: 8px;">
                                (Décochez pour désactiver le compte)
                            </span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sécurité (optionnel) -->
        <div class="form-section">
            <h3 class="section-title">
                <i class="fa-solid fa-lock"></i> Changer le mot de passe (optionnel)
            </h3>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nouveau mot de passe</label>
                    <input 
                        type="password" 
                        name="password" 
                        class="form-input @error('password') error @enderror"
                        placeholder="••••••••"
                    >
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                    <span class="form-hint">Laisser vide pour conserver l'ancien</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Confirmer le mot de passe</label>
                    <input 
                        type="password" 
                        name="password_confirmation" 
                        class="form-input"
                        placeholder="••••••••"
                    >
                    <span class="form-hint">Ressaisir le nouveau mot de passe</span>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-times"></i> Annuler
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Enregistrer les modifications
            </button>
        </div>
    </form>

    <!-- Zone dangereuse -->
    <div class="form-section" style="margin-top: 32px; padding-top: 24px; border-top: 2px solid #fee2e2;">
        <h3 class="section-title" style="color: #dc2626;">
            <i class="fa-solid fa-exclamation-triangle"></i> Zone dangereuse
        </h3>
        <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 16px;">
            <p style="font-size: 13px; color: #991b1b; margin-bottom: 12px;">
                La suppression de cet utilisateur est irréversible. Toutes ses publications et données seront également supprimées.
            </p>
            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fa-solid fa-trash"></i> Supprimer cet utilisateur
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleCategoryField() {
        const roleSelect = document.getElementById('roleSelect');
        const categoryField = document.getElementById('categoryField');
        
        if (roleSelect.value === 'vendeur') {
            categoryField.style.display = 'block';
        } else {
            categoryField.style.display = 'none';
        }
    }

    // Vérifier au chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
        toggleCategoryField();
    });
</script>
@endsection
