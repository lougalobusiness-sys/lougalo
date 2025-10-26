<?php

namespace App\Http\Controllers\Vendeur;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\AdvertisementPrice;
use App\Services\SlideGeneratorService;
use App\Services\AdvertisementDeletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdvertisementController extends Controller
{
    protected $deletionService;

    public function __construct(AdvertisementDeletionService $deletionService)
    {
        $this->deletionService = $deletionService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $advertisements = Advertisement::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('vendeur.advertisements.index', compact('advertisements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $prices = AdvertisementPrice::active()->get();
        $templates = config('ad-templates.templates');
        $colorPalettes = config('ad-templates.color_palettes');
        $gradients = config('ad-templates.gradients');

        return view('vendeur.advertisements.create', compact('prices', 'templates', 'colorPalettes', 'gradients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Détecter le mode de création
        $creationMode = $request->input('creation_mode', 'editor'); // Par défaut : éditeur
        
        // Validation commune
        $rules = [
            'creation_mode' => 'required|in:editor,upload',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'duration_days' => 'required|integer|exists:advertisement_prices,duration_days',
            'payment_proof' => 'required|image|max:5120',
        ];
        
        // Validation différente selon le mode
        if ($creationMode === 'editor') {
            // MODE ÉDITEUR : Validation complète
            $rules = array_merge($rules, [
                'description' => 'required|string|max:500', // Override pour être requis
                'website_url' => 'nullable|url|max:255',
                'phone' => 'required|string|max:20',
                'whatsapp' => 'nullable|string|max:20',
                'logo' => 'nullable|image|max:2048',
                'cover_image' => 'nullable|image|max:5120',
                'slide_config' => 'required|json',
                'background_type' => 'required|in:color,gradient,image,template',
                'background_value' => 'required|string',
                'icons' => 'nullable|json',
                'layout_style' => 'nullable|string|max:50',
                'badges' => 'nullable|json',
                'decorative_images' => 'nullable|array|max:3',
                'decorative_images.*' => 'nullable|image|max:2048',
            ]);
        } else {
            // MODE UPLOAD : Validation simplifiée
            $rules = array_merge($rules, [
                'ready_slide' => 'nullable|image|mimes:png,jpg,jpeg|max:10240', // 10MB max (optionnel car on utilise ready_slide_resized)
                'ready_slide_resized' => 'nullable|string', // Base64 de l'image redimensionnée
            ]);
        }
        
        $validated = $request->validate($rules);

        // Récupérer le prix
        $priceModel = AdvertisementPrice::where('duration_days', $validated['duration_days'])
            ->where('is_active', true)
            ->firstOrFail();

        // Upload payment proof (commun aux 2 modes)
        $paymentPath = $request->file('payment_proof')->store('advertisements/payments', 'public');
        
        // Variables pour la création
        $logoPath = null;
        $coverPath = null;
        $decorativeImagesPaths = [];
        $backgroundValue = '';
        $backgroundType = 'color';
        $slideConfig = [];
        $generatedSlidePath = null;
        $layoutStyle = 'default'; // Valeur par défaut pour éviter NULL
        
        // ========== TRAITEMENT SELON LE MODE ==========
        if ($creationMode === 'upload') {
            // MODE UPLOAD DIRECT : Utiliser l'image redimensionnée en base64
            if ($request->has('ready_slide_resized') && !empty($request->ready_slide_resized)) {
                // Décoder l'image base64
                $imageData = $request->ready_slide_resized;
                
                // Extraire les données (enlever "data:image/png;base64,")
                $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
                $imageData = base64_decode($imageData);
                
                // Générer un nom de fichier unique
                $filename = 'slide_' . uniqid() . '_' . time() . '.png';
                $path = 'advertisements/slides/' . $filename;
                
                // Sauvegarder le fichier
                Storage::disk('public')->put($path, $imageData);
                $generatedSlidePath = $path;
                
            } elseif ($request->hasFile('ready_slide')) {
                // Fallback : utiliser le fichier original si pas de redimensionnement
                $generatedSlidePath = $request->file('ready_slide')->store('advertisements/slides', 'public');
            }
            
            // Valeurs par défaut pour les champs optionnels du mode upload
            // ⚠️ NE PAS générer de slide - le slide uploadé est DÉJÀ le final
            $backgroundType = 'uploaded';
            $backgroundValue = $generatedSlidePath; // Utiliser le VRAI chemin
            $slideConfig = ['mode' => 'upload', 'uploaded_at' => now(), 'original_path' => $generatedSlidePath];
            $layoutStyle = 'uploaded'; // Style spécifique pour les slides uploadés
            
            // Mettre des valeurs par défaut pour les champs requis
            if (empty($validated['description'])) {
                $validated['description'] = 'Slide publicitaire uploadé directement';
            }
            $validated['phone'] = $validated['phone'] ?? '';
            $validated['website_url'] = $validated['website_url'] ?? null;
            $validated['whatsapp'] = $validated['whatsapp'] ?? null;
            
        } else {
            // MODE ÉDITEUR : Logique actuelle
            
            // Upload logo
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('advertisements/logos', 'public');
            }

            // Upload cover image
            if ($request->hasFile('cover_image')) {
                $coverPath = $request->file('cover_image')->store('advertisements/covers', 'public');
            }
            
            // Upload decorative images (max 3)
            if ($request->hasFile('decorative_images')) {
                $files = array_slice($request->file('decorative_images'), 0, 3); // Forcer max 3
                foreach ($files as $image) {
                    $decorativeImagesPaths[] = $image->store('advertisements/decorative', 'public');
                }
            }
            
            // Si une image perso est uploadée, utiliser son chemin comme background_value
            $backgroundValue = $validated['background_value'];
            if ($validated['background_type'] === 'image' && $coverPath) {
                $backgroundValue = $coverPath;
            }
            
            $backgroundType = $validated['background_type'];
            
            // Préparer slide_config complet
            $slideConfig = json_decode($validated['slide_config'], true);
            // Ajouter layout_style dans slide_config si envoyé séparément
            if (isset($validated['layout_style'])) {
                $slideConfig['layoutStyle'] = $validated['layout_style'];
                $layoutStyle = $validated['layout_style'];
            }
        }

        // Créer la publicité
        $advertisement = Advertisement::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'website_url' => $validated['website_url'] ?? null,
            'phone' => $validated['phone'] ?? '',
            'whatsapp' => $validated['whatsapp'] ?? null,
            'logo_path' => $logoPath,
            'cover_image_path' => $coverPath,
            'slide_config' => $slideConfig,
            'background_type' => $backgroundType,
            'background_value' => $backgroundValue,
            'icons' => isset($validated['icons']) ? json_decode($validated['icons'], true) : null,
            'badges' => isset($validated['badges']) ? json_decode($validated['badges'], true) : null,
            'decorative_images' => $decorativeImagesPaths,
            'layout_style' => $layoutStyle, // Utiliser la variable au lieu de $validated
            'duration_days' => $validated['duration_days'],
            'price_paid' => $priceModel->price,
            'payment_proof_path' => $paymentPath,
            'generated_slide_path' => $generatedSlidePath, // Si upload direct, déjà défini
            'status' => 'pending',
        ]);

        // Générer le slide publicitaire SEULEMENT en mode éditeur
        if ($creationMode === 'editor') {
            $slideGenerator = new SlideGeneratorService();
            $slidePath = $slideGenerator->generate($advertisement);
            
            // Sauvegarder le chemin du slide généré
            $advertisement->update([
                'generated_slide_path' => $slidePath
            ]);
        }

        return redirect()->route('vendeur.advertisements.show', $advertisement)
            ->with('success', 'Publicité créée avec succès. Elle est en attente de validation.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Advertisement $advertisement)
    {
        // Vérifier que c'est bien la publicité du vendeur connecté
        if ($advertisement->user_id !== auth()->id()) {
            abort(403);
        }

        return view('vendeur.advertisements.show', compact('advertisement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Advertisement $advertisement)
    {
        // Vérifier que c'est bien la publicité du vendeur connecté
        if ($advertisement->user_id !== auth()->id()) {
            abort(403);
        }

        // Ne peut modifier que si en attente ou rejetée
        if (!in_array($advertisement->status, ['pending', 'rejected'])) {
            return back()->with('error', 'Vous ne pouvez modifier que les publicités en attente ou rejetées.');
        }

        $prices = AdvertisementPrice::active()->get();
        $templates = config('ad-templates.templates');
        $colorPalettes = config('ad-templates.color_palettes');
        $gradients = config('ad-templates.gradients');

        return view('vendeur.advertisements.edit', compact('advertisement', 'prices', 'templates', 'colorPalettes', 'gradients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Advertisement $advertisement)
    {
        // Vérifier que c'est bien la publicité du vendeur connecté
        if ($advertisement->user_id !== auth()->id()) {
            abort(403);
        }

        // Ne peut modifier que si en attente ou rejetée
        if (!in_array($advertisement->status, ['pending', 'rejected'])) {
            return back()->with('error', 'Vous ne pouvez modifier que les publicités en attente ou rejetées.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'website_url' => 'nullable|url|max:255',
            'phone' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'logo' => 'nullable|image|max:2048',
            'cover_image' => 'nullable|image|max:5120',
            'slide_config' => 'required|json',
            'background_type' => 'required|in:color,gradient,image,template',
            'background_value' => 'required|string',
            'icons' => 'nullable|json',
            'layout_style' => 'nullable|string|max:50',
        ]);

        // Upload logo si fourni
        if ($request->hasFile('logo')) {
            if ($advertisement->logo_path) {
                Storage::disk('public')->delete($advertisement->logo_path);
            }
            $validated['logo_path'] = $request->file('logo')->store('advertisements/logos', 'public');
        }

        // Upload cover si fourni
        if ($request->hasFile('cover_image')) {
            if ($advertisement->cover_image_path) {
                Storage::disk('public')->delete($advertisement->cover_image_path);
            }
            $validated['cover_image_path'] = $request->file('cover_image')->store('advertisements/covers', 'public');
        }

        // Décoder les JSON
        $validated['slide_config'] = json_decode($validated['slide_config'], true);
        $validated['icons'] = $validated['icons'] ? json_decode($validated['icons'], true) : null;

        // Réinitialiser le statut à pending si c'était rejeté
        if ($advertisement->status === 'rejected') {
            $validated['status'] = 'pending';
            $validated['rejection_reason'] = null;
        }

        $advertisement->update($validated);

        return redirect()->route('vendeur.advertisements.show', $advertisement)
            ->with('success', 'Publicité mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Advertisement $advertisement)
    {
        // Vérifier que c'est bien la publicité du vendeur connecté
        if ($advertisement->user_id !== auth()->id()) {
            abort(403);
        }

        $result = $this->deletionService->delete($advertisement);

        if (!$result['success']) {
            return redirect()->back()
                ->with('error', $result['message']);
        }

        return redirect()->route('vendeur.advertisements.index')
            ->with('success', $result['message']);
    }
}
