<?php

namespace App\Console\Commands;

use App\Models\Publication;
use App\Notifications\PublicationExpiringNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendExpirationNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'publications:notify-expiring';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envoie des emails pour les annonces qui expirent dans 7 jours';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Recherche des publications qui expirent dans 7 jours...');

        // Les publications expirent après 30 jours
        // Donc on cherche celles créées il y a 23 jours (30 - 7 = 23)
        $targetDate = Carbon::now()->subDays(23)->startOfDay();
        
        $publications = Publication::where('status', 'active')
            ->whereDate('created_at', '=', $targetDate->toDateString())
            ->with('user', 'category')
            ->get();

        if ($publications->isEmpty()) {
            $this->info('✅ Aucune publication n\'expire dans 7 jours.');
            return 0;
        }

        $this->info("📧 Envoi de {$publications->count()} notifications...");

        $successCount = 0;
        $errorCount = 0;

        foreach ($publications as $publication) {
            try {
                $publication->user->notify(new PublicationExpiringNotification($publication, 7));
                $successCount++;
                $this->line("  ✅ Notification envoyée pour: {$publication->title}");
            } catch (\Exception $e) {
                $errorCount++;
                $this->error("  ❌ Erreur pour: {$publication->title}");
                Log::error("Erreur notification expiration pour publication {$publication->id}: " . $e->getMessage());
            }
        }

        $this->newLine();
        $this->info("📊 Résumé:");
        $this->info("  ✅ Succès: {$successCount}");
        if ($errorCount > 0) {
            $this->error("  ❌ Erreurs: {$errorCount}");
        }
        $this->info("🎉 Terminé !");

        return 0;
    }
}
