@extends('layouts.gestionnaire')

@section('title', 'Paiements')
@section('page-title', 'Gestion des Paiements')

@section('styles')
<style>
    /* Stats Cards */
    .payment-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card-sm {
        background: #fff;
        border-radius: 10px;
        padding: 14px;
        border: 1px solid #e2e8f0;
    }

    .stat-label-sm {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 6px;
    }

    .stat-value-sm {
        font-size: 22px;
        font-weight: 700;
        color: #1e293b;
    }

    /* Tabs */
    .tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .tab {
        padding: 10px 16px;
        background: none;
        border: none;
        border-bottom: 2px solid transparent;
        color: #64748b;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }

    .tab:hover {
        color: #2563EB;
    }

    .tab.active {
        color: #2563EB;
        border-bottom-color: #2563EB;
    }

    .tab-badge {
        display: inline-block;
        padding: 2px 8px;
        background: #ef4444;
        color: #fff;
        border-radius: 10px;
        font-size: 11px;
        margin-left: 6px;
    }

    /* Payment List */
    .payment-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .payment-item {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 14px;
        display: flex;
        gap: 14px;
        align-items: flex-start;
        transition: all 0.2s;
    }

    .payment-item:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .payment-proof {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        object-fit: cover;
        background: #f1f5f9;
        cursor: pointer;
        flex-shrink: 0;
    }

    .payment-info {
        flex: 1;
        min-width: 0;
    }

    .payment-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 8px;
    }

    .payment-title {
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .payment-user {
        font-size: 12px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
    }

    .payment-details {
        display: flex;
        gap: 16px;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }

    .payment-detail {
        font-size: 12px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .payment-amount {
        font-size: 18px;
        font-weight: 700;
        color: #10b981;
    }

    .payment-method {
        font-size: 11px;
        padding: 3px 10px;
        background: #dbeafe;
        color: #2563eb;
        border-radius: 6px;
        font-weight: 500;
    }

    .payment-actions {
        display: flex;
        gap: 6px;
    }

    .btn-action-sm {
        padding: 6px 14px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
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

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 48px 24px;
        color: #94a3b8;
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 16px;
        color: #cbd5e1;
    }

    @media (max-width: 768px) {
        .payment-item {
            flex-direction: column;
        }

        .payment-proof {
            width: 100%;
            height: 200px;
        }

        .payment-actions {
            width: 100%;
        }

        .btn-action-sm {
            flex: 1;
        }
    }
</style>
@endsection

@section('content')
<!-- Stats -->
<div class="payment-stats">
    <div class="stat-card-sm">
        <div class="stat-label-sm">En attente</div>
        <div class="stat-value-sm">{{ $stats['pending'] ?? 0 }}</div>
    </div>
    <div class="stat-card-sm">
        <div class="stat-label-sm">Validés</div>
        <div class="stat-value-sm">{{ $stats['validated'] ?? 0 }}</div>
    </div>
    <div class="stat-card-sm">
        <div class="stat-label-sm">Revenus</div>
        <div class="stat-value-sm">{{ number_format($stats['total_revenue'] ?? 0, 0, ',', ' ') }} FCFA</div>
    </div>
</div>

<!-- Tabs -->
<div class="tabs">
    <a href="{{ route('gestionnaire.payments.index', ['status' => 'en_attente']) }}" class="tab {{ request('status') == 'en_attente' || !request('status') ? 'active' : '' }}">
        En attente
        <span class="tab-badge">{{ $stats['pending'] ?? 0 }}</span>
    </a>
    <a href="{{ route('gestionnaire.payments.index', ['status' => 'validee']) }}" class="tab {{ request('status') == 'validee' ? 'active' : '' }}">
        Validés
    </a>
    <a href="{{ route('gestionnaire.payments.index', ['status' => 'rejetee']) }}" class="tab {{ request('status') == 'rejetee' ? 'active' : '' }}">
        Rejetés
    </a>
</div>

<!-- Payments List -->
<div class="payment-list" id="paymentsList">
    @forelse($payments ?? [] as $payment)
        <a href="{{ route('gestionnaire.payments.show', $payment) }}" class="payment-item">
            @if($payment->proof_image)
                <img src="{{ asset('storage/' . $payment->proof_image) }}" alt="Preuve" class="payment-proof">
            @else
                <div class="payment-proof" style="display: flex; align-items: center; justify-content: center; background: #f1f5f9;">
                    <i class="fa-solid fa-image" style="font-size: 32px; color: #cbd5e1;"></i>
                </div>
            @endif
            
            <div class="payment-info">
                <div class="payment-user">
                    <i class="fa-solid fa-user"></i>
                    <strong>{{ $payment->user->name ?? 'Utilisateur inconnu' }}</strong>
                </div>
                
                @if($payment->publication)
                    <div style="font-size: 13px; color: #64748b; margin-bottom: 8px;">
                        <i class="fa-solid fa-rectangle-ad"></i>
                        Publication: <strong>{{ Str::limit($payment->publication->title, 40) }}</strong>
                    </div>
                @endif
                
                <div class="payment-details">
                    <div class="payment-detail">
                        <span class="payment-amount">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="payment-detail">
                        <span style="font-size: 11px; padding: 3px 10px; background: #EEF2FF; color: #3730A3; border-radius: 6px; font-weight: 500;">
                            <i class="fa-solid fa-calendar-alt"></i> {{ $payment->duration_days }} jours
                        </span>
                    </div>
                    <div class="payment-detail">
                        <span class="payment-method">{{ $payment->method }}</span>
                    </div>
                    @if($payment->transaction_id)
                        <div class="payment-detail">
                            <i class="fa-solid fa-hashtag"></i>
                            {{ $payment->transaction_id }}
                        </div>
                    @endif
                    <div class="payment-detail">
                        <i class="fa-solid fa-clock"></i>
                        {{ $payment->created_at->diffForHumans() }}
                    </div>
                </div>
                
                @if($payment->admin_note)
                    <div style="font-size: 12px; color: #ef4444; background: #fef2f2; padding: 8px; border-radius: 6px; margin-top: 8px;">
                        <i class="fa-solid fa-exclamation-circle"></i>
                        <strong>Note:</strong> {{ $payment->admin_note }}
                    </div>
                @endif
            </div>
            
            <div class="payment-status">
                @if($payment->status == 'en_attente')
                    <span style="color: #f59e0b; font-size: 12px; font-weight: 600;">
                        <i class="fa-solid fa-clock"></i> En attente
                    </span>
                @elseif($payment->status == 'validee')
                    <span style="color: #10b981; font-size: 12px; font-weight: 600;">
                        <i class="fa-solid fa-check-circle"></i> Validé
                    </span>
                @elseif($payment->status == 'rejetee')
                    <span style="color: #ef4444; font-size: 12px; font-weight: 600;">
                        <i class="fa-solid fa-times-circle"></i> Rejeté
                    </span>
                @endif
            </div>
        </a>

        <!-- Actions séparées -->
        @if($payment->status == 'en_attente')
        <div class="payment-actions-wrapper" style="display: flex; gap: 8px; margin-top: -8px; padding-bottom: 8px;">
            <form action="{{ route('gestionnaire.payments.validate', $payment) }}" method="POST" style="display: inline;" onclick="event.stopPropagation();">
                @csrf
                <button type="submit" class="btn-action-sm btn-validate">
                    <i class="fa-solid fa-check"></i> Valider
                </button>
            </form>
            <button class="btn-action-sm btn-reject" onclick="event.stopPropagation(); showRejectModal({{ $payment->id }})">
                <i class="fa-solid fa-times"></i> Rejeter
            </button>
        </div>
        @endif

    @empty
        <!-- Empty State -->
        <div class="empty-state">
            <i class="fa-solid fa-credit-card"></i>
            <h3 style="font-size: 16px; font-weight: 600; color: #64748b; margin-bottom: 8px;">
                Aucun paiement pour le moment
            </h3>
            <p style="font-size: 13px;">
                @if(request('status'))
                    Aucun paiement avec le statut "{{ request('status') }}".
                @else
                    Les demandes de paiement des vendeurs apparaîtront ici.
                @endif
            </p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($payments->hasPages())
    <div style="margin-top: 24px;">
        {{ $payments->links() }}
    </div>
@endif

<!-- Modal Rejet -->
<div id="rejectModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 12px; padding: 24px; max-width: 500px; width: 90%;">
        <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 16px;">Rejeter le paiement</h3>
        <form id="rejectForm" method="POST">
            @csrf
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px;">Motif du rejet *</label>
                <textarea name="admin_note" rows="4" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;" placeholder="Expliquez pourquoi vous rejetez ce paiement..."></textarea>
            </div>
            <div style="display: flex; gap: 12px; justify-content: flex-end;">
                <button type="button" onclick="closeRejectModal()" style="padding: 10px 20px; background: #f1f5f9; border: none; border-radius: 6px; font-size: 13px; cursor: pointer;">
                    Annuler
                </button>
                <button type="submit" style="padding: 10px 20px; background: #ef4444; color: #fff; border: none; border-radius: 6px; font-size: 13px; cursor: pointer;">
                    <i class="fa-solid fa-times"></i> Rejeter
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function showRejectModal(paymentId) {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');
        form.action = `/admin/payments/${paymentId}/reject`;
        modal.style.display = 'flex';
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').style.display = 'none';
    }

    // Fermer le modal en cliquant en dehors
    document.getElementById('rejectModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeRejectModal();
        }
    });

    function viewProof(imageUrl) {
        window.open(imageUrl, '_blank');
    }
</script>
@endsection

