<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageUploadService
{
    protected $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Upload multiple images for a publication (avec 3 versions optimisées)
     *
     * @param array $images Array of UploadedFile
     * @param int $maxImages Maximum number of images allowed (default: 5)
     * @return array Array of stored image paths avec 3 versions (original, medium, thumb)
     */
    public function uploadMultiple(array $images, int $maxImages = 5): array
    {
        $storedPaths = [];

        // Limit to max images
        $images = array_slice($images, 0, $maxImages);

        foreach ($images as $image) {
            $versions = $this->upload($image);
            if ($versions) {
                $storedPaths[] = $versions;
            }
        }

        return $storedPaths;
    }

    /**
     * Upload a single image (génère 3 versions optimisées en WebP)
     *
     * @param UploadedFile $image
     * @return array|null Array avec 3 versions (original, medium, thumb) ou null
     */
    public function upload(UploadedFile $image): ?array
    {
        try {
            // Generate unique base filename (sans extension)
            $baseFilename = time() . '_' . Str::random(10);

            // Charger l'image originale
            $img = $this->manager->read($image->getPathname());

            // 1. VERSION ORIGINAL (max 1920x1080, WebP 85% qualité)
            $originalImg = clone $img;
            $originalImg->scale(width: 1920); // Limite largeur max
            $originalPath = "publications/images/{$baseFilename}_original.webp";
            Storage::disk('public')->put($originalPath, $originalImg->toWebp(85));

            // 2. VERSION MEDIUM (800px largeur, WebP 85% qualité)
            $mediumImg = clone $img;
            $mediumImg->scale(width: 800);
            $mediumPath = "publications/images/{$baseFilename}_medium.webp";
            Storage::disk('public')->put($mediumPath, $mediumImg->toWebp(85));

            // 3. VERSION THUMBNAIL (300x300 carré, WebP 80% qualité)
            $thumbImg = clone $img;
            $thumbImg->cover(300, 300); // Crop carré centré
            $thumbPath = "publications/images/{$baseFilename}_thumb.webp";
            Storage::disk('public')->put($thumbPath, $thumbImg->toWebp(80));

            return [
                'original' => $originalPath,
                'medium' => $mediumPath,
                'thumb' => $thumbPath,
            ];

        } catch (\Exception $e) {
            Log::error('Image upload failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Delete a single image
     *
     * @param string $path Image path (e.g., 'publications/images/123456_abc.jpg')
     * @return bool Success status
     */
    public function delete(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }

    /**
     * Delete multiple images
     *
     * @param array $paths Array of image paths
     * @return int Number of successfully deleted images
     */
    public function deleteMultiple(array $paths): int
    {
        $deletedCount = 0;

        foreach ($paths as $path) {
            if ($this->delete($path)) {
                $deletedCount++;
            }
        }

        return $deletedCount;
    }

    /**
     * Get public URL for an image
     *
     * @param string $path Image path
     * @return string Public URL
     */
    public function getUrl(string $path): string
    {
        return Storage::disk('public')->url($path);
    }

    /**
     * Validate images
     *
     * @return array Laravel validation rules
     */
    public static function getValidationRules(): array
    {
        return [
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120', // 5MB = 5120 KB
        ];
    }

    /**
     * Get validation messages
     *
     * @return array Custom validation messages
     */
    public static function getValidationMessages(): array
    {
        return [
            'images.max' => 'Vous ne pouvez télécharger que 5 images maximum.',
            'images.*.image' => 'Le fichier doit être une image.',
            'images.*.mimes' => 'Les images doivent être au format JPG, JPEG, PNG ou WebP.',
            'images.*.max' => 'Chaque image ne doit pas dépasser 5 MB.',
        ];
    }
}
