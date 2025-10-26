@extends('layouts.gestionnaire')

@section('title', 'Détails Publication')

@section('styles')
<style>
    /* Retour button */
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 16px;
        transition: all 0.2s;
    }

    .back-link:hover {
        color: #2563EB;
        gap: 12px;
    }

    /* Layout */
    .content-grid {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 24px;
    }

    .main-content {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 24px;
    }

    .sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* Status Header */
    .status-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px;
        background: #f8fafc;
        border-radius: 8px;
        margin-bottom: 24px;
    }

    .status-badge {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .status-badge.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-badge.validated {
        background: #d1fae5;
        color: #065f46;
    }

    .status-badge.rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    /* Image Gallery */
    .gallery {
        margin-bottom: 32px;
    }

    .main-image {
        width: 100%;
        height: 450px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 16px;
        cursor: pointer;
        transition: transform 0.2s;
    }

    .main-image:hover {
        transform: scale(1.01);
    }

    .thumbnail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 12px;
    }

    .thumbnail {
        width: 100%;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.2s;
    }

    .thumbnail:hover,
    .thumbnail.active {
        border-color: #2563EB;
        transform: scale(1.05);
    }

    /* Publication Info */
    .pub-title {
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 16px;
    }

    .pub-meta {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        padding: 16px;
        background: #f8fafc;
        border-radius: 8px;
        margin-bottom: 24px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #64748b;
    }

    .meta-item i {
        color: #2563EB;
    }

    .section-title {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .description {
        font-size: 14px;
        color: #475569;
        line-height: 1.7;
        white-space: pre-wrap;
    }

    /* Sidebar Cards */
    .card {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 20px;
    }

    .card-title {
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .user-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: 700;
        color: #fff;
    }

    .user-details h3 {
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 2px;
    }

    .user-details p {
        font-size: 12px;
        color: #64748b;
        margin: 0;
    }

    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .info-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
    }

    .info-list li:last-child {
        border-bottom: none;
    }

    .info-list i {
        width: 20px;
        color: #64748b;
    }

    .info-list a {
        color: #2563EB;
        text-decoration: none;
    }

    .info-list a:hover {
        text-decoration: underline;
    }

    /* Actions */
    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .btn-action {
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-validate {
        background: #10b981;
        color: #fff;
    }

    .btn-validate:hover {
        background: #059669;
    }

    .btn-reject {
        background: #ef4444;
        color: #fff;
    }

    .btn-reject:hover {
        background: #dc2626;
    }

    .btn-edit {
        background: #2563EB;
        color: #fff;
    }

    .btn-edit:hover {
        background: #1d4ed8;
    }

    .btn-delete {
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }

    .btn-delete:hover {
        background: #fee2e2;
        color: #dc2626;
        border-color: #fecaca;
    }

    /* Rejection Reason */
    .rejection-box {
        padding: 16px;
        background: #fef2f2;
        border-left: 4px solid #ef4444;
        border-radius: 8px;
        margin-bottom: 24px;
    }

    .rejection-box h4 {
        font-size: 14px;
        font-weight: 600;
        color: #991b1b;
        margin-bottom: 8px;
    }

    .rejection-box p {
        font-size: 13px;
        color: #991b1b;
        margin: 0;
    }

    /* Modal */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal.active {
        display: flex;
    }

    .modal-content {
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        max-width: 500px;
        width: 90%;
    }

    .modal-header {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .modal-footer {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 20px;
    }

    /* Lightbox */
    .lightbox {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.95);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    .lightbox.active {
        display: flex;
    }

    .lightbox img {
        max-width: 90%;
        max-height: 90vh;
        border-radius: 8px;
    }

    .lightbox-close {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        border: none;
        border-radius: 50%;
        color: #fff;
        font-size: 20px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .lightbox-close:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    /* Detail items */
    .detail-item {
        padding: 12px;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .detail-label {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 6px;
        font-weight: 500;
    }

    .detail-value {
        font-size: 14px;
        color: #1e293b;
        font-weight: 600;
    }

    @media (max-width: 968px) {
        .content-grid {
            grid-template-columns: 1fr;
        }

        .main-image {
            height: 300px;
        }
    }
</style>
@endsection

@section('content')
<a href="{{ route('gestionnaire.publications.index') }}" class="back-link">
    <i class="fa-solid fa-arrow-left"></i>
    Retour à la liste
</a>

<div class="content-grid">
    <!-- Main Content -->
    <div class="main-content">
        <!-- Status Header -->
        <div class="status-header">
            @if($publication->status == 'pending')
                <span class="status-badge pending">
                    <i class="fa-solid fa-clock"></i> En attente de validation
                </span>
            @elseif($publication->status == 'validated')
                <span class="status-badge validated">
                    <i class="fa-solid fa-check-circle"></i> Validée
                </span>
            @elseif($publication->status == 'rejected')
                <span class="status-badge rejected">
                    <i class="fa-solid fa-times-circle"></i> Rejetée
                </span>
            @endif
            
            <div style="font-size: 12px; color: #64748b;">
                <i class="fa-solid fa-eye"></i> {{ $publication->views_count ?? 0 }} vues
            </div>
        </div>

        <!-- Rejection Reason -->
        @if($publication->status == 'rejected' && $publication->rejection_reason)
        <div class="rejection-box">
            <h4><i class="fa-solid fa-exclamation-triangle"></i> Motif du rejet</h4>
            <p>{{ $publication->rejection_reason }}</p>
        </div>
        @endif

        <!-- Image Gallery -->
        @php
            $images = is_string($publication->images) ? json_decode($publication->images, true) : $publication->images;
        @endphp
        <div class="gallery">
            @if($images && is_array($images) && count($images) > 0)
                <img src="{{ asset('storage/' . $images[0]) }}" alt="{{ $publication->title }}" class="main-image" id="mainImage" onclick="openLightbox(this.src)">
                
                @if(count($images) > 1)
                <div class="thumbnail-grid">
                    @foreach($images as $index => $image)
                        <img 
                            src="{{ asset('storage/' . $image) }}" 
                            alt="Image {{ $index + 1 }}" 
                            class="thumbnail {{ $index == 0 ? 'active' : '' }}"
                            onclick="changeMainImage(this)"
                        >
                    @endforeach
                </div>
                @endif
            @else
                <div style="width: 100%; height: 450px; background: #f1f5f9; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-direction: column; gap: 12px;">
                    <i class="fa-solid fa-image" style="font-size: 64px; color: #cbd5e1;"></i>
                    <p style="color: #94a3b8; font-size: 14px;">Aucune image disponible</p>
                </div>
            @endif
        </div>

        <!-- Title -->
        <h1 class="pub-title">{{ $publication->title }}</h1>

        <!-- Meta -->
        <div class="pub-meta">
            <div class="meta-item">
                <i class="fa-solid fa-tag"></i>
                <strong>{{ $publication->category?->emoji }} {{ $publication->category?->name ?? 'Sans catégorie' }}</strong>
                @if($publication->subcategory)
                    <span style="color: #F97316; margin-left: 8px;">› {{ $publication->subcategory->name }}</span>
                @endif
            </div>
            <div class="meta-item">
                <i class="fa-solid fa-location-dot"></i>
                {{ $publication->location }}
            </div>
            <div class="meta-item">
                <i class="fa-solid fa-calendar"></i>
                Publié {{ $publication->created_at->diffForHumans() }}
            </div>
            @if($publication->is_premium)
            <div class="meta-item">
                <i class="fa-solid fa-star" style="color: #f59e0b;"></i>
                <strong style="color: #f59e0b;">Publication Premium</strong>
            </div>
            @endif
        </div>

        <!-- Description -->
        <div style="margin-bottom: 32px;">
            <h3 class="section-title">
                <i class="fa-solid fa-align-left"></i>
                Description
            </h3>
            <div class="description">{{ $publication->description }}</div>
        </div>

        <!-- Détails du Produit -->
        <div style="margin-bottom: 32px;">
            <h3 class="section-title">
                <i class="fa-solid fa-info-circle"></i>
                Détails du Produit
            </h3>
            <div class="info-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                <!-- Prix -->
                <div class="detail-item">
                    <div class="detail-label">💰 Prix</div>
                    <div class="detail-value">
                        @if($publication->price)
                            <strong style="font-size: 18px; color: #059669;">{{ number_format($publication->price, 0, ',', ' ') }} FCFA</strong>
                            <span style="display: block; font-size: 12px; color: #64748b; margin-top: 2px;">
                                @if($publication->price_type == 'fixed')
                                    Prix fixe
                                @elseif($publication->price_type == 'negotiable')
                                    Négociable
                                @else
                                    Sur devis
                                @endif
                            </span>
                        @else
                            <span style="color: #64748b;">Sur devis</span>
                        @endif
                    </div>
                </div>

                <!-- État -->
                <div class="detail-item">
                    <div class="detail-label">📦 État</div>
                    <div class="detail-value">
                        @if($publication->condition == 'new')
                            <span style="color: #059669; font-weight: 600;">✨ Neuf</span>
                        @elseif($publication->condition == 'used')
                            <span style="color: #f59e0b; font-weight: 600;">🔄 Occasion</span>
                        @else
                            <span style="color: #0ea5e9; font-weight: 600;">🔧 Reconditionné</span>
                        @endif
                    </div>
                </div>

                <!-- Disponibilité -->
                <div class="detail-item">
                    <div class="detail-label">📅 Disponibilité</div>
                    <div class="detail-value">
                        @if($publication->availability == 'available_now')
                            <span style="color: #059669;">✅ Disponible immédiatement</span>
                        @elseif($publication->availability == 'in_stock')
                            <span style="color: #0ea5e9;">📦 En stock</span>
                        @else
                            <span style="color: #f59e0b;">⏳ Sur commande</span>
                        @endif
                    </div>
                </div>

                <!-- Marque -->
                @if($publication->brand)
                <div class="detail-item">
                    <div class="detail-label">🏷️ Marque</div>
                    <div class="detail-value">{{ $publication->brand }}</div>
                </div>
                @endif

                <!-- Livraison -->
                <div class="detail-item">
                    <div class="detail-label">🚚 Livraison</div>
                    <div class="detail-value">
                        @if($publication->delivery_available)
                            <span style="color: #059669;">✅ Disponible</span>
                        @else
                            <span style="color: #64748b;">❌ Non disponible</span>
                        @endif
                    </div>
                </div>

                <!-- Gratuit -->
                <div class="detail-item">
                    <div class="detail-label">💸 Type</div>
                    <div class="detail-value">
                        @if($publication->is_free)
                            <span style="color: #059669;">🎁 Publication gratuite</span>
                        @else
                            <span style="color: #f59e0b;">💳 Publication payante</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations de Contact -->
        <div style="margin-bottom: 32px;">
            <h3 class="section-title">
                <i class="fa-solid fa-phone"></i>
                Contact
            </h3>
            <div class="info-grid" style="display: grid; gap: 12px;">
                @if($publication->phone)
                <div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: #f8fafc; border-radius: 8px;">
                    <i class="fa-solid fa-phone" style="color: #0ea5e9; font-size: 18px;"></i>
                    <div>
                        <div style="font-size: 12px; color: #64748b;">Téléphone</div>
                        <a href="tel:{{ $publication->phone }}" style="color: #1e293b; font-weight: 600; text-decoration: none;">
                            {{ $publication->phone }}
                        </a>
                    </div>
                </div>
                @endif

                @if($publication->whatsapp)
                <div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: #f0fdf4; border-radius: 8px;">
                    <i class="fa-brands fa-whatsapp" style="color: #059669; font-size: 22px;"></i>
                    <div>
                        <div style="font-size: 12px; color: #64748b;">WhatsApp</div>
                        @php
                            $cleanWhatsapp = preg_replace('/[^0-9]/', '', $publication->whatsapp);
                            // Ajouter l'indicatif Sénégal si manquant
                            if (!str_starts_with($cleanWhatsapp, '221') && strlen($cleanWhatsapp) === 9) {
                                $cleanWhatsapp = '221' . $cleanWhatsapp;
                            }
                        @endphp
                        <a href="https://wa.me/{{ $cleanWhatsapp }}" target="_blank" style="color: #1e293b; font-weight: 600; text-decoration: none;">
                            {{ $publication->whatsapp }}
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Dates importantes -->
        @if($publication->published_at || $publication->expires_at)
        <div style="margin-bottom: 32px;">
            <h3 class="section-title">
                <i class="fa-solid fa-calendar-alt"></i>
                Dates importantes
            </h3>
            <div class="info-grid" style="display: grid; gap: 12px;">
                @if($publication->published_at)
                <div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: #f8fafc; border-radius: 8px;">
                    <i class="fa-solid fa-calendar-check" style="color: #059669; font-size: 18px;"></i>
                    <div>
                        <div style="font-size: 12px; color: #64748b;">Date de publication</div>
                        <div style="font-weight: 600;">{{ $publication->published_at->format('d/m/Y à H:i') }}</div>
                    </div>
                </div>
                @endif

                @if($publication->expires_at)
                <div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: #fef3c7; border-radius: 8px;">
                    <i class="fa-solid fa-calendar-xmark" style="color: #f59e0b; font-size: 18px;"></i>
                    <div>
                        <div style="font-size: 12px; color: #78350f;">Date d'expiration</div>
                        <div style="font-weight: 600; color: #78350f;">{{ $publication->expires_at->format('d/m/Y à H:i') }}</div>
                        <div style="font-size: 11px; color: #78350f; margin-top: 2px;">
                            ({{ $publication->expires_at->diffForHumans() }})
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Carte Tarification -->
        <div class="card" style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%); color: white; border: none;">
            <h3 class="card-title" style="color: white; border-bottom-color: rgba(255, 255, 255, 0.2);">
                <i class="fa-solid fa-money-bill-wave"></i>
                Tarification
            </h3>
            
            <div style="background: rgba(255, 255, 255, 0.15); border-radius: 8px; padding: 14px; margin-bottom: 12px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid rgba(255, 255, 255, 0.2);">
                    <span style="font-size: 13px; opacity: 0.9;">Type de Publication</span>
                    <span style="font-size: 14px; font-weight: 700; background: rgba(255, 255, 255, 0.25); padding: 4px 14px; border-radius: 16px;">
                        @if($publication->is_free)
                            🎁 GRATUIT
                        @else
                            💳 PAYANT
                        @endif
                    </span>
                </div>
                
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                    <span style="font-size: 13px; opacity: 0.9;">
                        <i class="fa-solid fa-calendar-days" style="margin-right: 6px;"></i>
                        Durée
                    </span>
                    <span style="font-size: 15px; font-weight: 700;">
                        {{ $publication->duration_days ?? 30 }} jours
                    </span>
                </div>
                
                @if(!$publication->is_free)
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                    <span style="font-size: 13px; opacity: 0.9;">
                        <i class="fa-solid fa-tag" style="margin-right: 6px;"></i>
                        Forfait
                    </span>
                    <span style="font-size: 15px; font-weight: 700;">
                        @php
                            $tarifs = [30 => 'Économique', 45 => 'Standard', 60 => 'Avancé', 90 => 'Premium'];
                            $tarifName = $tarifs[$publication->duration_days] ?? 'Standard';
                        @endphp
                        {{ $tarifName }}
                        @if($publication->is_premium)
                            <span style="font-size: 18px; margin-left: 4px;">⭐</span>
                        @endif
                    </span>
                </div>
                @endif
                
                @if($publication->published_at)
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 13px; opacity: 0.9;">
                        <i class="fa-solid fa-clock" style="margin-right: 6px;"></i>
                        Publié
                    </span>
                    <span style="font-size: 13px; font-weight: 600;">
                        {{ $publication->published_at->format('d/m/Y') }}
                    </span>
                </div>
                @endif
            </div>
            
            @if(!$publication->is_free && $publication->payments->count() > 0)
                @php $lastPayment = $publication->payments->last(); @endphp
                <div style="background: rgba(255, 255, 255, 0.1); border-radius: 6px; padding: 10px; font-size: 12px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                        <span style="opacity: 0.9;">Paiement</span>
                        <span style="font-weight: 700;">{{ number_format($lastPayment->amount, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <span style="opacity: 0.9;">Statut</span>
                        @if($lastPayment->status === 'validee')
                            <span style="background: #10b981; color: white; padding: 2px 10px; border-radius: 10px; font-size: 11px; font-weight: 600;">
                                ✓ Validé
                            </span>
                        @elseif($lastPayment->status === 'en_attente')
                            <span style="background: #fbbf24; color: #78350f; padding: 2px 10px; border-radius: 10px; font-size: 11px; font-weight: 600;">
                                ⏳ En attente
                            </span>
                        @else
                            <span style="background: #ef4444; color: white; padding: 2px 10px; border-radius: 10px; font-size: 11px; font-weight: 600;">
                                ✗ Rejeté
                            </span>
                        @endif
                    </div>
                </div>
                
                {{-- Bouton pour valider le paiement si en attente --}}
                @if($lastPayment->status === 'en_attente')
                    <a href="{{ route('gestionnaire.payments.show', $lastPayment) }}" 
                       style="display: block; margin-top: 12px; padding: 10px; background: #10b981; color: white; text-align: center; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; transition: all 0.2s;">
                        <i class="fa-solid fa-credit-card"></i>
                        Voir et Valider le Paiement
                    </a>
                @endif
            @elseif($publication->is_free)
                <div style="text-align: center; font-size: 12px; opacity: 0.85; padding: 8px;">
                    <i class="fa-solid fa-gift" style="font-size: 16px; margin-bottom: 4px; display: block;"></i>
                    Publication gratuite offerte
                </div>
            @endif
        </div>

        <!-- User Info -->
        <div class="card">
            <h3 class="card-title">
                <i class="fa-solid fa-user"></i>
                Vendeur
            </h3>
            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr($publication->user->name, 0, 1)) }}
                </div>
                <div class="user-details">
                    <h3>{{ $publication->user->name }}</h3>
                    <p>{{ ucfirst($publication->user->role) }}</p>
                </div>
            </div>
            <ul class="info-list">
                <li>
                    <i class="fa-solid fa-envelope"></i>
                    <a href="mailto:{{ $publication->user->email }}">{{ $publication->user->email }}</a>
                </li>
                @if($publication->user->phone)
                <li>
                    <i class="fa-solid fa-phone"></i>
                    <a href="tel:{{ $publication->user->phone }}">{{ $publication->user->phone }}</a>
                </li>
                @endif
            </ul>
        </div>

        <!-- Contact Info -->
        <div class="card">
            <h3 class="card-title">
                <i class="fa-solid fa-address-book"></i>
                Contact
            </h3>
            <ul class="info-list">
                <li>
                    <i class="fa-solid fa-phone"></i>
                    <a href="tel:{{ $publication->phone }}">{{ $publication->phone }}</a>
                </li>
                @if($publication->whatsapp)
                <li>
                    <i class="fa-brands fa-whatsapp" style="color: #10b981;"></i>
                    @php
                        $cleanWhatsapp2 = preg_replace('/[^0-9]/', '', $publication->whatsapp);
                        if (!str_starts_with($cleanWhatsapp2, '221') && strlen($cleanWhatsapp2) === 9) {
                            $cleanWhatsapp2 = '221' . $cleanWhatsapp2;
                        }
                    @endphp
                    <a href="https://wa.me/{{ $cleanWhatsapp2 }}" target="_blank">
                        {{ $publication->whatsapp }}
                    </a>
                </li>
                @endif
            </ul>
        </div>

        <!-- Actions -->
        @if($publication->status == 'pending')
        <div class="card">
            <h3 class="card-title">
                <i class="fa-solid fa-tasks"></i>
                Actions de Modération
            </h3>
            
            {{-- GESTION DU PAIEMENT ET PREUVE --}}
            @if(!$publication->is_free)
                @php $payment = $publication->payments()->where('status', 'en_attente')->first(); @endphp
                
                @if($payment && $payment->proof_image)
                    {{-- ✅ PREUVE DÉJÀ SOUMISE --}}
                    <div style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-left: 4px solid #10b981; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                        <div style="display: flex; align-items: flex-start; gap: 12px;">
                            <i class="fa-solid fa-check-circle" style="color: #059669; font-size: 24px; margin-top: 2px;"></i>
                            <div style="flex: 1;">
                                <h4 style="color: #065f46; margin: 0 0 8px 0; font-size: 16px; font-weight: 700;">✅ Preuve de paiement soumise</h4>
                                <div style="background: white; padding: 12px; border-radius: 6px; margin-bottom: 12px;">
                                    <p style="margin: 0 0 6px 0; color: #065f46; line-height: 1.6;">
                                        <strong>Montant :</strong> {{ number_format($payment->amount, 0, ',', ' ') }} FCFA<br>
                                        <strong>Durée :</strong> {{ $payment->duration_days }} jours<br>
                                        <strong>Méthode :</strong> 
                                        @if($payment->method === 'wave')
                                            💳 Wave
                                        @elseif($payment->method === 'orange_money')
                                            🟠 Orange Money
                                        @elseif($payment->method === 'free_money')
                                            📱 Free Money
                                        @else
                                            {{ ucfirst($payment->method) }}
                                        @endif
                                        <br>
                                        <strong>Transaction ID :</strong> {{ $payment->transaction_id }}
                                    </p>
                                </div>
                                <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank" style="display: inline-block; padding: 10px 20px; background: #059669; color: white; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    <i class="fa-solid fa-image"></i> Voir la preuve de paiement
                                </a>
                            </div>
                        </div>
                    </div>
                @elseif($payment)
                    {{-- ⚠️ PREUVE MANQUANTE - FORMULAIRE DE SOUMISSION --}}
                    <div style="background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); border-left: 4px solid #ef4444; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                        <div style="display: flex; align-items: flex-start; gap: 12px; margin-bottom: 16px;">
                            <i class="fa-solid fa-exclamation-circle" style="color: #dc2626; font-size: 24px; margin-top: 2px;"></i>
                            <div>
                                <h4 style="color: #991b1b; margin: 0 0 6px 0; font-size: 16px; font-weight: 700;">⚠️ PREUVE DE PAIEMENT REQUISE</h4>
                                <p style="margin: 0; color: #991b1b; line-height: 1.6;">
                                    <strong>Montant à payer :</strong> {{ number_format($payment->amount, 0, ',', ' ') }} FCFA ({{ $payment->duration_days }} jours)<br>
                                    Vous devez soumettre une preuve de paiement avant de pouvoir valider cette publication.
                                </p>
                            </div>
                        </div>
                        
                        {{-- FORMULAIRE DE SOUMISSION DE PREUVE --}}
                        <form action="{{ route('gestionnaire.payments.submit-proof', $payment) }}" method="POST" enctype="multipart/form-data" style="background: white; padding: 16px; border-radius: 8px;">
                            @csrf
                            
                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-weight: 600; color: #374151; margin-bottom: 6px;">
                                    <i class="fa-solid fa-wallet"></i> Méthode de paiement <span style="color: #ef4444;">*</span>
                                </label>
                                <select name="method" required style="width: 100%; padding: 10px; border: 2px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                                    <option value="">-- Sélectionner --</option>
                                    <option value="wave">💳 Wave</option>
                                    <option value="orange_money">🟠 Orange Money</option>
                                    <option value="free_money">📱 Free Money</option>
                                    <option value="cash">💵 Espèces (au bureau)</option>
                                    <option value="bank_transfer">🏦 Virement bancaire</option>
                                </select>
                            </div>
                            
                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-weight: 600; color: #374151; margin-bottom: 6px;">
                                    <i class="fa-solid fa-hashtag"></i> ID de transaction <span style="color: #ef4444;">*</span>
                                </label>
                                <input type="text" name="transaction_id" required maxlength="100" placeholder="Ex: WAV123456789" style="width: 100%; padding: 10px; border: 2px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                                <small style="color: #6b7280; font-size: 12px;">Pour cash/virement, indiquez "CASH-{{ date('Ymd') }}" ou le numéro de référence</small>
                            </div>
                            
                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-weight: 600; color: #374151; margin-bottom: 6px;">
                                    <i class="fa-solid fa-image"></i> Preuve de paiement (screenshot) <span style="color: #ef4444;">*</span>
                                </label>
                                <input type="file" name="proof_image" required accept="image/jpeg,image/jpg,image/png" style="width: 100%; padding: 10px; border: 2px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                                <small style="color: #6b7280; font-size: 12px;">Formats acceptés : JPG, PNG (max 5 MB)</small>
                            </div>
                            
                            <button type="submit" style="width: 100%; padding: 12px; background: #059669; color: white; border: none; border-radius: 8px; font-size: 15px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                                <i class="fa-solid fa-upload"></i> Soumettre la preuve de paiement
                            </button>
                        </form>
                    </div>
                @endif
            @endif
            
            <div class="action-buttons">
                @php
                    $canValidate = true;
                    if (!$publication->is_free) {
                        $payment = $publication->payments()->where('status', 'en_attente')->first();
                        $canValidate = $payment && $payment->proof_image; // Validation UNIQUEMENT si preuve existe
                    }
                @endphp
                
                @if($canValidate)
                    <form action="{{ route('gestionnaire.publications.validate', $publication) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-action btn-validate">
                            <i class="fa-solid fa-check"></i>
                            @if(!$publication->is_free)
                                Valider Publication & Paiement
                            @else
                                Valider la publication
                            @endif
                        </button>
                    </form>
                @else
                    <button type="button" class="btn-action btn-validate" disabled style="opacity: 0.5; cursor: not-allowed;" title="Vous devez d'abord soumettre la preuve de paiement">
                        <i class="fa-solid fa-lock"></i>
                        Validation bloquée (preuve requise)
                    </button>
                @endif
                
                <button type="button" class="btn-action btn-reject" onclick="openRejectModal()">
                    <i class="fa-solid fa-times"></i>
                    Rejeter la publication
                </button>
            </div>
        </div>
        @endif

        <!-- Actions générales (toujours disponibles) -->
        <div class="card">
            <h3 class="card-title">
                <i class="fa-solid fa-cog"></i>
                Actions Gestionnaire
            </h3>
            <div class="action-buttons">
                <a href="{{ route('gestionnaire.publications.edit', $publication) }}" class="btn-action" style="background: #3b82f6; color: white; text-decoration: none; text-align: center;">
                    <i class="fa-solid fa-edit"></i>
                    Éditer
                </a>
                <form action="{{ route('gestionnaire.publications.destroy', $publication) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette publication ? Cette action est irréversible.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-action" style="background: #ef4444; color: white;">
                        <i class="fa-solid fa-trash"></i>
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal" id="rejectModal">
    <div class="modal-content">
        <h3 class="modal-header">Rejeter la publication</h3>
        <form action="{{ route('gestionnaire.publications.reject', $publication) }}" method="POST">
            @csrf
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px;">
                    Motif du rejet <span style="color: #ef4444;">*</span>
                </label>
                <textarea 
                    name="rejection_reason" 
                    rows="4" 
                    required 
                    style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif;"
                    placeholder="Expliquez pourquoi vous rejetez cette publication..."
                ></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-action btn-delete" onclick="closeRejectModal()">
                    Annuler
                </button>
                <button type="submit" class="btn-action btn-reject">
                    <i class="fa-solid fa-times"></i>
                    Rejeter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <button class="lightbox-close" onclick="closeLightbox()">
        <i class="fa-solid fa-times"></i>
    </button>
    <img src="" alt="Image en grand" id="lightboxImage">
</div>
@endsection

@section('scripts')
<script>
    function changeMainImage(thumbnail) {
        const mainImage = document.getElementById('mainImage');
        mainImage.src = thumbnail.src;
        
        // Update active thumbnail
        document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
        thumbnail.classList.add('active');
    }

    function openLightbox(src) {
        const lightbox = document.getElementById('lightbox');
        const lightboxImage = document.getElementById('lightboxImage');
        lightboxImage.src = src;
        lightbox.classList.add('active');
    }

    function closeLightbox() {
        document.getElementById('lightbox').classList.remove('active');
    }

    function openRejectModal() {
        document.getElementById('rejectModal').classList.add('active');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.remove('active');
    }

    // Close modal on background click
    document.getElementById('rejectModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeRejectModal();
        }
    });

    // Close with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeLightbox();
            closeRejectModal();
        }
    });
</script>
@endsection
