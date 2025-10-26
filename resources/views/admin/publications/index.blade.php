@extends('layouts.admin')

@section('title', 'Publications')
@section('page-title', 'Gestion des Publications')

@section('styles')
<style>
    /* Modern Tabs */
    .tabs {
        display: flex;
        gap: 6px;
        margin-bottom: 24px;
        background: #f8fafc;
        padding: 6px;
        border-radius: 12px;
        overflow-x: auto;
    }

    .tab {
        padding: 10px 18px;
        background: transparent;
        border: none;
        border-radius: 8px;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
        text-decoration: none;
    }

    .tab:hover {
        background: rgba(37, 99, 235, 0.1);
        color: #2563EB;
    }

    .tab.active {
        background: #2563EB;
        color: #fff;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
    }

    .tab-badge {
        display: inline-block;
        padding: 2px 8px;
        background: rgba(255, 255, 255, 0.25);
        color: inherit;
        border-radius: 10px;
        font-size: 11px;
        margin-left: 6px;
        font-weight: 700;
    }

    .tab.active .tab-badge {
        background: rgba(255, 255, 255, 0.3);
    }

    /* Filters Bar - Compact & Collapsible */
    .filters-bar {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .filters-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        cursor: pointer;
        transition: all 0.2s;
    }

    .filters-header:hover {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    }

    .filters-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
    }

    .filters-toggle {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 12px;
        color: #64748b;
    }

    .filters-content {
        padding: 16px;
        border-top: 1px solid #e2e8f0;
        display: none;
    }

    .filters-content.active {
        display: block;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .filter-label {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-select,
    .filter-input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 13px;
        background: #fff;
        transition: all 0.2s;
        font-family: 'Inter', sans-serif;
    }

    .filter-select:focus,
    .filter-input:focus {
        outline: none;
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .filter-actions {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
    }

    .filter-btn {
        padding: 8px 20px;
        background: #2563EB;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .filter-btn:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
    }

    .filter-reset {
        padding: 8px 20px;
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .filter-reset:hover {
        background: #e2e8f0;
        border-color: #cbd5e1;
    }

    .active-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 12px 16px;
        background: #fef3c7;
        border-top: 1px solid #fde68a;
    }

    .filter-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        background: #fff;
        border: 1px solid #fbbf24;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        color: #92400e;
    }

    .filter-badge i {
        cursor: pointer;
        color: #f59e0b;
    }

    .filter-badge i:hover {
        color: #dc2626;
    }


    /* Publications Grid - Ultra Compact Cards */
    .publications-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 16px;
    }

    .publication-card {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .publication-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
        border-color: #2563EB;
    }

    .publication-image {
        width: 100%;
        height: 140px;
        object-fit: cover;
        background: #f1f5f9;
    }

    .publication-content {
        padding: 10px 12px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .publication-title {
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        line-height: 1.4;
        min-height: 36px;
    }

    .publication-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
        gap: 6px;
    }

    .publication-category {
        font-size: 10px;
        color: #64748b;
        background: #f1f5f9;
        padding: 2px 6px;
        border-radius: 4px;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        flex: 1;
    }

    .publication-status {
        font-size: 9px;
        padding: 2px 6px;
        border-radius: 4px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff7ed;
        color: #f97316;
    }

    .status-validated {
        background: #d1fae5;
        color: #10b981;
    }

    .status-rejected {
        background: #fee2e2;
        color: #ef4444;
    }

    .status-expired {
        background: #fef3c7;
        color: #92400e;
    }

    .publication-user {
        font-size: 10px;
        color: #64748b;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .publication-date {
        font-size: 10px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: auto;
    }

    .publication-actions {
        display: flex;
        gap: 6px;
        padding: 8px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    .btn-action {
        flex: 1;
        padding: 6px;
        border: none;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }

    .btn-validate {
        background: #10b981;
        color: #fff;
    }

    .btn-validate:hover {
        background: #059669;
        transform: translateY(-1px);
    }

    .btn-validate:disabled {
        background: #d1d5db;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .btn-reject {
        background: #ef4444;
        color: #fff;
    }

    .btn-reject:hover {
        background: #dc2626;
        transform: translateY(-1px);
    }

    .btn-view {
        background: #2563eb;
        color: #fff;
    }

    .btn-view:hover {
        background: #1d4ed8;
    }

    .proof-alert {
        padding: 6px 10px;
        background: #fee2e2;
        border-radius: 6px;
        text-align: center;
        font-size: 10px;
        color: #991b1b;
        font-weight: 700;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 48px 24px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 16px;
        color: #cbd5e1;
    }

    @media (max-width: 768px) {
        .publications-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<!-- Modern Tabs -->
<div class="tabs">
    <a href="{{ route('admin.publications.index') }}" class="tab {{ !request('status') ? 'active' : '' }}">
        📋 Toutes
        <span class="tab-badge">{{ $stats['total'] ?? 0 }}</span>
    </a>
    <a href="{{ route('admin.publications.index', ['status' => 'pending']) }}" class="tab {{ request('status') == 'pending' ? 'active' : '' }}">
        ⏳ En attente
        <span class="tab-badge">{{ $stats['pending'] ?? 0 }}</span>
    </a>
    <a href="{{ route('admin.publications.index', ['status' => 'validated']) }}" class="tab {{ request('status') == 'validated' ? 'active' : '' }}">
        ✅ Validées
        <span class="tab-badge">{{ $stats['validated'] ?? 0 }}</span>
    </a>
    <a href="{{ route('admin.publications.index', ['status' => 'expired']) }}" class="tab {{ request('status') == 'expired' ? 'active' : '' }}">
        ⏰ Expirées
        <span class="tab-badge">{{ $stats['expired'] ?? 0 }}</span>
    </a>
    <a href="{{ route('admin.publications.index', ['status' => 'rejected']) }}" class="tab {{ request('status') == 'rejected' ? 'active' : '' }}">
        ❌ Rejetées
        <span class="tab-badge">{{ $stats['rejected'] ?? 0 }}</span>
    </a>
</div>

<!-- Filters Bar - Compact & Professional -->
<div class="filters-bar">
    <!-- Header with Toggle -->
    <div class="filters-header" onclick="toggleFilters()">
        <div class="filters-title">
            <i class="fa-solid fa-filter"></i>
            Filtres avancés
            @if(request()->hasAny(['category', 'subcategory', 'user', 'payment_type', 'date_from', 'date_to', 'search']))
                <span style="background: #ef4444; color: #fff; font-size: 10px; padding: 2px 8px; border-radius: 10px; font-weight: 700;">
                    {{ collect(request()->only(['category', 'subcategory', 'user', 'payment_type', 'date_from', 'date_to', 'search']))->filter()->count() }}
                </span>
            @endif
        </div>
        <div class="filters-toggle">
            <span id="filterToggleText">Afficher les filtres</span>
            <i class="fa-solid fa-chevron-down" id="filterToggleIcon"></i>
        </div>
    </div>

    <!-- Active Filters Summary -->
    @if(request()->hasAny(['category', 'subcategory', 'user', 'payment_type', 'date_from', 'date_to', 'search']))
    <div class="active-filters">
        <span style="font-size: 11px; font-weight: 700; color: #92400e; margin-right: 8px;">Filtres actifs:</span>
        
        @if(request('category'))
            @php $cat = \App\Models\Category::find(request('category')); @endphp
            <span class="filter-badge">
                {{ $cat->emoji ?? '' }} {{ $cat->name ?? 'Catégorie' }}
                <i class="fa-solid fa-times" onclick="removeFilter('category')"></i>
            </span>
        @endif
        
        @if(request('subcategory'))
            @php $subcat = \App\Models\Subcategory::find(request('subcategory')); @endphp
            <span class="filter-badge">
                📁 {{ $subcat->name ?? 'Sous-catégorie' }}
                <i class="fa-solid fa-times" onclick="removeFilter('subcategory')"></i>
            </span>
        @endif
        
        @if(request('user'))
            @php $user = \App\Models\User::find(request('user')); @endphp
            <span class="filter-badge">
                👤 {{ $user->name ?? 'Vendeur' }}
                <i class="fa-solid fa-times" onclick="removeFilter('user')"></i>
            </span>
        @endif
        
        @if(request('payment_type'))
            <span class="filter-badge">
                {{ request('payment_type') == 'free' ? '🎁 Gratuit' : '💳 Payant' }}
                <i class="fa-solid fa-times" onclick="removeFilter('payment_type')"></i>
            </span>
        @endif
        
        @if(request('date_from'))
            <span class="filter-badge">
                📅 Du {{ \Carbon\Carbon::parse(request('date_from'))->format('d/m/Y') }}
                <i class="fa-solid fa-times" onclick="removeFilter('date_from')"></i>
            </span>
        @endif
        
        @if(request('date_to'))
            <span class="filter-badge">
                📅 Au {{ \Carbon\Carbon::parse(request('date_to'))->format('d/m/Y') }}
                <i class="fa-solid fa-times" onclick="removeFilter('date_to')"></i>
            </span>
        @endif
        
        @if(request('search'))
            <span class="filter-badge">
                🔍 "{{ Str::limit(request('search'), 20) }}"
                <i class="fa-solid fa-times" onclick="removeFilter('search')"></i>
            </span>
        @endif
        
        <a href="{{ route('admin.publications.index', request('status') ? ['status' => request('status')] : []) }}" style="margin-left: auto; color: #dc2626; font-size: 11px; font-weight: 700; text-decoration: none;">
            <i class="fa-solid fa-times-circle"></i> Tout effacer
        </a>
    </div>
    @endif

    <!-- Filters Content (Collapsible) -->
    <div class="filters-content" id="filtersContent">
        <form action="{{ route('admin.publications.index') }}" method="GET" id="filterForm">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <div class="filter-grid">
                <!-- Category -->
                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fa-solid fa-tag"></i> Catégorie
                    </label>
                    <select name="category" class="filter-select" id="categoryFilter" onchange="loadSubcategories(this.value)">
                        <option value="">Toutes</option>
                        @foreach(\App\Models\Category::orderBy('name')->get() as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->emoji }} {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Subcategory -->
                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fa-solid fa-folder"></i> Sous-catégorie
                    </label>
                    <select name="subcategory" class="filter-select" id="subcategoryFilter">
                        <option value="">Toutes</option>
                        @if(request('category'))
                            @foreach(\App\Models\Subcategory::where('category_id', request('category'))->orderBy('name')->get() as $subcategory)
                                <option value="{{ $subcategory->id }}" {{ request('subcategory') == $subcategory->id ? 'selected' : '' }}>
                                    {{ $subcategory->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <!-- Vendeur -->
                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fa-solid fa-user"></i> Vendeur
                    </label>
                    <select name="user" class="filter-select">
                        <option value="">Tous</option>
                        @foreach(\App\Models\User::where('role', 'vendeur')->orderBy('name')->get() as $user)
                            <option value="{{ $user->id }}" {{ request('user') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Payment Type -->
                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fa-solid fa-money-bill"></i> Type
                    </label>
                    <select name="payment_type" class="filter-select">
                        <option value="">Tous</option>
                        <option value="free" {{ request('payment_type') == 'free' ? 'selected' : '' }}>🎁 Gratuit</option>
                        <option value="paid" {{ request('payment_type') == 'paid' ? 'selected' : '' }}>💳 Payant</option>
                    </select>
                </div>

                <!-- Date From -->
                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fa-solid fa-calendar"></i> Date début
                    </label>
                    <input type="date" name="date_from" class="filter-input" value="{{ request('date_from') }}">
                </div>

                <!-- Date To -->
                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fa-solid fa-calendar-check"></i> Date fin
                    </label>
                    <input type="date" name="date_to" class="filter-input" value="{{ request('date_to') }}">
                </div>

                <!-- Search -->
                <div class="filter-group" style="grid-column: span 2;">
                    <label class="filter-label">
                        <i class="fa-solid fa-search"></i> Recherche
                    </label>
                    <input type="text" name="search" class="filter-input" placeholder="Titre, description, localisation..." value="{{ request('search') }}">
                </div>
            </div>

            <!-- Actions -->
            <div class="filter-actions">
                <a href="{{ route('admin.publications.index', request('status') ? ['status' => request('status')] : []) }}" class="filter-reset">
                    <i class="fa-solid fa-eraser"></i> Réinitialiser
                </a>
                <button type="submit" class="filter-btn">
                    <i class="fa-solid fa-check"></i> Appliquer les filtres
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Results Summary -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding: 12px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
    <div style="color: #64748b; font-size: 13px; font-weight: 600;">
        <i class="fa-solid fa-list"></i> <strong style="color: #2563EB;">{{ $publications->total() }}</strong> publication(s) trouvée(s)
    </div>
    <div style="font-size: 12px; color: #94a3b8;">
        Page {{ $publications->currentPage() }} sur {{ $publications->lastPage() }}
    </div>
</div>

<!-- Publications Grid - Compact Cards -->
<div class="publications-grid" id="publicationsGrid">
    @forelse($publications ?? [] as $publication)
        <div style="position: relative;">
            <a href="{{ route('admin.publications.show', $publication) }}" class="publication-card">
                @php
                    $images = is_string($publication->images) ? json_decode($publication->images, true) : $publication->images;
                @endphp
                
                @if($images && is_array($images) && count($images) > 0)
                    <img src="{{ asset('storage/' . $images[0]) }}" alt="{{ $publication->title }}" class="publication-image">
                @else
                    <div class="publication-image" style="display: flex; align-items: center; justify-content: center; background: #f1f5f9;">
                        <i class="fa-solid fa-image" style="font-size: 40px; color: #cbd5e1;"></i>
                    </div>
                @endif
                
                <div class="publication-content">
                    <h3 class="publication-title">{{ $publication->title }}</h3>
                    
                    <div class="publication-meta">
                        <span class="publication-category" title="{{ $publication->category?->name ?? 'Sans catégorie' }}">
                            {{ $publication->category?->emoji ?? '📦' }} {{ $publication->category?->name ?? 'Sans catégorie' }}
                        </span>
                        
                        @if($publication->status == 'pending')
                            <span class="publication-status status-pending">⏳</span>
                        @elseif($publication->status == 'validated')
                            <span class="publication-status status-validated">✅</span>
                        @elseif($publication->status == 'expired')
                            <span class="publication-status status-expired">⏰</span>
                        @elseif($publication->status == 'rejected')
                            <span class="publication-status status-rejected">❌</span>
                        @endif
                    </div>
                    
                    <div class="publication-user">
                        <i class="fa-solid fa-user"></i>
                        {{ Str::limit($publication->user->name ?? 'Utilisateur', 20) }}
                    </div>
                    
                    <div class="publication-date">
                        <i class="fa-solid fa-clock"></i>
                        {{ $publication->created_at->diffForHumans() }}
                    </div>
                </div>
            </a>

            <!-- Action Buttons (only for pending) -->
            @if($publication->status == 'pending')
            <div class="publication-actions">
                @php
                    $canValidate = true;
                    if (!$publication->is_free) {
                        $payment = $publication->payments()->where('status', 'en_attente')->first();
                        $canValidate = $payment && $payment->proof_image;
                    }
                @endphp
                
                @if(!$canValidate)
                    <div class="proof-alert">
                        <i class="fa-solid fa-lock"></i> Preuve requise
                    </div>
                @endif
                
                <form action="{{ route('admin.publications.validate', $publication) }}" method="POST" style="flex: 1;" onclick="event.stopPropagation();">
                    @csrf
                    <button type="submit" class="btn-action btn-validate" {{ !$canValidate ? 'disabled' : '' }} title="{{ !$canValidate ? 'Preuve de paiement requise' : 'Valider' }}">
                        <i class="fa-solid fa-check"></i> Valider
                    </button>
                </form>
                
                <button class="btn-action btn-reject" onclick="event.stopPropagation(); showRejectModal({{ $publication->id }})" title="Rejeter">
                    <i class="fa-solid fa-times"></i> Rejeter
                </button>
            </div>
            @endif
        </div>

    @empty
        <!-- Empty State -->
        <div class="empty-state" style="grid-column: 1 / -1;">
            <i class="fa-solid fa-rectangle-ad"></i>
            <h3 style="font-size: 16px; font-weight: 600; color: #64748b; margin-bottom: 8px;">
                Aucune publication pour le moment
            </h3>
            <p style="font-size: 13px;">
                @if(request('status'))
                    Aucune publication avec le statut "{{ request('status') }}".
                @else
                    Les publications des vendeurs apparaîtront ici.
                @endif
            </p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($publications->hasPages())
    <div style="margin-top: 32px; display: flex; justify-content: center;">
        <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; display: flex; align-items: center; gap: 8px;">
            @if ($publications->onFirstPage())
                <span style="padding: 8px 12px; color: #cbd5e1; cursor: not-allowed; font-size: 13px;">
                    <i class="fa-solid fa-chevron-left"></i> Précédent
                </span>
            @else
                <a href="{{ $publications->previousPageUrl() }}" style="padding: 8px 12px; color: #6366F1; text-decoration: none; font-weight: 600; border-radius: 6px; transition: all 0.2s; font-size: 13px;">
                    <i class="fa-solid fa-chevron-left"></i> Précédent
                </a>
            @endif

            <div style="display: flex; gap: 4px; margin: 0 8px;">
                @foreach(range(1, $publications->lastPage()) as $page)
                    @if($page == $publications->currentPage())
                        <span style="padding: 8px 12px; background: #6366F1; color: #fff; border-radius: 6px; font-weight: 700; font-size: 13px;">
                            {{ $page }}
                        </span>
                    @elseif($page == 1 || $page == $publications->lastPage() || abs($page - $publications->currentPage()) <= 2)
                        <a href="{{ $publications->url($page) }}" style="padding: 8px 12px; color: #64748b; text-decoration: none; font-weight: 600; border-radius: 6px; transition: all 0.2s; font-size: 13px; hover: background: #f1f5f9;">
                            {{ $page }}
                        </a>
                    @elseif(abs($page - $publications->currentPage()) == 3)
                        <span style="padding: 8px 12px; color: #94a3b8; font-size: 13px;">...</span>
                    @endif
                @endforeach
            </div>

            @if ($publications->hasMorePages())
                <a href="{{ $publications->nextPageUrl() }}" style="padding: 8px 12px; color: #6366F1; text-decoration: none; font-weight: 600; border-radius: 6px; transition: all 0.2s; font-size: 13px;">
                    Suivant <i class="fa-solid fa-chevron-right"></i>
                </a>
            @else
                <span style="padding: 8px 12px; color: #cbd5e1; cursor: not-allowed; font-size: 13px;">
                    Suivant <i class="fa-solid fa-chevron-right"></i>
                </span>
            @endif
        </div>
    </div>

    <div style="text-align: center; margin-top: 12px; color: #64748b; font-size: 13px;">
        Affichage de {{ $publications->firstItem() }} à {{ $publications->lastItem() }} sur {{ $publications->total() }} publications
    </div>
@endif

<!-- Modal Rejet -->
<div id="rejectModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 12px; padding: 24px; max-width: 500px; width: 90%;">
        <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 16px;">Rejeter la publication</h3>
        <form id="rejectForm" method="POST">
            @csrf
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px;">Motif du rejet *</label>
                <textarea name="rejection_reason" rows="4" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;" placeholder="Expliquez pourquoi vous rejetez cette publication..."></textarea>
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
    // Toggle filters visibility
    function toggleFilters() {
        const content = document.getElementById('filtersContent');
        const icon = document.getElementById('filterToggleIcon');
        const text = document.getElementById('filterToggleText');
        
        content.classList.toggle('active');
        
        if (content.classList.contains('active')) {
            icon.style.transform = 'rotate(180deg)';
            text.textContent = 'Masquer les filtres';
        } else {
            icon.style.transform = 'rotate(0deg)';
            text.textContent = 'Afficher les filtres';
        }
    }

    // Auto-open filters if any filter is active
    document.addEventListener('DOMContentLoaded', function() {
        const hasActiveFilters = {{ request()->hasAny(['category', 'subcategory', 'user', 'payment_type', 'date_from', 'date_to', 'search']) ? 'true' : 'false' }};
        if (hasActiveFilters) {
            toggleFilters();
        }
    });

    // Remove individual filter
    function removeFilter(filterName) {
        const form = document.getElementById('filterForm');
        const input = form.querySelector(`[name="${filterName}"]`);
        if (input) {
            input.value = '';
            form.submit();
        }
    }

    // Charger les sous-catégories dynamiquement
    function loadSubcategories(categoryId) {
        const subcategorySelect = document.getElementById('subcategoryFilter');
        subcategorySelect.innerHTML = '<option value="">Toutes</option>';
        
        if (!categoryId) return;
        
        fetch(`/api/subcategories/${categoryId}`)
            .then(response => response.json())
            .then(data => {
                data.forEach(subcategory => {
                    const option = document.createElement('option');
                    option.value = subcategory.id;
                    option.textContent = subcategory.name;
                    subcategorySelect.appendChild(option);
                });
            })
            .catch(error => console.error('Erreur:', error));
    }

    function showRejectModal(publicationId) {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');
        form.action = `/admin/publications/${publicationId}/reject`;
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
</script>
@endsection
