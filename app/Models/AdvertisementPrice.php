<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdvertisementPrice extends Model
{
    protected $fillable = [
        'duration_days',
        'price',
        'is_active',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Scope pour les prix actifs uniquement
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('duration_days');
    }

    /**
     * Formater le prix
     */
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, ',', ' ') . ' FCFA';
    }

    /**
     * Obtenir la description de la durée
     */
    public function getDurationLabelAttribute()
    {
        if ($this->duration_days == 1) {
            return '1 jour';
        }
        return $this->duration_days . ' jours';
    }
}
