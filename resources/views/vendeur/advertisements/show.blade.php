@extends('layouts.vendeur')

@section('title', 'Détails de la Publicité')

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0;">
                <i class="fa-solid fa-megaphone" style="color: #F97316;"></i>
                {{ $advertisement->title }}
            </h1>
            <p style="color: #64748b; margin-top: 6px; font-size: 13px;">
                Détails de votre publicité
            </p>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('vendeur.advertisements.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Retour
            </a>
            @if(in_array($advertisement->status, ['pending', 'rejected']))
                <a href="{{ route('vendeur.advertisements.edit', $advertisement) }}" class="btn btn-primary">
                    <i class="fa-solid fa-edit"></i> Modifier
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #22c55e;">
            <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 20px;">
        <!-- Colonne principale -->
        <div>
            <!-- Statut -->
            <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                    <span style="padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: 600; 
                                background: {{ $advertisement->status_badge['bg'] }}; color: {{ $advertisement->status_badge['color'] }};">
                        <i class="{{ $advertisement->status_badge['icon'] }}"></i> {{ $advertisement->status_badge['label'] }}
                    </span>
                    @if($advertisement->status === 'active')
                        <span style="color: #64748b; font-size: 13px;">
                            <i class="fa-solid fa-clock"></i> {{ $advertisement->remaining_days }} jour(s) restant(s)
                        </span>
                        <span style="color: #64748b; font-size: 13px;">
                            <i class="fa-solid fa-chart-line"></i> {{ $advertisement->progress_percentage }}% de la durée
                        </span>
                    @endif
                </div>

                @if($advertisement->status === 'pending')
                    <div style="padding: 12px; background: #fef3c7; border-radius: 6px; border-left: 3px solid #f59e0b;">
                        <p style="color: #92400e; font-size: 13px; margin: 0;">
                            <i class="fa-solid fa-info-circle"></i>
                            Votre publicité est en attente de validation par l'administration.
                        </p>
                    </div>
                @elseif($advertisement->status === 'rejected')
                    <div style="padding: 12px; background: #fee2e2; border-radius: 6px; border-left: 3px solid #ef4444;">
                        <strong style="color: #991b1b; font-size: 13px;">Raison du rejet :</strong>
                        <p style="color: #dc2626; font-size: 13px; margin: 8px 0 0 0;">{{ $advertisement->rejection_reason }}</p>
                    </div>
                @elseif($advertisement->status === 'validated')
                    <div style="padding: 12px; background: #dbeafe; border-radius: 6px; border-left: 3px solid #3b82f6;">
                        <p style="color: #1e40af; font-size: 13px; margin: 0;">
                            <i class="fa-solid fa-check-circle"></i>
                            Publicité validée ! Elle sera activée le {{ $advertisement->starts_at->format('d/m/Y') }}.
                        </p>
                    </div>
                @elseif($advertisement->status === 'active')
                    <div style="padding: 12px; background: #dcfce7; border-radius: 6px; border-left: 3px solid #22c55e;">
                        <p style="color: #166534; font-size: 13px; margin: 0;">
                            <i class="fa-solid fa-broadcast-tower"></i>
                            Votre publicité est actuellement diffusée sur le site !
                        </p>
                    </div>
                @elseif($advertisement->status === 'expired')
                    <div style="padding: 12px; background: #f3f4f6; border-radius: 6px; border-left: 3px solid #6b7280;">
                        <p style="color: #374151; font-size: 13px; margin: 0;">
                            <i class="fa-solid fa-history"></i>
                            Cette publicité a expiré le {{ $advertisement->ends_at->format('d/m/Y') }}.
                        </p>
                    </div>
                @endif
            </div>

            <!-- Informations -->
            <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                    <i class="fa-solid fa-info-circle"></i> Informations
                </h3>
                
                <div style="display: grid; gap: 12px;">
                    <div>
                        <label style="font-size: 12px; color: #64748b; display: block; margin-bottom: 4px;">Description</label>
                        <p style="color: #1e293b; margin: 0;">{{ $advertisement->description }}</p>
                    </div>
                    
                    @if($advertisement->website_url)
                        <div>
                            <label style="font-size: 12px; color: #64748b; display: block; margin-bottom: 4px;">Site web</label>
                            <a href="{{ $advertisement->website_url }}" target="_blank" style="color: #3b82f6;">
                                {{ $advertisement->website_url }}
                            </a>
                        </div>
                    @endif
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 12px; color: #64748b; display: block; margin-bottom: 4px;">Téléphone</label>
                            <p style="color: #1e293b; margin: 0;">
                                <i class="fa-solid fa-phone"></i> {{ $advertisement->phone }}
                            </p>
                        </div>
                        
                        @if($advertisement->whatsapp)
                            <div>
                                <label style="font-size: 12px; color: #64748b; display: block; margin-bottom: 4px;">WhatsApp</label>
                                <p style="color: #1e293b; margin: 0;">
                                    <i class="fa-brands fa-whatsapp"></i> {{ $advertisement->whatsapp }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Slide généré -->
            @if($advertisement->generated_slide_path)
                <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-image"></i> Slide Publicitaire
                    </h3>
                    <div style="border: 2px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
                        <img src="{{ asset('storage/' . $advertisement->generated_slide_path) }}" 
                             alt="Slide" style="width: 100%; display: block;">
                    </div>
                </div>
            @endif

            <!-- Logo et images -->
            @if($advertisement->logo_path || $advertisement->cover_image_path)
                <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-images"></i> Images
                    </h3>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px;">
                        @if($advertisement->logo_path)
                            <div>
                                <label style="font-size: 12px; color: #64748b; display: block; margin-bottom: 8px;">Logo</label>
                                <img src="{{ asset('storage/' . $advertisement->logo_path) }}" 
                                     style="width: 100%; border-radius: 6px; border: 2px solid #e2e8f0;">
                            </div>
                        @endif
                        
                        @if($advertisement->cover_image_path)
                            <div>
                                <label style="font-size: 12px; color: #64748b; display: block; margin-bottom: 8px;">Image de fond</label>
                                <img src="{{ asset('storage/' . $advertisement->cover_image_path) }}" 
                                     style="width: 100%; border-radius: 6px; border: 2px solid #e2e8f0;">
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Statistiques -->
            @if($advertisement->status === 'active' || $advertisement->status === 'expired')
                <div style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-chart-bar"></i> Statistiques
                    </h3>
                    
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                        <div style="padding: 16px; background: #eff6ff; border-radius: 8px; text-align: center;">
                            <div style="font-size: 32px; font-weight: 700; color: #3b82f6; margin-bottom: 4px;">
                                {{ $advertisement->views_count }}
                            </div>
                            <div style="color: #64748b; font-size: 13px;">
                                <i class="fa-solid fa-eye"></i> Vues
                            </div>
                        </div>
                        
                        <div style="padding: 16px; background: #f0fdf4; border-radius: 8px; text-align: center;">
                            <div style="font-size: 32px; font-weight: 700; color: #22c55e; margin-bottom: 4px;">
                                {{ $advertisement->clicks_count }}
                            </div>
                            <div style="color: #64748b; font-size: 13px;">
                                <i class="fa-solid fa-mouse-pointer"></i> Clics
                            </div>
                        </div>
                    </div>
                    
                    @if($advertisement->views_count > 0)
                        <div style="margin-top: 12px; padding: 12px; background: #f8fafc; border-radius: 6px; text-align: center;">
                            <strong style="color: #1e293b; font-size: 16px;">
                                {{ number_format(($advertisement->clicks_count / $advertisement->views_count) * 100, 2) }}%
                            </strong>
                            <span style="color: #64748b; font-size: 13px; margin-left: 4px;">Taux de clics (CTR)</span>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Colonne droite - Résumé -->
        <div>
            <!-- Tarification -->
            <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                    <i class="fa-solid fa-coins"></i> Tarification
                </h3>
                
                <div style="display: grid; gap: 12px;">
                    <div style="padding: 12px; background: #f8fafc; border-radius: 6px;">
                        <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Durée</div>
                        <div style="font-weight: 600; color: #1e293b;">{{ $advertisement->duration_days }} jour(s)</div>
                    </div>
                    
                    <div style="padding: 12px; background: #fff7ed; border-radius: 6px;">
                        <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Prix payé</div>
                        <div style="font-weight: 700; color: #F97316; font-size: 20px;">
                            {{ number_format($advertisement->price_paid, 0, ',', ' ') }} FCFA
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dates -->
            @if($advertisement->starts_at && $advertisement->ends_at)
                <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-calendar-alt"></i> Période de diffusion
                    </h3>
                    
                    <div style="display: grid; gap: 12px;">
                        <div>
                            <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Début</div>
                            <div style="font-weight: 600; color: #1e293b;">
                                {{ $advertisement->starts_at->format('d/m/Y') }}
                            </div>
                        </div>
                        
                        <div>
                            <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Fin</div>
                            <div style="font-weight: 600; color: #1e293b;">
                                {{ $advertisement->ends_at->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Preuve de paiement -->
            <div style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                    <i class="fa-solid fa-receipt"></i> Preuve de paiement
                </h3>
                <a href="{{ asset('storage/' . $advertisement->payment_proof_path) }}" target="_blank">
                    <img src="{{ asset('storage/' . $advertisement->payment_proof_path) }}" 
                         style="width: 100%; border-radius: 6px; border: 2px solid #e2e8f0;">
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
