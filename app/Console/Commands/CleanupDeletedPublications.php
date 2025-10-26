<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Publication;
use App\Services\PublicationDeletionService;
use Illuminate\Support\Str;

class CleanupDeletedPublications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'publications:cleanup 
                            {--days=30 : Nombre de jours avant suppression définitive}
                            {--force : Supprimer sans confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoyer les publications soft-deleted (définitivement)';

    protected $deletionService;

    public function __construct(PublicationDeletionService $deletionService)
    {
        parent::__construct();
        $this->deletionService = $deletionService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $force = $this->option('force');

        $this->info("🗑️  Recherche des publications supprimées il y a plus de {$days} jours...");

        // Trouver les publications soft-deleted
        $publications = Publication::onlyTrashed()
            ->where('deleted_at', '<=', now()->subDays($days))
            ->get();

        if ($publications->isEmpty()) {
            $this->info('✅ Aucune publication à nettoyer.');
            return Command::SUCCESS;
        }

        $count = $publications->count();
        $this->warn("⚠️  {$count} publication(s) trouvée(s) à supprimer définitivement :");

        // Afficher la liste
        $headers = ['ID', 'Titre', 'Vendeur', 'Supprimée le'];
        $rows = [];

        foreach ($publications as $pub) {
            $rows[] = [
                $pub->id,
                Str::limit($pub->title, 40),
                $pub->user->name ?? 'N/A',
                $pub->deleted_at->format('d/m/Y H:i'),
            ];
        }

        $this->table($headers, $rows);

        // Confirmation
        if (!$force && !$this->confirm('Voulez-vous vraiment supprimer définitivement ces publications ?', false)) {
            $this->info('❌ Opération annulée.');
            return Command::FAILURE;
        }

        // Supprimer définitivement
        $this->info('⏱️  Suppression en cours...');
        $bar = $this->output->createProgressBar($count);
        $bar->start();

        $success = 0;
        $failed = 0;

        foreach ($publications as $publication) {
            $result = $this->deletionService->delete($publication);
            
            if ($result['success']) {
                $success++;
            } else {
                $failed++;
                $this->error("\n❌ Erreur pour publication #{$publication->id}: {$result['message']}");
            }
            
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Résumé
        $this->info("========================================");
        $this->info("📊 RÉSUMÉ");
        $this->info("========================================");
        $this->line("✅ Supprimées avec succès : {$success}");
        $this->line("❌ Échecs : {$failed}");
        $this->info("========================================");

        if ($success > 0) {
            $this->info("🎉 Nettoyage terminé !");
        }

        return Command::SUCCESS;
    }
}
