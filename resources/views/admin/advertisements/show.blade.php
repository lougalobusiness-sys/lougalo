@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.gestionnaire')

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
                Par {{ $advertisement->user->name }} ({{ $advertisement->user->email }})
            </p>
        </div>
        <a href="{{ route(auth()->user()->role . '.advertisements.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Retour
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

    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 20px;">
        <!-- Colonne principale -->
        <div>
            <!-- Statut et actions rapides -->
            <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                    <span style="padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: 600; 
                                background: {{ $advertisement->status_badge['bg'] }}; color: {{ $advertisement->status_badge['color'] }};">
                        <i class="{{ $advertisement->status_badge['icon'] }}"></i> {{ $advertisement->status_badge['label'] }}
                    </span>
                    
                    <div style="display: flex; gap: 8px;">
                        @if($advertisement->status === 'pending')
                            <button type="button" onclick="showValidateModal()" class="btn btn-sm btn-success">
                                <i class="fa-solid fa-check"></i> Valider
                            </button>
                            <button type="button" onclick="showRejectModal()" class="btn btn-sm btn-danger">
                                <i class="fa-solid fa-times"></i> Rejeter
                            </button>
                        @elseif($advertisement->status === 'validated')
                            <form action="{{ route(auth()->user()->role . '.advertisements.activate', $advertisement) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="fa-solid fa-play"></i> Activer
                                </button>
                            </form>
                        @elseif($advertisement->status === 'active')
                            <form action="{{ route(auth()->user()->role . '.advertisements.deactivate', $advertisement) }}" 
                                  method="POST" onsubmit="return confirm('Désactiver cette publicité ?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-warning">
                                    <i class="fa-solid fa-pause"></i> Désactiver
                                </button>
                            </form>
                        @endif
                        
                        @if(auth()->user()->role === 'admin' && in_array($advertisement->status, ['pending', 'rejected']))
                            <form action="{{ route('admin.advertisements.destroy', $advertisement) }}" 
                                  method="POST" onsubmit="return confirm('Supprimer définitivement ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-trash"></i> Supprimer
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                @if($advertisement->status === 'rejected' && $advertisement->rejection_reason)
                    <div style="padding: 12px; background: #fee2e2; border-radius: 6px; border-left: 3px solid #ef4444;">
                        <strong style="color: #991b1b; font-size: 13px;">Raison du rejet :</strong>
                        <p style="color: #dc2626; font-size: 13px; margin: 8px 0 0 0;">{{ $advertisement->rejection_reason }}</p>
                    </div>
                @endif
            </div>

            <!-- Slide généré ou configuration -->
            <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                    <i class="fa-solid fa-image"></i> Slide Publicitaire
                </h3>
                
                @if($advertisement->generated_slide_path)
                    <div style="border: 2px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
                        <img src="{{ asset('storage/' . $advertisement->generated_slide_path) }}" 
                             alt="Slide" style="width: 100%; display: block;">
                    </div>
                @else
                    <div style="padding: 40px 20px; background: #f8fafc; border: 2px dashed #e2e8f0; border-radius: 8px; text-align: center;">
                        <i class="fa-solid fa-image" style="font-size: 48px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                        <p style="color: #64748b; font-size: 13px; margin: 0;">
                            Le slide sera généré lors de la validation
                        </p>
                    </div>
                @endif
            </div>

            <!-- Informations détaillées -->
            <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                    <i class="fa-solid fa-info-circle"></i> Informations
                </h3>
                
                <div style="display: grid; gap: 16px;">
                    <div style="padding: 12px; background: #f8fafc; border-radius: 6px;">
                        <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Description</div>
                        <div style="color: #1e293b;">{{ $advertisement->description }}</div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
                        <div style="padding: 12px; background: #f8fafc; border-radius: 6px;">
                            <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Téléphone</div>
                            <div style="color: #1e293b;"><i class="fa-solid fa-phone"></i> {{ $advertisement->phone }}</div>
                        </div>
                        
                        @if($advertisement->whatsapp)
                            <div style="padding: 12px; background: #f8fafc; border-radius: 6px;">
                                <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">WhatsApp</div>
                                <div style="color: #1e293b;"><i class="fa-brands fa-whatsapp"></i> {{ $advertisement->whatsapp }}</div>
                            </div>
                        @endif
                    </div>
                    
                    @if($advertisement->website_url)
                        <div style="padding: 12px; background: #f8fafc; border-radius: 6px;">
                            <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Site web</div>
                            <a href="{{ $advertisement->website_url }}" target="_blank" style="color: #3b82f6;">
                                {{ $advertisement->website_url }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Images -->
            @if($advertisement->logo_path || $advertisement->cover_image_path)
                <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-images"></i> Images fournies
                    </h3>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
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
            @if(in_array($advertisement->status, ['active', 'expired']))
                <div style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-chart-bar"></i> Statistiques de performance
                    </h3>
                    
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
                        <div style="padding: 16px; background: #eff6ff; border-radius: 8px; text-align: center;">
                            <div style="font-size: 32px; font-weight: 700; color: #3b82f6;">{{ $advertisement->views_count }}</div>
                            <div style="color: #64748b; font-size: 13px;"><i class="fa-solid fa-eye"></i> Vues</div>
                        </div>
                        
                        <div style="padding: 16px; background: #f0fdf4; border-radius: 8px; text-align: center;">
                            <div style="font-size: 32px; font-weight: 700; color: #22c55e;">{{ $advertisement->clicks_count }}</div>
                            <div style="color: #64748b; font-size: 13px;"><i class="fa-solid fa-mouse-pointer"></i> Clics</div>
                        </div>
                        
                        <div style="padding: 16px; background: #fef3c7; border-radius: 8px; text-align: center;">
                            <div style="font-size: 32px; font-weight: 700; color: #f59e0b;">
                                {{ $advertisement->views_count > 0 ? number_format(($advertisement->clicks_count / $advertisement->views_count) * 100, 1) : '0' }}%
                            </div>
                            <div style="color: #64748b; font-size: 13px;"><i class="fa-solid fa-percentage"></i> CTR</div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Colonne droite -->
        <div>
            <!-- Vendeur -->
            <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                    <i class="fa-solid fa-user"></i> Vendeur
                </h3>
                <div style="display: grid; gap: 8px; font-size: 13px;">
                    <div><strong>Nom :</strong> {{ $advertisement->user->name }}</div>
                    <div><strong>Email :</strong> {{ $advertisement->user->email }}</div>
                    <div><strong>Rôle :</strong> 
                        <span style="padding: 2px 8px; background: #f8fafc; border-radius: 4px;">{{ $advertisement->user->role }}</span>
                    </div>
                </div>
            </div>

            <!-- Tarification -->
            <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                    <i class="fa-solid fa-coins"></i> Tarification
                </h3>
                <div style="padding: 16px; background: #fff7ed; border-radius: 8px; text-align: center;">
                    <div style="font-size: 28px; font-weight: 700; color: #F97316; margin-bottom: 4px;">
                        {{ number_format($advertisement->price_paid, 0, ',', ' ') }} FCFA
                    </div>
                    <div style="color: #64748b; font-size: 13px;">{{ $advertisement->duration_days }} jour(s)</div>
                </div>
            </div>

            <!-- Dates -->
            @if($advertisement->starts_at && $advertisement->ends_at)
                <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                        <i class="fa-solid fa-calendar-alt"></i> Période
                    </h3>
                    <div style="display: grid; gap: 12px; font-size: 13px;">
                        <div style="padding: 12px; background: #f8fafc; border-radius: 6px;">
                            <div style="color: #64748b; font-size: 12px; margin-bottom: 4px;">Début</div>
                            <div style="font-weight: 600; color: #1e293b;">{{ $advertisement->starts_at->format('d/m/Y') }}</div>
                        </div>
                        <div style="padding: 12px; background: #f8fafc; border-radius: 6px;">
                            <div style="color: #64748b; font-size: 12px; margin-bottom: 4px;">Fin</div>
                            <div style="font-weight: 600; color: #1e293b;">{{ $advertisement->ends_at->format('d/m/Y') }}</div>
                        </div>
                        @if($advertisement->status === 'active')
                            <div style="padding: 12px; background: #dcfce7; border-radius: 6px; text-align: center;">
                                <div style="font-weight: 600; color: #166534;">{{ $advertisement->remaining_days }} jour(s) restant(s)</div>
                            </div>
                        @endif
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

            <!-- Historique -->
            <div style="background: white; border-radius: 10px; padding: 20px; margin-top: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1e293b;">
                    <i class="fa-solid fa-history"></i> Historique
                </h3>
                <div style="font-size: 12px; color: #64748b;">
                    <div style="margin-bottom: 8px;">
                        <strong>Créée :</strong> {{ $advertisement->created_at->format('d/m/Y à H:i') }}
                    </div>
                    <div>
                        <strong>Modifiée :</strong> {{ $advertisement->updated_at->format('d/m/Y à H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de validation -->
<div id="validateModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 24px; max-width: 500px; width: 90%;">
        <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 16px;">Valider la publicité</h3>
        <form action="{{ route(auth()->user()->role . '.advertisements.validate', $advertisement) }}" method="POST">
            @csrf
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-weight: 500; color: #334155; margin-bottom: 6px; font-size: 13px;">
                    Date de début <span style="color: #ef4444;">*</span>
                </label>
                <input type="date" name="starts_at" required 
                       style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;"
                       min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
                <small style="color: #64748b; font-size: 12px;">La date de fin sera calculée automatiquement (+ {{ $advertisement->duration_days }} jours)</small>
            </div>
            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                <button type="button" onclick="closeModals()" class="btn btn-secondary">Annuler</button>
                <button type="submit" class="btn btn-success">
                    <i class="fa-solid fa-check"></i> Valider
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de rejet -->
<div id="rejectModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 24px; max-width: 500px; width: 90%;">
        <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 16px;">Rejeter la publicité</h3>
        <form action="{{ route(auth()->user()->role . '.advertisements.reject', $advertisement) }}" method="POST">
            @csrf
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-weight: 500; color: #334155; margin-bottom: 6px; font-size: 13px;">
                    Raison du rejet <span style="color: #ef4444;">*</span>
                </label>
                <textarea name="rejection_reason" required rows="4"
                          style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;"
                          placeholder="Expliquez pourquoi cette publicité est rejetée..."></textarea>
            </div>
            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                <button type="button" onclick="closeModals()" class="btn btn-secondary">Annuler</button>
                <button type="submit" class="btn btn-danger">
                    <i class="fa-solid fa-times"></i> Rejeter
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showValidateModal() {
    document.getElementById('validateModal').style.display = 'flex';
}

function showRejectModal() {
    document.getElementById('rejectModal').style.display = 'flex';
}

function closeModals() {
    document.getElementById('validateModal').style.display = 'none';
    document.getElementById('rejectModal').style.display = 'none';
}
</script>
@endsection
