<?php

namespace App\Notifications;

use App\Models\Publication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewContactNotification extends Notification
{
    use Queueable;

    private $publication;
    private $contactName;
    private $contactPhone;
    private $contactMessage;

    public function __construct(Publication $publication, $contactName, $contactPhone, $contactMessage = null)
    {
        $this->publication = $publication;
        $this->contactName = $contactName;
        $this->contactPhone = $contactPhone;
        $this->contactMessage = $contactMessage;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $message = (new MailMessage)
            ->subject('📩 Nouveau contact pour votre annonce sur LougaLo !')
            ->greeting("Bonjour {$notifiable->name},")
            ->line('🎉 **Bonne nouvelle !** Un acheteur est intéressé par votre annonce.')
            ->line('')
            ->line('**📦 Annonce concernée :**')
            ->line("📝 \"{$this->publication->title}\"")
            ->line("💰 Prix : " . number_format($this->publication->price, 0, ',', ' ') . " FCFA")
            ->line('')
            ->line('**👤 Coordonnées de l\'acheteur :**')
            ->line("👤 Nom : **{$this->contactName}**")
            ->line("📞 Téléphone : **{$this->contactPhone}**");

        if ($this->contactMessage) {
            $message->line('')
                ->line('**💬 Message de l\'acheteur :**')
                ->line("\"{$this->contactMessage}\"");
        }

        $message->line('')
            ->line('**⚡ Action recommandée :**')
            ->line('Contactez rapidement cet acheteur pour conclure la vente !')
            ->line('Les acheteurs préfèrent les vendeurs qui répondent vite.')
            ->line('')
            ->action('📱 Appeler maintenant', 'tel:' . $this->contactPhone)
            ->line('')
            ->line('**💡 Conseils pour réussir votre vente :**')
            ->line('✅ Répondez dans les 2 heures maximum')
            ->line('✅ Soyez courtois et professionnel')
            ->line('✅ Proposez un lieu de rencontre sécurisé')
            ->line('✅ Vérifiez l\'identité de l\'acheteur')
            ->line('✅ Ne partagez pas vos informations bancaires')
            ->line('')
            ->line('**📊 Voir votre annonce :**')
            ->action('👀 Voir l\'annonce', url('/publications/' . $this->publication->id))
            ->line('')
            ->line('**📞 Besoin d\'aide ?**')
            ->line('Contactez-nous : support@lougalo.sn ou +221 XX XXX XX XX')
            ->salutation('Bonne vente ! 🌾 L\'équipe LougaLo');

        return $message;
    }

    public function toArray($notifiable)
    {
        return [
            'publication_id' => $this->publication->id,
            'publication_title' => $this->publication->title,
            'contact_name' => $this->contactName,
            'contact_phone' => $this->contactPhone,
        ];
    }
}
