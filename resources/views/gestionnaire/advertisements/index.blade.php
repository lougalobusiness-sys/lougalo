@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.gestionnaire')

@section('title', 'Gestion des Publicités')

@section('content')
<style>
    .status-tabs { display: flex; gap: 8px; flex-wrap: wrap; background: white; padding: 16px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    .status-tab { padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s; border: 2px solid transparent; }
    .status-tab:not(.active) { background: #f8fafc; color: #64748b; }
    .status-tab:not(.active):hover { background: #f1f5f9; color: #1e293b; }
    .status-tab.active { background: #F97316; color: white; border-color: #F97316; }
    .ad-card { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 16px; }
    .ad-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px; gap: 16px; }
    .ad-title { font-size: 18px; font-weight: 600; color: #1e293b; margin: 0 0 8px 0; }
    .ad-meta { display: flex; flex-wrap: wrap; gap: 16px; font-size: 13px; color: #64748b; margin-bottom: 12px; }
    .ad-meta-item { display: flex; align-items: center; gap: 6px; }
    .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; }
    .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-bottom: 12px; }
    .info-box { padding: 12px; background: #f8fafc; border-radius: 6px; border-left: 3px solid #e2e8f0; }
    .info-label { font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
    .info-value { font-size: 14px; font-weight: 600; color: #1e293b; }
    .actions { display: flex; gap: 8px; flex-wrap: wrap; }
    .slide-preview { width: 100%; max-width: 500px; border: 2px solid #e2e8f0; border-radius: 8px; overflow: hidden; margin-top: 12px; }
    .slide-preview img { width: 100%; display: block; }
</style>

<div style="max-width: 1400px; margin: 0 auto;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0;">
                <i class="fa-solid fa-megaphone" style="color: #F97316;"></i>
                Gestion des Publicités
            </h1>
            <p style="color: #64748b; margin-top: 6px; font-size: 13px;">
                Validez, activez et gérez les publicités du site
            </p>
        </div>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.advertisement-prices.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-coins"></i> Gérer les Tarifs
            </a>
        @endif
    </div>

    <!-- Filtres par statut -->
    <div class="status-tabs">
        <a href="?status=pending" class="status-tab {{ $status === 'pending' ? 'active' : '' }}">
            <i class="fa-solid fa-clock"></i> En attente
            @php
                $pendingCount = \App\Models\Advertisement::where('status', 'pending')->count();
            @endphp
            @if($pendingCount > 0)
                <span style="background: rgba(255,255,255,0.3); padding: 2px 8px; border-radius: 12px; font-size: 11px; margin-left: 4px;">{{ $pendingCount }}</span>
            @endif
        </a>
        <a href="?status=validated" class="status-tab {{ $status === 'validated' ? 'active' : '' }}">
            <i class="fa-solid fa-check-circle"></i> Validées
        </a>
        <a href="?status=active" class="status-tab {{ $status === 'active' ? 'active' : '' }}">
            <i class="fa-solid fa-broadcast-tower"></i> Actives
        </a>
        <a href="?status=rejected" class="status-tab {{ $status === 'rejected' ? 'active' : '' }}">
            <i class="fa-solid fa-times-circle"></i> Rejetées
        </a>
        <a href="?status=expired" class="status-tab {{ $status === 'expired' ? 'active' : '' }}">
            <i class="fa-solid fa-history"></i> Expirées
        </a>
        <a href="?status=all" class="status-tab {{ $status === 'all' ? 'active' : '' }}">
            <i class="fa-solid fa-list"></i> Toutes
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
                <i class="fa-solid fa-inbox" style="font-size: 36px; color: #cbd5e1;"></i>
            </div>
            <h3 style="font-size: 18px; font-weight: 600; color: #1e293b; margin-bottom: 8px;">
                Aucune publicité
            </h3>
            <p style="color: #64748b;">
                Il n'y a aucune publicité avec le statut "{{ $status === 'all' ? 'aucun filtre' : $status }}" pour le moment.
            </p>
        </div>
    @else
        <div style="display: grid; gap: 16px;">
            @foreach($advertisements as $ad)
                <div class="ad-card">
                    <div class="ad-header">
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 12px;">
                                <h3 class="ad-title">{{ $ad->title }}</h3>
                                <span class="status-badge" style="background: {{ $ad->status_badge['bg'] }}; color: {{ $ad->status_badge['color'] }};">
                                    <i class="{{ $ad->status_badge['icon'] }}"></i>
                                    {{ $ad->status_badge['label'] }}
                                </span>
                            </div>
                            
                            <p style="color: #64748b; font-size: 14px; margin-bottom: 12px; line-height: 1.5;">
                                {{ Str::limit($ad->description, 150) }}
                            </p>
                            
                            <!-- Meta infos -->
                            <div class="ad-meta">
                                <div class="ad-meta-item">
                                    <i class="fa-solid fa-user"></i>
                                    <strong>{{ $ad->user->name }}</strong>
                                </div>
                                <div class="ad-meta-item">
                                    <i class="fa-solid fa-phone"></i>
                                    {{ $ad->phone }}
                                </div>
                                <div class="ad-meta-item">
                                    <i class="fa-solid fa-calendar"></i>
                                    {{ $ad->duration_days }} jour(s)
                                </div>
                                <div class="ad-meta-item">
                                    <i class="fa-solid fa-coins"></i>
                                    <strong style="color: #F97316;">{{ number_format($ad->price_paid, 0, ',', ' ') }} FCFA</strong>
                                </div>
                                @if($ad->starts_at && $ad->ends_at)
                                    <div class="ad-meta-item">
                                        <i class="fa-solid fa-calendar-check"></i>
                                        {{ $ad->starts_at->format('d/m') }} → {{ $ad->ends_at->format('d/m/Y') }}
                                        @if($ad->status === 'active')
                                            <span style="color: #22c55e;">({{ $ad->remaining_days }}j restants)</span>
                                        @endif
                                    </div>
                                @endif
                                <div class="ad-meta-item">
                                    <i class="fa-solid fa-clock"></i>
                                    {{ $ad->created_at->diffForHumans() }}
                                </div>
                            </div>
                            
                            <!-- Infos supplémentaires selon statut -->
                            @if($ad->status === 'rejected' && $ad->rejection_reason)
                                <div style="padding: 12px; background: #fee2e2; border-radius: 6px; border-left: 3px solid #ef4444; margin-bottom: 12px;">
                                    <strong style="color: #991b1b; font-size: 12px; display: block; margin-bottom: 4px;">
                                        <i class="fa-solid fa-exclamation-circle"></i> Raison du rejet :
                                    </strong>
                                    <p style="color: #dc2626; font-size: 13px; margin: 0;">{{ $ad->rejection_reason }}</p>
                                </div>
                            @endif
                            
                            @if($ad->status === 'active')
                                <div style="display: flex; gap: 12px; margin-bottom: 12px;">
                                    <div style="flex: 1; padding: 10px; background: #eff6ff; border-radius: 6px; text-align: center;">
                                        <div style="font-size: 20px; font-weight: 700; color: #3b82f6;">{{ $ad->views_count }}</div>
                                        <div style="color: #64748b; font-size: 11px;"><i class="fa-solid fa-eye"></i> Vues</div>
                                    </div>
                                    <div style="flex: 1; padding: 10px; background: #f0fdf4; border-radius: 6px; text-align: center;">
                                        <div style="font-size: 20px; font-weight: 700; color: #22c55e;">{{ $ad->clicks_count }}</div>
                                        <div style="color: #64748b; font-size: 11px;"><i class="fa-solid fa-mouse-pointer"></i> Clics</div>
                                    </div>
                                    @if($ad->views_count > 0)
                                        <div style="flex: 1; padding: 10px; background: #fef3c7; border-radius: 6px; text-align: center;">
                                            <div style="font-size: 20px; font-weight: 700; color: #f59e0b;">
                                                {{ number_format(($ad->clicks_count / $ad->views_count) * 100, 1) }}%
                                            </div>
                                            <div style="color: #64748b; font-size: 11px;"><i class="fa-solid fa-percentage"></i> CTR</div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                            
                            <!-- Slide ou images -->
                            @if($ad->generated_slide_path)
                                <div class="slide-preview">
                                    <img src="{{ asset('storage/' . $ad->generated_slide_path) }}" alt="Slide">
                                </div>
                            @elseif($ad->payment_proof_path)
                                <details style="margin-top: 12px;">
                                    <summary style="cursor: pointer; color: #64748b; font-size: 13px; margin-bottom: 8px;">
                                        <i class="fa-solid fa-receipt"></i> Voir preuve de paiement
                                    </summary>
                                    <img src="{{ asset('storage/' . $ad->payment_proof_path) }}" 
                                         style="width: 100%; max-width: 300px; border-radius: 6px; border: 2px solid #e2e8f0; margin-top: 8px;">
                                </details>
                            @endif
                        </div>
                        
                        <!-- Actions -->
                        <div style="display: flex; flex-direction: column; gap: 10px; min-width: 160px;">
                            <!-- Bouton Voir (toujours visible) -->
                            <a href="{{ route(auth()->user()->role . '.advertisements.show', $ad) }}" 
                               style="padding: 10px 16px; background: #64748b; color: white; text-decoration: none; border-radius: 6px; 
                                      font-size: 13px; font-weight: 500; text-align: center; transition: all 0.2s; display: flex; 
                                      align-items: center; justify-content: center; gap: 8px;"
                               onmouseover="this.style.background='#475569'" onmouseout="this.style.background='#64748b'">
                                <i class="fa-solid fa-eye"></i>
                                <span>Voir détails</span>
                            </a>
                            
                            @if($ad->status === 'pending')
                                <!-- Bouton Valider -->
                                <button type="button" onclick="showValidateModal({{ $ad->id }})" 
                                        style="padding: 10px 16px; background: #22c55e; color: white; border: none; border-radius: 6px; 
                                               font-size: 13px; font-weight: 500; cursor: pointer; transition: all 0.2s; display: flex; 
                                               align-items: center; justify-content: center; gap: 8px;"
                                        onmouseover="this.style.background='#16a34a'" onmouseout="this.style.background='#22c55e'">
                                    <i class="fa-solid fa-check-circle"></i>
                                    <span>Valider</span>
                                </button>
                                
                                <!-- Bouton Rejeter -->
                                <button type="button" onclick="showRejectModal({{ $ad->id }})" 
                                        style="padding: 10px 16px; background: #ef4444; color: white; border: none; border-radius: 6px; 
                                               font-size: 13px; font-weight: 500; cursor: pointer; transition: all 0.2s; display: flex; 
                                               align-items: center; justify-content: center; gap: 8px;"
                                        onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                                    <i class="fa-solid fa-times-circle"></i>
                                    <span>Rejeter</span>
                                </button>
                            @endif
                            
                            @if($ad->status === 'validated')
                                <!-- Bouton Activer -->
                                <form action="{{ route(auth()->user()->role . '.advertisements.activate', $ad) }}" 
                                      method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" 
                                            style="width: 100%; padding: 10px 16px; background: #3b82f6; color: white; border: none; 
                                                   border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; 
                                                   transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px;"
                                            onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                                        <i class="fa-solid fa-play-circle"></i>
                                        <span>Activer</span>
                                    </button>
                                </form>
                            @endif
                            
                            @if($ad->status === 'active')
                                <!-- Bouton Désactiver -->
                                <form action="{{ route(auth()->user()->role . '.advertisements.deactivate', $ad) }}" 
                                      method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir désactiver cette publicité ?');" 
                                      style="margin: 0;">
                                    @csrf
                                    <button type="submit" 
                                            style="width: 100%; padding: 10px 16px; background: #f59e0b; color: white; border: none; 
                                                   border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; 
                                                   transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px;"
                                            onmouseover="this.style.background='#d97706'" onmouseout="this.style.background='#f59e0b'">
                                        <i class="fa-solid fa-pause-circle"></i>
                                        <span>Désactiver</span>
                                    </button>
                                </form>
                            @endif
                            
                            @if($ad->status === 'rejected')
                                <!-- Badge Rejeté (info seulement) -->
                                <div style="padding: 10px 16px; background: #fee2e2; color: #991b1b; border-radius: 6px; 
                                            font-size: 13px; font-weight: 500; text-align: center; display: flex; 
                                            align-items: center; justify-content: center; gap: 8px; border: 2px solid #fecaca;">
                                    <i class="fa-solid fa-ban"></i>
                                    <span>Rejetée</span>
                                </div>
                            @endif
                            
                            @if($ad->status === 'expired')
                                <!-- Badge Expirée (info seulement) -->
                                <div style="padding: 10px 16px; background: #f3f4f6; color: #6b7280; border-radius: 6px; 
                                            font-size: 13px; font-weight: 500; text-align: center; display: flex; 
                                            align-items: center; justify-content: center; gap: 8px; border: 2px solid #e5e7eb;">
                                    <i class="fa-solid fa-clock"></i>
                                    <span>Expirée</span>
                                </div>
                            @endif
                            
                            @if(auth()->user()->role === 'admin' && in_array($ad->status, ['rejected', 'expired']))
                                <!-- Bouton Supprimer (admin uniquement) -->
                                <form action="{{ route('admin.advertisements.destroy', $ad) }}" 
                                      method="POST" onsubmit="return confirm('⚠️ Supprimer définitivement cette publicité et tous ses fichiers ?');" 
                                      style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            style="width: 100%; padding: 10px 16px; background: #dc2626; color: white; border: none; 
                                                   border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; 
                                                   transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px;"
                                            onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">
                                        <i class="fa-solid fa-trash-alt"></i>
                                        <span>Supprimer</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div style="margin-top: 24px;">
            {{ $advertisements->appends(['status' => $status])->links() }}
        </div>
    @endif
</div>

<!-- Modal de validation (amélioré) -->
<div id="validateModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(2px);">
    <div style="background: white; border-radius: 16px; padding: 0; max-width: 520px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3); overflow: hidden;">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); padding: 24px; color: white;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 48px; height: 48px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-check-circle" style="font-size: 24px;"></i>
                </div>
                <div>
                    <h3 style="font-size: 20px; font-weight: 700; margin: 0;">Valider la publicité</h3>
                    <p style="margin: 4px 0 0 0; font-size: 13px; opacity: 0.9;">Définissez la date de début d'activation</p>
                </div>
            </div>
        </div>
        
        <!-- Form -->
        <form id="validateForm" method="POST" style="padding: 24px;">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; color: #1e293b; margin-bottom: 8px; font-size: 14px;">
                    <i class="fa-solid fa-calendar-check" style="color: #22c55e;"></i>
                    Date de début <span style="color: #ef4444;">*</span>
                </label>
                <input type="date" name="starts_at" required 
                       style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.2s;"
                       min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}"
                       onfocus="this.style.borderColor='#22c55e'" onblur="this.style.borderColor='#e2e8f0'">
                <div style="display: flex; align-items: start; gap: 8px; margin-top: 8px; padding: 10px; background: #f0fdf4; border-radius: 6px; border-left: 3px solid #22c55e;">
                    <i class="fa-solid fa-info-circle" style="color: #16a34a; margin-top: 2px;"></i>
                    <small style="color: #166534; font-size: 12px; line-height: 1.4;">
                        La date de fin sera calculée automatiquement en fonction de la durée payée par le vendeur.
                    </small>
                </div>
            </div>
            
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 24px;">
                <button type="button" onclick="closeModals()" 
                        style="padding: 12px 24px; background: #f1f5f9; color: #475569; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                    <i class="fa-solid fa-times"></i> Annuler
                </button>
                <button type="submit" 
                        style="padding: 12px 24px; background: #22c55e; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.background='#16a34a'" onmouseout="this.style.background='#22c55e'">
                    <i class="fa-solid fa-check-circle"></i> Valider la publicité
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de rejet (amélioré) -->
<div id="rejectModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(2px);">
    <div style="background: white; border-radius: 16px; padding: 0; max-width: 520px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3); overflow: hidden;">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); padding: 24px; color: white;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 48px; height: 48px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-times-circle" style="font-size: 24px;"></i>
                </div>
                <div>
                    <h3 style="font-size: 20px; font-weight: 700; margin: 0;">Rejeter la publicité</h3>
                    <p style="margin: 4px 0 0 0; font-size: 13px; opacity: 0.9;">Expliquez la raison du rejet au vendeur</p>
                </div>
            </div>
        </div>
        
        <!-- Form -->
        <form id="rejectForm" method="POST" style="padding: 24px;">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; color: #1e293b; margin-bottom: 8px; font-size: 14px;">
                    <i class="fa-solid fa-exclamation-triangle" style="color: #ef4444;"></i>
                    Raison du rejet <span style="color: #ef4444;">*</span>
                </label>
                <textarea name="rejection_reason" required rows="5"
                          style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; font-family: inherit; resize: vertical; transition: all 0.2s;"
                          placeholder="Exemple: Le contenu de la publicité ne respecte pas nos conditions d'utilisation..."
                          onfocus="this.style.borderColor='#ef4444'" onblur="this.style.borderColor='#e2e8f0'"></textarea>
                <div style="display: flex; align-items: start; gap: 8px; margin-top: 8px; padding: 10px; background: #fef2f2; border-radius: 6px; border-left: 3px solid #ef4444;">
                    <i class="fa-solid fa-info-circle" style="color: #dc2626; margin-top: 2px;"></i>
                    <small style="color: #991b1b; font-size: 12px; line-height: 1.4;">
                        Soyez clair et précis. Le vendeur pourra voir ce message et corriger sa publicité.
                    </small>
                </div>
            </div>
            
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 24px;">
                <button type="button" onclick="closeModals()" 
                        style="padding: 12px 24px; background: #f1f5f9; color: #475569; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                    <i class="fa-solid fa-times"></i> Annuler
                </button>
                <button type="submit" 
                        style="padding: 12px 24px; background: #ef4444; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                    <i class="fa-solid fa-times-circle"></i> Rejeter la publicité
                </button>
            </div>
        </form>
    </div>
</div><script>
function showValidateModal(adId) {
    const role = '{{ auth()->user()->role }}';
    document.getElementById('validateForm').action = `/${role}/advertisements/${adId}/validate`;
    document.getElementById('validateModal').style.display = 'flex';
}

function showRejectModal(adId) {
    const role = '{{ auth()->user()->role }}';
    document.getElementById('rejectForm').action = `/${role}/advertisements/${adId}/reject`;
    document.getElementById('rejectModal').style.display = 'flex';
}

function closeModals() {
    document.getElementById('validateModal').style.display = 'none';
    document.getElementById('rejectModal').style.display = 'none';
}
</script>

<style>
.form-input { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; }
.form-label { display: block; font-weight: 500; color: #334155; margin-bottom: 6px; font-size: 13px; }
</style>
@endsection
