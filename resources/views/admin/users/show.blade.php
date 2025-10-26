@extends('layouts.admin')

@section('title', 'Détails utilisateur')
@section('page-title', 'Détails de l\'utilisateur')

{{-- 
    Vue différenciée selon le rôle :
    - ADMIN : Voit tout (stats complètes, actions admin, historique complet)
    - GESTIONNAIRE : Voit profil + publications (pas de modification user, pas de suppression)
    - VENDEUR : Voit uniquement son propre profil (si c'est lui-même)
--}}

@section('styles')
<style>
    .content-grid {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 24px;
    }

    .user-card {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 24px;
        height: fit-content;
    }

    .user-avatar-large {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        font-weight: 700;
        color: #fff;
        margin: 0 auto 20px;
    }

    .user-name {
        text-align: center;
        font-size: 20px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .user-email {
        text-align: center;
        font-size: 13px;
        color: #64748b;
        margin-bottom: 16px;
    }

    .user-badges {
        display: flex;
        gap: 8px;
        justify-content: center;
        margin-bottom: 20px;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-admin {
        background: #dbeafe;
        color: #2563eb;
    }

    .badge-gestionnaire {
        background: #ede9fe;
        color: #7c3aed;
    }

    .badge-vendeur {
        background: #fed7aa;
        color: #ea580c;
    }

    .badge-active {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .user-info-item {
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-info-item:last-child {
        border-bottom: none;
    }

    .user-info-icon {
        width: 36px;
        height: 36px;
        background: #f8fafc;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2563eb;
    }

    .user-info-content {
        flex: 1;
    }

    .user-info-label {
        font-size: 11px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 2px;
    }

    .user-info-value {
        font-size: 13px;
        color: #1e293b;
        font-weight: 500;
    }

    .user-actions {
        display: flex;
        gap: 8px;
        margin-top: 20px;
    }

    .btn {
        flex: 1;
        padding: 10px;
        font-size: 13px;
        font-weight: 500;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
        text-decoration: none;
        display: block;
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

    .stats-section {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 24px;
        margin-bottom: 24px;
    }

    .section-title {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 16px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .stat-card {
        background: #f8fafc;
        padding: 16px;
        border-radius: 8px;
        text-align: center;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #2563eb;
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 12px;
        color: #64748b;
    }

    .publications-section,
    .payments-section {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 24px;
        margin-bottom: 24px;
    }

    .item-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .item {
        display: flex;
        gap: 16px;
        padding: 14px;
        background: #f8fafc;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .item:hover {
        background: #f1f5f9;
    }

    .item-image {
        width: 80px;
        height: 80px;
        border-radius: 6px;
        object-fit: cover;
        background: #e2e8f0;
    }

    .item-content {
        flex: 1;
    }

    .item-title {
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 6px;
    }

    .item-meta {
        display: flex;
        gap: 12px;
        font-size: 12px;
        color: #64748b;
    }

    .item-status {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-validated {
        background: #d1fae5;
        color: #065f46;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .empty-state {
        text-align: center;
        padding: 32px;
        color: #94a3b8;
    }

    @media (max-width: 968px) {
        .content-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>
@endsection

@section('content')

{{-- Bouton retour en haut --}}
<a href="{{ route('admin.users.index') }}" style="display: inline-flex; align-items: center; gap: 8px; color: #64748b; font-size: 14px; font-weight: 500; margin-bottom: 16px; transition: all 0.2s;">
    <i class="fa-solid fa-arrow-left"></i>
    Retour à la liste des utilisateurs
</a>

{{-- Bannière d'identification du rôle --}}
<div style="background: 
    @if(auth()->user()->isAdmin()) 
        linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    @elseif(auth()->user()->isGestionnaire()) 
        linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
    @else 
        linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
    @endif
    color: #fff; padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; font-weight: 600;">
    <i class="fa-solid fa-user-shield"></i>
    Vous consultez en tant que : 
    @if(auth()->user()->isAdmin())
        <strong>ADMINISTRATEUR</strong> (Accès complet : modification + activation/désactivation)
    @elseif(auth()->user()->isGestionnaire())
        <strong>GESTIONNAIRE</strong> (Consultation uniquement : pas de modification possible)
    @else
        <strong>VENDEUR</strong> (Votre profil uniquement : vous pouvez le modifier)
    @endif
</div>

<div class="content-grid">
    <!-- Carte utilisateur (gauche) -->
    <div class="user-card">
        <div class="user-avatar-large">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <h2 class="user-name">{{ $user->name }}</h2>
        <div class="user-email">{{ $user->email }}</div>

        <div class="user-badges">
            <span class="badge badge-{{ $user->role }}">
                {{ ucfirst($user->role) }}
            </span>
            <span class="badge badge-{{ $user->is_active ? 'active' : 'inactive' }}">
                {{ $user->is_active ? 'Actif' : 'Inactif' }}
            </span>
        </div>

        <div style="border-top: 1px solid #e2e8f0; padding-top: 20px;">
            <div class="user-info-item">
                <div class="user-info-icon">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <div class="user-info-content">
                    <div class="user-info-label">Téléphone</div>
                    <div class="user-info-value">{{ $user->phone ?? 'Non renseigné' }}</div>
                </div>
            </div>

            @if($user->whatsapp)
            <div class="user-info-item">
                <div class="user-info-icon" style="color: #10b981;">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <div class="user-info-content">
                    <div class="user-info-label">WhatsApp</div>
                    <div class="user-info-value">{{ $user->whatsapp }}</div>
                </div>
            </div>
            @endif

            @if($user->address)
            <div class="user-info-item">
                <div class="user-info-icon">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div class="user-info-content">
                    <div class="user-info-label">Adresse</div>
                    <div class="user-info-value">{{ $user->address }}</div>
                </div>
            </div>
            @endif

            @if($user->category)
            <div class="user-info-item">
                <div class="user-info-icon">
                    <i class="fa-solid fa-tag"></i>
                </div>
                <div class="user-info-content">
                    <div class="user-info-label">Catégorie</div>
                    <div class="user-info-value">{{ ucfirst($user->category) }}</div>
                </div>
            </div>
            @endif

            <div class="user-info-item">
                <div class="user-info-icon">
                    <i class="fa-solid fa-calendar"></i>
                </div>
                <div class="user-info-content">
                    <div class="user-info-label">Inscription</div>
                    <div class="user-info-value">{{ $user->created_at->format('d/m/Y') }}</div>
                </div>
            </div>
        </div>

        {{-- Actions utilisateur : Différenciées par rôle --}}
        @if(auth()->user()->isAdmin())
            {{-- ADMIN : Peut tout modifier et désactiver/supprimer --}}
            <div style="background: #dbeafe; padding: 10px; border-radius: 6px; margin-bottom: 12px; font-size: 12px; color: #1e40af; text-align: center;">
                <i class="fa-solid fa-shield-halved"></i> <strong>MODE ADMIN</strong> : Vous pouvez modifier cet utilisateur
            </div>
            <div class="user-actions">
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                    <i class="fa-solid fa-edit"></i> Modifier
                </a>
                <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" style="flex: 1;">
                    @csrf
                    <button type="submit" class="btn {{ $user->is_active ? 'btn-danger' : 'btn-success' }}" style="width: 100%;">
                        <i class="fa-solid fa-{{ $user->is_active ? 'ban' : 'check' }}"></i> 
                        {{ $user->is_active ? 'Désactiver' : 'Activer' }}
                    </button>
                </form>
            </div>
        @elseif(auth()->user()->isGestionnaire())
            {{-- GESTIONNAIRE : Peut uniquement voir, pas modifier --}}
            <div style="background: #faf5ff; padding: 10px; border-radius: 6px; margin-bottom: 12px; font-size: 12px; color: #7c3aed; text-align: center;">
                <i class="fa-solid fa-eye"></i> <strong>MODE GESTIONNAIRE</strong> : Consultation uniquement
            </div>
            <div class="user-actions">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" style="width: 100%;">
                    <i class="fa-solid fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
        @elseif(auth()->user()->isVendeur() && auth()->id() === $user->id)
            {{-- VENDEUR : Peut modifier uniquement son propre profil --}}
            <div style="background: #ffedd5; padding: 10px; border-radius: 6px; margin-bottom: 12px; font-size: 12px; color: #c2410c; text-align: center;">
                <i class="fa-solid fa-user"></i> <strong>MON PROFIL</strong> : Vous pouvez modifier vos informations
            </div>
            <div class="user-actions">
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                    <i class="fa-solid fa-edit"></i> Modifier mon profil
                </a>
            </div>
        @endif
    </div>

    <!-- Contenu principal (droite) -->
    <div>
        {{-- Statistiques : Affichage selon le rôle --}}
        @if(auth()->user()->isAdmin() || auth()->user()->isGestionnaire())
            {{-- ADMIN et GESTIONNAIRE : Voient toutes les stats --}}
            <div class="stats-section">
                <h3 class="section-title">
                    <i class="fa-solid fa-chart-bar"></i> Statistiques
                </h3>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value">{{ $user->publications->count() }}</div>
                        <div class="stat-label">Publications</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ $user->publications->where('status', 'validee')->count() }}</div>
                        <div class="stat-label">Validées</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ $user->publications->where('status', 'en_attente')->count() }}</div>
                        <div class="stat-label">En attente</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ $user->payments->where('status', 'validee')->count() }}</div>
                        <div class="stat-label">Paiements</div>
                    </div>
                </div>
            </div>
        @elseif(auth()->user()->isVendeur() && auth()->id() === $user->id)
            {{-- VENDEUR : Voit uniquement ses propres stats --}}
            <div class="stats-section">
                <h3 class="section-title">
                    <i class="fa-solid fa-chart-bar"></i> Mes Statistiques
                </h3>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value">{{ $user->publications->count() }}</div>
                        <div class="stat-label">Mes Publications</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ $user->publications->where('status', 'validee')->count() }}</div>
                        <div class="stat-label">Publiées</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ $user->free_publications_count ?? 0 }}</div>
                        <div class="stat-label">Gratuites restantes</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ $user->payments->where('status', 'validee')->count() }}</div>
                        <div class="stat-label">Paiements validés</div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Publications récentes : Affichage selon le rôle --}}
        <div class="publications-section">
            <h3 class="section-title">
                <i class="fa-solid fa-rectangle-ad"></i> 
                @if(auth()->user()->isVendeur() && auth()->id() === $user->id)
                    Mes Publications
                @else
                    Publications récentes
                @endif
            </h3>
            @if($user->publications->count() > 0)
                <div class="item-list">
                    @foreach($user->publications->take(5) as $publication)
                        @php
                            $images = is_string($publication->images) ? json_decode($publication->images, true) : $publication->images;
                        @endphp
                        <div class="item">
                            @if($images && is_array($images) && count($images) > 0)
                                <img src="{{ asset('storage/' . $images[0]) }}" alt="{{ $publication->title }}" class="item-image">
                            @else
                                <div class="item-image" style="display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-image" style="font-size: 24px; color: #cbd5e1;"></i>
                                </div>
                            @endif
                            
                            <div class="item-content">
                                <div class="item-title">{{ $publication->title }}</div>
                                <div class="item-meta">
                                    <span><i class="fa-solid fa-tag"></i> {{ $publication->category?->name ?? 'Sans catégorie' }}</span>
                                    <span><i class="fa-solid fa-location-dot"></i> {{ $publication->location }}</span>
                                    <span><i class="fa-solid fa-clock"></i> {{ $publication->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            
                            <div>
                                @if($publication->status == 'en_attente')
                                    <span class="item-status status-pending">En attente</span>
                                @elseif($publication->status == 'validee')
                                    <span class="item-status status-validated">Validée</span>
                                @else
                                    <span class="item-status status-rejected">Rejetée</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                
                @if($user->publications->count() > 5)
                    <div style="text-align: center; margin-top: 16px;">
                        <a href="{{ route('admin.publications.index', ['user_id' => $user->id]) }}" style="color: #2563eb; font-size: 13px; font-weight: 500;">
                            Voir toutes les publications ({{ $user->publications->count() }})
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-rectangle-ad" style="font-size: 32px; margin-bottom: 8px; color: #cbd5e1;"></i>
                    <p style="font-size: 13px;">Aucune publication</p>
                </div>
            @endif
        </div>

        {{-- Paiements récents : Visible uniquement pour Admin et Gestionnaire --}}
        @if(auth()->user()->isAdmin() || auth()->user()->isGestionnaire() || (auth()->user()->isVendeur() && auth()->id() === $user->id))
        <div class="publications-section">
            <h3 class="section-title">
                <i class="fa-solid fa-credit-card"></i> 
                @if(auth()->user()->isVendeur() && auth()->id() === $user->id)
                    Mes Paiements
                @else
                    Paiements récents
                @endif
            </h3>
            @if($user->payments->count() > 0)
                <div class="item-list">
                    @foreach($user->payments->take(5) as $payment)
                        <div class="item">
                            @if($payment->proof_image)
                                <img src="{{ asset('storage/' . $payment->proof_image) }}" alt="Preuve" class="item-image">
                            @else
                                <div class="item-image" style="display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-receipt" style="font-size: 24px; color: #cbd5e1;"></i>
                                </div>
                            @endif
                            
                            <div class="item-content">
                                <div class="item-title">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</div>
                                <div class="item-meta">
                                    <span><i class="fa-solid fa-wallet"></i> {{ ucfirst($payment->method) }}</span>
                                    @if($payment->transaction_id)
                                        <span><i class="fa-solid fa-hashtag"></i> {{ $payment->transaction_id }}</span>
                                    @endif
                                    <span><i class="fa-solid fa-clock"></i> {{ $payment->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            
                            <div>
                                @if($payment->status == 'en_attente')
                                    <span class="item-status status-pending">En attente</span>
                                @elseif($payment->status == 'validee')
                                    <span class="item-status status-validated">Validé</span>
                                @else
                                    <span class="item-status status-rejected">Rejeté</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                
                @if($user->payments->count() > 5)
                    <div style="text-align: center; margin-top: 16px;">
                        <a href="{{ route('admin.payments.index', ['user_id' => $user->id]) }}" style="color: #2563eb; font-size: 13px; font-weight: 500;">
                            Voir tous les paiements ({{ $user->payments->count() }})
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-credit-card" style="font-size: 32px; margin-bottom: 8px; color: #cbd5e1;"></i>
                    <p style="font-size: 13px;">Aucun paiement</p>
                </div>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection
