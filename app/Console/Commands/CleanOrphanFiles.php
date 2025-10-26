<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Advertisement;

class CleanOrphanFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'advertisements:clean-orphans {--force : Supprime les fichiers sans confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoie les fichiers orphelins dans le dossier advertisements (fichiers non liés à des publicités actives)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Scan des fichiers orphelins...');
        $this->newLine();

        // Récupérer tous les fichiers utilisés par les publicités actives
        $usedFiles = [];
        $ads = Advertisement::all();

        foreach ($ads as $ad) {
            if ($ad->logo_path) $usedFiles[] = $ad->logo_path;
            if ($ad->cover_image_path) $usedFiles[] = $ad->cover_image_path;
            if ($ad->payment_proof_path) $usedFiles[] = $ad->payment_proof_path;
            if ($ad->generated_slide_path) $usedFiles[] = $ad->generated_slide_path;
            
            if ($ad->decorative_images && is_array($ad->decorative_images)) {
                foreach ($ad->decorative_images as $img) {
                    $usedFiles[] = $img;
                }
            }
        }

        $this->info("📊 Publicités actives: " . $ads->count());
        $this->info("📎 Fichiers utilisés: " . count($usedFiles));
        $this->newLine();

        // Scanner tous les fichiers dans advertisements/
        $allFiles = [];
        $directories = ['logos', 'covers', 'payments', 'decorative', 'slides'];

        foreach ($directories as $dir) {
            $path = "advertisements/$dir";
            if (Storage::disk('public')->exists($path)) {
                $files = Storage::disk('public')->files($path);
                foreach ($files as $file) {
                    $allFiles[] = $file;
                }
            }
        }

        $this->info("💾 Fichiers sur le disque: " . count($allFiles));
        $this->newLine();

        // Trouver les orphelins
        $orphans = array_diff($allFiles, $usedFiles);

        if (count($orphans) === 0) {
            $this->info('✅ Aucun fichier orphelin trouvé !');
            return 0;
        }

        $this->warn("⚠️  " . count($orphans) . " fichier(s) orphelin(s) trouvé(s):");
        $this->newLine();

        // Calculer la taille totale
        $totalSize = 0;
        foreach ($orphans as $orphan) {
            $size = Storage::disk('public')->size($orphan);
            $totalSize += $size;
            $sizeKb = round($size / 1024, 2);
            $this->line("  📄 $orphan ($sizeKb KB)");
        }

        $totalSizeMb = round($totalSize / 1024 / 1024, 2);
        $this->newLine();
        $this->info("💽 Espace total à libérer: $totalSizeMb MB");
        $this->newLine();

        // Demander confirmation (sauf si --force)
        if (!$this->option('force')) {
            if (!$this->confirm('Voulez-vous supprimer ces fichiers ?', false)) {
                $this->info('❌ Opération annulée.');
                return 0;
            }
        }

        // Supprimer les fichiers orphelins
        $deleted = 0;
        $errors = 0;

        $this->info('🗑️  Suppression en cours...');
        $bar = $this->output->createProgressBar(count($orphans));

        foreach ($orphans as $orphan) {
            try {
                if (Storage::disk('public')->delete($orphan)) {
                    $deleted++;
                } else {
                    $errors++;
                }
            } catch (\Exception $e) {
                $errors++;
                $this->error("  Erreur lors de la suppression de $orphan: " . $e->getMessage());
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        if ($deleted > 0) {
            $this->info("✅ $deleted fichier(s) supprimé(s) avec succès !");
        }
        
        if ($errors > 0) {
            $this->warn("⚠️  $errors erreur(s) rencontrée(s)");
        }

        $this->newLine();
        $this->info("💾 Espace libéré: $totalSizeMb MB");

        return 0;
    }
}
