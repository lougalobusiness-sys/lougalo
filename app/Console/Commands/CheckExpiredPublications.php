<?php

namespace App\Console\Commands;

use App\Models\Publication;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckExpiredPublications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'publications:check-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vérifie et désactive les publications dont la durée de visibilité a expiré';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Vérification des publications expirées...');

        // Trouver toutes les publications validées qui ont expiré
        $expiredPublications = Publication::where('status', 'validated')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        if ($expiredPublications->isEmpty()) {
            $this->info('✅ Aucune publication expirée trouvée.');
            return Command::SUCCESS;
        }

        $count = $expiredPublications->count();
        $this->warn("⏰ {$count} publication(s) expirée(s) trouvée(s).");

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        foreach ($expiredPublications as $publication) {
            // Mettre à jour le statut
            $publication->update(['status' => 'expired']);

            // Logger l'action
            Log::info("Publication #{$publication->id} expirée", [
                'title' => $publication->title,
                'user_id' => $publication->user_id,
                'expired_at' => $publication->expires_at,
            ]);

            $this->newLine();
            $this->line("  📌 Publication #{$publication->id}: {$publication->title}");
            $this->line("     Expirée le: {$publication->expires_at->format('d/m/Y à H:i')}");

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("✅ {$count} publication(s) marquée(s) comme expirée(s).");

        return Command::SUCCESS;
    }
}
