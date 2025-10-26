@extends('layouts.vendeur')

@section('title', 'Détails de la Publication')

@section('content')
<!-- Page Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0;">
            <i class="fa-solid fa-eye" style="color: #F97316; font-size: 20px;"></i>
            Détails de la Publication
        </h1>
        <p style="color: #64748b; margin-top: 4px; font-size: 13px;">{{ $publication->title }}</p>
    </div>
    <a href="{{ route('vendeur.publications.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Retour
    </a>
</div>

@if(session('success'))
<div style="background: #d1fae5; border-left: 4px solid #10b981; color: #065f46; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 13px;">
    <i class="fa-solid fa-check-circle" style="font-size: 16px;"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

<!-- Main Grid -->
<div style="display: grid; grid-template-columns: 1fr 360px; gap: 20px;">
    <!-- Left Column -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        
        <!-- Gallery Card -->
        <div class="card" style="padding: 20px;">
            @php
                $images = is_string($publication->images) ? json_decode($publication->images, true) : $publication->images;
            @endphp
            
            @if($images && is_array($images) && count($images) > 0)
                <!-- Main Image -->
                <div style="position: relative; width: 100%; aspect-ratio: 16/10; background: #f8fafc; border-radius: 8px; overflow: hidden; margin-bottom: 12px;">
                    <img 
                        src="{{ asset('storage/' . $images[0]) }}" 
                        alt="{{ $publication->title }}" 
                        id="mainImage"
                        onclick="openLightbox(this.src)"
                        style="width: 100%; height: 100%; object-fit: contain; cursor: pointer;"
                    >
                </div>
                
                @if(count($images) > 1)
                <!-- Thumbnails -->
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(70px, 1fr)); gap: 8px;">
                    @foreach($images as $index => $image)
                        <img 
                            src="{{ asset('storage/' . $image) }}" 
                            alt="Image {{ $index + 1 }}"
                            onclick="changeMainImage(this)"
                            class="thumbnail {{ $index === 0 ? 'active' : '' }}"
                            style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 6px; cursor: pointer; border: 2px solid {{ $index === 0 ? '#F97316' : 'transparent' }}; transition: all 0.2s;"
                        >
                    @endforeach
                </div>
                @endif
            @else
                <div style="aspect-ratio: 16/10; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <div style="text-align: center; color: #94a3b8;">
                        <i class="fa-solid fa-image" style="font-size: 48px; margin-bottom: 12px;"></i>
                        <p style="margin: 0; font-size: 14px;">Aucune image</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Info Card -->
        <div class="card" style="padding: 20px;">
            <!-- Title & Meta -->
            <h2 style="font-size: 20px; font-weight: 700; color: #1e293b; margin: 0 0 12px 0;">{{ $publication->title }}</h2>
            
            <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #64748b;">
                    <i class="fa-solid fa-tag" style="color: #F97316; font-size: 12px;"></i>
                    {{ $publication->category?->emoji }} {{ $publication->category?->name ?? 'Sans catégorie' }}
                    @if($publication->subcategory)
                        <span style="padding: 2px 8px; background: #fff7ed; color: #F97316; border-radius: 4px; font-size: 11px; font-weight: 600; margin-left: 4px;">{{ $publication->subcategory->name }}</span>
                    @endif
                </span>
                <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #64748b;">
                    <i class="fa-solid fa-map-marker-alt" style="color: #F97316; font-size: 12px;"></i>
                    {{ $publication->location }}
                </span>
                <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #64748b;">
                    <i class="fa-solid fa-calendar" style="color: #F97316; font-size: 12px;"></i>
                    {{ $publication->created_at->format('d/m/Y') }}
                </span>
                <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #64748b;">
                    <i class="fa-solid fa-eye" style="color: #F97316; font-size: 12px;"></i>
                    {{ $publication->views_count ?? 0 }} vue(s)
                </span>
            </div>

            <!-- Price -->
            @if($publication->price && $publication->price > 0)
            <div style="background: linear-gradient(135deg, #F97316 0%, #FB923C 100%); color: white; padding: 16px; border-radius: 8px; text-align: center; margin-bottom: 16px;">
                <p style="font-size: 26px; font-weight: 700; margin: 0;">{{ number_format($publication->price, 0, ',', ' ') }} FCFA</p>
                <p style="font-size: 12px; opacity: 0.9; margin: 4px 0 0 0; text-transform: uppercase;">
                    @if($publication->price_type === 'fixed') Prix fixe
                    @elseif($publication->price_type === 'negotiable') Prix négociable
                    @else Sur devis
                    @endif
                </p>
            </div>
            @endif

            <!-- Description -->
            <div style="margin-bottom: 16px;">
                <h3 style="font-size: 15px; font-weight: 600; color: #1e293b; margin: 0 0 12px 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-align-left" style="color: #F97316; font-size: 14px;"></i>
                    Description
                </h3>
                <p style="color: #475569; line-height: 1.6; white-space: pre-wrap; font-size: 14px; margin: 0;">{{ $publication->description }}</p>
            </div>

            <!-- Characteristics -->
            <div>
                <h3 style="font-size: 15px; font-weight: 600; color: #1e293b; margin: 0 0 12px 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-list-check" style="color: #F97316; font-size: 14px;"></i>
                    Caractéristiques
                </h3>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                    <div style="background: #f8fafc; padding: 12px; border-radius: 6px;">
                        <p style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0 0 4px 0;">État</p>
                        <p style="font-size: 13px; font-weight: 600; color: #1e293b; margin: 0;">
                            @if($publication->condition === 'new') Neuf
                            @elseif($publication->condition === 'used') Occasion
                            @else Reconditionné
                            @endif
                        </p>
                    </div>
                    <div style="background: #f8fafc; padding: 12px; border-radius: 6px;">
                        <p style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0 0 4px 0;">Disponibilité</p>
                        <p style="font-size: 13px; font-weight: 600; color: #1e293b; margin: 0;">
                            @if($publication->availability === 'available_now') Disponible maintenant
                            @elseif($publication->availability === 'in_stock') En stock
                            @else Sur commande
                            @endif
                        </p>
                    </div>
                    <div style="background: #f8fafc; padding: 12px; border-radius: 6px;">
                        <p style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0 0 4px 0;">Livraison</p>
                        <p style="font-size: 13px; font-weight: 600; color: #1e293b; margin: 0;">
                            @if($publication->delivery_available)
                                <i class="fa-solid fa-check-circle" style="color: #10b981;"></i> Disponible
                            @else
                                <i class="fa-solid fa-times-circle" style="color: #ef4444;"></i> Non disponible
                            @endif
                        </p>
                    </div>
                    <div style="background: #f8fafc; padding: 12px; border-radius: 6px;">
                        <p style="font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0 0 4px 0;">Téléphone</p>
                        <p style="font-size: 13px; font-weight: 600; color: #1e293b; margin: 0;">{{ $publication->phone }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Right Sidebar -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        
        <!-- Status Card -->
        <div class="card" style="padding: 16px; text-align: center; 
            @if($publication->status === 'validated') background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            @elseif($publication->status === 'pending') background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            @elseif($publication->status === 'pending_payment') background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            @elseif($publication->status === 'expired') background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            @else background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            @endif
            color: white;">
            <i class="fa-solid 
                @if($publication->status === 'validated') fa-check-circle
                @elseif($publication->status === 'pending') fa-clock
                @elseif($publication->status === 'pending_payment') fa-credit-card
                @elseif($publication->status === 'expired') fa-calendar-times
                @else fa-times-circle
                @endif
            " style="font-size: 28px; margin-bottom: 8px;"></i>
            <h3 style="font-size: 15px; font-weight: 700; margin: 0 0 4px 0;">
                @if($publication->status === 'validated') Publication Validée
                @elseif($publication->status === 'pending') En Attente de Validation
                @elseif($publication->status === 'pending_payment') En Attente de Paiement
                @elseif($publication->status === 'expired') Publication Expirée
                @else Publication Rejetée
                @endif
            </h3>
            <p style="font-size: 12px; opacity: 0.9; margin: 0;">
                @if($publication->status === 'validated') Votre publication est en ligne
                @elseif($publication->status === 'pending') En cours de vérification
                @elseif($publication->status === 'pending_payment') Paiement requis pour publier
                @elseif($publication->status === 'expired') Expirée le {{ $publication->expires_at ? $publication->expires_at->format('d/m/Y') : '' }}
                @else {{ $publication->rejection_reason }}
                @endif
            </p>
        </div>

        <!-- Stats -->
        <div class="card" style="padding: 16px;">
            <h3 style="font-size: 14px; font-weight: 600; color: #1e293b; margin: 0 0 12px 0;">Statistiques</h3>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                <div style="text-align: center; padding: 12px; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0;">
                    <p style="font-size: 20px; font-weight: 700; color: #F97316; margin: 0;">{{ $publication->views_count ?? 0 }}</p>
                    <p style="font-size: 11px; color: #64748b; margin: 4px 0 0 0;">Vues</p>
                </div>
                <div style="text-align: center; padding: 12px; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0;">
                    <p style="font-size: 20px; font-weight: 700; color: #F97316; margin: 0;">{{ $publication->created_at->diffInDays(now()) }}</p>
                    <p style="font-size: 11px; color: #64748b; margin: 4px 0 0 0;">Jours en ligne</p>
                </div>
            </div>
        </div>

        <!-- Carte Tarification -->
        <div class="card" style="padding: 16px; background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%); color: white;">
            <h3 style="font-size: 14px; font-weight: 700; margin: 0 0 12px 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-money-bill-wave"></i>
                Tarification
            </h3>
            
            <div style="background: rgba(255, 255, 255, 0.15); border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                    <span style="font-size: 12px; opacity: 0.9;">Type</span>
                    <span style="font-size: 13px; font-weight: 700; background: rgba(255, 255, 255, 0.2); padding: 4px 12px; border-radius: 12px;">
                        @if($publication->is_free)
                            🎁 GRATUIT
                        @else
                            💳 PAYANT
                        @endif
                    </span>
                </div>
                
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                    <span style="font-size: 12px; opacity: 0.9;">Durée</span>
                    <span style="font-size: 14px; font-weight: 700;">
                        {{ $publication->duration_days ?? 30 }} jours
                    </span>
                </div>
                
                @if(!$publication->is_free)
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 12px; opacity: 0.9;">Forfait</span>
                    <span style="font-size: 14px; font-weight: 700;">
                        @php
                            $tarifs = [30 => 'Économique', 45 => 'Standard', 60 => 'Avancé', 90 => 'Premium'];
                            $tarifName = $tarifs[$publication->duration_days] ?? 'Standard';
                        @endphp
                        {{ $tarifName }}
                        @if($publication->is_premium)
                            <span style="font-size: 16px;">⭐</span>
                        @endif
                    </span>
                </div>
                @endif
            </div>
            
            @if(!$publication->is_free && $publication->payments->count() > 0)
                @php $lastPayment = $publication->payments->last(); @endphp
                <div style="font-size: 11px; opacity: 0.8; text-align: center;">
                    <i class="fa-solid fa-info-circle"></i>
                    Paiement: {{ number_format($lastPayment->amount, 0, ',', ' ') }} FCFA
                    @if($lastPayment->status === 'validee')
                        <span style="color: #10b981;">✓ Validé</span>
                    @elseif($lastPayment->status === 'en_attente')
                        <span style="color: #fbbf24;">⏳ En attente</span>
                    @endif
                </div>
            @endif
        </div>

        <!-- Date d'expiration (pour les publications validées) -->
        @if(($publication->status === 'validated' || $publication->status === 'expired') && $publication->expires_at)
        <div class="card" style="padding: 16px; 
            @if($publication->status === 'expired') background: #fef3c7; border: 2px solid #f59e0b;
            @elseif($publication->expires_at->diffInDays(now()) <= 7) background: #fef3c7; border: 2px solid #f59e0b;
            @else background: #ecfdf5; border: 2px solid #10b981;
            @endif
        ">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 48px; height: 48px; border-radius: 50%; 
                    @if($publication->status === 'expired') background: #f59e0b;
                    @elseif($publication->expires_at->diffInDays(now()) <= 7) background: #f59e0b;
                    @else background: #10b981;
                    @endif
                    display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-calendar-alt" style="color: white; font-size: 20px;"></i>
                </div>
                <div style="flex: 1;">
                    <p style="font-size: 12px; 
                        @if($publication->status === 'expired') color: #92400e;
                        @elseif($publication->expires_at->diffInDays(now()) <= 7) color: #92400e;
                        @else color: #065f46;
                        @endif
                        font-weight: 600; margin: 0 0 4px 0;">
                        @if($publication->status === 'expired')
                            ⏰ Publication expirée
                        @elseif($publication->expires_at->diffInDays(now()) <= 7)
                            ⚠️ Expire bientôt
                        @else
                            ✅ Publication active
                        @endif
                    </p>
                    <p style="font-size: 13px; 
                        @if($publication->status === 'expired') color: #78350f;
                        @elseif($publication->expires_at->diffInDays(now()) <= 7) color: #78350f;
                        @else color: #047857;
                        @endif
                        font-weight: 600; margin: 0;">
                        @if($publication->status === 'expired')
                            Expirée le {{ $publication->expires_at->format('d/m/Y à H:i') }}
                        @else
                            Expire le {{ $publication->expires_at->format('d/m/Y à H:i') }}
                        @endif
                    </p>
                    @if($publication->status === 'validated' && $publication->expires_at > now())
                    <p style="font-size: 11px; 
                        @if($publication->expires_at->diffInDays(now()) <= 7) color: #92400e;
                        @else color: #065f46;
                        @endif
                        margin: 4px 0 0 0; opacity: 0.8;">
                        Dans {{ $publication->expires_at->diffInDays(now()) }} jour(s)
                        @if($publication->duration_days)
                        - Durée payée: {{ $publication->duration_days }} jours
                        @endif
                    </p>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Actions -->
        <div class="card" style="padding: 16px;">
            <h3 style="font-size: 14px; font-weight: 600; color: #1e293b; margin: 0 0 12px 0;">Actions</h3>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @if($publication->status === 'validated' || $publication->status === 'rejected' || $publication->status === 'expired')
                <a href="{{ route('vendeur.publications.edit', $publication) }}" class="btn btn-primary" style="justify-content: center;">
                    <i class="fa-solid fa-edit"></i>
                    Modifier
                </a>
                @endif

                @if($publication->status === 'pending_payment')
                <a href="{{ route('vendeur.payments.show', $publication) }}" class="btn btn-primary" style="justify-content: center;">
                    <i class="fa-solid fa-credit-card"></i>
                    Effectuer le Paiement
                </a>
                @endif

                @if($publication->status === 'expired')
                <a href="{{ route('vendeur.payments.show', $publication) }}" class="btn" style="justify-content: center; background: #F97316; color: white;">
                    <i class="fa-solid fa-redo"></i>
                    Renouveler la Publication
                </a>
                @endif

                @if($publication->status === 'validated')
                <a href="#" class="btn btn-outline" style="justify-content: center;">
                    <i class="fa-solid fa-external-link-alt"></i>
                    Voir sur le Site
                </a>
                @endif

                <form action="{{ route('vendeur.publications.destroy', $publication) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette publication ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="width: 100%; justify-content: center;">
                        <i class="fa-solid fa-trash"></i>
                        Supprimer
                    </button>
                </form>
            </div>
        </div>

        <!-- Contact -->
        <div class="card" style="padding: 16px;">
            <h3 style="font-size: 14px; font-weight: 600; color: #1e293b; margin: 0 0 12px 0;">Contact</h3>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <div style="display: flex; align-items: center; gap: 10px; padding: 12px; background: #f8fafc; border-radius: 6px;">
                    <div style="width: 36px; height: 36px; background: #fff; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #F97316; font-size: 16px; border: 1px solid #e2e8f0;">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div style="flex: 1;">
                        <p style="font-size: 11px; color: #64748b; margin: 0 0 2px 0;">Téléphone</p>
                        <p style="font-size: 14px; font-weight: 600; color: #1e293b; margin: 0;">{{ $publication->phone }}</p>
                    </div>
                </div>
                @if($publication->whatsapp)
                <div style="display: flex; align-items: center; gap: 10px; padding: 12px; background: #f8fafc; border-radius: 6px;">
                    <div style="width: 36px; height: 36px; background: #fff; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #F97316; font-size: 16px; border: 1px solid #e2e8f0;">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <div style="flex: 1;">
                        <p style="font-size: 11px; color: #64748b; margin: 0 0 2px 0;">WhatsApp</p>
                        <p style="font-size: 14px; font-weight: 600; color: #1e293b; margin: 0;">{{ $publication->whatsapp }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

    </div>
</div>

<!-- Lightbox -->
<div id="lightbox" onclick="closeLightbox()" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.95); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div onclick="closeLightbox()" style="position: absolute; top: 20px; right: 20px; background: white; width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 20px; color: #1e293b; transition: all 0.2s;">
        <i class="fa-solid fa-times"></i>
    </div>
    <img id="lightboxImage" src="" alt="Image agrandie" style="max-width: 100%; max-height: 100%; object-fit: contain; border-radius: 8px;">
</div>

<script>
    function changeMainImage(thumbnail) {
        // Update main image
        document.getElementById('mainImage').src = thumbnail.src;
        
        // Update active state
        document.querySelectorAll('.thumbnail').forEach(t => {
            t.style.borderColor = 'transparent';
            t.classList.remove('active');
        });
        thumbnail.style.borderColor = '#F97316';
        thumbnail.classList.add('active');
    }

    function openLightbox(src) {
        document.getElementById('lightboxImage').src = src;
        document.getElementById('lightbox').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('lightbox').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Close lightbox with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeLightbox();
        }
    });
</script>

<style>
    .thumbnail:hover {
        border-color: #F97316 !important;
        transform: scale(1.05);
    }
    
    @media (max-width: 968px) {
        div[style*="grid-template-columns: 1fr 360px"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>

@endsection
