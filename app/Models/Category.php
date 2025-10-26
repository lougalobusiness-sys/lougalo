<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'emoji',
        'color',
        'badge_color',
        'description',
        'order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];

    /**
     * Relation : Une catégorie a plusieurs sous-catégories
     */
    public function subcategories(): HasMany
    {
        return $this->hasMany(Subcategory::class)->orderBy('order');
    }

    /**
     * Relation : Sous-catégories actives uniquement
     */
    public function activeSubcategories(): HasMany
    {
        return $this->hasMany(Subcategory::class)
            ->where('is_active', true)
            ->orderBy('order');
    }

    /**
     * Relation : Publications utilisant cette catégorie
     */
    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }

    /**
     * Auto-génération du slug à la création
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::updating(function ($category) {
            if ($category->isDirty('name') && empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    /**
     * Scope : Catégories actives
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope : Catégories ordonnées
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Accessor : Nombre de publications
     */
    public function getPublicationsCountAttribute()
    {
        return $this->publications()->count();
    }

    /**
     * Accessor : Badge HTML pour l'affichage
     */
    public function getBadgeHtmlAttribute()
    {
        $colorClass = match($this->badge_color) {
            'green' => 'bg-green-100 text-green-800',
            'blue' => 'bg-blue-100 text-blue-800',
            'red' => 'bg-red-100 text-red-800',
            'yellow' => 'bg-yellow-100 text-yellow-800',
            'purple' => 'bg-purple-100 text-purple-800',
            'orange' => 'bg-orange-100 text-orange-800',
            'gray' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800'
        };

        return "<span class='px-2 py-1 text-xs rounded {$colorClass}'>{$this->name}</span>";
    }
}
