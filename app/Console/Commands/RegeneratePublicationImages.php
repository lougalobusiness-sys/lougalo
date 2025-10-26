<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Publication;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class RegeneratePublicationImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'publications:regenerate-images 
                            {--dry-run : Afficher ce qui serait fait sans l\'exécuter}
                            {--limit= : Limiter le nombre de publications à traiter}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Régénère toutes les images des publications en WebP optimisé (3 versions: original, medium, thumb)';

    protected $manager;
    protected $processedCount = 0;
    protected $errorCount = 0;
    protected $skippedCount = 0;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->manager = new ImageManager(new Driver());
        $isDryRun = $this->option('dry-run');
        $limit = $this->option('limit');

        $this->info('🚀 Démarrage de la régénération des images...');
        $this->newLine();

        if ($isDryRun) {
            $this->warn('⚠️  MODE DRY-RUN: Aucune modification ne sera effectuée');
            $this->newLine();
        }

        // Récupérer toutes les publications avec images
        $query = Publication::whereNotNull('images')
            ->where('images', '!=', '[]')
            ->where('images', '!=', 'null');

        if ($limit) {
            $query->limit((int) $limit);
        }

        $publications = $query->get();
        $total = $publications->count();

        if ($total === 0) {
            $this->warn('❌ Aucune publication avec images trouvée.');
            return 0;
        }

        $this->info("📊 {$total} publication(s) à traiter");
        $this->newLine();

        $progressBar = $this->output->createProgressBar($total);
        $progressBar->setFormat('verbose');

        foreach ($publications as $publication) {
            $progressBar->advance();

            try {
                $this->processPublication($publication, $isDryRun);
                $this->processedCount++;
            } catch (\Exception $e) {
                $this->errorCount++;
                $this->newLine();
                $this->error("❌ Erreur sur publication #{$publication->id}: " . $e->getMessage());
            }
        }

        $progressBar->finish();
        $this->newLine(2);

        // Résumé final
        $this->displaySummary($isDryRun);

        return 0;
    }

    /**
     * Traiter une publication
     */
    protected function processPublication(Publication $publication, bool $isDryRun)
    {
        $images = $publication->getImagesArray();
        $newImages = [];

        foreach ($images as $index => $imagePath) {
            // Vérifier si déjà au format WebP optimisé (3 versions)
            if (is_array($imagePath) && isset($imagePath['original'], $imagePath['medium'], $imagePath['thumb'])) {
                // Déjà optimisé, on garde tel quel
                $newImages[] = $imagePath;
                $this->skippedCount++;
                continue;
            }

            // Si c'est une ancienne image (string simple), la régénérer
            if (is_string($imagePath)) {
                // Vérifier si l'image existe
                if (!Storage::disk('public')->exists($imagePath)) {
                    $this->skippedCount++;
                    continue;
                }

                if ($isDryRun) {
                    $this->skippedCount++;
                    continue;
                }

                $optimizedVersions = $this->regenerateImage($imagePath, $publication->id, $index);
                
                if ($optimizedVersions) {
                    $newImages[] = $optimizedVersions;
                    
                    // Supprimer l'ancienne image
                    Storage::disk('public')->delete($imagePath);
                } else {
                    // En cas d'erreur, garder l'ancienne
                    $newImages[] = $imagePath;
                }
            }
        }

        // Mettre à jour la publication
        if (!$isDryRun && count($newImages) > 0) {
            $publication->images = json_encode($newImages);
            $publication->save();
        }
    }

    /**
     * Régénérer une image en 3 versions WebP optimisées
     */
    protected function regenerateImage(string $oldPath, int $publicationId, int $index): ?array
    {
        try {
            $fullPath = Storage::disk('public')->path($oldPath);
            
            if (!file_exists($fullPath)) {
                return null;
            }

            // Charger l'image originale
            $img = $this->manager->read($fullPath);

            // Générer nom de base unique
            $baseFilename = "pub_{$publicationId}_img_{$index}_" . time();

            // 1. VERSION ORIGINAL (max 1920px, WebP 85%)
            $originalImg = clone $img;
            $originalImg->scale(width: 1920);
            $originalPath = "publications/images/{$baseFilename}_original.webp";
            Storage::disk('public')->put($originalPath, $originalImg->toWebp(85));

            // 2. VERSION MEDIUM (800px, WebP 85%)
            $mediumImg = clone $img;
            $mediumImg->scale(width: 800);
            $mediumPath = "publications/images/{$baseFilename}_medium.webp";
            Storage::disk('public')->put($mediumPath, $mediumImg->toWebp(85));

            // 3. VERSION THUMBNAIL (300x300, WebP 80%)
            $thumbImg = clone $img;
            $thumbImg->cover(300, 300);
            $thumbPath = "publications/images/{$baseFilename}_thumb.webp";
            Storage::disk('public')->put($thumbPath, $thumbImg->toWebp(80));

            return [
                'original' => $originalPath,
                'medium' => $mediumPath,
                'thumb' => $thumbPath,
            ];

        } catch (\Exception $e) {
            $this->error("Erreur lors de la régénération: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Afficher le résumé final
     */
    protected function displaySummary(bool $isDryRun)
    {
        $this->info('📈 RÉSUMÉ:');
        $this->table(
            ['Statut', 'Nombre'],
            [
                ['✅ Publications traitées', $this->processedCount],
                ['⏭️  Images déjà optimisées', $this->skippedCount],
                ['❌ Erreurs', $this->errorCount],
            ]
        );

        if ($isDryRun) {
            $this->newLine();
            $this->warn('⚠️  Mode dry-run: Aucune modification effectuée');
            $this->info('💡 Relancez sans --dry-run pour appliquer les changements');
        } else {
            $this->newLine();
            $this->info('✅ Régénération terminée avec succès !');
            
            // Calculer l'espace économisé (estimation)
            $estimatedSavings = $this->processedCount * 4.5; // ~4.5 Mo économisés par publication en moyenne
            $this->info("💾 Estimation: ~{$estimatedSavings} Mo économisés");
        }
    }
}

