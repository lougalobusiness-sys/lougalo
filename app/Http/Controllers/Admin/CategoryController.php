<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use App\Helpers\CategoryHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Liste des catégories avec statistiques
     */
    public function index()
    {
        $categories = Category::withCount(['subcategories', 'publications'])
            ->ordered()
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Formulaire de création d'une catégorie
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Enregistrement d'une nouvelle catégorie
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'icon' => 'nullable|string|max:50',
            'emoji' => 'nullable|string|max:10',
            'color' => 'nullable|string|max:20',
            'badge_color' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        // Auto-génération du slug
        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');
        
        Category::create($validated);

        // Vider le cache
        CategoryHelper::clearCache();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Catégorie créée avec succès !');
    }

    /**
     * Affichage d'une catégorie
     */
    public function show(Category $category)
    {
        $category->load(['subcategories' => function ($query) {
            $query->withCount('publications')->ordered();
        }]);

        return view('admin.categories.show', compact('category'));
    }

    /**
     * Formulaire d'édition d'une catégorie
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Mise à jour d'une catégorie
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'icon' => 'nullable|string|max:50',
            'emoji' => 'nullable|string|max:10',
            'color' => 'nullable|string|max:20',
            'badge_color' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');
        
        $category->update($validated);

        // Vider le cache
        CategoryHelper::clearCache();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Catégorie mise à jour avec succès !');
    }

    /**
     * Activer/Désactiver une catégorie
     */
    public function toggleStatus(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);

        $status = $category->is_active ? 'activée' : 'désactivée';
        
        // Vider le cache
        CategoryHelper::clearCache();

        return redirect()
            ->back()
            ->with('success', "Catégorie {$status} avec succès !");
    }

    /**
     * Suppression d'une catégorie
     */
    public function destroy(Category $category)
    {
        // Vérifier si des publications utilisent cette catégorie
        $publicationsCount = $category->publications()->count();
        
        if ($publicationsCount > 0) {
            return redirect()
                ->back()
                ->with('error', "Impossible de supprimer : {$publicationsCount} publication(s) utilisent cette catégorie.");
        }

        $categoryName = $category->name;
        $category->delete();

        // Vider le cache
        CategoryHelper::clearCache();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Catégorie \"{$categoryName}\" supprimée avec succès !");
    }

    /**
     * Affichage des sous-catégories d'une catégorie
     */
    public function showSubcategories(Category $category)
    {
        $subcategories = $category->subcategories()
            ->withCount('publications')
            ->ordered()
            ->get();

        return view('admin.categories.subcategories', compact('category', 'subcategories'));
    }

    /**
     * Création d'une sous-catégorie
     */
    public function storeSubcategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['category_id'] = $category->id;
        $validated['is_active'] = $request->has('is_active');
        
        Subcategory::create($validated);

        // Vider le cache
        CategoryHelper::clearCache();

        return redirect()
            ->route('admin.categories.subcategories', $category)
            ->with('success', 'Sous-catégorie créée avec succès !');
    }

    /**
     * Mise à jour d'une sous-catégorie
     */
    public function updateSubcategory(Request $request, Subcategory $subcategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');
        
        $subcategory->update($validated);

        // Vider le cache
        CategoryHelper::clearCache();

        return redirect()
            ->back()
            ->with('success', 'Sous-catégorie mise à jour avec succès !');
    }

    /**
     * Suppression d'une sous-catégorie
     */
    public function destroySubcategory(Subcategory $subcategory)
    {
        // Vérifier si des publications utilisent cette sous-catégorie
        $publicationsCount = $subcategory->publications()->count();
        
        if ($publicationsCount > 0) {
            return redirect()
                ->back()
                ->with('error', "Impossible de supprimer : {$publicationsCount} publication(s) utilisent cette sous-catégorie.");
        }

        $subcategoryName = $subcategory->name;
        $categoryId = $subcategory->category_id;
        $subcategory->delete();

        // Vider le cache
        CategoryHelper::clearCache();

        return redirect()
            ->route('admin.categories.subcategories', $categoryId)
            ->with('success', "Sous-catégorie \"{$subcategoryName}\" supprimée avec succès !");
    }

    /**
     * API AJAX : Récupérer les sous-catégories actives d'une catégorie
     */
    public function getSubcategories(Category $category)
    {
        $subcategories = $category->activeSubcategories()
            ->ordered()
            ->get(['id', 'name', 'slug']);

        return response()->json($subcategories);
    }
}
