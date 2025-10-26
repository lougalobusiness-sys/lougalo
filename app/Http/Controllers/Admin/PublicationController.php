<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Services\PublicationValidationService;
use App\Services\PublicationDeletionService;
use Illuminate\Http\Request;

class PublicationController extends Controller
{
    protected $validationService;
    protected $deletionService;

    public function __construct(
        PublicationValidationService $validationService,
        PublicationDeletionService $deletionService
    ) {
        $this->validationService = $validationService;
        $this->deletionService = $deletionService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Publication::with(['user', 'category', 'subcategory']);

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtre par catégorie
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filtre par sous-catégorie
        if ($request->filled('subcategory')) {
            $query->where('subcategory_id', $request->subcategory);
        }

        // Filtre par vendeur
        if ($request->filled('user')) {
            $query->where('user_id', $request->user);
        }

        // Filtre par type de paiement
        if ($request->filled('payment_type')) {
            if ($request->payment_type === 'free') {
                $query->where('is_free', true);
            } elseif ($request->payment_type === 'paid') {
                $query->where('is_free', false);
            }
        }

        // Filtre par période
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $publications = $query->latest()->paginate(15);

        // Statistiques
        $stats = [
            'total' => Publication::count(),
            'pending' => Publication::pending()->count(),
            'validated' => Publication::validated()->count(),
            'rejected' => Publication::rejected()->count(),
            'expired' => Publication::where('status', 'expired')->count(),
        ];

        return view('admin.publications.index', compact('publications', 'stats'));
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
    public function show(Publication $publication)
    {
        $publication->load(['user', 'payments', 'category', 'subcategory']);
        return view('admin.publications.show', compact('publication'));
    }

    /**
     * Valider une publication
     * Utilise PublicationValidationService pour éviter duplication de code
     */
    public function validate(Publication $publication)
    {
        $result = $this->validationService->validate($publication);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }

    /**
     * Rejeter une publication
     * Utilise PublicationValidationService pour éviter duplication de code
     */
    public function reject(Request $request, Publication $publication)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $result = $this->validationService->reject($publication, $request->rejection_reason);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->back()->with('success', $result['message']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Publication $publication)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'location' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
        ]);

        $publication->update($validated);

        return redirect()->route('admin.publications.show', $publication)
            ->with('success', 'Publication modifiée avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Publication $publication)
    {
        $result = $this->deletionService->delete($publication);

        if (!$result['success']) {
            return redirect()->back()
                ->with('error', $result['message']);
        }

        return redirect()->route('admin.publications.index')
            ->with('success', $result['message']);
    }
}
