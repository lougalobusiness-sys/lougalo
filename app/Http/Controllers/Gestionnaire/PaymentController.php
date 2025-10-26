<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Notifications\PaymentValidatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Liste des paiements (tous les paiements de la plateforme)
     */
    public function index(Request $request)
    {
        $query = Payment::with(['user', 'publication', 'validator']);

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtre par méthode de paiement
        if ($request->filled('method')) {
            $query->where('method', $request->method);
        }

        // Recherche par ID transaction ou nom utilisateur
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $payments = $query->latest()->paginate(20);

        // Statistiques
        $stats = [
            'total' => Payment::count(),
            'pending' => Payment::where('status', 'en_attente')->count(),
            'validated' => Payment::where('status', 'validee')->count(),
            'rejected' => Payment::where('status', 'rejetee')->count(),
            'total_revenue' => Payment::where('status', 'validee')->sum('amount'),
        ];

        return view('gestionnaire.payments.index', compact('payments', 'stats'));
    }

    /**
     * Afficher les détails d'un paiement
     */
    public function show(Payment $payment)
    {
        $payment->load('user', 'publication', 'validator');
        return view('gestionnaire.payments.show', compact('payment'));
    }

    /**
     * Soumettre une preuve de paiement
     */
    public function submitProof(Request $request, Payment $payment)
    {
        $request->validate([
            'method' => 'required|in:wave,orange_money,free_money,cash,bank_transfer',
            'transaction_id' => 'required|string|max:100',
            'proof_image' => 'required|image|mimes:jpeg,jpg,png|max:5120', // 5MB max
        ], [
            'method.required' => 'La méthode de paiement est requise.',
            'transaction_id.required' => 'L\'ID de transaction est requis.',
            'proof_image.required' => 'La preuve de paiement est requise.',
            'proof_image.image' => 'Le fichier doit être une image.',
            'proof_image.mimes' => 'Formats acceptés : JPEG, JPG, PNG.',
            'proof_image.max' => 'La taille maximale est de 5 MB.',
        ]);

        // Upload de l'image
        $path = $request->file('proof_image')->store('payments/proofs', 'public');

        // Mettre à jour le paiement
        $payment->update([
            'method' => $request->method,
            'transaction_id' => $request->transaction_id,
            'proof_image' => $path,
        ]);

        return redirect()
            ->route('gestionnaire.publications.show', $payment->publication)
            ->with('success', '✅ Preuve de paiement soumise avec succès ! Vous pouvez maintenant valider la publication.');
    }

    /**
     * Valider un paiement
     */
    public function validate(Payment $payment)
    {
        // Vérifier que le paiement est en attente
        if ($payment->status !== 'en_attente') {
            return redirect()
                ->back()
                ->with('error', 'Ce paiement ne peut pas être validé (statut actuel: ' . $payment->status . ')');
        }

        // VÉRIFIER QUE LA PREUVE A BIEN ÉTÉ SOUMISE
        if (!$payment->proof_image) {
            return redirect()
                ->back()
                ->with('error', '⚠️ Vous devez d\'abord soumettre une preuve de paiement avant de valider !');
        }

        $payment->update([
            'status' => 'validee',
            'validated_at' => now(),
            'validated_by' => auth()->id(),
        ]);

        // Valider automatiquement la publication associée
        if ($payment->publication) {
            $durationDays = $payment->duration_days ?? 30;
            $expiresAt = now()->addDays($durationDays);
            
            $payment->publication->update([
                'status' => 'validated',
                'is_premium' => ($durationDays === 90), // Premium si 90 jours
                'published_at' => now(),
                'duration_days' => $durationDays,
                'expires_at' => $expiresAt,
            ]);
        }

        // 📧 ENVOYER EMAIL DE CONFIRMATION AU VENDEUR
        try {
            $payment->user->notify(new PaymentValidatedNotification($payment));
            Log::info("Email de validation de paiement envoyé pour paiement #{$payment->id}");
        } catch (\Exception $e) {
            Log::error("Erreur envoi email validation paiement #{$payment->id}: " . $e->getMessage());
            // Ne pas bloquer la validation si l'email échoue
        }

        return redirect()
            ->route('gestionnaire.payments.index')
            ->with('success', '✅ Paiement validé ! La publication "' . $payment->publication->title . '" est maintenant en ligne.');
    }

    /**
     * Rejeter un paiement
     */
    public function reject(Request $request, Payment $payment)
    {
        // Vérifier que le paiement est en attente
        if ($payment->status !== 'en_attente') {
            return redirect()
                ->back()
                ->with('error', 'Ce paiement ne peut pas être rejeté (statut actuel: ' . $payment->status . ')');
        }

        $request->validate([
            'admin_note' => 'required|string|max:500|min:10',
        ], [
            'admin_note.required' => 'Veuillez indiquer la raison du rejet.',
            'admin_note.min' => 'La raison doit contenir au moins 10 caractères.',
            'admin_note.max' => 'La raison ne peut pas dépasser 500 caractères.',
        ]);

        $payment->update([
            'status' => 'rejetee',
            'admin_note' => $request->admin_note,
            'validated_by' => auth()->id(),
        ]);

        // Remettre la publication en statut "pending_payment"
        if ($payment->publication && $payment->publication->status === 'pending_payment') {
            // La publication reste en attente de paiement
            // Le vendeur pourra soumettre une nouvelle preuve
        }

        return redirect()
            ->route('gestionnaire.payments.index')
            ->with('success', '❌ Paiement rejeté. Le vendeur a été notifié.');
    }
}
