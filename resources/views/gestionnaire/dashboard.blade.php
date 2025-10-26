@extends('layouts.gestionnaire')

@section('title', 'Dashboard')
@section('page-title', 'Tableau de bord')

@section('styles')
<style>
    /* Stats Cards */
    .stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 18px;
        border-left: 4px solid var(--border-color, #6366F1);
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
    }

    .stat-change.positive { color: #10b981; }
    .stat-change.negative { color: #ef4444; }
    .stat-change.neutral { color: #64748b; }

    /* Progress Bar */
    .progress-bar {
        width: 100%;
        height: 6px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 12px;
    }

    .progress-fill {
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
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
        background: #10b981;
        border-radius: 2px 2px 0 0;
        min-height: 4px;
        opacity: 0.7;
        transition: opacity 0.2s;
        cursor: pointer;
    }

    .mini-chart-bar:hover {
        opacity: 1;
    }

    /* Activity Timeline */
    .activity-timeline {
        position: relative;
        padding-left: 16px;
        border-left: 2px solid #e2e8f0;
    }

    .activity-item {
        position: relative;
        padding: 8px 10px;
        background: #f8fafc;
        border-radius: 6px;
        margin-bottom: 8px;
        transition: all 0.2s;
    }

    .activity-item:hover {
        background: #e2e8f0;
    }

    .activity-dot {
        position: absolute;
        left: -24px;
        top: 50%;
        transform: translateY(-50%);
        width: 10px;
        height: 10px;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #e2e8f0;
    }

    .activity-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
    }

    .activity-content span:first-child {
        font-weight: 500;
        color: #1e293b;
    }

    .activity-content span:last-child {
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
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
        border-color: #6366F1;
        color: #6366F1;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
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

    .publication-img {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 6px;
        border: 2px solid #e2e8f0;
    }

    .vendor-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #6366F1, #8B5CF6);
        color: #fff;
        font-weight: 600;
        font-size: 12px;
        margin-right: 8px;
    }

    .category-badge {
        display: inline-block;
        padding: 3px 8px;
        background: #ede9fe;
        color: #6366F1;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
    }

    .action-btn {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-block;
        border: none;
    }

    .action-btn:hover {
        transform: translateY(-1px);
    }

    @media (max-width: 768px) {
        .stat-value { font-size: 24px; }
        .section-title { font-size: 14px; }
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
    <!-- En Attente -->
    <div class="stat-card" style="--border-color: #f59e0b;">
        <div class="stat-header">
            <div>
                <div class="stat-label">⏳ En Attente</div>
                <div class="stat-value">{{ $stats['pending'] ?? 0 }}</div>
                <div class="stat-change neutral">
                    <i class="fa-solid fa-clock"></i> À traiter
                </div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </div>
        @php
            $pendingPercent = $stats['total'] > 0 ? ($stats['pending'] / $stats['total']) * 100 : 0;
        @endphp
        <div class="progress-bar">
            <div class="progress-fill" style="width: {{ $pendingPercent }}%; background: linear-gradient(90deg, #f59e0b, #fbbf24);"></div>
        </div>
    </div>

    <!-- Validées Aujourd'hui -->
    <div class="stat-card" style="--border-color: #10b981;">
        <div class="stat-header">
            <div>
                <div class="stat-label">✅ Validées Aujourd'hui</div>
                <div class="stat-value">{{ $stats['validated_today'] ?? 0 }}</div>
                @php
                    $yesterday = $stats['validated_yesterday'] ?? 0;
                    $today = $stats['validated_today'] ?? 0;
                    $validatedChange = $yesterday > 0 ? (($today - $yesterday) / $yesterday) * 100 : 0;
                    $isPositive = $validatedChange >= 0;
                @endphp
                <div class="stat-change {{ $isPositive ? 'positive' : 'negative' }}">
                    <i class="fa-solid fa-arrow-{{ $isPositive ? 'up' : 'down' }}"></i>
                    {{ number_format(abs($validatedChange), 0) }}% vs hier
                </div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #34d399);">
                <i class="fa-solid fa-check-circle"></i>
            </div>
        </div>
        <!-- Mini Chart -->
        <div class="mini-chart">
            @for($i = 6; $i >= 0; $i--)
                @php
                    $dayStats = $stats['last_7_days_validated'][$i] ?? 0;
                    $maxDay = max($stats['last_7_days_validated'] ?? [1]);
                    $heightPercent = $maxDay > 0 ? ($dayStats / $maxDay) * 100 : 20;
                @endphp
                <div class="mini-chart-bar" style="height: {{ $heightPercent }}%; background: #10b981;" title="{{ $dayStats }} validées"></div>
            @endfor
        </div>
    </div>

    <!-- Rejetées Aujourd'hui -->
    <div class="stat-card" style="--border-color: #ef4444;">
        <div class="stat-header">
            <div>
                <div class="stat-label">❌ Rejetées Aujourd'hui</div>
                <div class="stat-value">{{ $stats['rejected_today'] ?? 0 }}</div>
                @php
                    $validated_today = $stats['validated_today'] ?? 0;
                    $rejected_today = $stats['rejected_today'] ?? 0;
                    $totalToday = $validated_today + $rejected_today;
                    $rejectionRate = $totalToday > 0 ? ($rejected_today / $totalToday) * 100 : 0;
                @endphp
                <div class="stat-change negative">
                    <i class="fa-solid fa-percent"></i> {{ number_format($rejectionRate, 0) }}% taux de rejet
                </div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #f87171);">
                <i class="fa-solid fa-times-circle"></i>
            </div>
        </div>
        <!-- Mini Chart -->
        <div class="mini-chart">
            @for($i = 6; $i >= 0; $i--)
                @php
                    $dayStats = $stats['last_7_days_rejected'][$i] ?? 0;
                    $maxDay = max($stats['last_7_days_rejected'] ?? [1]);
                    $heightPercent = $maxDay > 0 ? ($dayStats / $maxDay) * 100 : 20;
                @endphp
                <div class="mini-chart-bar" style="height: {{ $heightPercent }}%; background: #ef4444;" title="{{ $dayStats }} rejetées"></div>
            @endfor
        </div>
    </div>

    <!-- Total Publications -->
    <div class="stat-card" style="--border-color: #6366F1;">
        <div class="stat-header">
            <div>
                <div class="stat-label">📊 Total Publications</div>
                <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
                <div class="stat-change neutral">
                    <i class="fa-solid fa-check"></i> {{ $stats['validated'] ?? 0 }} validées
                    <i class="fa-solid fa-times" style="margin-left: 6px;"></i> {{ $stats['rejected'] ?? 0 }} rejetées
                </div>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #6366F1, #8B5CF6);">
                <i class="fa-solid fa-layer-group"></i>
            </div>
        </div>
        <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #e2e8f0; color: #64748b; font-size: 12px;">
            <i class="fa-solid fa-users"></i> {{ $stats['vendeurs'] ?? 0 }} vendeurs actifs
        </div>
    </div>
</div>

<!-- Alerts Section -->
@if(($stats['pending'] ?? 0) > 10)
<div class="alert-card" style="background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); border-left: 4px solid #ef4444; padding: 14px 16px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between;">
    <div style="display: flex; align-items: center; gap: 12px;">
        <div style="width: 36px; height: 36px; background: #ef4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 16px;">
            <i class="fa-solid fa-exclamation-triangle"></i>
        </div>
        <div>
            <div style="font-weight: 700; color: #991b1b; font-size: 14px;">⚠️ Attention : Beaucoup de publications en attente !</div>
            <div style="color: #b91c1c; font-size: 12px;">{{ $stats['pending'] }} publications nécessitent votre attention.</div>
        </div>
    </div>
    <a href="{{ route('gestionnaire.publications.index', ['status' => 'pending']) }}" class="action-btn" style="background: #ef4444; color: #fff;">
        <i class="fa-solid fa-arrow-right"></i> Traiter maintenant
    </a>
</div>
@elseif(($stats['pending'] ?? 0) > 0)
<div class="alert-card" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-left: 4px solid #3b82f6; padding: 14px 16px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;">
    <div style="width: 36px; height: 36px; background: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 16px;">
        <i class="fa-solid fa-info-circle"></i>
    </div>
    <div>
        <div style="font-weight: 600; color: #1e40af; font-size: 13px;">📋 {{ $stats['pending'] }} publication(s) en attente de modération</div>
        <div style="color: #2563eb; font-size: 11px;">Consultez la liste des publications à traiter.</div>
    </div>
</div>
@else
<div class="alert-card" style="background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%); border-left: 4px solid #10b981; padding: 14px 16px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;">
    <div style="width: 36px; height: 36px; background: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 16px;">
        <i class="fa-solid fa-check-circle"></i>
    </div>
    <div>
        <div style="font-weight: 600; color: #065f46; font-size: 13px;">✅ Tout est traité !</div>
        <div style="color: #10b981; font-size: 11px;">Aucune publication en attente de modération.</div>
    </div>
</div>
@endif

<!-- Two Column Layout -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px; margin-bottom: 20px;">
    <!-- Left Column -->
    <div>
        <!-- Quick Actions -->
        <div class="section-card" style="margin-bottom: 16px;">
            <div class="section-title">
                <i class="fa-solid fa-bolt"></i> Actions Rapides
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px;">
                <a href="{{ route('gestionnaire.publications.index') }}" class="quick-action-btn">
                    <i class="fa-solid fa-list"></i> Toutes
                </a>
                <a href="{{ route('gestionnaire.publications.index', ['status' => 'pending']) }}" class="quick-action-btn" style="border-color: #f59e0b; color: #f59e0b;">
                    <i class="fa-solid fa-clock"></i> En attente
                </a>
                <a href="{{ route('gestionnaire.publications.index', ['status' => 'validated']) }}" class="quick-action-btn" style="border-color: #10b981; color: #10b981;">
                    <i class="fa-solid fa-check"></i> Validées
                </a>
                <a href="{{ route('gestionnaire.publications.index', ['status' => 'rejected']) }}" class="quick-action-btn" style="border-color: #ef4444; color: #ef4444;">
                    <i class="fa-solid fa-times"></i> Rejetées
                </a>
            </div>
        </div>

        <!-- Activity Timeline -->
        <div class="section-card">
            <div class="section-title">
                <i class="fa-solid fa-clock-rotate-left"></i> Dernières actions
            </div>
            <div class="activity-timeline">
                @foreach($recentActivity->take(8) as $activity)
                <div class="activity-item">
                    <div class="activity-dot" style="background: {{ $activity->status === 'validated' ? '#10b981' : '#ef4444' }};"></div>
                    <div class="activity-content">
                        <span>{{ Str::limit($activity->title, 35) }}</span>
                        <span style="{{ $activity->status === 'validated' ? 'background: #dcfce7; color: #10b981;' : 'background: #fee2e2; color: #ef4444;' }}">
                            {{ $activity->status === 'validated' ? '✓ Validée' : '✗ Rejetée' }}
                        </span>
                    </div>
                    <div style="font-size: 10px; color: #94a3b8; margin-top: 4px;">
                        {{ $activity->updated_at->diffForHumans() }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div>
        <!-- Performance Card -->
        <div class="section-card" style="margin-bottom: 16px;">
            <div class="section-title">
                <i class="fa-solid fa-chart-pie"></i> Performance du jour
            </div>
            @php
                $todayTotal = ($stats['validated_today'] ?? 0) + ($stats['rejected_today'] ?? 0);
                $pending = $stats['pending'] ?? 0;
                $treatmentRate = ($todayTotal + $pending) > 0 ? ($todayTotal / ($todayTotal + $pending)) * 100 : 0;
            @endphp
            <div style="text-align: center; padding: 16px 0;">
                <div style="font-size: 36px; font-weight: 700; color: #6366F1;">{{ number_format($treatmentRate, 0) }}%</div>
                <div style="font-size: 11px; color: #64748b; font-weight: 600;">Taux de traitement</div>
            </div>
            <!-- Daily Stats Grid -->
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-top: 12px;">
                <div style="background: #f8fafc; padding: 10px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 18px; font-weight: 700; color: #10b981;">{{ $stats['validated_today'] ?? 0 }}</div>
                    <div style="font-size: 10px; color: #64748b; font-weight: 600;">Validées</div>
                </div>
                <div style="background: #f8fafc; padding: 10px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 18px; font-weight: 700; color: #ef4444;">{{ $stats['rejected_today'] ?? 0 }}</div>
                    <div style="font-size: 10px; color: #64748b; font-weight: 600;">Rejetées</div>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="section-card">
            <div class="section-title">
                <i class="fa-solid fa-link"></i> Liens utiles
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <a href="{{ url('/') }}" target="_blank" class="quick-action-btn" style="justify-content: flex-start;">
                    <i class="fa-solid fa-external-link-alt"></i> Voir le site
                </a>
                <a href="{{ route('gestionnaire.publications.index') }}" class="quick-action-btn" style="justify-content: flex-start;">
                    <i class="fa-solid fa-filter"></i> Filtres avancés
                </a>
                <a href="{{ route('gestionnaire.publications.index', ['payment_status' => 'paid']) }}" class="quick-action-btn" style="justify-content: flex-start;">
                    <i class="fa-solid fa-dollar-sign"></i> Payées
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Publications en attente -->
@if($pendingPublications->count() > 0)
<div class="section-card">
    <div class="section-title">
        <i class="fa-solid fa-clipboard-list"></i> Publications en attente ({{ $pendingPublications->count() }})
    </div>
    <div style="overflow-x: auto;">
        <table class="publications-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Titre</th>
                    <th>Vendeur</th>
                    <th>Catégorie</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingPublications as $publication)
                <tr>
                    <td>
                        @if($publication->images && count($publication->images) > 0)
                            <img src="{{ Storage::url($publication->images[0]) }}" alt="Image" class="publication-img">
                        @else
                            <div class="publication-img" style="background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                <i class="fa-solid fa-image"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ Str::limit($publication->title, 40) }}</strong>
                    </td>
                    <td>
                        <div style="display: flex; align-items: center;">
                            <span class="vendor-avatar">{{ strtoupper(substr($publication->user->name ?? 'U', 0, 1)) }}</span>
                            {{ $publication->user->name ?? 'Inconnu' }}
                        </div>
                    </td>
                    <td>
                        <span class="category-badge">{{ $publication->category->name ?? 'N/A' }}</span>
                    </td>
                    <td style="white-space: nowrap;">{{ $publication->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('gestionnaire.publications.show', $publication) }}" class="action-btn" style="background: #2563eb; color: #fff;">
                            <i class="fa-solid fa-eye"></i> Voir
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div class="section-card" style="text-align: center; padding: 32px;">
    <div style="font-size: 48px; color: #cbd5e1; margin-bottom: 12px;">
        <i class="fa-solid fa-inbox"></i>
    </div>
    <div style="font-size: 16px; font-weight: 600; color: #64748b; margin-bottom: 6px;">Aucune publication en attente</div>
    <div style="font-size: 13px; color: #94a3b8;">Toutes les publications ont été traitées !</div>
</div>
@endif

@endsection