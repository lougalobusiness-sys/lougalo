@extends('layouts.gestionnaire')

@section('title', 'Publications')

@section('styles')
<style>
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
        border-color: #6366F1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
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
        background: #6366F1;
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
        background: #4f46e5;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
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

    /* Compact Cards */
    .publications-list {
        display: grid;
        gap: 16px;
    }

    .publication-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        transition: all 0.2s;
    }

    .publication-card:hover {
        border-color: #6366F1;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .card-grid {
        display: grid;
        grid-template-columns: 100px 1fr auto;
        gap: 16px;
        align-items: start;
    }

    @media (max-width: 768px) {
        .card-grid {
            grid-template-columns: 80px 1fr;
        }
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0;">
            <i class="fa-solid fa-rectangle-ad" style="color: #6366F1; font-size: 20px;"></i>
            Gestion des Publications
        </h1>
        <p style="color: #64748b; margin-top: 4px; font-size: 13px;">Validez ou rejetez les publications des vendeurs</p>
    </div>
    <a href="{{ route('gestionnaire.publications.create') }}" style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(99, 102, 241, 0.2);">
        <i class="fa-solid fa-plus-circle"></i>
        Nouvelle Publication
    </a>
</div>

<!-- Filtres - Compact & Professional -->
<div class="filters-bar">
    <!-- Header with Toggle -->
    <div class="filters-header" onclick="toggleFilters()">
        <div class="filters-title">
            <i class="fa-solid fa-filter"></i>
            Filtres avancés
            @if(request()->hasAny(['status', 'category', 'subcategory', 'payment_type', 'date_from', 'date_to', 'search']) && request('status') != 'all')
                <span style="background: #8B5CF6; color: #fff; font-size: 10px; padding: 2px 8px; border-radius: 10px; font-weight: 700;">
                    {{ collect(request()->only(['status', 'category', 'subcategory', 'payment_type', 'date_from', 'date_to', 'search']))->filter(fn($v) => $v && $v !== 'all')->count() }}
                </span>
            @endif
        </div>
        <div class="filters-toggle">
            <span id="filterToggleText">Afficher les filtres</span>
            <i class="fa-solid fa-chevron-down" id="filterToggleIcon"></i>
        </div>
    </div>

    <!-- Active Filters Summary -->
    @if(request()->hasAny(['status', 'category', 'subcategory', 'payment_type', 'date_from', 'date_to', 'search']) && request('status') != 'all')
    <div class="active-filters">
        <span style="font-size: 11px; font-weight: 700; color: #92400e; margin-right: 8px;">Filtres actifs:</span>
        
        @if(request('status') && request('status') != 'all')
            <span class="filter-badge">
                @if(request('status') == 'pending') ⏳ En attente
                @elseif(request('status') == 'validated') ✅ Validées
                @elseif(request('status') == 'rejected') ❌ Rejetées
                @endif
                <i class="fa-solid fa-times" onclick="removeFilter('status')"></i>
            </span>
        @endif
        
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
        
        <a href="{{ route('gestionnaire.publications.index') }}" style="margin-left: auto; color: #dc2626; font-size: 11px; font-weight: 700; text-decoration: none;">
            <i class="fa-solid fa-times-circle"></i> Tout effacer
        </a>
    </div>
    @endif

    <!-- Filters Content (Collapsible) -->
    <div class="filters-content" id="filtersContent">
        <form action="{{ route('gestionnaire.publications.index') }}" method="GET" id="filterForm">
            <div class="filter-grid">
                <!-- Status Filter -->
                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fa-solid fa-signal"></i> Statut
                    </label>
                    <select name="status" class="filter-select">
                        <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>Tous</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ En attente</option>
                        <option value="validated" {{ request('status') == 'validated' ? 'selected' : '' }}>✅ Validées</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>❌ Rejetées</option>
                    </select>
                </div>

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
                    <input type="text" name="search" class="filter-input" placeholder="Titre, description, vendeur..." value="{{ request('search') }}">
                </div>
            </div>

            <!-- Actions -->
            <div class="filter-actions">
                <a href="{{ route('gestionnaire.publications.index') }}" class="filter-reset">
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
        <i class="fa-solid fa-list"></i> <strong style="color: #6366F1;">{{ $publications->total() }}</strong> publication(s) trouvée(s)
    </div>
    <div style="font-size: 12px; color: #94a3b8;">
        Page {{ $publications->currentPage() }} sur {{ $publications->lastPage() }}
    </div>
</div>

@if(session('success'))
<div style="background: #d1fae5; border-left: 4px solid #10b981; color: #065f46; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 13px;">
    <i class="fa-solid fa-check-circle" style="font-size: 16px;"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

@if(session('error'))
<div style="background: #fee2e2; border-left: 4px solid #ef4444; color: #991b1b; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 13px;">
    <i class="fa-solid fa-exclamation-circle" style="font-size: 16px;"></i>
    <span>{{ session('error') }}</span>
</div>
@endif

<!-- Liste des Publications -->
@if($publications->count() > 0)
<div class="publications-list">
    @foreach($publications as $publication)
    <div class="publication-card">
        <div class="card-grid">
            <!-- Image -->
            <div style="aspect-ratio: 1; background: #f8fafc; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0;">
                @if($publication->images)
                    @php
                        $images = is_array($publication->images) ? $publication->images : json_decode($publication->images, true);
                        $firstImage = is_array($images) && count($images) > 0 ? $images[0] : null;
                    @endphp
                    @if($firstImage)
                        <img 
                            src="{{ asset('storage/' . $firstImage) }}" 
                            alt="{{ $publication->title }}"
                            style="width: 100%; height: 100%; object-fit: cover;"
                        >
                    @else
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #cbd5e1;">
                            <i class="fa-solid fa-image" style="font-size: 28px;"></i>
                        </div>
                    @endif
                @else
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #cbd5e1;">
                        <i class="fa-solid fa-image" style="font-size: 28px;"></i>
                    </div>
                @endif
            </div>

            <!-- Informations -->
            <div>
                <h3 style="font-size: 15px; font-weight: 700; color: #1e293b; margin: 0 0 8px 0;">
                    {{ $publication->title }}
                </h3>
                <p style="color: #64748b; font-size: 13px; margin-bottom: 12px; line-height: 1.5;">
                    {{ Str::limit($publication->description, 120) }}
                </p>

                <div style="display: flex; gap: 16px; flex-wrap: wrap; font-size: 12px; color: #64748b;">
                    <span>
                        <i class="fa-solid fa-user"></i>
                        <strong>{{ $publication->user->name }}</strong>
                    </span>
                    <span>
                        <i class="fa-solid fa-tag"></i>
                        {{ $publication->category?->name ?? 'Sans catégorie' }}
                        @if($publication->subcategory)
                            <span style="color: #F97316; font-weight: 600;"> › {{ $publication->subcategory->name }}</span>
                        @endif
                    </span>
                    <span>
                        <i class="fa-solid fa-map-marker-alt"></i>
                        {{ $publication->location }}
                    </span>
                    @if($publication->price)
                    <span style="font-weight: 600; color: #F97316;">
                        <i class="fa-solid fa-coins"></i>
                        {{ number_format($publication->price, 0, ',', ' ') }} FCFA
                    </span>
                    @endif
                    <span>
                        <i class="fa-solid fa-calendar"></i>
                        {{ $publication->created_at->format('d/m/Y') }}
                    </span>
                </div>

                <!-- Statut -->
                <div style="margin-top: 12px; display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                    @if($publication->status === 'validated')
                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; background: #d1fae5; color: #065f46; border-radius: 10px; font-size: 11px; font-weight: 600;">
                        <i class="fa-solid fa-check-circle"></i>
                        Validée
                    </span>
                    @elseif($publication->status === 'pending')
                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; background: #fef3c7; color: #92400e; border-radius: 10px; font-size: 11px; font-weight: 600;">
                        <i class="fa-solid fa-clock"></i>
                        En attente validation
                    </span>
                    @elseif($publication->status === 'pending_payment')
                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; background: #dbeafe; color: #1e40af; border-radius: 10px; font-size: 11px; font-weight: 600;">
                        <i class="fa-solid fa-credit-card"></i>
                        Attente paiement
                    </span>
                    @elseif($publication->status === 'rejected')
                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; background: #fee2e2; color: #991b1b; border-radius: 10px; font-size: 11px; font-weight: 600;">
                        <i class="fa-solid fa-times-circle"></i>
                        Rejetée
                    </span>
                    @endif
                    
                    <!-- Badge Type Publication -->
                    @if($publication->is_free)
                    <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); color: #166534; border-radius: 10px; font-size: 11px; font-weight: 600; border: 1px solid #bbf7d0;">
                        🎁 Gratuit
                    </span>
                    @else
                    <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%); color: #5b21b6; border-radius: 10px; font-size: 11px; font-weight: 600; border: 1px solid #c4b5fd;">
                        💳 {{ $publication->duration_days ?? 30 }}j
                        @if($publication->is_premium)⭐@endif
                    </span>
                    @endif
                </div>

                <!-- Motif de rejet -->
                @if($publication->status === 'rejected' && $publication->rejection_reason)
                <div style="margin-top: 10px; padding: 10px; background: #fef2f2; border-left: 3px solid #ef4444; border-radius: 4px;">
                    <p style="font-size: 11px; color: #991b1b; margin: 0; font-weight: 500;">
                        <i class="fa-solid fa-info-circle"></i> Motif : {{ Str::limit($publication->rejection_reason, 80) }}
                    </p>
                </div>
                @endif
            </div>

            <!-- Actions -->
            <div style="display: flex; flex-direction: column; gap: 8px; min-width: 130px;">
                <a 
                    href="{{ route('gestionnaire.publications.show', $publication) }}" 
                    class="btn btn-outline" 
                    style="justify-content: center; padding: 6px 12px; font-size: 12px;"
                >
                    <i class="fa-solid fa-eye"></i>
                    Voir détails
                </a>

                @if($publication->status === 'pending')
                    @php
                        // Vérifier si preuve requise et disponible
                        $canValidate = true;
                        $reasonBlocked = '';
                        
                        if (!$publication->is_free) {
                            $payment = $publication->payments()->where('status', 'en_attente')->first();
                            if (!$payment || !$payment->proof_image) {
                                $canValidate = false;
                                $reasonBlocked = 'Preuve de paiement requise';
                            }
                        }
                    @endphp
                    
                    @if($canValidate)
                        <form action="{{ route('gestionnaire.publications.validate', $publication) }}" method="POST" style="margin: 0;">
                            @csrf
                            <button 
                                type="submit" 
                                class="btn" 
                                style="justify-content: center; padding: 6px 12px; font-size: 12px; background: #10b981; color: white; width: 100%;"
                                onclick="return confirm('Êtes-vous sûr de vouloir valider cette publication ?')"
                            >
                                <i class="fa-solid fa-check"></i>
                                Valider
                            </button>
                        </form>
                    @else
                        <div style="padding: 8px; background: #fee2e2; border: 2px solid #ef4444; border-radius: 8px; text-align: center; font-size: 11px; color: #991b1b; font-weight: 600; margin-bottom: 6px;">
                            <i class="fa-solid fa-lock"></i> {{ $reasonBlocked }}
                        </div>
                        <a 
                            href="{{ route('gestionnaire.publications.show', $publication) }}" 
                            class="btn" 
                            style="justify-content: center; padding: 6px 12px; font-size: 12px; background: #f59e0b; color: white; width: 100%; text-decoration: none; display: flex; align-items: center; gap: 6px;"
                        >
                            <i class="fa-solid fa-upload"></i>
                            Soumettre preuve
                        </a>
                    @endif

                <button 
                    type="button"
                    class="btn" 
                    style="justify-content: center; padding: 6px 12px; font-size: 12px; background: #ef4444; color: white; width: 100%;"
                    onclick="openRejectModal({{ $publication->id }})"
                >
                    <i class="fa-solid fa-times"></i>
                    Rejeter
                </button>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination Professionnelle -->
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
                        <a href="{{ $publications->url($page) }}" style="padding: 8px 12px; color: #64748b; text-decoration: none; font-weight: 600; border-radius: 6px; transition: all 0.2s; font-size: 13px;">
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

