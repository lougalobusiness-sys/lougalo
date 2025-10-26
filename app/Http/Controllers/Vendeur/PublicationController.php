<?php

namespace App\Http\Controllers\Vendeur;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Services\ImageUploadService;
use App\Services\PublicationDeletionService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PublicationController extends Controller
{
    use AuthorizesRequests;

    protected $imageService;
    protected $deletionService;

    public function __construct(
        ImageUploadService $imageService,
        PublicationDeletionService $deletionService
    ) {
        $this->imageService = $imageService;
        $this->deletionService = $deletionService;
    }

    /**
     * Liste des publications du vendeur
     */
    public function index(Request $request)
    {
        $query = Publication::with(['category', 'subcategory'])->where('user_id', Auth::id());

        // Filtre par statut
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $publications = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('vendeur.publications.index', compact('publications'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        // Charger les catégories actives depuis la BDD
        $categories = \App\Models\Category::active()
            ->with('activeSubcategories')
            ->ordered()
            ->get();
        
        return view('vendeur.publications.create', compact('categories'));
    }

    /**
     * Enregistrer une nouvelle publication
     */
    public function store(Request $request)
    {
        try {
            // Validation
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
                // Pas de validation pour delivery_available (checkbox)
                ...$this->imageService::getValidationRules()
            ], $this->imageService::getValidationMessages());

            // Créer la publication
            $publication = new Publication();
            $publication->user_id = Auth::id();
            $publication->title = $validated['title'];
            $publication->description = $validated['description'];
            $publication->category_id = $validated['category'];
            $publication->subcategory_id = $validated['subcategory'] ?? null;
            $publication->location = $validated['location'];
            $publication->price = $validated['price'];
            $publication->price_type = $validated['price_type'];
            $publication->condition = $validated['condition'];
            $publication->availability = $validated['availability'];
            $publication->delivery_available = $request->has('delivery_available');
            
            // AJOUT DES CHAMPS MANQUANTS
            $publication->phone = $request->input('phone') ?? Auth::user()->phone;
            $publication->whatsapp = $request->input('whatsapp') ?? Auth::user()->whatsapp;

            // Vérifier si c'est la 1ère publication (gratuite)
            $isFirstPublication = Publication::where('user_id', Auth::id())->count() === 0;

            if ($isFirstPublication) {
                $publication->status = 'validated';
                $publication->is_free = true;
            } else {
                $publication->status = 'pending_payment';
                $publication->is_free = false;
            }

            // Upload des images
            if ($request->hasFile('images')) {
                $imagePaths = $this->imageService->uploadMultiple($request->file('images'));
                $publication->images = json_encode($imagePaths);
            }

            $publication->save();

            // Message de succès
            if ($isFirstPublication) {
                return redirect()
                    ->route('vendeur.publications.index')
                    ->with('success', '🎉 Votre première publication a été mise en ligne avec succès !');
            } else {
                return redirect()
                    ->route('vendeur.publications.index')
                    ->with('info', 'Publication créée ! Elle sera mise en ligne après validation du paiement.');
            }
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Une erreur est survenue lors de la création de la publication.']);
        }
    }

    /**
     * Afficher les détails d'une publication
     */
    public function show(Publication $publication)
    {
        // Vérifier avec Policy
        $this->authorize('view', $publication);

        $publication->load(['category', 'subcategory', 'payments']);
        return view('vendeur.publications.show', compact('publication'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Publication $publication)
    {
        // Vérifier avec Policy
        $this->authorize('update', $publication);

        // Charger les catégories actives depuis la BDD
        $categories = \App\Models\Category::active()
            ->with('activeSubcategories')
            ->ordered()
            ->get();

        return view('vendeur.publications.edit', compact('publication', 'categories'));
    }

    /**
     * Mettre à jour une publication
     */
    public function update(Request $request, Publication $publication)
    {
        // Vérifier avec Policy
        $this->authorize('update', $publication);

        // Validation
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
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,jpg,png,webp|max:5120',
            'existing_images' => 'nullable|array',
        ]);

        try {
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

            // Mise à jour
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
                'delivery_available' => $request->has('delivery_available'),
                'images' => $imagesToKeep,
            ]);

            return redirect()
                ->route('vendeur.publications.index')
                ->with('success', 'Publication modifiée avec succès !');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Une erreur est survenue lors de la modification.']);
        }
    }

    /**
     * Supprimer une publication
     */
    public function destroy(Publication $publication)
    {
        // Vérifier avec Policy
        $this->authorize('delete', $publication);

        $result = $this->deletionService->delete($publication);

        if (!$result['success']) {
            return redirect()
                ->back()
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('vendeur.publications.index')
            ->with('success', $result['message']);
    }
}
