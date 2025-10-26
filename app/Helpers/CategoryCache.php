<?php

namespace App\Helpers;

use App\Models\Category;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CategoryCache
{
    /**
     * Durée du cache en secondes (1 heure)
     */
    const CACHE_TTL = 3600;

    /**
     * Clé du cache pour toutes les catégories
     */
    const CACHE_KEY = 'categories.all';

    /**
     * Récupérer toutes les catégories actives avec cache
     *
     * @return Collection
     */
    public static function all(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Category::with('subcategories')
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        });
    }

    /**
     * Récupérer une catégorie par ID avec cache
     *
     * @param int $id
     * @return Category|null
     */
    public static function find(int $id): ?Category
    {
        $categories = self::all();
        return $categories->firstWhere('id', $id);
    }

    /**
     * Vider le cache des catégories (à appeler après modification)
     *
     * @return void
     */
    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Rafraîchir le cache (vider puis recharger)
     *
     * @return Collection
     */
    public static function refresh(): Collection
    {
        self::flush();
        return self::all();
    }
}
