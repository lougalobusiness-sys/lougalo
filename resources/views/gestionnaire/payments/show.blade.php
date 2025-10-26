@extends('layouts.gestionnaire')

@section('title', 'Détails Paiement')
@section('page-title', 'Détails du paiement')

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

    /* Proof Image */
    .proof-section {
        margin-bottom: 32px;
    }

    .proof-image {
        width: 100%;
        max-height: 600px;
        object-fit: contain;
        border-radius: 10px;
        cursor: pointer;
        transition: transform 0.2s;
        background: #f8fafc;
    }

    .proof-image:hover {
        transform: scale(1.01);
    }

    /* Amount Display */
    .amount-display {
        text-align: center;
        padding: 32px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        color: #fff;
        margin-bottom: 32px;
    }

    .amount-label {
        font-size: 14px;
        opacity: 0.9;
        margin-bottom: 8px;
    }

    .amount-value {
        font-size: 42px;
        font-weight: 700;
    }

    .amount-method {
        font-size: 13px;
        opacity: 0.9;
        margin-top: 8px;
    }

    /* Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 32px;
    }

    .info-card {
        padding: 16px;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .info-label {
        font-size: 11px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .info-value {
        font-size: 14px;
        color: #1e293b;
        font-weight: 600;
    }

    /* Section */
    .section-title {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Cards */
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

    /* Publication Preview */
    .pub-preview {
        display: flex;
        gap: 12px;
        padding: 12px;
        background: #f8fafc;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.2s;
    }

    .pub-preview:hover {
        background: #f1f5f9;
    }

    .pub-image {
        width: 80px;
        height: 80px;
        border-radius: 6px;
        object-fit: cover;
        background: #e2e8f0;
    }

    .pub-info h4 {
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .pub-info p {
        font-size: 12px;
        color: #64748b;
        margin: 0;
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

    /* Note boxes */
    .note-box {
        padding: 16px;
        border-left: 4px solid;
        border-radius: 8px;
        margin-bottom: 24px;
    }

    .note-box.warning {
        background: #fef3c7;
        border-left-color: #f59e0b;
    }

    .note-box.danger {
        background: #fef2f2;
        border-left-color: #ef4444;
    }

    .note-box.success {
        background: #d1fae5;
        border-left-color: #10b981;
    }

    .note-box h4 {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .note-box p {
        font-size: 13px;
        margin: 0;
    }

    .note-box.warning h4,
    .note-box.warning p {
        color: #92400e;
    }

    .note-box.danger h4,
    .note-box.danger p {
        color: #991b1b;
    }

    .note-box.success h4,
    .note-box.success p {
        color: #065f46;
    }

    /* Timeline */
    .timeline {
        position: relative;
        padding-left: 32px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 8px;
        top: 8px;
        bottom: 8px;
        width: 2px;
        background: #e2e8f0;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -28px;
        top: 4px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #2563EB;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #2563EB;
    }

    .timeline-date {
        font-size: 11px;
        color: #94a3b8;
        margin-bottom: 4px;
    }

    .timeline-content {
        font-size: 13px;
        color: #1e293b;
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

    @media (max-width: 968px) {
        .content-grid {
            grid-template-columns: 1fr;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .amount-value {
            font-size: 32px;
        }
    }
</style>
@endsection

@section('content')
<a href="{{ route('gestionnaire.payments.index') }}" class="back-link">
    <i class="fa-solid fa-arrow-left"></i>
    Retour à la liste
</a>

<div class="content-grid">
    <!-- Main Content -->
    <div class="main-content">
        <!-- Status Header -->
        <div class="status-header">
            @if($payment->status == 'en_attente')
                <span class="status-badge pending">
                    <i class="fa-solid fa-clock"></i> En attente de validation
                </span>
            @elseif($payment->status == 'validee')
                <span class="status-badge validated">
                    <i class="fa-solid fa-check-circle"></i> Validé
                </span>
            @elseif($payment->status == 'rejetee')
                <span class="status-badge rejected">
                    <i class="fa-solid fa-times-circle"></i> Rejeté
                </span>
            @endif
            
            <div style="font-size: 12px; color: #64748b;">
                Reçu {{ $payment->created_at->diffForHumans() }}
            </div>
        </div>

        <!-- Rejection/Validation Note -->
        @if($payment->status == 'rejetee' && $payment->admin_note)
        <div class="note-box danger">
            <h4><i class="fa-solid fa-exclamation-triangle"></i> Note de rejet</h4>
            <p>{{ $payment->admin_note }}</p>
        </div>
        @endif

        @if($payment->status == 'validee')
        <div class="note-box success">
            <h4><i class="fa-solid fa-check-circle"></i> Paiement validé</h4>
            <p>
                Validé le {{ $payment->validated_at->format('d/m/Y à H:i') }}
                @if($payment->validator)
                    par {{ $payment->validator->name }}
                @endif
            </p>
        </div>
        @endif

        <!-- Amount Display -->
        <div class="amount-display">
            <div class="amount-label">Montant du paiement</div>
            <div class="amount-value">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</div>
            <div class="amount-method">
                <i class="fa-solid fa-calendar-alt"></i>
                Durée : {{ $payment->duration_days }} jours
                <span style="margin: 0 8px;">•</span>
                <i class="fa-solid fa-wallet"></i>
                Méthode : {{ ucfirst($payment->method) }}
            </div>
        </div>

        <!-- Payment Info -->
        <div class="info-grid">
            <div class="info-card">
                <div class="info-label">Durée de visibilité</div>
                <div class="info-value">
                    <i class="fa-solid fa-calendar-alt" style="color: #3730A3;"></i>
                    {{ $payment->duration_days }} jours
                </div>
            </div>

            @if($payment->transaction_id)
            <div class="info-card">
                <div class="info-label">ID Transaction</div>
                <div class="info-value">{{ $payment->transaction_id }}</div>
            </div>
            @endif

            <div class="info-card">
                <div class="info-label">Méthode de paiement</div>
                <div class="info-value">{{ ucfirst($payment->method) }}</div>
            </div>

            <div class="info-card">
                <div class="info-label">Date de soumission</div>
                <div class="info-value">{{ $payment->created_at->format('d/m/Y à H:i') }}</div>
            </div>

            @if($payment->validated_at)
            <div class="info-card">
                <div class="info-label">Date de validation</div>
                <div class="info-value">{{ $payment->validated_at->format('d/m/Y à H:i') }}</div>
            </div>
            
            @if($payment->publication && $payment->publication->expires_at)
            <div class="info-card">
                <div class="info-label">Date d'expiration</div>
                <div class="info-value">{{ $payment->publication->expires_at->format('d/m/Y à H:i') }}</div>
            </div>
            @endif
            @endif
        </div>

        <!-- Proof Image -->
        @if($payment->proof_image)
        <div class="proof-section">
            <h3 class="section-title">
                <i class="fa-solid fa-image"></i>
                Preuve de paiement
            </h3>
            <img 
                src="{{ asset('storage/' . $payment->proof_image) }}" 
                alt="Preuve de paiement" 
                class="proof-image"
                onclick="openLightbox(this.src)"
            >
        </div>
        @else
        <div class="note-box warning">
            <h4><i class="fa-solid fa-exclamation-triangle"></i> Aucune preuve</h4>
            <p>Aucune preuve de paiement n'a été fournie.</p>
        </div>
        @endif

        <!-- Publication Info -->
        @if($payment->publication)
        <div style="margin-top: 32px;">
            <h3 class="section-title">
                <i class="fa-solid fa-rectangle-ad"></i>
                Publication associée
            </h3>
            <a href="{{ route('gestionnaire.publications.show', $payment->publication) }}" class="pub-preview">
                @php
                    $images = is_string($payment->publication->images) 
                        ? json_decode($payment->publication->images, true) 
                        : $payment->publication->images;
                @endphp
                @if($images && is_array($images) && count($images) > 0)
                    <img src="{{ asset('storage/' . $images[0]) }}" alt="{{ $payment->publication->title }}" class="pub-image">
                @else
                    <div class="pub-image" style="display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-image" style="color: #cbd5e1; font-size: 24px;"></i>
                    </div>
                @endif
                <div class="pub-info">
                    <h4>{{ $payment->publication->title }}</h4>
                    <p>
                        <i class="fa-solid fa-tag"></i> {{ $payment->publication->category?->name ?? 'Sans catégorie' }} • 
                        <i class="fa-solid fa-location-dot"></i> {{ $payment->publication->location }}
                    </p>
                </div>
            </a>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- User Info -->
        <div class="card">
            <h3 class="card-title">
                <i class="fa-solid fa-user"></i>
                Vendeur
            </h3>
            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr($payment->user->name, 0, 1)) }}
                </div>
                <div class="user-details">
                    <h3>{{ $payment->user->name }}</h3>
                    <p>{{ ucfirst($payment->user->role) }}</p>
                </div>
            </div>
            <ul class="info-list">
                <li>
                    <i class="fa-solid fa-envelope"></i>
                    <a href="mailto:{{ $payment->user->email }}">{{ $payment->user->email }}</a>
                </li>
                @if($payment->user->phone)
                <li>
                    <i class="fa-solid fa-phone"></i>
                    <a href="tel:{{ $payment->user->phone }}">{{ $payment->user->phone }}</a>
                </li>
                @endif
            </ul>
        </div>

        <!-- Timeline -->
        <div class="card">
            <h3 class="card-title">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Historique
            </h3>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-date">{{ $payment->created_at->format('d/m/Y à H:i') }}</div>
                    <div class="timeline-content">
                        <strong>Paiement soumis</strong><br>
                        Montant : {{ number_format($payment->amount, 0, ',', ' ') }} FCFA<br>
                        Durée : {{ $payment->duration_days }} jours
                    </div>
                </div>

                @if($payment->validated_at)
                <div class="timeline-item">
                    <div class="timeline-date">{{ $payment->validated_at->format('d/m/Y à H:i') }}</div>
                    <div class="timeline-content">
                        <strong>Paiement validé</strong><br>
                        @if($payment->validator)
                            Par {{ $payment->validator->name }}<br>
                        @endif
                        @if($payment->publication && $payment->publication->expires_at)
                            Expire le {{ $payment->publication->expires_at->format('d/m/Y') }}
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Actions -->
        @if($payment->status == 'en_attente')
        <div class="card">
            <h3 class="card-title">
                <i class="fa-solid fa-tasks"></i>
                Actions
            </h3>
            <div class="action-buttons">
                <form action="{{ route('gestionnaire.payments.validate', $payment) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-action btn-validate">
                        <i class="fa-solid fa-check"></i>
                        Valider le paiement
                    </button>
                </form>
                <button type="button" class="btn-action btn-reject" onclick="openRejectModal()">
                    <i class="fa-solid fa-times"></i>
                    Rejeter le paiement
                </button>
            </div>
        </div>
        @endif

        {{-- Danger Zone : uniquement pour Admin --}}
        @if(auth()->user()->isAdmin())
        <div class="card">
            <h3 class="card-title" style="color: #ef4444;">
                <i class="fa-solid fa-exclamation-triangle"></i>
                Zone dangereuse
            </h3>
            <div class="action-buttons">
                <form action="{{ route('gestionnaire.payments.destroy', $payment) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-action btn-delete">
                        <i class="fa-solid fa-trash"></i>
                        Supprimer définitivement
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Reject Modal -->
<div class="modal" id="rejectModal">
    <div class="modal-content">
        <h3 class="modal-header">Rejeter le paiement</h3>
        <form action="{{ route('gestionnaire.payments.reject', $payment) }}" method="POST">
            @csrf
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px;">
                    Motif du rejet <span style="color: #ef4444;">*</span>
                </label>
                <textarea 
                    name="admin_note" 
                    rows="4" 
                    required 
                    style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif;"
                    placeholder="Expliquez pourquoi vous rejetez ce paiement..."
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

