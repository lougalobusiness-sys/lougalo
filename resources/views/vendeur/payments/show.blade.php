@extends('layouts.vendeur')

@section('title', 'Paiement de la Publication')

@section('content')
<!-- Page Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0;">
            <i class="fa-solid fa-credit-card" style="color: #F97316; font-size: 20px;"></i>
            Paiement de la Publication
        </h1>
        <p style="color: #64748b; margin-top: 4px; font-size: 13px;">{{ $publication->title }}</p>
    </div>
    <a href="{{ route('vendeur.publications.show', $publication) }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Retour
    </a>
</div>

@if(session('success'))
<div style="background: #d1fae5; border-left: 4px solid #10b981; color: #065f46; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 13px;">
    <i class="fa-solid fa-check-circle" style="font-size: 16px;"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

@if($existingPayment)
<!-- Paiement déjà soumis -->
<div class="card" style="padding: 24px; text-align: center; background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);">
    <i class="fa-solid fa-clock" style="font-size: 48px; color: #2563eb; margin-bottom: 16px;"></i>
    <h2 style="font-size: 18px; font-weight: 700; color: #1e40af; margin: 0 0 8px 0;">Paiement en cours de vérification</h2>
    <p style="color: #1e40af; margin: 0 0 16px 0; font-size: 14px;">Votre preuve de paiement a été soumise et est en attente de validation par l'administration.</p>
    
    <div style="background: white; border-radius: 8px; padding: 16px; margin-top: 20px; text-align: left;">
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
            <div>
                <p style="font-size: 11px; color: #64748b; margin: 0 0 4px 0; text-transform: uppercase; font-weight: 600;">Montant</p>
                <p style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0;">{{ number_format($existingPayment->amount, 0, ',', ' ') }} FCFA</p>
            </div>
            <div>
                <p style="font-size: 11px; color: #64748b; margin: 0 0 4px 0; text-transform: uppercase; font-weight: 600;">Méthode</p>
                <p style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0;">
                    @if($existingPayment->method === 'wave') Wave
                    @elseif($existingPayment->method === 'orange_money') Orange Money
                    @else Free Money
                    @endif
                </p>
            </div>
            <div>
                <p style="font-size: 11px; color: #64748b; margin: 0 0 4px 0; text-transform: uppercase; font-weight: 600;">Référence</p>
                <p style="font-size: 14px; font-weight: 600; color: #1e293b; margin: 0;">{{ $existingPayment->transaction_id }}</p>
            </div>
            <div>
                <p style="font-size: 11px; color: #64748b; margin: 0 0 4px 0; text-transform: uppercase; font-weight: 600;">Date</p>
                <p style="font-size: 14px; font-weight: 600; color: #1e293b; margin: 0;">{{ $existingPayment->created_at->format('d/m/Y à H:i') }}</p>
            </div>
        </div>
    </div>
    
    <p style="margin-top: 16px; font-size: 12px; color: #64748b;">
        <i class="fa-solid fa-info-circle"></i>
        Vous serez notifié dès que votre paiement sera validé.
    </p>
