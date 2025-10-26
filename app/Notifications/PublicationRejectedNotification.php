<?php

namespace App\Notifications;

use App\Models\Publication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PublicationRejectedNotification extends Notification
{
    use Queueable;

    private $publication;
    private $reason;

    public function __construct(Publication $publication, $reason = null)
    {
        $this->publication = $publication;
        $this->reason = $reason ?? 'Votre annonce ne respecte pas nos conditions d\'utilisation.';
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('❌ Votre annonce a été rejetée sur LougaLo')
            ->greeting("Bonjour {$notifiable->name},")
            ->line("Nous sommes désolés de vous informer que votre annonce **\"{$this->publication->title}\"** n'a pas été validée.")
            ->line('')
            ->line('**📋 Raison du rejet :**')
            ->line("⚠️ {$this->reason}")
            ->line('')
            ->line('**🔄 Que faire maintenant ?**')
            ->line('1️⃣ Modifiez votre annonce pour corriger le problème')
            ->line('2️⃣ Soumettez-la à nouveau pour validation')
            ->line('3️⃣ Notre équipe la vérifiera dans les 24h')
            ->line('')
            ->action('✏️ Modifier mon annonce', url('/publications/' . $this->publication->id . '/edit'))
            ->line('')
            ->line('**📜 Règles à respecter :**')
            ->line('✅ Contenu légal et conforme aux lois sénégalaises')
            ->line('✅ Photos claires et non trompeuses')
            ->line('✅ Description précise et honnête')
            ->line('✅ Prix réaliste et en FCFA')
            ->line('✅ Catégorie appropriée')
            ->line('')
            ->line('**📞 Questions ?**')
            ->line('Contactez-nous : support@lougalo.sn ou +221 XX XXX XX XX')
            ->salutation('Cordialement, L\'équipe LougaLo 🌾');
    }

    public function toArray($notifiable)
    {
        return [
            'publication_id' => $this->publication->id,
            'publication_title' => $this->publication->title,
            'reason' => $this->reason,
        ];
    }
}
