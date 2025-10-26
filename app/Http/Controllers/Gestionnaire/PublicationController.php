<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\User;
use App\Services\ImageUploadService;
use App\Services\PublicationValidationService;
use App\Services\PublicationDeletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PublicationController extends Controller
{
    protected $imageService;
    protected $validationService;
    protected $deletionService;

    public function __construct(
        ImageUploadService $imageService, 
        PublicationValidationService $validationService,
        PublicationDeletionService $deletionService
    ) {
        $this->imageService = $imageService;
        $this->validationService = $validationService;
        $this->deletionService = $deletionService;
        $this->validationService = $validationService;
    }

    /**
     * Liste des publications avec filtres
     */
    public function index(Request $request)
    {
        $query = Publication::with(['user', 'category', 'subcategory']);

        // Filtre par statut
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filtre par catégorie
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filtre par type de paiement
        if ($request->filled('payment_type')) {
            if ($request->payment_type === 'free') {
                $query->where('is_free', true);
            } elseif ($request->payment_type === 'paid') {
                $query->where('is_free', false);
            }
        }

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Statistiques
        $stats = [
            'total' => Publication::count(),
            'pending' => Publication::where('status', 'pending')->count(),
            'validated' => Publication::where('status', 'validated')->count(),
            'rejected' => Publication::where('status', 'rejected')->count(),
        ];

        $publications = $query->latest()->paginate(15);

        // Catégories pour filtre
        $categories = \App\Models\Category::active()->ordered()->get();

        return view('gestionnaire.publications.index', compact(
            'publications',
            'stats',
            'categories'
        ));
    }

    /**
     * Afficher les détails d'une publication
     */
    public function show(Publication $publication)
    {
        $publication->load(['user', 'category', 'subcategory', 'payments']);

        return view('gestionnaire.publications.show', compact('publication'));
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

        return redirect()
            ->route('gestionnaire.publications.index')
            ->with('success', "✅ Publication \"{$publication->title}\" validée avec succès !");
    }

    /**
     * Rejeter une publication
     * Utilise PublicationValidationService pour éviter duplication de code
     */
    public function reject(Request $request, Publication $publication)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10|max:500',
        ], [
            'rejection_reason.required' => 'Le motif de rejet est obligatoire.',
            'rejection_reason.min' => 'Le motif doit contenir au moins 10 caractères.',
        ]);

        $result = $this->validationService->reject($publication, $request->rejection_reason);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()
            ->route('gestionnaire.publications.index')
            ->with('success', "❌ Publication \"{$publication->title}\" rejetée.");
    }

    /**
     * Modifier une publication
     * Le gestionnaire peut modifier TOUTES les publications, quel que soit leur statut
     */
    public function edit(Publication $publication)
    {
        // Le gestionnaire peut éditer n'importe quelle publication
        $categories = \App\Models\Category::active()
            ->with('activeSubcategories')
            ->ordered()
            ->get();
        
        return view('gestionnaire.publications.edit', compact('publication', 'categories'));
    }

    /**
     * Mise à jour complète d'une publication
     * Le gestionnaire peut modifier TOUTES les publications
     */
    public function update(Request $request, Publication $publication)
    {
        try {
            // Validation complète
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string|min:50|max:2000',
                'category' => 'required|exists:categories,id',
                'subcategory' => 'nullable|exists:subcategories,id',
                'location' => 'required|string',
                'price' => 'nullable|numeric|min:0',
                'price_type' => 'required|in:fixed,negotiable,on_quote',
                'condition' => 'required|in:new,used,refurbished',
                'availability' => 'required|in:in_stock,on_order,available_now',
                'brand' => 'nullable|string|max:100',
                'phone' => 'required|string|max:20',
                'whatsapp' => 'nullable|string|max:20',
                'images' => 'nullable|array|max:5',
                'images.*' => 'image|mimes:jpeg,jpg,png,webp|max:5120',
                'existing_images' => 'nullable|array',
            ]);

            // Gestion des images
            $existingImages = $request->input('existing_images', []);
            $currentImages = is_string($publication->images) ? json_decode($publication->images, true) : $publication->images ?? [];
            
            // Supprimer les images décochées
            $imagesToKeep = [];
            foreach ($currentImages as $image) {
                if (in_array($image, $existingImages)) {
                    $imagesToKeep[] = $image;
                } else {
                    // Supprimer l'image du stockage
                    $this->imageService->delete($image);
                }
            }
            
            // Ajouter les nouvelles images
            if ($request->hasFile('images')) {
                $newImages = $this->imageService->uploadMultiple($request->file('images'));
                $imagesToKeep = array_merge($imagesToKeep, $newImages);
            }
            
            // Limiter à 5 images maximum
            $imagesToKeep = array_slice($imagesToKeep, 0, 5);

            // Mise à jour de la publication
            $publication->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'category_id' => $validated['category'],
                'subcategory_id' => $validated['subcategory'],
                'location' => $validated['location'],
                'price' => $validated['price'],
                'price_type' => $validated['price_type'],
                'condition' => $validated['condition'],
                'availability' => $validated['availability'],
                'brand' => $validated['brand'],
                'delivery_available' => $request->has('delivery_available'),
                'phone' => $validated['phone'],
                'whatsapp' => $validated['whatsapp'],
                'images' => $imagesToKeep,
            ]);

            return redirect()
                ->route('gestionnaire.publications.show', $publication)
                ->with('success', 'Publication modifiée avec succès !');
                
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Une erreur est survenue : ' . $e->getMessage()]);
        }
    }

    /**
     * Formulaire de création de publication
     * Le gestionnaire peut créer pour un vendeur ou à son propre nom
     */
    public function create()
    {
        // Charger les catégories actives depuis la BDD
        $categories = \App\Models\Category::active()
            ->with('activeSubcategories')
            ->ordered()
            ->get();
        
        // Charger la liste des vendeurs actifs
        $vendeurs = User::where('role', 'vendeur')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        
        // Tarifs disponibles
        $tarifs = [
            30 => ['prix' => 500, 'nom' => 'Économique', 'desc' => '1 mois de visibilité'],
            45 => ['prix' => 1000, 'nom' => 'Standard', 'desc' => '45 jours de visibilité'],
            60 => ['prix' => 1500, 'nom' => 'Avancé', 'desc' => '2 mois de visibilité'],
            90 => ['prix' => 2000, 'nom' => 'Premium', 'desc' => '3 mois + badge premium']
        ];
        
        return view('gestionnaire.publications.create', compact('categories', 'vendeurs', 'tarifs'));
    }
    
    /**
     * Vérifier si c'est la première publication d'un vendeur (AJAX)
     */
    public function checkFirstPublication(User $user)
    {
        $isFirst = Publication::where('user_id', $user->id)->count() === 0;
        
        return response()->json([
            'isFirst' => $isFirst,
            'userName' => $user->name,
        ]);
    }

    /**
     * Enregistrer une nouvelle publication
     */
    public function store(Request $request)
    {
        try {
            // Validation (comme vendeur mais avec champs supplémentaires)
            $validated = $request->validate([
                'user_id' => 'nullable|exists:users,id',
                'title' => 'required|string|max:255',
                'description' => 'required|string|min:50|max:2000',
                'category' => 'required|exists:categories,id',
                'subcategory' => 'nullable|exists:subcategories,id',
                'location' => 'required|string',
                'price' => 'nullable|numeric|min:0',
                'price_type' => 'required|in:fixed,negotiable,on_quote',
                'condition' => 'required|in:new,used,refurbished',
                'availability' => 'required|in:in_stock,on_order,available_now',
                'brand' => 'nullable|string|max:100',
                'phone' => 'nullable|string|max:20',
                'whatsapp' => 'nullable|string|max:20',
                'is_free' => 'nullable|boolean',
                'duration_days' => 'nullable|integer|in:30,45,60,90',
                ...$this->imageService::getValidationRules()
            ], $this->imageService::getValidationMessages());

            // Déterminer l'utilisateur cible
            $targetUserId = $request->filled('user_id') ? $request->user_id : Auth::id();
            $targetUser = User::find($targetUserId);
            
            // Vérifier si c'est la 1ère publication de l'utilisateur cible
            $isFirstPublication = Publication::where('user_id', $targetUserId)->count() === 0;
            
            // Déterminer le type (gratuit/payant)
            $isFree = $request->input('is_free', false);
            $durationDays = (int) $request->input('duration_days', 30);

            // Créer la publication
            $publication = new Publication();
            $publication->user_id = $targetUserId;
            $publication->title = $validated['title'];
            $publication->description = $validated['description'];
            $publication->category_id = $validated['category'];
            $publication->subcategory_id = $validated['subcategory'] ?? null;
            $publication->location = $validated['location'];
            $publication->price = $validated['price'];
            $publication->price_type = $validated['price_type'];
            $publication->condition = $validated['condition'];
            $publication->availability = $validated['availability'];
            $publication->brand = $validated['brand'] ?? null;
            $publication->delivery_available = $request->has('delivery_available');
            $publication->phone = $request->input('phone') ?? Auth::user()->phone;
            $publication->whatsapp = $request->input('whatsapp') ?? Auth::user()->whatsapp;

            // LOGIQUE DE TARIFICATION
            // ✅ Distinction : VENDEUR vs GESTIONNAIRE/ADMIN
            $message = ''; // Initialiser la variable
            
            if ($isFirstPublication && $targetUser->role === 'vendeur') {
                // 1ère publication TOUJOURS GRATUITE pour un VENDEUR uniquement
                $publication->status = 'pending'; // Toujours en attente validation
                $publication->is_free = true;
                $publication->duration_days = 30;
                $message = '✅ Première publication créée (gratuite, 30 jours) ! En attente de validation.';
            } else {
                // Pour les gestionnaires/admins OU 2ème+ pub vendeur : respecter le choix
                if ($isFree) {
                    // Publication GRATUITE (décision gestionnaire)
                    $publication->status = $request->has('validate_immediately') ? 'validated' : 'pending';
                    $publication->is_free = true;
                    $publication->duration_days = 30;
                    
                    if ($request->has('validate_immediately')) {
                        $publication->published_at = now();
                        $publication->expires_at = now()->addDays(30);
                        $message = '✅ Publication gratuite créée et validée (30 jours) !';
                    } else {
                        $message = '✅ Publication gratuite créée ! En attente de validation.';
                    }
                } else {
                    // Publication PAYANTE
                    // ⚠️ IMPORTANT : Status = pending (attente validation publication)
                    // Le paiement sera en attente séparément
                    $publication->status = 'pending'; // EN ATTENTE VALIDATION PUBLICATION
                    $publication->is_free = false;
                    $publication->duration_days = $durationDays;
                    $publication->is_premium = ($durationDays === 90); // Badge premium pour 90j
                    $message = '💳 Publication payante créée ! En attente de validation (' . $durationDays . ' jours).';
                }
            }

            // Upload des images
            if ($request->hasFile('images')) {
                $imagePaths = $this->imageService->uploadMultiple($request->file('images'));
                $publication->images = json_encode($imagePaths);
            }

            $publication->save();
            
            // Si publication payante, créer l'enregistrement Payment en attente
            if (!$publication->is_free) {
                $tarifs = [
                    30 => 500,
                    45 => 1000,
                    60 => 1500,
                    90 => 2000
                ];
                
                \App\Models\Payment::create([
                    'user_id' => $targetUserId,
                    'publication_id' => $publication->id,
                    'amount' => $tarifs[$durationDays] ?? 500,
                    'duration_days' => $durationDays,
                    'method' => null, // En attente du choix vendeur
                    'transaction_id' => null, // En attente de la preuve
                    'proof_image' => null, // En attente de l'upload
                    'status' => 'en_attente',
                ]);
                
                // REDIRECTION VERS SHOW pour soumettre la preuve immédiatement
                return redirect()
                    ->route('gestionnaire.publications.show', $publication)
                    ->with('success', $message . ' ⚠️ Vous devez maintenant soumettre la preuve de paiement.');
            }

            return redirect()
                ->route('gestionnaire.publications.show', $publication)
                ->with('success', $message);
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Erreur de validation : retourner avec les erreurs
            return back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Exception $e) {
            // Logs uniquement en mode DEBUG
            if (config('app.debug')) {
                Log::error('Erreur création publication gestionnaire: ' . $e->getMessage());
                Log::error($e->getTraceAsString());
            }
            
            return back()
                ->withInput()
                ->with('error', config('app.debug') 
                    ? '❌ ERREUR: ' . $e->getMessage() . ' (Ligne ' . $e->getLine() . ')'
                    : '❌ Une erreur est survenue lors de la création de la publication.');
        }
    }

    /**
     * Supprimer une publication
     * Le gestionnaire peut supprimer n'importe quelle publication
     */
    public function destroy(Publication $publication)
    {
        $result = $this->deletionService->delete($publication);

        if (!$result['success']) {
            return redirect()
                ->back()
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('gestionnaire.publications.index')
            ->with('success', $result['message']);
    }
}
