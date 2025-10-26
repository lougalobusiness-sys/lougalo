@extends('layouts.vendeur')

@section('title', 'Dashboard')

@section('styles')
<style>
    /* Stats Cards */
    .stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 18px;
        border-left: 4px solid var(--border-color, #F97316);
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
        background: #F97316;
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

    /* Quick Action Buttons */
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
        border-color: #F97316;
        color: #F97316;
        box-shadow: 0 4px 12px rgba(249, 115, 22, 0.2);
    }

    .quick-action-btn.primary {
        background: linear-gradient(135deg, #F97316, #fb923c);
        border-color: #F97316;
        color: #fff;
    }

    .quick-action-btn.primary:hover {
        background: linear-gradient(135deg, #ea580c, #F97316);
        color: #fff;
    }

    /* Publications Table */
    .publications-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .publications-table th {
        background: #f8fafc;
        padding: 10px 12px;
        text-align: left;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
    }

    .publications-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13px;
        color: #1e293b;
    }

    .publications-table tr:hover td {
        background: #f8fafc;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
    }

    .status-badge.validated {
        background: #dcfce7;
        color: #10b981;
    }

    .status-badge.pending {
        background: #fef3c7;
        color: #f59e0b;
    }

    .status-badge.rejected {
        background: #fee2e2;
        color: #ef4444;
    }

    @media (max-width: 768px) {
        .stat-value { font-size: 24px; }
    }
</style>
@endsection

@section('content')
<!-- Welcome Section -->
<div style="margin-bottom: 20px;">
    <h1 style="font-size: 24px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">
        👋 Bienvenue, {{ Auth::user()->name }}
    </h1>
    <p style="color: #64748b; font-size: 13px;">
        <i class="fa-regular fa-calendar"></i> {{ \Carbon\Carbon::now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
    </p>
</div>

<!-- Stats Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
    <!-- Total Publications -->
    <div class="stat-card" style="--border-color: #F97316;">
        <div class="stat-header">
            <div>
                <div class="stat-label">📰 Mes Publications</div>
                <div class="stat-value">{{ $stats['total_publications'] ?? 0 }}</div>
                <div class="stat-change">
                    <i class="fa-solid fa-calendar-day"></i> {{ $stats['publications_today'] ?? 0 }} aujourd'hui
                </div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #F97316, #fb923c);">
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
                <div class="mini-chart-bar" style="height: {{ $heightPercent }}%;" title="{{ $dayStats }} publications"></div>
            @endfor
        </div>
    </div>

    <!-- Validées -->
    <div class="stat-card" style="--border-color: #10b981;">
        <div class="stat-header">
            <div>
                <div class="stat-label">✅ Validées</div>
                <div class="stat-value">{{ $stats['publications_validated'] ?? 0 }}</div>
                @php
                    $total = $stats['total_publications'] ?? 1;
                    $validated = $stats['publications_validated'] ?? 0;
                    $validationRate = $total > 0 ? ($validated / $total) * 100 : 0;
                @endphp
                <div class="stat-change" style="color: #10b981;">
                    <i class="fa-solid fa-percent"></i> {{ number_format($validationRate, 0) }}% taux de validation
                </div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #34d399);">
                <i class="fa-solid fa-check-circle"></i>
            </div>
        </div>
    </div>

    <!-- En Attente -->
    <div class="stat-card" style="--border-color: #f59e0b;">
        <div class="stat-header">
            <div>
                <div class="stat-label">⏳ En Attente</div>
                <div class="stat-value">{{ $stats['publications_pending'] ?? 0 }}</div>
                <div class="stat-change" style="color: #f59e0b;">
                    <i class="fa-solid fa-clock"></i> En modération
                </div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </div>
    </div>

    <!-- Gratuités -->
    <div class="stat-card" style="--border-color: #3b82f6;">
        <div class="stat-header">
            <div>
                <div class="stat-label">🎁 Gratuités</div>
                <div class="stat-value">{{ $stats['free_publications_count'] ?? 0 }}</div>
                @if(($stats['free_publications_count'] ?? 0) > 0)
                <div class="stat-change" style="color: #10b981;">
                    <i class="fa-solid fa-check-circle"></i> Disponibles
                </div>
                @else
                <div class="stat-change" style="color: #f59e0b;">
                    <i class="fa-solid fa-info-circle"></i> Publications payantes
                </div>
                @endif
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #60a5fa);">
                <i class="fa-solid fa-gift"></i>
            </div>
        </div>
        <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #e2e8f0; color: #64748b; font-size: 11px;">
            <i class="fa-solid fa-dollar-sign"></i> {{ $stats['payments_validated'] ?? 0 }} paiements validés
        </div>
    </div>
</div>

<!-- Alert si publications en attente -->
@if(($stats['publications_pending'] ?? 0) > 0)
<div style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-left: 4px solid #f59e0b; padding: 14px 16px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;">
    <div style="width: 36px; height: 36px; background: #f59e0b; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 16px; flex-shrink: 0;">
        <i class="fa-solid fa-clock"></i>
    </div>
    <div style="flex: 1;">
        <div style="font-weight: 600; color: #92400e; font-size: 13px;">⏱️ {{ $stats['publications_pending'] }} publication(s) en cours de modération</div>
        <div style="color: #b45309; font-size: 11px;">Vos publications seront vérifiées prochainement par notre équipe.</div>
    </div>
</div>
@endif

<!-- Two Column Layout -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px; margin-bottom: 20px;">
    <!-- Left Column - Recent Publications -->
    <div>
        @if($recent_publications->count() > 0)
        <div class="section-card">
            <div class="section-title">
                <i class="fa-solid fa-clock-rotate-left"></i> Dernières Publications
            </div>
            <div style="overflow-x: auto;">
                <table class="publications-table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Catégorie</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recent_publications as $publication)
                        <tr>
                            <td>
                                <strong>{{ Str::limit($publication->title, 40) }}</strong>
                            </td>
                            <td>
                                <span style="padding: 3px 8px; background: #ede9fe; color: #7c3aed; border-radius: 6px; font-size: 10px; font-weight: 600;">
                                    {{ $publication->category->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                @if($publication->status === 'validated')
                                <span class="status-badge validated">
                                    <i class="fa-solid fa-check"></i> Validée
                                </span>
                                @elseif($publication->status === 'pending')
                                <span class="status-badge pending">
                                    <i class="fa-solid fa-clock"></i> En attente
                                </span>
                                @elseif($publication->status === 'rejected')
                                <span class="status-badge rejected">
                                    <i class="fa-solid fa-times"></i> Rejetée
                                </span>
                                @endif
                            </td>
                            <td style="white-space: nowrap; color: #64748b; font-size: 12px;">
                                {{ $publication->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 16px; text-align: center;">
                <a href="{{ route('vendeur.publications.index') }}" style="color: #F97316; text-decoration: none; font-weight: 600; font-size: 13px;">
                    Voir toutes mes publications <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
        @else
        <div class="section-card" style="text-align: center; padding: 40px 24px;">
            <i class="fa-solid fa-rectangle-ad" style="font-size: 48px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
            <h3 style="color: #64748b; margin-bottom: 6px; font-size: 16px; font-weight: 600;">Aucune publication</h3>
            <p style="color: #94a3b8; margin-bottom: 20px; font-size: 13px;">Commencez par créer votre première publication !</p>
            <a href="{{ route('vendeur.publications.create') }}" class="quick-action-btn primary">
                <i class="fa-solid fa-plus"></i> Créer Ma Première Publication
            </a>
        </div>
        @endif
    </div>

    <!-- Right Column -->
    <div>
        <!-- Quick Actions -->
        <div class="section-card" style="margin-bottom: 16px;">
            <div class="section-title">
                <i class="fa-solid fa-bolt"></i> Actions Rapides
            </div>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <a href="{{ route('vendeur.publications.create') }}" class="quick-action-btn primary">
                    <i class="fa-solid fa-plus"></i> Créer Publication
                </a>
                <a href="{{ route('vendeur.publications.index') }}" class="quick-action-btn">
                    <i class="fa-solid fa-list"></i> Mes Publications
                </a>
                <a href="{{ route('vendeur.publications.index', ['status' => 'pending']) }}" class="quick-action-btn">
                    <i class="fa-solid fa-clock"></i> En Attente
                </a>
                <a href="{{ route('profile.edit') }}" class="quick-action-btn">
                    <i class="fa-solid fa-user-edit"></i> Mon Profil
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
                    <div style="font-size: 20px; font-weight: 700; color: #10b981;">{{ $stats['publications_validated'] ?? 0 }}</div>
                    <div style="font-size: 10px; color: #64748b; font-weight: 600;">Validées</div>
                </div>
                <div style="background: #f8fafc; padding: 12px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 20px; font-weight: 700; color: #f59e0b;">{{ $stats['publications_pending'] ?? 0 }}</div>
                    <div style="font-size: 10px; color: #64748b; font-weight: 600;">En Attente</div>
                </div>
                <div style="background: #f8fafc; padding: 12px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 20px; font-weight: 700; color: #ef4444;">{{ $stats['publications_rejected'] ?? 0 }}</div>
                    <div style="font-size: 10px; color: #64748b; font-weight: 600;">Rejetées</div>
                </div>
                <div style="background: #f8fafc; padding: 12px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 20px; font-weight: 700; color: #3b82f6;">{{ $stats['payments_pending'] ?? 0 }}</div>
                    <div style="font-size: 10px; color: #64748b; font-weight: 600;">Paiements</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
