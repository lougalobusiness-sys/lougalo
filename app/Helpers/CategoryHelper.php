<?php

namespace App\Helpers;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Facades\Cache;

class CategoryHelper
{
    /**
     * Obtenir toutes les catégories actives (depuis la BDD avec cache)
     */
    public static function getAllCategories()
    {
        return Cache::remember('categories_all', 3600, function () {
            return Category::active()
                ->with('activeSubcategories')
                ->ordered()
                ->get();
        });
    }

    /**
     * Obtenir une catégorie spécifique par slug
     */
    public static function getCategory($slug)
    {
        return Cache::remember("category_{$slug}", 3600, function () use ($slug) {
            return Category::where('slug', $slug)
                ->where('is_active', true)
                ->with('activeSubcategories')
                ->first();
        });
    }

    /**
     * Obtenir les sous-catégories actives d'une catégorie
     */
    public static function getSubcategories($categorySlug)
    {
        $category = self::getCategory($categorySlug);
        return $category ? $category->activeSubcategories : collect();
    }

    /**
     * Obtenir le nom d'affichage d'une catégorie
     */
    public static function getCategoryName($slug)
    {
        $category = self::getCategory($slug);
        return $category ? $category->name : 'Catégorie inconnue';
    }

    /**
     * Obtenir le nom d'affichage d'une sous-catégorie
     */
    public static function getSubcategoryName($categorySlug, $subcategorySlug)
    {
        $subcategory = Subcategory::whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug)->where('is_active', true);
            })
            ->where('slug', $subcategorySlug)
            ->where('is_active', true)
            ->first();

        return $subcategory ? $subcategory->name : 'Sous-catégorie inconnue';
    }

    /**
     * Vider le cache des catégories (à appeler après modifications)
     */
    public static function clearCache()
    {
        Cache::forget('categories_all');
        
        // Vider aussi le nouveau cache CategoryCache
        CategoryCache::flush();
        
        // Vider le cache de chaque catégorie
        Category::all()->each(function ($cat) {
            Cache::forget("category_{$cat->slug}");
        });
    }

    /**
     * Obtenir les informations sur une condition
     */
    public static function getConditionInfo($condition)
    {
        $conditions = config('categories.conditions');
        return $conditions[$condition] ?? [
            'label' => ucfirst($condition),
            'badge_class' => 'bg-gray-100 text-gray-700',
            'icon' => 'fa-question',
        ];
    }

    /**
     * Obtenir le label d'une condition
     */
    public static function getConditionLabel($condition)
    {
        $info = self::getConditionInfo($condition);
        return $info['label'];
    }

    /**
     * Obtenir toutes les conditions
     */
    public static function getAllConditions()
    {
        return config('categories.conditions');
    }
}
