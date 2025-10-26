<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Advertisement;
use App\Models\Publication;

class CleanOrphanAdvertisementFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'files:clean-orphans 
                            {--dry-run : Afficher les fichiers à supprimer sans les supprimer}
                            {--force : Supprimer sans confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoyer les fichiers orphelins (images sans publication/advertisement associée)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $force = $this->option('force');

        $this->info('🔍 Recherche des fichiers orphelins...');
        $this->newLine();

        // 1️⃣ Nettoyer les slides d'advertisements
        $this->info('📊 PUBLICITÉS (ADVERTISEMENTS)');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $orphanedSlides = $this->findOrphanedAdvertisementSlides();
        $this->displayAndCleanFiles(
            'advertisements/slides',
            $orphanedSlides,
            $dryRun,
            $force
        );

        $this->newLine();

        // 2️⃣ Nettoyer les logos d'advertisements
        $this->info('🎨 LOGOS DE PUBLICITÉS');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $orphanedLogos = $this->findOrphanedAdvertisementLogos();
        $this->displayAndCleanFiles(
            'advertisements/logos',
            $orphanedLogos,
            $dryRun,
            $force
        );

        $this->newLine();

        // 3️⃣ Nettoyer les images de publications
        $this->info('📷 IMAGES DE PUBLICATIONS');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $orphanedPublicationImages = $this->findOrphanedPublicationImages();
        $this->displayAndCleanFiles(
            'publications/images',
            $orphanedPublicationImages,
            $dryRun,
            $force
        );

        $this->newLine();
        $this->info('✅ Nettoyage terminé !');

        return Command::SUCCESS;
    }

    /**
     * Trouver les slides orphelins
     */
    private function findOrphanedAdvertisementSlides(): array
    {
        $orphaned = [];

        // Récupérer tous les fichiers dans advertisements/slides
        $allSlides = Storage::disk('public')->files('advertisements/slides');

        // Récupérer les slides utilisés dans la BDD
        $usedSlides = Advertisement::whereNotNull('generated_slide_path')
            ->pluck('generated_slide_path')
            ->toArray();

        // Trouver les orphelins
        foreach ($allSlides as $slide) {
            if (!in_array($slide, $usedSlides)) {
                $orphaned[] = $slide;
            }
        }

        return $orphaned;
    }

    /**
     * Trouver les logos orphelins
     */
    private function findOrphanedAdvertisementLogos(): array
    {
        $orphaned = [];

        // Récupérer tous les fichiers dans advertisements/logos
        if (!Storage::disk('public')->exists('advertisements/logos')) {
            return [];
        }

        $allLogos = Storage::disk('public')->files('advertisements/logos');

        // Récupérer les logos utilisés
        $usedLogos = Advertisement::whereNotNull('logo_path')
            ->pluck('logo_path')
            ->toArray();

        // Trouver les orphelins
        foreach ($allLogos as $logo) {
            if (!in_array($logo, $usedLogos)) {
                $orphaned[] = $logo;
            }
        }

        return $orphaned;
    }

    /**
     * Trouver les images de publications orphelines
     */
    private function findOrphanedPublicationImages(): array
    {
        $orphaned = [];

        // Récupérer tous les fichiers dans publications/images
        if (!Storage::disk('public')->exists('publications/images')) {
            return [];
        }

        $allImages = Storage::disk('public')->files('publications/images');

        // Récupérer toutes les images utilisées
        $usedImages = [];
        $publications = Publication::whereNotNull('images')->get();

        foreach ($publications as $publication) {
            $images = is_string($publication->images)
                ? json_decode($publication->images, true)
                : $publication->images;

            if (is_array($images)) {
                $usedImages = array_merge($usedImages, $images);
            }
        }

        // Trouver les orphelins
        foreach ($allImages as $image) {
            if (!in_array($image, $usedImages)) {
                $orphaned[] = $image;
            }
        }

        return $orphaned;
    }

    /**
     * Afficher et nettoyer les fichiers
     */
    private function displayAndCleanFiles(
        string $directory,
        array $files,
        bool $dryRun,
        bool $force
    ): void {
        if (empty($files)) {
            $this->info("✅ Aucun fichier orphelin trouvé dans {$directory}");
            return;
        }

        $count = count($files);
        $totalSize = 0;

        // Calculer la taille totale
        foreach ($files as $file) {
            $totalSize += Storage::disk('public')->size($file);
        }

        $this->warn("⚠️  {$count} fichier(s) orphelin(s) trouvé(s) ({$this->formatBytes($totalSize)})");

        // Afficher les fichiers
        if ($this->output->isVerbose() || $count <= 10) {
            foreach ($files as $file) {
                $size = Storage::disk('public')->size($file);
                $this->line("  - {$file} ({$this->formatBytes($size)})");
            }
        } else {
            $this->line("  Utilisez -v pour voir la liste complète");
        }

        // Mode dry-run
        if ($dryRun) {
            $this->line("  [DRY RUN] Ces fichiers seraient supprimés");
            return;
        }

        // Confirmation
        if (!$force && !$this->confirm("Voulez-vous supprimer ces {$count} fichier(s) ?", false)) {
            $this->info("❌ Suppression annulée pour {$directory}");
            return;
        }

        // Supprimer les fichiers
        $deleted = 0;
        foreach ($files as $file) {
            try {
                Storage::disk('public')->delete($file);
                $deleted++;
            } catch (\Exception $e) {
                $this->error("  ❌ Erreur lors de la suppression de {$file}: {$e->getMessage()}");
            }
        }

        $this->info("  ✅ {$deleted}/{$count} fichier(s) supprimé(s) avec succès !");
    }

    /**
     * Formater les octets en taille lisible
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }
}
