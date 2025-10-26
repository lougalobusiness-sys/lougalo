<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Advertisement extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'website_url',
        'phone',
        'whatsapp',
        'logo_path',
        'cover_image_path',
        'slide_config',
        'background_type',
        'background_value',
        'icons',
        'badges',
        'decorative_images',
        'layout_style',
        'generated_slide_path',
        'duration_days',
        'price_paid',
        'payment_proof_path',
        'status',
        'rejection_reason',
        'starts_at',
        'ends_at',
        'clicks_count',
        'views_count',
    ];

    protected $casts = [
        'slide_config' => 'array',
        'icons' => 'array',
        'badges' => 'array',
        'decorative_images' => 'array',
        'price_paid' => 'decimal:2',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    /**
     * Relation avec l'utilisateur (vendeur)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope pour les publicités actives
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->orderBy('starts_at', 'desc');
    }

    /**
     * Scope pour les publicités en attente de validation
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending')->orderBy('created_at', 'desc');
    }

    /**
     * Scope pour les publicités validées
     */
    public function scopeValidated($query)
    {
        return $query->where('status', 'validated')->orderBy('starts_at', 'desc');
    }

    /**
     * Vérifier si la publicité est expirée
     */
    public function isExpired()
    {
        return $this->ends_at && $this->ends_at < now();
    }

    /**
     * Vérifier si la publicité est active
     */
    public function isActive()
    {
        return $this->status === 'active' 
            && $this->starts_at <= now() 
            && $this->ends_at >= now();
    }

    /**
     * Obtenir les jours restants
     */
    public function getRemainingDaysAttribute()
    {
        if (!$this->ends_at) {
            return 0;
        }
        return max(0, now()->diffInDays($this->ends_at, false));
    }

    /**
     * Obtenir le pourcentage de progression
     */
    public function getProgressPercentageAttribute()
    {
        if (!$this->starts_at || !$this->ends_at) {
            return 0;
        }
        
        $total = $this->starts_at->diffInDays($this->ends_at);
        $elapsed = $this->starts_at->diffInDays(now());
        
        return min(100, max(0, ($elapsed / $total) * 100));
    }

    /**
     * Incrémenter le compteur de clics
     */
    public function incrementClicks()
    {
        $this->increment('clicks_count');
    }

    /**
     * Incrémenter le compteur de vues
     */
    public function incrementViews()
    {
        $this->increment('views_count');
    }

    /**
     * Obtenir le badge de statut
     */
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => [
                'bg' => '#fef3c7', 
                'color' => '#92400e', 
                'label' => 'En attente', 
                'icon' => 'fa-solid fa-clock'
            ],
            'validated' => [
                'bg' => '#dbeafe', 
                'color' => '#1e40af', 
                'label' => 'Validée', 
                'icon' => 'fa-solid fa-check-circle'
            ],
            'active' => [
                'bg' => '#dcfce7', 
                'color' => '#166534', 
                'label' => 'Active', 
                'icon' => 'fa-solid fa-play-circle'
            ],
            'rejected' => [
                'bg' => '#fee2e2', 
                'color' => '#991b1b', 
                'label' => 'Rejetée', 
                'icon' => 'fa-solid fa-times-circle'
            ],
            'expired' => [
                'bg' => '#f3f4f6', 
                'color' => '#374151', 
                'label' => 'Expirée', 
                'icon' => 'fa-solid fa-calendar-times'
            ],
        ];

        return $badges[$this->status] ?? $badges['pending'];
    }

    /**
     * Marquer comme expirée automatiquement
     */
    public static function markExpired()
    {
        return self::where('status', 'active')
            ->where('ends_at', '<', now())
            ->update(['status' => 'expired']);
    }
}
