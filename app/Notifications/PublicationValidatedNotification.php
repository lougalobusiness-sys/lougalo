<?php

namespace App\Notifications;

use App\Models\Publication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PublicationValidatedNotification extends Notification
{
    use Queueable;

    private $publication;

    public function __construct(Publication $publication)
    {
        $this->publication = $publication;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('✅ Votre annonce a été validée sur LougaLo !')
            ->greeting("Bonjour {$notifiable->name},")
            ->line("🎉 **Bonne nouvelle !** Votre annonce **\"{$this->publication->title}\"** a été validée par notre équipe.")
            ->line('**Elle est maintenant visible par tous les acheteurs sur LougaLo.**')
            ->line('')
            ->line('**📊 Statistiques de votre annonce :**')
            ->line("📍 Catégorie : {$this->publication->category->name}")
            ->line("💰 Prix : " . number_format($this->publication->price, 0, ',', ' ') . " FCFA")
            ->line("📅 Publiée le : " . $this->publication->created_at->format('d/m/Y à H:i'))
            ->line('')
            ->action('👀 Voir mon annonce', url('/publications/' . $this->publication->id))
            ->line('**💡 Conseils pour augmenter vos chances de vente :**')
            ->line('✅ Ajoutez des photos de qualité')
            ->line('✅ Répondez rapidement aux messages des acheteurs')
            ->line('✅ Mettez à jour votre annonce régulièrement')
            ->line('✅ Partagez votre annonce sur les réseaux sociaux')
            ->line('')
            ->line('**📞 Besoin d\'aide ?**')
            ->line('Contactez-nous : support@lougalo.sn ou +221 XX XXX XX XX')
            ->salutation('Bonne vente ! 🌾 L\'équipe LougaLo');
    }

    public function toArray($notifiable)
    {
        return [
            'publication_id' => $this->publication->id,
            'publication_title' => $this->publication->title,
        ];
    }
}
