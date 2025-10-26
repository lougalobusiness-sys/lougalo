<?php

namespace App\Http\Controllers\Vendeur;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Tarifs basés sur la durée de validité
     * Format: [jours => prix_fcfa]
     */
    const TARIFS = [
        30 => 500,    // 1 mois = 500 FCFA
        45 => 1000,   // 45 jours = 1000 FCFA
        60 => 1500,   // 2 mois = 1500 FCFA
        90 => 2000,   // 3 mois = 2000 FCFA
    ];

    /**
     * Libellés des forfaits
     */
    const FORFAITS = [
        30 => ['nom' => 'Économique', 'desc' => '1 mois de visibilité'],
        45 => ['nom' => 'Standard', 'desc' => '45 jours de visibilité'],
        60 => ['nom' => 'Avancé', 'desc' => '2 mois de visibilité'],
        90 => ['nom' => 'Premium', 'desc' => '3 mois de visibilité'],
    ];

    /**
     * Afficher la page de paiement pour une publication
     */
    public function show(Publication $publication)
    {
        // Vérifier que c'est bien la publication du vendeur
        if ($publication->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé');
        }

        // Vérifier que la publication est en attente de paiement
        if ($publication->status !== 'pending_payment') {
            return redirect()
                ->route('vendeur.publications.show', $publication)
                ->with('info', 'Cette publication ne nécessite pas de paiement.');
        }

        // Vérifier s'il existe déjà un paiement en attente
        $existingPayment = Payment::where('publication_id', $publication->id)
            ->where('status', 'en_attente')
            ->first();

        return view('vendeur.payments.show', compact('publication', 'existingPayment'));
    }

    /**
     * Soumettre une preuve de paiement
     */
    public function store(Request $request, Publication $publication)
    {
        // Vérifier que c'est bien la publication du vendeur
        if ($publication->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé');
        }

        // Vérifier que la publication est en attente de paiement
        if ($publication->status !== 'pending_payment') {
            return redirect()
                ->route('vendeur.publications.show', $publication)
                ->with('error', 'Cette publication ne nécessite pas de paiement.');
        }

        // Validation
        $validated = $request->validate([
            'duration_days' => 'required|integer|in:30,45,60,90',
            'amount' => 'required|numeric',
            'method' => 'required|in:wave,orange_money,free_money',
            'transaction_id' => 'required|string|max:100',
            'proof_image' => 'required|image|mimes:jpeg,jpg,png|max:5120',
        ], [
            'duration_days.in' => 'Durée invalide.',
            'amount.required' => 'Le montant est requis.',
            'method.in' => 'Méthode de paiement invalide.',
            'transaction_id.required' => 'Le numéro de transaction est requis.',
            'proof_image.required' => 'La preuve de paiement est requise.',
            'proof_image.image' => 'Le fichier doit être une image.',
        ]);

        // Vérifier que le montant correspond à la durée
        if ($validated['amount'] != self::TARIFS[$validated['duration_days']]) {
            return back()->withErrors(['amount' => 'Le montant ne correspond pas à la durée sélectionnée.']);
        }

        try {
            // Upload de la preuve
            $proofPath = $request->file('proof_image')->store('payments/proofs', 'public');

            // Créer ou mettre à jour le paiement
            $payment = Payment::updateOrCreate(
                [
                    'publication_id' => $publication->id,
                    'status' => 'en_attente',
                ],
                [
                    'user_id' => Auth::id(),
                    'amount' => $validated['amount'],
                    'duration_days' => $validated['duration_days'],
                    'method' => $validated['method'],
                    'transaction_id' => $validated['transaction_id'],
                    'proof_image' => $proofPath,
                    'status' => 'en_attente',
                ]
            );

            return redirect()
                ->route('vendeur.publications.show', $publication)
                ->with('success', 'Preuve de paiement soumise avec succès ! Votre publication sera validée après vérification.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Une erreur est survenue lors de l\'envoi de la preuve.']);
        }
    }

    /**
     * Liste des paiements du vendeur
     */
    public function index()
    {
        $payments = Payment::where('user_id', Auth::id())
            ->with('publication')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('vendeur.payments.index', compact('payments'));
    }
}