@else
<div class="card" style="text-align: center; padding: 40px 24px;">
    <i class="fa-solid fa-inbox" style="font-size: 48px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
    <h3 style="color: #64748b; margin-bottom: 6px; font-size: 16px; font-weight: 600;">Aucune publication</h3>
    <p style="color: #94a3b8; margin-bottom: 20px; font-size: 13px;">
        @if(request('status') && request('status') !== 'all')
            Aucune publication avec ce statut.
        @else
            Aucune publication à afficher pour le moment.
        @endif
    </p>
</div>
@endif

<!-- Modal Rejet -->
<div 
    id="rejectModal" 
    style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 1000; align-items: center; justify-content: center;"
    onclick="if(event.target === this) closeRejectModal()"
>
    <div style="background: #fff; border-radius: 12px; padding: 24px; max-width: 500px; width: 90%; animation: slideUp 0.3s ease;">
        <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
            <i class="fa-solid fa-times-circle" style="color: #ef4444;"></i>
            Rejeter la publication
        </h3>
        
        <form id="rejectForm" method="POST" action="">
            @csrf
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px; color: #1e293b;">
                    Motif du rejet <span style="color: #ef4444;">*</span>
                </label>
                <textarea 
                    name="rejection_reason" 
                    rows="4" 
                    required
                    minlength="10"
                    style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif; resize: vertical;"
                    placeholder="Expliquez pourquoi vous rejetez cette publication (minimum 10 caractères)..."
                ></textarea>
                <small style="color: #64748b; font-size: 11px; margin-top: 4px; display: block;">Le vendeur recevra ce message.</small>
            </div>
            
            <div style="display: flex; gap: 12px; justify-content: flex-end;">
                <button 
                    type="button" 
                    onclick="closeRejectModal()"
                    style="padding: 10px 20px; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;"
                >
                    Annuler
                </button>
                <button 
                    type="submit"
                    style="padding: 10px 20px; background: #ef4444; color: white; border: none; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;"
                >
                    <i class="fa-solid fa-times"></i>
                    Rejeter la publication
                </button>
            </div>
        </form>
    </div>
</div>

<style>
@keyframes slideUp {
    from {
        transform: translateY(20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
</style>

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
    const hasActiveFilters = {{ request()->hasAny(['status', 'category', 'subcategory', 'payment_type', 'date_from', 'date_to', 'search']) && request('status') != 'all' ? 'true' : 'false' }};
    if (hasActiveFilters) {
        toggleFilters();
    }
});

// Remove individual filter
function removeFilter(filterName) {
    const form = document.getElementById('filterForm');
    const input = form.querySelector(`[name="${filterName}"]`);
    if (input) {
        if (input.tagName === 'SELECT') {
            input.value = filterName === 'status' ? 'all' : '';
        } else {
            input.value = '';
        }
        form.submit();
    }
}

// Load subcategories dynamically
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

function openRejectModal(publicationId) {
    const modal = document.getElementById('rejectModal');
    const form = document.getElementById('rejectForm');
    form.action = `/gestionnaire/publications/${publicationId}/reject`;
    modal.style.display = 'flex';
    document.querySelector('textarea[name="rejection_reason"]').value = '';
    document.querySelector('textarea[name="rejection_reason"]').focus();
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
}

// Fermer avec Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeRejectModal();
    }
});
</script>

@endsection
