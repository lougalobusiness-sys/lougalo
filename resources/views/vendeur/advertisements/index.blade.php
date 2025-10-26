@extends('layouts.vendeur')

@section('title', 'Mes Publicités')

@section('content')
<div style="max-width: 1400px; margin: 0 auto;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0;">
                <i class="fa-solid fa-megaphone" style="color: #F97316;"></i>
                Mes Publicités
            </h1>
            <p style="color: #64748b; margin-top: 6px; font-size: 13px;">
                Gérez vos publicités et suivez leurs performances
            </p>
        </div>
        <a href="{{ route('vendeur.advertisements.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Nouvelle Publicité
        </a>
    </div>

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #22c55e;">
            <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #ef4444;">
            <i class="fa-solid fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    @if($advertisements->isEmpty())
        <div style="background: white; border-radius: 10px; padding: 60px 20px; text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div style="width: 80px; height: 80px; background: #f8fafc; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-megaphone" style="font-size: 36px; color: #cbd5e1;"></i>
            </div>
            <h3 style="font-size: 18px; font-weight: 600; color: #1e293b; margin-bottom: 8px;">
                Aucune publicité pour le moment
            </h3>
            <p style="color: #64748b; margin-bottom: 24px;">
                Créez votre première publicité pour promouvoir vos produits ou services
            </p>
            <a href="{{ route('vendeur.advertisements.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Créer ma première publicité
            </a>
        </div>
    @else
        <div style="display: grid; gap: 16px;">
            @foreach($advertisements as $ad)
                <div style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: grid; grid-template-columns: auto 1fr auto; gap: 20px; align-items: center;">
                    <!-- Slide Preview -->
                    <div style="width: 200px; height: 30px; background: #f8fafc; border-radius: 6px; overflow: hidden;">
                        @if($ad->generated_slide_path)
                            <img src="{{ asset('storage/' . $ad->generated_slide_path) }}" alt="Slide" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 11px;">
                                En attente
                            </div>
                        @endif
                    </div>
                    
                    <!-- Infos -->
                    <div>
                        <h3 style="font-size: 16px; font-weight: 600; color: #1e293b; margin-bottom: 4px;">
                            {{ $ad->title }}
                        </h3>
                        <p style="color: #64748b; font-size: 13px; margin-bottom: 8px;">
                            {{ Str::limit($ad->description, 80) }}
                        </p>
                        <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                            <!-- Badge Status -->
                            <span style="padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; 
                                        background: {{ $ad->status_badge['bg'] }}; color: {{ $ad->status_badge['color'] }};">
                                <i class="{{ $ad->status_badge['icon'] }}"></i> {{ $ad->status_badge['label'] }}
                            </span>
                            
                            <!-- Durée -->
                            <span style="color: #64748b; font-size: 12px;">
                                <i class="fa-solid fa-calendar"></i> {{ $ad->duration_days }} jour(s)
                            </span>
                            
                            <!-- Prix -->
                            <span style="color: #64748b; font-size: 12px;">
                                <i class="fa-solid fa-coins"></i> {{ number_format($ad->price_paid, 0, ',', ' ') }} FCFA
                            </span>
                            
                            @if($ad->status === 'active')
                                <!-- Statistiques -->
                                <span style="color: #64748b; font-size: 12px;">
                                    <i class="fa-solid fa-eye"></i> {{ $ad->views_count }} vues
                                </span>
                                <span style="color: #64748b; font-size: 12px;">
                                    <i class="fa-solid fa-mouse-pointer"></i> {{ $ad->clicks_count }} clics
                                </span>
                                
                                <!-- Progression -->
                                <span style="color: #64748b; font-size: 12px;">
                                    <i class="fa-solid fa-hourglass-half"></i> 
                                    {{ $ad->remaining_days }} jour(s) restant(s) ({{ $ad->progress_percentage }}%)
                                </span>
                            @endif
                            
                            @if($ad->starts_at && $ad->ends_at)
                                <span style="color: #64748b; font-size: 12px;">
                                    Du {{ $ad->starts_at->format('d/m/Y') }} au {{ $ad->ends_at->format('d/m/Y') }}
                                </span>
                            @endif
                        </div>
                        
                        @if($ad->status === 'rejected' && $ad->rejection_reason)
                            <div style="margin-top: 8px; padding: 8px 12px; background: #fee2e2; border-radius: 6px; border-left: 3px solid #ef4444;">
                                <strong style="color: #991b1b; font-size: 12px;">Raison du rejet :</strong>
                                <p style="color: #dc2626; font-size: 12px; margin: 4px 0 0 0;">{{ $ad->rejection_reason }}</p>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Actions -->
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <a href="{{ route('vendeur.advertisements.show', $ad) }}" class="btn btn-sm btn-secondary">
                            <i class="fa-solid fa-eye"></i> Voir
                        </a>
                        
                        @if(in_array($ad->status, ['pending', 'rejected']))
                            <a href="{{ route('vendeur.advertisements.edit', $ad) }}" class="btn btn-sm btn-primary">
                                <i class="fa-solid fa-edit"></i> Modifier
                            </a>
                        @endif
                        
                        <!-- Bouton de suppression disponible pour tous les statuts -->
                        <form action="{{ route('vendeur.advertisements.destroy', $ad) }}" method="POST" 
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette publicité ? Cette action est irréversible.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" style="width: 100%;">
                                <i class="fa-solid fa-trash"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div style="margin-top: 24px;">
            {{ $advertisements->links() }}
        </div>
    @endif
</div>
@endsection
