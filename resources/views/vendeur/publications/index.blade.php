@extends('layouts.vendeur')

@section('title', 'Mes Publications')

@section('content')
<!-- Page Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0;">
            <i class="fa-solid fa-rectangle-ad" style="color: #F97316; font-size: 20px;"></i>
            Mes Publications
        </h1>
        <p style="color: #64748b; margin-top: 4px; font-size: 13px;">Gérez toutes vos publications</p>
    </div>
    <a href="{{ route('vendeur.publications.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i>
        Nouvelle Publication
    </a>
</div>

<!-- Filtres -->
<div class="card" style="margin-bottom: 20px; padding: 16px;">
    <form method="GET" action="{{ route('vendeur.publications.index') }}" style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px;">
            <select 
                name="status" 
                onchange="this.form.submit()"
                style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif;"
            >
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Tous les statuts</option>
                <option value="validated" {{ request('status') == 'validated' ? 'selected' : '' }}>✅ Validées</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ En attente</option>
                <option value="pending_payment" {{ request('status') == 'pending_payment' ? 'selected' : '' }}>💳 En attente de paiement</option>
                <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>⏰ Expirées</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>❌ Rejetées</option>
            </select>
        </div>
        <span style="color: #64748b; font-size: 13px; font-weight: 500;">{{ $publications->total() }} publication(s)</span>
    </form>
</div>

@if(session('success'))
<div style="background: #d1fae5; border-left: 4px solid #10b981; color: #065f46; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 13px;">
    <i class="fa-solid fa-check-circle" style="font-size: 16px;"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

@if(session('info'))
<div style="background: #dbeafe; border-left: 4px solid #3b82f6; color: #1e40af; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 13px;">
    <i class="fa-solid fa-info-circle" style="font-size: 16px;"></i>
    <span>{{ session('info') }}</span>
</div>
@endif

<!-- Liste des Publications -->
@if($publications->count() > 0)
<div style="display: grid; gap: 16px;">
    @foreach($publications as $publication)
    <div class="card" style="padding: 16px;">
        <div style="display: grid; grid-template-columns: 100px 1fr auto; gap: 16px; align-items: start;">
            <!-- Image -->
            <div style="aspect-ratio: 1; background: #f8fafc; border-radius: 6px; overflow: hidden; border: 1px solid #e2e8f0;">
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
                <div style="margin-top: 12px;">
                    @if($publication->status === 'validated')
                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; background: #d1fae5; color: #065f46; border-radius: 10px; font-size: 11px; font-weight: 600;">
                        <i class="fa-solid fa-check-circle"></i>
                        Validée
                        @if($publication->is_free)
                        <span style="background: #10b981; color: white; padding: 2px 8px; border-radius: 10px; font-size: 10px; margin-left: 4px;">GRATUIT</span>
                        @endif
                    </span>
                    @elseif($publication->status === 'pending')
                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; background: #fef3c7; color: #92400e; border-radius: 10px; font-size: 11px; font-weight: 600;">
                        <i class="fa-solid fa-clock"></i>
                        En attente validation
                    </span>
                    @elseif($publication->status === 'pending_payment')
                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; background: #dbeafe; color: #1e40af; border-radius: 10px; font-size: 11px; font-weight: 600;">
                        <i class="fa-solid fa-credit-card"></i>
                        En attente paiement
                    </span>
                    @elseif($publication->status === 'expired')
                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; background: #fef3c7; color: #78350f; border-radius: 10px; font-size: 11px; font-weight: 600;">
                        <i class="fa-solid fa-calendar-times"></i>
                        Expirée
                        @if($publication->expires_at)
                        <span style="font-size: 10px; opacity: 0.8;">le {{ $publication->expires_at->format('d/m/Y') }}</span>
                        @endif
                    </span>
                    @elseif($publication->status === 'rejected')
                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; background: #fee2e2; color: #991b1b; border-radius: 10px; font-size: 11px; font-weight: 600;">
                        <i class="fa-solid fa-times-circle"></i>
                        Rejetée
                    </span>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div style="display: flex; flex-direction: column; gap: 8px; min-width: 100px;">
                <a 
                    href="{{ route('vendeur.publications.show', $publication) }}" 
                    class="btn btn-outline" 
                    style="justify-content: center; padding: 6px 12px; font-size: 12px;"
                >
                    <i class="fa-solid fa-eye"></i>
                    Voir
                </a>

                @if($publication->status === 'expired')
                <a 
                    href="{{ route('vendeur.payments.show', $publication) }}" 
                    class="btn" 
                    style="justify-content: center; padding: 6px 12px; font-size: 12px; background: #F97316; color: white;"
                >
                    <i class="fa-solid fa-redo"></i>
                    Renouveler
                </a>
                @endif

                @if($publication->status === 'rejected' || $publication->status === 'validated' || $publication->status === 'expired')
                <a 
                    href="{{ route('vendeur.publications.edit', $publication) }}" 
                    class="btn btn-secondary" 
                    style="justify-content: center; padding: 6px 12px; font-size: 12px;"
                >
                    <i class="fa-solid fa-edit"></i>
                    Modifier
                </a>
                @endif

                <form 
                    action="{{ route('vendeur.publications.destroy', $publication) }}" 
                    method="POST"
                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette publication ?')"
                >
                    @csrf
                    @method('DELETE')
                    <button 
                        type="submit" 
                        class="btn" 
                        style="justify-content: center; padding: 6px 12px; font-size: 12px; background: #dc2626; color: white; width: 100%;"
                    >
                        <i class="fa-solid fa-trash"></i>
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
<div style="margin-top: 20px;">
    {{ $publications->links() }}
</div>

@else
<div class="card" style="text-align: center; padding: 40px 24px;">
    <i class="fa-solid fa-inbox" style="font-size: 48px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
    <h3 style="color: #64748b; margin-bottom: 6px; font-size: 16px; font-weight: 600;">Aucune publication</h3>
    <p style="color: #94a3b8; margin-bottom: 20px; font-size: 13px;">
        @if(request('status') && request('status') !== 'all')
            Aucune publication avec ce statut.
        @else
            Vous n'avez pas encore créé de publication.
        @endif
    </p>
    <a href="{{ route('vendeur.publications.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i>
        Créer Ma Première Publication
    </a>
</div>
@endif

@endsection
