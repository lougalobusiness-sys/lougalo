@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Tableau de bord')

@section('styles')
<style>
    /* Stats Cards */
    .stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 18px;
        border-left: 4px solid var(--border-color, #2563EB);
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #fff;
    }

    .stat-label {
        font-size: 13px;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .stat-change {
        font-size: 11px;
        display: flex;
        align-items: center;
        gap: 4px;
        color: #64748b;
    }

    /* Mini Charts */
    .mini-chart {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 3px;
        height: 32px;
        margin-top: 12px;
    }

    .mini-chart-bar {
        flex: 1;
        background: #2563eb;
        border-radius: 2px 2px 0 0;
        min-height: 4px;
        opacity: 0.7;
        transition: opacity 0.2s;
        cursor: pointer;
    }

    .mini-chart-bar:hover {
        opacity: 1;
    }

    /* Section Cards */
    .section-card {
        background: #fff;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .section-title {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Activity List */
    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .activity-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px;
        background: #f8fafc;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .activity-item:hover {
        background: #e2e8f0;
    }

    .activity-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .activity-content {
        flex: 1;
        min-width: 0;
    }

    .activity-title {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 2px;
    }

    .activity-desc {
        font-size: 11px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .activity-time {
        font-size: 10px;
        color: #94a3b8;
        white-space: nowrap;
    }

    /* Quick Actions */
    .quick-action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        background: #fff;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        color: #1e293b;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
    }

    .quick-action-btn:hover {
        transform: translateY(-2px);
        border-color: #2563EB;
        color: #2563EB;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }

    /* Tabs */
    .activity-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 16px;
        border-bottom: 2px solid #e2e8f0;
    }

    .activity-tab {
        padding: 8px 14px;
        background: transparent;
        border: none;
        border-bottom: 2px solid transparent;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: -2px;
    }

    .activity-tab:hover {
        color: #2563EB;
    }

    .activity-tab.active {
        color: #2563EB;
        border-bottom-color: #2563EB;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    @media (max-width: 768px) {
        .stat-value { font-size: 24px; }
        .activity-desc { display: none; }
    }
</style>
@endsection

@section('content')
<!-- Stats Section -->
<div style="margin-bottom: 20px;">
    <p style="color: #64748b; font-size: 13px; margin-bottom: 12px;">
        <i class="fa-regular fa-calendar"></i> {{ \Carbon\Carbon::now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
    </p>
</div>

<!-- Stats Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
    <!-- Utilisateurs -->
    @if(auth()->user()->isAdmin())
    <div class="stat-card" style="--border-color: #2563EB;">
        <div class="stat-header">
            <div>
                <div class="stat-label">👥 Utilisateurs</div>
                <div class="stat-value">{{ $stats['total_users'] ?? 0 }}</div>
                <div class="stat-change">
                    <i class="fa-solid fa-users"></i> {{ $stats['total_vendeurs'] ?? 0 }} vendeurs, {{ $stats['total_gestionnaires'] ?? 0 }} gestionnaires
                </div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #2563EB, #3b82f6);">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
    </div>
    @endif

    <!-- Publications -->
    <div class="stat-card" style="--border-color: #7C3AED;">
        <div class="stat-header">
            <div>
                <div class="stat-label">📰 Publications</div>
                <div class="stat-value">{{ $stats['total_publications'] ?? 0 }}</div>
                <div class="stat-change">
                    <i class="fa-solid fa-clock"></i> {{ $stats['publications_pending'] ?? 0 }} en attente
                    <i class="fa-solid fa-check" style="margin-left: 8px;"></i> {{ $stats['publications_validated'] ?? 0 }} validées
                </div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #7C3AED, #a78bfa);">
                <i class="fa-solid fa-rectangle-ad"></i>
            </div>
        </div>
        <!-- Mini Chart -->
        <div class="mini-chart">
            @for($i = 6; $i >= 0; $i--)
                @php
                    $dayStats = $stats['last_7_days_publications'][$i] ?? 0;
                    $maxDay = max($stats['last_7_days_publications'] ?? [1]);
                    $heightPercent = $maxDay > 0 ? ($dayStats / $maxDay) * 100 : 20;
                @endphp
                <div class="mini-chart-bar" style="height: {{ $heightPercent }}%; background: #7C3AED;" title="{{ $dayStats }} publications"></div>
            @endfor
        </div>
    </div>

    <!-- Paiements -->
    <div class="stat-card" style="--border-color: #F97316;">
        <div class="stat-header">
            <div>
                <div class="stat-label">💳 Paiements</div>
                <div class="stat-value">{{ $stats['payments_validated'] ?? 0 }}</div>
                <div class="stat-change">
                    <i class="fa-solid fa-clock"></i> {{ $stats['payments_pending'] ?? 0 }} en attente
                </div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #F97316, #fb923c);">
                <i class="fa-solid fa-credit-card"></i>
            </div>
        </div>
    </div>

    <!-- Revenus -->
    <div class="stat-card" style="--border-color: #10B981;">
        <div class="stat-header">
            <div>
                <div class="stat-label">💰 Revenus Total</div>
                <div class="stat-value">{{ number_format($stats['total_revenue'] ?? 0, 0, ',', ' ') }}</div>
                <div class="stat-change">
                    <i class="fa-solid fa-coins"></i> {{ number_format($stats['revenue_today'] ?? 0, 0, ',', ' ') }} FCFA aujourd'hui
                </div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #10B981, #34d399);">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
        </div>
        <!-- Mini Chart -->
        <div class="mini-chart">
            @for($i = 6; $i >= 0; $i--)
                @php
                    $dayStats = $stats['last_7_days_revenue'][$i] ?? 0;
                    $maxDay = max($stats['last_7_days_revenue'] ?? [1]);
                    $heightPercent = $maxDay > 0 ? ($dayStats / $maxDay) * 100 : 20;
                @endphp
                <div class="mini-chart-bar" style="height: {{ $heightPercent }}%; background: #10B981;" title="{{ number_format($dayStats, 0, ',', ' ') }} FCFA"></div>
            @endfor
        </div>
    </div>
</div>

<!-- Two Column Layout -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px; margin-bottom: 20px;">
    <!-- Left Column - Activities -->
    <div>
        <!-- Activities Tabs -->
        <div class="section-card">
            <div class="section-title">
                <i class="fa-solid fa-clock-rotate-left"></i> Activités récentes
            </div>
            
            <!-- Tabs -->
            <div class="activity-tabs">
                <button class="activity-tab active" onclick="switchTab('users')">
                    <i class="fa-solid fa-users"></i> Utilisateurs
                </button>
                <button class="activity-tab" onclick="switchTab('publications')">
                    <i class="fa-solid fa-rectangle-ad"></i> Publications
                </button>
                <button class="activity-tab" onclick="switchTab('payments')">
                    <i class="fa-solid fa-credit-card"></i> Paiements
                </button>
            </div>

            <!-- Users Tab -->
            <div id="users-tab" class="tab-content active">
                <div class="activity-list">
                    @forelse($recent_users ?? [] as $user)
                    <div class="activity-item">
                        <div class="activity-icon" style="background: {{ $user->role === 'admin' ? '#dbeafe' : ($user->role === 'gestionnaire' ? '#ede9fe' : '#ffedd5') }}; color: {{ $user->role === 'admin' ? '#2563EB' : ($user->role === 'gestionnaire' ? '#7C3AED' : '#F97316') }};">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">{{ ucfirst($user->role) }} créé</div>
                            <div class="activity-desc">{{ $user->name }} - {{ $user->email }}</div>
                        </div>
                        <div class="activity-time">{{ $user->created_at->diffForHumans() }}</div>
                    </div>
                    @empty
                    <div style="text-align: center; padding: 24px; color: #94a3b8;">
                        <i class="fa-solid fa-inbox" style="font-size: 32px; margin-bottom: 8px;"></i>
                        <div style="font-size: 13px;">Aucun utilisateur récent</div>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Publications Tab -->
            <div id="publications-tab" class="tab-content">
                <div class="activity-list">
                    @forelse($recent_publications ?? [] as $publication)
                    <div class="activity-item">
                        <div class="activity-icon" style="background: {{ $publication->status === 'validated' ? '#dcfce7' : ($publication->status === 'rejected' ? '#fee2e2' : '#fef3c7') }}; color: {{ $publication->status === 'validated' ? '#10b981' : ($publication->status === 'rejected' ? '#ef4444' : '#f59e0b') }};">
                            <i class="fa-solid fa-{{ $publication->status === 'validated' ? 'check' : ($publication->status === 'rejected' ? 'times' : 'clock') }}"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">{{ Str::limit($publication->title, 40) }}</div>
                            <div class="activity-desc">{{ $publication->user->name ?? 'Inconnu' }} - {{ $publication->category->name ?? 'N/A' }}</div>
                        </div>
                        <div class="activity-time">{{ $publication->created_at->diffForHumans() }}</div>
                    </div>
                    @empty
                    <div style="text-align: center; padding: 24px; color: #94a3b8;">
                        <i class="fa-solid fa-inbox" style="font-size: 32px; margin-bottom: 8px;"></i>
                        <div style="font-size: 13px;">Aucune publication récente</div>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Payments Tab -->
            <div id="payments-tab" class="tab-content">
                <div class="activity-list">
                    @forelse($recent_payments ?? [] as $payment)
                    <div class="activity-item">
                        <div class="activity-icon" style="background: {{ $payment->status === 'validated' ? '#dcfce7' : ($payment->status === 'rejected' ? '#fee2e2' : '#fef3c7') }}; color: {{ $payment->status === 'validated' ? '#10b981' : ($payment->status === 'rejected' ? '#ef4444' : '#f59e0b') }};">
                            <i class="fa-solid fa-{{ $payment->status === 'validated' ? 'check' : ($payment->status === 'rejected' ? 'times' : 'clock') }}"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</div>
                            <div class="activity-desc">{{ $payment->user->name ?? 'Inconnu' }} - {{ Str::limit($payment->publication->title ?? 'N/A', 30) }}</div>
                        </div>
                        <div class="activity-time">{{ $payment->created_at->diffForHumans() }}</div>
                    </div>
                    @empty
                    <div style="text-align: center; padding: 24px; color: #94a3b8;">
                        <i class="fa-solid fa-inbox" style="font-size: 32px; margin-bottom: 8px;"></i>
                        <div style="font-size: 13px;">Aucun paiement récent</div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div>
        <!-- Quick Actions -->
        <div class="section-card" style="margin-bottom: 16px;">
            <div class="section-title">
                <i class="fa-solid fa-bolt"></i> Actions Rapides
            </div>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <a href="{{ route('admin.users.create') }}" class="quick-action-btn">
                    <i class="fa-solid fa-user-plus"></i> Créer Utilisateur
                </a>
                <a href="{{ route('admin.publications.index') }}" class="quick-action-btn">
                    <i class="fa-solid fa-rectangle-ad"></i> Publications
                </a>
                <a href="{{ route('admin.payments.index') }}" class="quick-action-btn">
                    <i class="fa-solid fa-credit-card"></i> Paiements
                </a>
                <a href="{{ route('admin.users.index') }}" class="quick-action-btn">
                    <i class="fa-solid fa-users-gear"></i> Utilisateurs
                </a>
                <a href="{{ url('/') }}" target="_blank" class="quick-action-btn">
                    <i class="fa-solid fa-globe"></i> Voir le site
                </a>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="section-card">
            <div class="section-title">
                <i class="fa-solid fa-chart-simple"></i> Vue rapide
            </div>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                <div style="background: #f8fafc; padding: 12px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 20px; font-weight: 700; color: #f59e0b;">{{ $stats['publications_today'] ?? 0 }}</div>
                    <div style="font-size: 10px; color: #64748b; font-weight: 600;">Publi. aujourd'hui</div>
                </div>
                <div style="background: #f8fafc; padding: 12px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 20px; font-weight: 700; color: #ef4444;">{{ $stats['publications_rejected'] ?? 0 }}</div>
                    <div style="font-size: 10px; color: #64748b; font-weight: 600;">Rejetées</div>
                </div>
                <div style="background: #f8fafc; padding: 12px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 20px; font-weight: 700; color: #2563eb;">{{ $stats['total_vendeurs'] ?? 0 }}</div>
                    <div style="font-size: 10px; color: #64748b; font-weight: 600;">Vendeurs</div>
                </div>
                <div style="background: #f8fafc; padding: 12px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 20px; font-weight: 700; color: #7c3aed;">{{ $stats['total_gestionnaires'] ?? 0 }}</div>
                    <div style="font-size: 10px; color: #64748b; font-weight: 600;">Gestionnaires</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelectorAll('.activity-tab').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Show selected tab
    document.getElementById(tabName + '-tab').classList.add('active');
    event.target.closest('.activity-tab').classList.add('active');
}
</script>
@endsection
