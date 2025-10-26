<?php

namespace App\Services;

use App\Models\Advertisement;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

/**
 * Service de suppression de publicités (Advertisements)
 * Gère la suppression complète : images, slides, et données
 */
class AdvertisementDeletionService
{
    /**
     * Supprimer complètement une publicité
     * 
     * @param Advertisement $advertisement
     * @return array ['success' => bool, 'message' => string]
     */
    public function delete(Advertisement $advertisement): array
    {
        DB::beginTransaction();
        
        try {
            $advertisementTitle = $advertisement->title;
            $advertisementId = $advertisement->id;
            
            // 📝 Log de début
            Log::info("Début suppression advertisement #{$advertisementId}: {$advertisementTitle}");
            
            // 1️⃣ SUPPRIMER TOUTES LES IMAGES DU STOCKAGE
            $deletedFiles = $this->deleteAllFiles($advertisement);
            Log::info("Fichiers supprimés: {$deletedFiles}");
            
            // 2️⃣ SUPPRIMER L'ADVERTISEMENT DE LA BDD
            $advertisement->delete();
            
            DB::commit();
            
            Log::info("✅ Advertisement #{$advertisementId} supprimée avec succès");
            
            return [
                'success' => true,
                'message' => "Publicité \"{$advertisementTitle}\" supprimée définitivement !",
                'details' => [
                    'files_deleted' => $deletedFiles,
                ]
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error("❌ Erreur suppression advertisement: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Erreur lors de la suppression : ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Supprimer tous les fichiers de la publicité
     * 
     * @param Advertisement $advertisement
     * @return int Nombre de fichiers supprimés
     */
    private function deleteAllFiles(Advertisement $advertisement): int
    {
        $deletedCount = 0;
        
        // Liste des champs contenant des chemins de fichiers
        $fileFields = [
            'logo_path',
            'cover_image_path',
            'payment_proof_path',
            'generated_slide_path', // ⭐ C'est le plus important pour advertisements/slides
        ];
        
        // Supprimer les fichiers individuels
        foreach ($fileFields as $field) {
            if ($advertisement->$field) {
                try {
                    if (Storage::disk('public')->exists($advertisement->$field)) {
                        Storage::disk('public')->delete($advertisement->$field);
                        $deletedCount++;
                        Log::info("Fichier supprimé ({$field}): {$advertisement->$field}");
                    } else {
                        Log::warning("Fichier introuvable ({$field}): {$advertisement->$field}");
                    }
                } catch (\Exception $e) {
                    Log::warning("Impossible de supprimer {$field}: " . $e->getMessage());
                }
            }
        }
        
        // Supprimer les images décoratives (tableau JSON)
        if ($advertisement->decorative_images && is_array($advertisement->decorative_images)) {
            foreach ($advertisement->decorative_images as $imagePath) {
                try {
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                        $deletedCount++;
                        Log::info("Image décorative supprimée: {$imagePath}");
                    }
                } catch (\Exception $e) {
                    Log::warning("Impossible de supprimer l'image décorative {$imagePath}: " . $e->getMessage());
                }
            }
        }
        
        return $deletedCount;
    }
    
    /**
     * Supprimer plusieurs publicités
     * 
     * @param array $advertisementIds
     * @return array ['success' => int, 'failed' => int, 'details' => array]
     */
    public function deleteMultiple(array $advertisementIds): array
    {
        $results = [
            'success' => 0,
            'failed' => 0,
            'details' => []
        ];
        
        foreach ($advertisementIds as $id) {
            $advertisement = Advertisement::find($id);
            
            if (!$advertisement) {
                $results['failed']++;
                $results['details'][] = "Advertisement #{$id} introuvable";
                continue;
            }
            
            $result = $this->delete($advertisement);
            
            if ($result['success']) {
                $results['success']++;
            } else {
                $results['failed']++;
            }
            
            $results['details'][] = $result['message'];
        }
        
        return $results;
    }
}
