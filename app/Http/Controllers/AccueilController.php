<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\Advertisement;
use App\Helpers\CategoryCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccueilController extends Controller
{
    /**
     * Afficher la page d'accueil avec statistiques réelles
     */
    public function index()
    {
        // Total des publications actives
        $totalPublications = Publication::active()->count();

        // Publications récentes (6 dernières)
        $publicationsRecentes = Publication::active()
            ->with(['user', 'category', 'subcategory'])
            ->latest('published_at')
            ->limit(6)
            ->get();

        // Nombre de vendeurs actifs (ayant au moins une publication validée)
        $totalVendeurs = Publication::where('status', 'validated')
            ->distinct('user_id')
            ->count('user_id');

        // Publicités actives pour le slider
        $advertisements = Advertisement::active()
            ->with('user')
            ->orderBy('starts_at', 'desc')
            ->get();

        // Catégories depuis le cache (optimisé)
        $categories = CategoryCache::all()
            ->map(function($category) {
                // Compter les publications actives pour cette catégorie
                $count = Publication::active()
                    ->where('category_id', $category->id)
                    ->count();
                
                $category->count = $count;
                $category->slug = $category->slug; // Garder pour compatibilité
                
                // Description basée sur les sous-catégories
                if ($category->subcategories->count() > 0) {
                    $firstSubs = $category->subcategories->take(2)->pluck('name');
                    $category->description = $firstSubs->implode(', ');
                } else {
                    $category->description = $category->name;
                }
                
                return $category;
            });

        return view('accueil', compact(
            'categories',
            'totalPublications',
            'totalVendeurs',
            'publicationsRecentes',
            'advertisements'
        ));
    }
}
