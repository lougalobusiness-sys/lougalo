<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Payment::with(['user', 'publication']);

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtre par méthode de paiement
        if ($request->filled('method')) {
            $query->where('method', $request->method);
        }

        // Recherche par ID transaction
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $payments = $query->latest()->paginate(20);

        // Statistiques
        $stats = [
            'total' => Payment::count(),
            'pending' => Payment::pending()->count(),
            'validated' => Payment::validated()->count(),
            'rejected' => Payment::rejected()->count(),
            'total_revenue' => Payment::validated()->sum('amount'),
        ];

        return view('admin.payments.index', compact('payments', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        $payment->load('user', 'publication', 'validator');
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Valider un paiement
     */
    public function validate(Payment $payment)
    {
        $payment->update([
            'status' => 'validee',
            'validated_at' => now(),
            'validated_by' => auth()->id(),
        ]);

        // Valider automatiquement la publication associée
        if ($payment->publication) {
            // Calculer la date d'expiration selon la durée payée
            $expiresAt = now()->addDays($payment->duration_days);
            
            $payment->publication->update([
                'status' => 'validated',  // Corrigé: 'validated' au lieu de 'validee'
                'is_premium' => $payment->amount >= 2000,  // Premium si montant >= 2000 FCFA
                'published_at' => now(),
                'duration_days' => $payment->duration_days,
                'expires_at' => $expiresAt,
            ]);
        }

        return redirect()->back()->with('success', 'Paiement validé avec succès ! La publication est maintenant en ligne.');
    }

    /**
     * Rejeter un paiement
     */
    public function reject(Request $request, Payment $payment)
    {
        $request->validate([
            'admin_note' => 'required|string|max:500',
        ]);

        $payment->update([
            'status' => 'rejetee',
            'admin_note' => $request->admin_note,
        ]);

        return redirect()->back()->with('success', 'Paiement rejeté');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        // Méthode non utilisée pour les paiements
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('admin.payments.index')
            ->with('success', 'Paiement supprimé avec succès');
    }
}
