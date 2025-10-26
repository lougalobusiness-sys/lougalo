<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category_id',
        'subcategory_id',
        'location',
        'price',
        'price_type',
        'condition',
        'availability',
        'delivery_available',
        'phone',
        'whatsapp',
        'images',
        'status',
        'rejection_reason',
        'is_premium',
        'is_free',
        'views_count',
        'published_at',
        'duration_days',
        'expires_at',
        'brand',
    ];

    protected $casts = [
        'images' => 'array',
        'is_premium' => 'boolean',
        'is_free' => 'boolean',
        'delivery_available' => 'boolean',
        'price' => 'decimal:2',
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeValidated($query)
    {
        return $query->where('status', 'validated');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'validated')
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }

    public static function isFirstPublication($userId)
    {
        return self::where('user_id', $userId)->count() === 0;
    }

    public function incrementViews()
    {
        $this->increment('views_count');
    }

    /**
     * Obtenir les images sous forme de tableau (Accessor)
     * Usage: $publication->images_array
     */
    public function getImagesArrayAttribute()
    {
        if (is_array($this->images)) {
            return $this->images;
        }
        
        if (is_string($this->images)) {
            return json_decode($this->images, true) ?? [];
        }
        
        return [];
    }

    /**
     * Obtenir la première image (Accessor)
     * Usage: $publication->first_image
     */
    public function getFirstImageAttribute()
    {
        $images = $this->images_array;
        return $images[0] ?? null;
    }

    /**
     * Vérifier si la publication a des images (Accessor)
     * Usage: $publication->has_images
     */
    public function getHasImagesAttribute()
    {
        return count($this->images_array) > 0;
    }

    /**
     * Obtenir les images sous forme de tableau (méthode legacy)
     * @deprecated Utiliser $publication->images_array
     */
    public function getImagesArray()
    {
        return $this->images_array;
    }

    /**
     * Obtenir la première image (méthode legacy)
     * @deprecated Utiliser $publication->first_image
     */
    public function getFirstImage()
    {
        return $this->first_image;
    }

    /**
     * Vérifier si la publication a des images (méthode legacy)
     * @deprecated Utiliser $publication->has_images
     */
    public function hasImages()
    {
        return $this->has_images;
    }

    /**
     * Obtenir l'URL de la première image (thumbnail pour catalogue)
     * @return string|null
     */
    public function getFirstImageThumb()
    {
        $firstImage = $this->first_image;
        
        if (!$firstImage) return null;
        
        // Si format moderne (array avec 3 versions)
        if (is_array($firstImage) && isset($firstImage['thumb'])) {
            return $firstImage['thumb'];
        }
        
        // Si ancien format (string simple)
        return $firstImage;
    }

    /**
     * Obtenir l'URL de la première image (medium pour page détail)
     * @return string|null
     */
    public function getFirstImageMedium()
    {
        $firstImage = $this->first_image;
        
        if (!$firstImage) return null;
        
        // Si format moderne (array avec 3 versions)
        if (is_array($firstImage) && isset($firstImage['medium'])) {
            return $firstImage['medium'];
        }
        
        // Si ancien format (string simple)
        return $firstImage;
    }

    /**
     * Obtenir l'URL de la première image (original pour lightbox)
     * @return string|null
     */
    public function getFirstImageOriginal()
    {
        $firstImage = $this->first_image;
        
        if (!$firstImage) return null;
        
        // Si format moderne (array avec 3 versions)
        if (is_array($firstImage) && isset($firstImage['original'])) {
            return $firstImage['original'];
        }
        
        // Si ancien format (string simple)
        return $firstImage;
    }

    /**
     * Obtenir toutes les images d'une version spécifique
     * @param string $version 'thumb', 'medium', ou 'original'
     * @return array
     */
    public function getImagesByVersion(string $version = 'medium'): array
    {
        $images = $this->images_array;
        $result = [];
        
        foreach ($images as $image) {
            if (is_array($image) && isset($image[$version])) {
                $result[] = $image[$version];
            } elseif (is_string($image)) {
                $result[] = $image; // Ancien format
            }
        }
        
        return $result;
    }
}
