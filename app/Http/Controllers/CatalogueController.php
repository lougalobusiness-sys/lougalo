<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Helpers\CategoryCache;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    /**
     * Afficher la liste des publications actives (catalogue public)
     */
    public function index(Request $request)
    {
        $query = Publication::active()
            ->with(['user', 'category', 'subcategory'])
            ->latest('published_at');

        // Filtre par catégorie
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filtre par sous-catégorie
        if ($request->filled('subcategory')) {
            $query->where('subcategory_id', $request->subcategory);
        }

        // Filtre par localisation
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Filtre par prix
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Filtre par état
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // Recherche dans titre et description
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Tri
        $sortBy = $request->get('sort_by', 'recent');
        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('views_count', 'desc');
                break;
            case 'recent':
            default:
                $query->latest('published_at');
                break;
        }

        $publications = $query->paginate(20)->withQueryString();

        // Catégories depuis le cache (au lieu de requête SQL)
        $categories = CategoryCache::all();

        $locations = Publication::active()
            ->select('location')
            ->distinct()
            ->pluck('location');

        return view('catalogue', compact('publications', 'categories', 'locations'));
    }

    /**
     * Afficher les détails d'une publication
     */
    public function show($id)
    {
        $publication = Publication::with(['user', 'category', 'subcategory'])->findOrFail($id);

        // Vérifier que la publication est active (validée et non expirée)
        if ($publication->status !== 'validated') {
            abort(404, 'Publication non disponible');
        }

        if ($publication->expires_at && $publication->expires_at < now()) {
            abort(404, 'Publication expirée');
        }

        // Incrémenter le compteur de vues
        $publication->incrementViews();

        // Publications similaires (même catégorie, même localisation, actives)
        $similaires = Publication::active()
            ->with(['category', 'subcategory'])
            ->where('id', '!=', $publication->id)
            ->where(function($q) use ($publication) {
                $q->where('category_id', $publication->category_id)
                  ->orWhere('location', $publication->location);
            })
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('annonce', compact('publication', 'similaires'));
    }

    /**
     * Recherche rapide AJAX
     */
    public function search(Request $request)
    {
        $search = $request->get('q', '');
        
        if (strlen($search) < 2) {
            return response()->json([]);
        }

        $results = Publication::active()
            ->with('category')
            ->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            })
            ->select('id', 'title', 'category_id', 'price', 'images')
            ->limit(10)
            ->get()
            ->map(function($pub) {
                return [
                    'id' => $pub->id,
                    'title' => $pub->title,
                    'category' => $pub->category?->name ?? 'Non catégorisé',
                    'price' => $pub->price,
                    'image' => $pub->images[0] ?? null,
                    'url' => route('catalogue.show', $pub->id)
                ];
            });

        return response()->json($results);
    }
}
