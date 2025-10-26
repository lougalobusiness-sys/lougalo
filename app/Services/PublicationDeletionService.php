<?php

namespace App\Services;

use App\Models\Publication;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

/**
 * Service de suppression de publications
 * Gère la suppression complète : images, paiements, et données
 */
class PublicationDeletionService
{
    /**
     * Supprimer complètement une publication
     * 
     * @param Publication $publication
     * @return array ['success' => bool, 'message' => string]
     */
    public function delete(Publication $publication): array
    {
        DB::beginTransaction();
        
        try {
            $publicationTitle = $publication->title;
            $publicationId = $publication->id;
            
            // 📝 Log de début
            Log::info("Début suppression publication #{$publicationId}: {$publicationTitle}");
            
            // 1️⃣ SUPPRIMER LES IMAGES DU STOCKAGE
            $deletedImages = $this->deleteImages($publication);
            Log::info("Images supprimées: {$deletedImages}");
            
            // 2️⃣ SUPPRIMER LES PAIEMENTS ASSOCIÉS
            $deletedPayments = $this->deletePayments($publication);
            Log::info("Paiements supprimés: {$deletedPayments}");
            
            // 3️⃣ SUPPRIMER LA PUBLICATION (DÉFINITIVEMENT)
            // Si soft delete actif, utiliser forceDelete() pour suppression définitive
            if (method_exists($publication, 'forceDelete')) {
                $publication->forceDelete();
            } else {
                $publication->delete();
            }
            
            DB::commit();
            
            Log::info("✅ Publication #{$publicationId} supprimée avec succès");
            
            return [
                'success' => true,
                'message' => "Publication \"{$publicationTitle}\" supprimée définitivement !",
                'details' => [
                    'images_deleted' => $deletedImages,
                    'payments_deleted' => $deletedPayments,
                ]
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error("❌ Erreur suppression publication: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Erreur lors de la suppression : ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Supprimer les images de la publication du stockage
     * 
     * @param Publication $publication
     * @return int Nombre d'images supprimées
     */
    private function deleteImages(Publication $publication): int
    {
        $deletedCount = 0;
        
        if (!$publication->images) {
            return 0;
        }
        
        // Décoder les images (peuvent être JSON ou array)
        $images = is_string($publication->images) 
            ? json_decode($publication->images, true) 
            : $publication->images;
        
        if (!is_array($images) || empty($images)) {
            return 0;
        }
        
        foreach ($images as $imagePath) {
            try {
                // Supprimer du stockage public
                if (Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                    $deletedCount++;
                    Log::info("Image supprimée: {$imagePath}");
                }
            } catch (\Exception $e) {
                Log::warning("Impossible de supprimer l'image {$imagePath}: " . $e->getMessage());
            }
        }
        
        return $deletedCount;
    }
    
    /**
     * Supprimer les paiements associés à la publication
     * 
     * @param Publication $publication
     * @return int Nombre de paiements supprimés
     */
    private function deletePayments(Publication $publication): int
    {
        $payments = $publication->payments;
        
        if ($payments->isEmpty()) {
            return 0;
        }
        
        $count = 0;
        
        foreach ($payments as $payment) {
            try {
                // Supprimer l'image de preuve de paiement si elle existe
                if ($payment->proof_image && Storage::disk('public')->exists($payment->proof_image)) {
                    Storage::disk('public')->delete($payment->proof_image);
                    Log::info("Preuve de paiement supprimée: {$payment->proof_image}");
                }
                
                // Supprimer le paiement définitivement
                if (method_exists($payment, 'forceDelete')) {
                    $payment->forceDelete();
                } else {
                    $payment->delete();
                }
                
                $count++;
                
            } catch (\Exception $e) {
                Log::warning("Erreur suppression paiement #{$payment->id}: " . $e->getMessage());
            }
        }
        
        return $count;
    }
    
    /**
     * Supprimer plusieurs publications
     * 
     * @param array $publicationIds
     * @return array ['success' => int, 'failed' => int, 'details' => array]
     */
    public function deleteMultiple(array $publicationIds): array
    {
        $results = [
            'success' => 0,
            'failed' => 0,
            'details' => []
        ];
        
        foreach ($publicationIds as $id) {
            $publication = Publication::find($id);
            
            if (!$publication) {
                $results['failed']++;
                $results['details'][] = "Publication #{$id} introuvable";
                continue;
            }
            
            $result = $this->delete($publication);
            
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
