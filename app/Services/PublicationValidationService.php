<?php

namespace App\Services;

use App\Models\Publication;
use App\Models\Payment;
use App\Notifications\PublicationValidatedNotification;
use App\Notifications\PublicationRejectedNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * Service de validation de publications
 * Centralise la logique de validation pour éviter duplication
 * Utilisé par Admin et Gestionnaire
 */
class PublicationValidationService
{
    /**
     * Valider une publication
     * ✅ Valide aussi automatiquement le paiement associé si payant
     * 
     * @param Publication $publication
     * @return array ['success' => bool, 'message' => string]
     */
    public function validate(Publication $publication): array
    {
        // Vérifier que la publication est en attente
        if ($publication->status !== 'pending') {
            return [
                'success' => false,
                'message' => 'Cette publication ne peut pas être validée.'
            ];
        }

        // 🎯 VÉRIFICATION : Si publication PAYANTE, preuve requise
        if (!$publication->is_free) {
            $payment = $publication->payments()->where('status', 'en_attente')->first();
            
            if (!$payment || !$payment->proof_image) {
                return [
                    'success' => false,
                    'message' => '⚠️ Vous devez d\'abord soumettre une preuve de paiement avant de valider !'
                ];
            }

            // ✅ Valider automatiquement le paiement
            $payment->status = 'validee';
            $payment->validated_at = now();
            $payment->save();
        }

        // Valider la publication
        $publication->status = 'validated';
        $publication->published_at = now();
        
        // Calculer la date d'expiration basée sur le paiement
        if (!$publication->is_free) {
            $payment = $publication->payments()->latest()->first();
            if ($payment && $payment->duration_days) {
                $publication->expires_at = now()->addDays($payment->duration_days);
            }
        } else {
            // Publication gratuite : 30 jours
            $publication->expires_at = now()->addDays(30);
        }
        
        $publication->save();

        // 📧 ENVOYER EMAIL DE VALIDATION AU VENDEUR
        try {
            $publication->user->notify(new PublicationValidatedNotification($publication));
            Log::info("Email de validation envoyé pour publication #{$publication->id}");
        } catch (\Exception $e) {
            Log::error("Erreur envoi email validation publication #{$publication->id}: " . $e->getMessage());
            // Ne pas bloquer la validation si l'email échoue
        }

        return [
            'success' => true,
            'message' => '✅ Publication validée avec succès !'
        ];
    }

    /**
     * Rejeter une publication
     * 🔴 Rejette aussi automatiquement le paiement associé
     * 
     * @param Publication $publication
     * @param string $reason
     * @return array ['success' => bool, 'message' => string]
     */
    public function reject(Publication $publication, string $reason): array
    {
        // Vérifier que la publication est en attente
        if ($publication->status !== 'pending') {
            return [
                'success' => false,
                'message' => 'Cette publication ne peut pas être rejetée.'
            ];
        }

        // Valider le motif de rejet
        if (strlen($reason) < 10) {
            return [
                'success' => false,
                'message' => 'Le motif de rejet doit contenir au moins 10 caractères.'
            ];
        }

        // Rejeter la publication
        $publication->status = 'rejected';
        $publication->rejection_reason = $reason;
        $publication->save();

        // 🔴 Rejeter automatiquement le paiement associé si existe
        $payment = $publication->payments()->where('status', 'en_attente')->first();
        if ($payment) {
            $payment->status = 'rejetee';
            $payment->admin_note = "Publication rejetée : {$reason}";
            $payment->save();
        }

        // 📧 ENVOYER EMAIL DE REJET AU VENDEUR
        try {
            $publication->user->notify(new PublicationRejectedNotification($publication, $reason));
            Log::info("Email de rejet envoyé pour publication #{$publication->id}");
        } catch (\Exception $e) {
            Log::error("Erreur envoi email rejet publication #{$publication->id}: " . $e->getMessage());
            // Ne pas bloquer le rejet si l'email échoue
        }

        return [
            'success' => true,
            'message' => '❌ Publication rejetée avec succès.'
        ];
    }

    /**
     * Vérifier si une publication peut être validée
     * 
     * @param Publication $publication
     * @return array ['can_validate' => bool, 'reason' => string|null]
     */
    public function canValidate(Publication $publication): array
    {
        if ($publication->status !== 'pending') {
            return [
                'can_validate' => false,
                'reason' => 'La publication n\'est pas en attente de validation.'
            ];
        }

        if (!$publication->is_free) {
            $payment = $publication->payments()->where('status', 'en_attente')->first();
            
            if (!$payment) {
                return [
                    'can_validate' => false,
                    'reason' => 'Aucun paiement associé trouvé.'
                ];
            }

            if (!$payment->proof_image) {
                return [
                    'can_validate' => false,
                    'reason' => 'Preuve de paiement non soumise.'
                ];
            }
        }

        return [
            'can_validate' => true,
            'reason' => null
        ];
    }
}