</div>
@else
<!-- Formulaire de paiement -->
<div style="display: grid; grid-template-columns: 1fr 380px; gap: 20px;">
    
    <!-- Formulaire -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        
        <!-- Choix du forfait -->
        <div class="card" style="padding: 20px;">
            <h3 style="font-size: 16px; font-weight: 600; color: #1e293b; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-tags" style="color: #F97316;"></i>
                Choisissez la durée de visibilité
            </h3>
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;" id="pricing-cards">
                <!-- 1 mois - 500 FCFA -->
                <div class="pricing-option" data-duration="30" data-amount="500" onclick="selectPricing(30, 500, '1 mois')">
                    <div style="text-align: center; padding: 16px; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.2s;">
                        <p style="font-size: 11px; color: #64748b; margin: 0 0 8px 0; text-transform: uppercase; font-weight: 600;">Économique</p>
                        <p style="font-size: 28px; font-weight: 700; color: #F97316; margin: 0;">500</p>
                        <p style="font-size: 12px; color: #64748b; margin: 4px 0 0 0;">FCFA</p>
                        <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e2e8f0;">
                            <p style="font-size: 13px; color: #1e293b; margin: 0; font-weight: 600;">📅 1 mois</p>
                            <p style="font-size: 11px; color: #94a3b8; margin: 4px 0 0 0;">30 jours de visibilité</p>
                        </div>
                    </div>
                </div>
                
                <!-- 45 jours - 1000 FCFA -->
                <div class="pricing-option" data-duration="45" data-amount="1000" onclick="selectPricing(45, 1000, '45 jours')">
                    <div style="text-align: center; padding: 16px; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.2s; position: relative;">
                        <span style="position: absolute; top: -8px; right: 8px; background: #10b981; color: white; font-size: 10px; padding: 2px 8px; border-radius: 4px; font-weight: 600;">Populaire</span>
                        <p style="font-size: 11px; color: #64748b; margin: 0 0 8px 0; text-transform: uppercase; font-weight: 600;">Standard</p>
                        <p style="font-size: 28px; font-weight: 700; color: #F97316; margin: 0;">1000</p>
                        <p style="font-size: 12px; color: #64748b; margin: 4px 0 0 0;">FCFA</p>
                        <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e2e8f0;">
                            <p style="font-size: 13px; color: #1e293b; margin: 0; font-weight: 600;">📅 45 jours</p>
                            <p style="font-size: 11px; color: #94a3b8; margin: 4px 0 0 0;">1 mois et demi</p>
                        </div>
                    </div>
                </div>
                
                <!-- 2 mois - 1500 FCFA -->
                <div class="pricing-option" data-duration="60" data-amount="1500" onclick="selectPricing(60, 1500, '2 mois')">
                    <div style="text-align: center; padding: 16px; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.2s;">
                        <p style="font-size: 11px; color: #64748b; margin: 0 0 8px 0; text-transform: uppercase; font-weight: 600;">Avancé</p>
                        <p style="font-size: 28px; font-weight: 700; color: #F97316; margin: 0;">1500</p>
                        <p style="font-size: 12px; color: #64748b; margin: 4px 0 0 0;">FCFA</p>
                        <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e2e8f0;">
                            <p style="font-size: 13px; color: #1e293b; margin: 0; font-weight: 600;">📅 2 mois</p>
                            <p style="font-size: 11px; color: #94a3b8; margin: 4px 0 0 0;">60 jours de visibilité</p>
                        </div>
                    </div>
                </div>
                
                <!-- 3 mois - 2000 FCFA -->
                <div class="pricing-option" data-duration="90" data-amount="2000" onclick="selectPricing(90, 2000, '3 mois')">
                    <div style="text-align: center; padding: 16px; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.2s; position: relative;">
                        <span style="position: absolute; top: -8px; right: 8px; background: #F97316; color: white; font-size: 10px; padding: 2px 8px; border-radius: 4px; font-weight: 600;">⭐ Premium</span>
                        <p style="font-size: 11px; color: #64748b; margin: 0 0 8px 0; text-transform: uppercase; font-weight: 600;">Premium</p>
                        <p style="font-size: 28px; font-weight: 700; color: #F97316; margin: 0;">2000</p>
                        <p style="font-size: 12px; color: #64748b; margin: 4px 0 0 0;">FCFA</p>
                        <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e2e8f0;">
                            <p style="font-size: 13px; color: #1e293b; margin: 0; font-weight: 600;">📅 3 mois</p>
                            <p style="font-size: 11px; color: #94a3b8; margin: 4px 0 0 0;">90 jours + mise en avant</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulaire de soumission -->
        <form action="{{ route('vendeur.payments.store', $publication) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <input type="hidden" name="duration_days" id="duration_days" required>
            <input type="hidden" name="amount" id="amount" required>
            
            <div class="card" style="padding: 20px;">
                <h3 style="font-size: 16px; font-weight: 600; color: #1e293b; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-money-bill-wave" style="color: #F97316;"></i>
                    Informations de paiement
                </h3>
                
                <div style="display: grid; gap: 16px;">
                    <!-- Méthode de paiement -->
                    <div>
                        <label style="display: block; font-weight: 500; color: #334155; margin-bottom: 6px; font-size: 13px;">
                            Méthode de paiement <span style="color: #ef4444;">*</span>
                        </label>
                        <select name="method" class="form-input" required style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif;">
                            <option value="">-- Sélectionnez --</option>
                            <option value="wave">📱 Wave</option>
                            <option value="orange_money">🍊 Orange Money</option>
                            <option value="free_money">💳 Free Money</option>
                        </select>
                        @error('method')<span style="color: #dc2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                    </div>

                    <!-- Numéro de transaction -->
                    <div>
                        <label style="display: block; font-weight: 500; color: #334155; margin-bottom: 6px; font-size: 13px;">
                            Numéro/Référence de transaction <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="text" name="transaction_id" class="form-input" placeholder="Ex: WAV123456789" required style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif;">
                        @error('transaction_id')<span style="color: #dc2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                        <span style="color: #64748b; font-size: 11px; margin-top: 4px; display: block;">
                            Le numéro de référence fourni lors de la transaction
                        </span>
                    </div>

                    <!-- Preuve de paiement -->
                    <div>
                        <label style="display: block; font-weight: 500; color: #334155; margin-bottom: 6px; font-size: 13px;">
                            Capture d'écran de la preuve <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="file" name="proof_image" accept="image/*" required onchange="previewProof(event)" style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif;">
                        @error('proof_image')<span style="color: #dc2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>@enderror
                        <span style="color: #64748b; font-size: 11px; margin-top: 4px; display: block;">
                            JPG, PNG • Max 5MB
                        </span>
                        <div id="proof-preview" style="margin-top: 12px; display: none;">
                            <img id="proof-img" src="" alt="Aperçu" style="max-width: 100%; max-height: 200px; border-radius: 8px; border: 1px solid #e2e8f0;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Boutons -->
            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 20px;">
                <a href="{{ route('vendeur.publications.show', $publication) }}" class="btn btn-secondary">
                    <i class="fa-solid fa-times"></i>
                    Annuler
                </a>
                <button type="submit" class="btn btn-primary" id="submit-btn" disabled>
                    <i class="fa-solid fa-check"></i>
                    Soumettre le paiement
                </button>
            </div>
        </form>
    </div>

    <!-- Instructions -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        
        <!-- Info forfait sélectionné -->
        <div class="card" style="padding: 16px; background: linear-gradient(135deg, #F97316 0%, #FB923C 100%); color: white;">
            <p style="font-size: 12px; opacity: 0.9; margin: 0 0 4px 0;">Forfait sélectionné</p>
            <h3 id="selected-plan" style="font-size: 18px; font-weight: 700; margin: 0 0 4px 0;">-- Aucun --</h3>
            <p id="selected-duration" style="font-size: 14px; opacity: 0.9; margin: 0 0 12px 0;">Choisissez une durée</p>
            <p id="selected-amount" style="font-size: 32px; font-weight: 700; margin: 0;">0 FCFA</p>
        </div>

        <!-- Instructions -->
        <div class="card" style="padding: 16px;">
            <h3 style="font-size: 14px; font-weight: 600; color: #1e293b; margin: 0 0 12px 0;">📋 Instructions</h3>
            <ol style="margin: 0; padding-left: 20px; font-size: 13px; color: #475569; line-height: 1.8;">
                <li>Choisissez votre forfait ci-dessus</li>
                <li>Effectuez le paiement via Wave, Orange Money ou Free Money</li>
                <li>Notez le numéro de transaction</li>
                <li>Prenez une capture d'écran de la confirmation</li>
                <li>Remplissez le formulaire et soumettez</li>
            </ol>
        </div>

        <!-- Coordonnées de paiement -->
        <div class="card" style="padding: 16px;">
            <h3 style="font-size: 14px; font-weight: 600; color: #1e293b; margin: 0 0 12px 0;">💳 Coordonnées</h3>
            <div style="font-size: 13px; color: #475569; line-height: 1.8;">
                <p style="margin: 0 0 8px 0;">
                    <strong style="color: #1e293b;">Wave :</strong><br>
                    +221 77 123 45 67
                </p>
                <p style="margin: 0 0 8px 0;">
                    <strong style="color: #1e293b;">Orange Money :</strong><br>
                    +221 77 987 65 43
                </p>
                <p style="margin: 0;">
                    <strong style="color: #1e293b;">Free Money :</strong><br>
                    +221 76 555 44 33
                </p>
            </div>
        </div>

        <!-- Support -->
        <div class="card" style="padding: 16px; background: #f8fafc; border: 1px solid #e2e8f0;">
            <p style="font-size: 12px; color: #64748b; margin: 0 0 8px 0;">
                <i class="fa-solid fa-headset"></i> Besoin d'aide ?
            </p>
            <a href="https://wa.me/221771234567" target="_blank" class="btn btn-success" style="width: 100%; justify-content: center; font-size: 13px;">
                <i class="fa-brands fa-whatsapp"></i>
                Contacter le support
            </a>
        </div>
    </div>
