@extends('layouts.vendeur')

@section('title', 'Mon Profil')
@section('page-title', 'Mon Profil Vendeur')

@section('styles')
<style>
    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .profile-card {
        background: #fff;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .profile-header {
        text-align: center;
        padding: 24px;
        background: linear-gradient(135deg, #F97316 0%, #FB923C 100%);
        border-radius: 12px;
        color: #fff;
        margin-bottom: 20px;
    }

    .profile-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        font-weight: 700;
        margin: 0 auto 16px;
        border: 4px solid rgba(255,255,255,0.3);
    }

    .profile-name {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .profile-role {
        font-size: 13px;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
    }

    .section-title {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e2e8f0;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-input {
        width: 100%;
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

    .btn-save {
        padding: 10px 24px;
        background: linear-gradient(135deg, #F97316 0%, #FB923C 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .stat-item {
        background: #f8fafc;
        padding: 14px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .stat-label {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        padding: 12px;
        background: #f8fafc;
        border-radius: 8px;
        margin-bottom: 10px;
        border: 1px solid #e2e8f0;
    }

    .info-label {
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-value {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
    }

    @media (max-width: 1024px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<!-- Success Messages -->
@if(session('status') === 'profile-updated')
<div style="background: linear-gradient(135deg, #10b981, #059669); color: #fff; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;">
    <i class="fa-solid fa-check-circle" style="font-size: 20px;"></i>
    <span style="font-weight: 600;">Profil mis à jour avec succès !</span>
</div>
@endif

@if(session('status') === 'password-updated')
<div style="background: linear-gradient(135deg, #10b981, #059669); color: #fff; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;">
    <i class="fa-solid fa-shield-halved" style="font-size: 20px;"></i>
    <span style="font-weight: 600;">Mot de passe modifié avec succès !</span>
</div>
@endif

<div class="profile-grid">
    <!-- Left Column -->
    <div>
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="profile-name">{{ $user->name }}</div>
            <div class="profile-role">🛍️ Vendeur</div>
        </div>

        <!-- Vendeur Stats -->
        <div class="profile-card">
            <div class="section-title">
                <i class="fa-solid fa-chart-line"></i> Mes Statistiques
            </div>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-label">Publications</div>
                    <div class="stat-value">{{ $user->publications()->count() }}</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Validées</div>
                    <div class="stat-value" style="color: #10b981;">{{ $user->publications()->where('status', 'validated')->count() }}</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">En attente</div>
                    <div class="stat-value" style="color: #F97316;">{{ $user->publications()->where('status', 'pending')->count() }}</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Gratuités</div>
                    <div class="stat-value" style="color: #6366F1;">{{ 3 - $user->publications()->where('is_free', true)->count() }}</div>
                </div>
            </div>
        </div>

        <!-- Account Info -->
        <div class="profile-card" style="margin-top: 20px;">
            <div class="section-title">
                <i class="fa-solid fa-info-circle"></i> Informations du compte
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fa-solid fa-calendar-plus"></i> Membre depuis</span>
                <span class="info-value">{{ $user->created_at->format('d/m/Y') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fa-solid fa-clock"></i> Dernière connexion</span>
                <span class="info-value">{{ $user->updated_at->diffForHumans() }}</span>
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fa-solid fa-badge-check"></i> Rôle</span>
                <span class="info-value" style="color: #F97316;">Vendeur</span>
            </div>
            @php
                $totalPaid = \App\Models\Payment::where('user_id', $user->id)->where('status', 'validated')->sum('amount');
            @endphp
            <div class="info-item">
                <span class="info-label"><i class="fa-solid fa-coins"></i> Total payé</span>
                <span class="info-value" style="color: #10b981;">{{ number_format($totalPaid, 0, ',', ' ') }} F</span>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div>
        <!-- Personal Info Form -->
        <div class="profile-card">
            <div class="section-title">
                <i class="fa-solid fa-user"></i> Informations Personnelles
            </div>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="fa-solid fa-signature"></i> Nom complet
                    </label>
                    <input type="text" id="name" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <span style="font-size: 12px; color: #ef4444;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fa-solid fa-envelope"></i> Email
                    </label>
                    <input type="email" id="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <span style="font-size: 12px; color: #ef4444;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                    <div class="form-group">
                        <label for="phone" class="form-label">
                            <i class="fa-solid fa-phone"></i> Téléphone
                        </label>
                        <input type="tel" id="phone" name="phone" class="form-input" value="{{ old('phone', $user->phone) }}">
                    </div>

                    <div class="form-group">
                        <label for="whatsapp" class="form-label">
                            <i class="fa-brands fa-whatsapp"></i> WhatsApp
                        </label>
                        <input type="tel" id="whatsapp" name="whatsapp" class="form-input" value="{{ old('whatsapp', $user->whatsapp) }}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="address" class="form-label">
                        <i class="fa-solid fa-location-dot"></i> Adresse
                    </label>
                    <input type="text" id="address" name="address" class="form-input" value="{{ old('address', $user->address) }}">
                </div>

                <div style="text-align: right; padding-top: 16px; border-top: 1px solid #e2e8f0;">
                    <button type="submit" class="btn-save">
                        <i class="fa-solid fa-check"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>

        <!-- Password Form -->
        <div class="profile-card" style="margin-top: 20px;">
            <div class="section-title">
                <i class="fa-solid fa-lock"></i> Modifier le mot de passe
            </div>
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="current_password" class="form-label">
                        <i class="fa-solid fa-key"></i> Mot de passe actuel
                    </label>
                    <input type="password" id="current_password" name="current_password" class="form-input" autocomplete="current-password">
                    @error('current_password')
                        <span style="font-size: 12px; color: #ef4444;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fa-solid fa-lock"></i> Nouveau mot de passe
                    </label>
                    <input type="password" id="password" name="password" class="form-input" autocomplete="new-password">
                    @error('password')
                        <span style="font-size: 12px; color: #ef4444;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        <i class="fa-solid fa-lock"></i> Confirmer le mot de passe
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" autocomplete="new-password">
                </div>

                <div style="text-align: right; padding-top: 16px; border-top: 1px solid #e2e8f0;">
                    <button type="submit" class="btn-save">
                        <i class="fa-solid fa-shield-halved"></i> Changer le mot de passe
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
