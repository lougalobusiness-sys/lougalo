@extends('layouts.' . (Auth::user()->role === 'admin' ? 'admin' : 'vendeur'))

@section('title', 'Mon Profil')

@section('content')
<div class="content-wrapper">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">
                <i class="fa-solid fa-user-circle"></i>
                Mon Profil
            </h1>
            <p class="page-description">Gérez vos informations personnelles et paramètres de compte</p>
        </div>
    </div>

    @if(session('status') === 'profile-updated')
        <div class="alert-success">
            <i class="fa-solid fa-check-circle"></i>
            Votre profil a été mis à jour avec succès !
        </div>
    @endif

    @if(session('status') === 'password-updated')
        <div class="alert-success">
            <i class="fa-solid fa-shield-halved"></i>
            Votre mot de passe a été modifié avec succès !
        </div>
    @endif

    <div class="profile-grid">
        <!-- Informations Personnelles -->
        <div class="profile-card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fa-solid fa-user"></i>
                    Informations Personnelles
                </h2>
            </div>
            
            <form method="POST" action="{{ route('profile.update') }}" class="profile-form">
                @csrf
                @method('PATCH')

                <div class="form-grid">
                    <!-- Nom -->
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="fa-solid fa-signature"></i>
                            Nom complet
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-input @error('name') error @enderror"
                            value="{{ old('name', $user->name) }}"
                            required
                        >
                        @error('name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fa-solid fa-envelope"></i>
                            Email
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input @error('email') error @enderror"
                            value="{{ old('email', $user->email) }}"
                            required
                        >
                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Téléphone -->
                    <div class="form-group">
                        <label for="phone" class="form-label">
                            <i class="fa-solid fa-phone"></i>
                            Téléphone
                        </label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            class="form-input @error('phone') error @enderror"
                            value="{{ old('phone', $user->phone) }}"
                            placeholder="+221 77 123 45 67"
                        >
                        @error('phone')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- WhatsApp -->
                    <div class="form-group">
                        <label for="whatsapp" class="form-label">
                            <i class="fa-brands fa-whatsapp"></i>
                            WhatsApp
                        </label>
                        <input 
                            type="tel" 
                            id="whatsapp" 
                            name="whatsapp" 
                            class="form-input @error('whatsapp') error @enderror"
                            value="{{ old('whatsapp', $user->whatsapp) }}"
                            placeholder="+221 77 123 45 67"
                        >
                        @error('whatsapp')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Adresse -->
                    <div class="form-group full-width">
                        <label for="address" class="form-label">
                            <i class="fa-solid fa-location-dot"></i>
                            Adresse
                        </label>
                        <input 
                            type="text" 
                            id="address" 
                            name="address" 
                            class="form-input @error('address') error @enderror"
                            value="{{ old('address', $user->address) }}"
                            placeholder="Louga, Sénégal"
                        >
                        @error('address')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="fa-solid fa-check"></i>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>

        <!-- Modifier le mot de passe -->
        <div class="profile-card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fa-solid fa-lock"></i>
                    Sécurité
                </h2>
            </div>
            
            <form method="POST" action="{{ route('password.update') }}" class="profile-form">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="current_password" class="form-label">
                        <i class="fa-solid fa-key"></i>
                        Mot de passe actuel
                    </label>
                    <input 
                        type="password" 
                        id="current_password" 
                        name="current_password" 
                        class="form-input @error('current_password') error @enderror"
                        autocomplete="current-password"
                    >
                    @error('current_password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fa-solid fa-lock"></i>
                        Nouveau mot de passe
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input @error('password') error @enderror"
                        autocomplete="new-password"
                    >
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        <i class="fa-solid fa-lock"></i>
                        Confirmer le mot de passe
                    </label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        class="form-input"
                        autocomplete="new-password"
                    >
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="fa-solid fa-shield-halved"></i>
                        Changer le mot de passe
                    </button>
                </div>
            </form>
        </div>

        <!-- Informations du compte -->
        <div class="profile-card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fa-solid fa-info-circle"></i>
                    Informations du compte
                </h2>
            </div>
            
            <div class="account-info">
                <div class="info-item">
                    <span class="info-label">
                        <i class="fa-solid fa-user-tag"></i>
                        Rôle
                    </span>
                    <span class="info-value role-{{ $user->role }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>

                <div class="info-item">
                    <span class="info-label">
                        <i class="fa-solid fa-calendar-plus"></i>
                        Membre depuis
                    </span>
                    <span class="info-value">
                        {{ $user->created_at->format('d/m/Y') }}
                    </span>
                </div>

                <div class="info-item">
                    <span class="info-label">
                        <i class="fa-solid fa-clock"></i>
                        Dernière modification
                    </span>
                    <span class="info-value">
                        {{ $user->updated_at->format('d/m/Y à H:i') }}
                    </span>
                </div>

                @if($user->role === 'vendeur')
                <div class="info-item">
                    <span class="info-label">
                        <i class="fa-solid fa-rectangle-ad"></i>
                        Publications
                    </span>
                    <span class="info-value">
                        {{ $user->publications()->count() }} annonce(s)
                    </span>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .content-wrapper {
        padding: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .page-header {
        margin-bottom: 24px;
    }

    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 8px 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-title i {
        color: #F97316;
        font-size: 28px;
    }

    .page-description {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .alert-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #fff;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 500;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        animation: slideInDown 0.3s ease-out;
    }

    .alert-success i {
        font-size: 18px;
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .profile-grid {
        display: grid;
        gap: 20px;
    }

    .profile-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .card-title {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-title i {
        color: #F97316;
        font-size: 18px;
    }

    .profile-form {
        padding: 20px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-label i {
        color: #94a3b8;
        font-size: 14px;
    }

    .form-input {
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        color: #1e293b;
        transition: all 0.2s;
    }

    .form-input:focus {
        outline: none;
        border-color: #F97316;
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
    }

    .form-input.error {
        border-color: #ef4444;
    }

    .error-message {
        font-size: 12px;
        color: #ef4444;
        margin-top: 4px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        padding-top: 16px;
        border-top: 1px solid #e2e8f0;
    }

    .btn-save {
        padding: 10px 24px;
        background: linear-gradient(135deg, #F97316 0%, #FB923C 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .btn-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
    }

    .btn-save i {
        font-size: 15px;
    }

    /* Account Info */
    .account-info {
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .info-label {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-label i {
        color: #94a3b8;
        font-size: 14px;
    }

    .info-value {
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
    }

    .info-value.role-admin {
        color: #2563EB;
    }

    .info-value.role-vendeur {
        color: #F97316;
    }

    .info-value.role-gestionnaire {
        color: #8b5cf6;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .content-wrapper {
            padding: 16px;
        }

        .page-title {
            font-size: 20px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .card-header {
            padding: 14px 16px;
        }

        .profile-form,
        .account-info {
            padding: 16px;
        }
    }
</style>
@endsection
