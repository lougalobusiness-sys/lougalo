<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Services\SlideGeneratorService;
use App\Services\AdvertisementDeletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AdvertisementController extends Controller
{
    protected $slideGenerator;
    protected $deletionService;

    public function __construct(
        SlideGeneratorService $slideGenerator,
        AdvertisementDeletionService $deletionService
    ) {
        $this->slideGenerator = $slideGenerator;
        $this->deletionService = $deletionService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');
        
        $query = Advertisement::with('user');
        
        if ($status === 'all') {
            $advertisements = $query->latest()->paginate(20);
        } else {
            $advertisements = $query->where('status', $status)
                ->latest()
                ->paginate(20);
        }

        return view('gestionnaire.advertisements.index', compact('advertisements', 'status'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Advertisement $advertisement)
    {
        $advertisement->load('user');
        return view('gestionnaire.advertisements.show', compact('advertisement'));
    }

    /**
     * Valider une publicité
     */
    public function validate(Request $request, Advertisement $advertisement)
    {
        $validated = $request->validate([
            'starts_at' => 'required|date|after_or_equal:today',
        ]);

        // Calculer la date de fin
        $startsAt = \Carbon\Carbon::parse($validated['starts_at']);
        $endsAt = $startsAt->copy()->addDays($advertisement->duration_days);

        // Vérifier si c'est un slide uploadé directement (mode upload)
        // Plusieurs façons de détecter : slide_config['mode'], layout_style, ou background_type
        $slideConfig = $advertisement->slide_config ?? [];
        $isUploadedSlide = (
            (isset($slideConfig['mode']) && $slideConfig['mode'] === 'upload') ||
            $advertisement->layout_style === 'uploaded' ||
            $advertisement->background_type === 'uploaded'
        );
        
        // Log pour debug
        Log::info('Gestionnaire - Advertisement Validation', [
            'id' => $advertisement->id,
            'slide_config' => $slideConfig,
            'layout_style' => $advertisement->layout_style,
            'background_type' => $advertisement->background_type,
            'background_value' => $advertisement->background_value,
            'isUploadedSlide' => $isUploadedSlide,
            'current_slide_path' => $advertisement->generated_slide_path
        ]);
        
        // Générer le slide UNIQUEMENT si ce n'est PAS un slide uploadé
        if (!$isUploadedSlide) {
            $slidePath = $this->slideGenerator->generate($advertisement);
        } else {
            // Garder le slide uploadé tel quel
            $slidePath = $advertisement->generated_slide_path;
        }

        // Mettre à jour la publicité
        $advertisement->update([
            'status' => 'validated',
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'generated_slide_path' => $slidePath,
        ]);

        $message = $isUploadedSlide 
            ? 'Publicité validée avec succès. Le slide uploadé a été conservé.'
            : 'Publicité validée avec succès. Le slide a été généré.';

        return redirect()->route('gestionnaire.advertisements.index', ['status' => 'pending'])
            ->with('success', $message);
    }

    /**
     * Rejeter une publicité
     */
    public function reject(Request $request, Advertisement $advertisement)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $advertisement->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()->route('gestionnaire.advertisements.index', ['status' => 'pending'])
            ->with('success', 'Publicité rejetée avec succès.');
    }

    /**
     * Activer manuellement une publicité
     */
    public function activate(Advertisement $advertisement)
    {
        if ($advertisement->status !== 'validated') {
            return back()->with('error', 'Seules les publicités validées peuvent être activées.');
        }

        $advertisement->update(['status' => 'active']);

        return back()->with('success', 'Publicité activée avec succès.');
    }

    /**
     * Désactiver une publicité
     */
    public function deactivate(Advertisement $advertisement)
    {
        $advertisement->update(['status' => 'expired']);

        return back()->with('success', 'Publicité désactivée avec succès.');
    }

    /**
     * Supprimer une publicité et tous ses fichiers
     */
    public function destroy(Advertisement $advertisement)
    {
        $result = $this->deletionService->delete($advertisement);

        if (!$result['success']) {
            return redirect()->back()
                ->with('error', $result['message']);
        }

        return redirect()->route('gestionnaire.advertisements.index')
            ->with('success', $result['message']);
    }
}