</div>
@endif

<script>
    let selectedDuration = 0;
    let selectedAmount = 0;
    
    function selectPricing(duration, amount, label) {
        selectedDuration = duration;
        selectedAmount = amount;
        
        // Mettre à jour les champs cachés
        document.getElementById('duration_days').value = duration;
        document.getElementById('amount').value = amount;
        
        // Mettre à jour l'affichage
        document.getElementById('selected-plan').textContent = label;
        document.getElementById('selected-duration').textContent = duration + ' jours de visibilité';
        document.getElementById('selected-amount').textContent = amount.toLocaleString('fr-FR') + ' FCFA';
        
        // Activer le bouton submit
        document.getElementById('submit-btn').disabled = false;
        
        // Mettre à jour les styles des cartes
        document.querySelectorAll('.pricing-option div').forEach(card => {
            card.style.borderColor = '#e2e8f0';
            card.style.background = 'transparent';
        });
        
        event.currentTarget.querySelector('div').style.borderColor = '#F97316';
        event.currentTarget.querySelector('div').style.background = '#fff7ed';
    }
    
    function previewProof(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('proof-img').src = e.target.result;
                document.getElementById('proof-preview').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }
</script>

<style>
    .pricing-option div:hover {
        border-color: #F97316 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(249, 115, 22, 0.15);
    }
    
    @media (max-width: 968px) {
        div[style*="grid-template-columns: 1fr 380px"] {
            grid-template-columns: 1fr !important;
        }
        div[style*="grid-template-columns: repeat(2, 1fr)"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>

@endsection
