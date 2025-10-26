<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Vérifier les publications expirées tous les jours à minuit
Schedule::command('publications:check-expired')
    ->daily()
    ->at('00:00')
    ->timezone('Africa/Dakar')
    ->withoutOverlapping()
    ->onSuccess(function () {
        \Illuminate\Support\Facades\Log::info('Publications expirées vérifiées avec succès');
    })
    ->onFailure(function () {
        \Illuminate\Support\Facades\Log::error('Erreur lors de la vérification des publications expirées');
    });

// Envoyer notifications d'expiration (7 jours avant) tous les jours à 9h00
Schedule::command('publications:notify-expiring')
    ->dailyAt('09:00')
    ->timezone('Africa/Dakar')
    ->withoutOverlapping()
    ->onSuccess(function () {
        \Illuminate\Support\Facades\Log::info('Notifications d\'expiration envoyées avec succès');
    })
    ->onFailure(function () {
        \Illuminate\Support\Facades\Log::error('Erreur lors de l\'envoi des notifications d\'expiration');
    });

// Nettoyer les fichiers orphelins toutes les semaines le dimanche à 2h00
Schedule::command('files:clean-orphans --force')
    ->weeklyOn(0, '02:00') // Dimanche à 2h du matin
    ->timezone('Africa/Dakar')
    ->withoutOverlapping()
    ->onSuccess(function () {
        \Illuminate\Support\Facades\Log::info('Fichiers orphelins nettoyés avec succès');
    })
    ->onFailure(function () {
        \Illuminate\Support\Facades\Log::error('Erreur lors du nettoyage des fichiers orphelins');
    });
