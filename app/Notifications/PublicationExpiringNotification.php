<?php

namespace App\Notifications;

use App\Models\Publication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PublicationExpiringNotification extends Notification
{
    use Queueable;

    private $publication;
    private $daysRemaining;

    public function __construct(Publication $publication, $daysRemaining = 7)
    {
        $this->publication = $publication;
        $this->daysRemaining = $daysRemaining;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $expirationDate = $this->publication->created_at->addDays(30)->format('d/m/Y');
        
        return (new MailMessage)
            ->subject("⏰ Votre annonce expire dans {$this->daysRemaining} jours")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("⚠️ **Attention !** Votre annonce **\"{$this->publication->title}\"** expire bientôt.")
            ->line('')
            ->line('**📅 Informations :**')
            ->line("⏰ Jours restants : **{$this->daysRemaining} jours**")
            ->line("📆 Date d'expiration : **{$expirationDate}**")
            ->line("💰 Prix : " . number_format($this->publication->price, 0, ',', ' ') . " FCFA")
            ->line('')
            ->line('**🔄 Options disponibles :**')
            ->line('1️⃣ **Renouveler gratuitement** (si vous avez des publications gratuites)')
            ->line('2️⃣ **Mettre à jour** votre annonce pour la garder attractive')
            ->line('3️⃣ **Marquer comme vendue** si l\'article est vendu')
            ->line('')
            ->action('🔄 Renouveler mon annonce', url('/publications/' . $this->publication->id))
            ->line('')
            ->line('**💡 Conseil :**')
            ->line('Une annonce à jour avec de belles photos attire plus d\'acheteurs !')
            ->line('')
            ->line('**📊 Vos statistiques :**')
            ->line('📍 Catégorie : ' . $this->publication->category->name)
            ->line('👁️ Vues : [À implémenter]')
            ->line('💬 Contacts reçus : [À implémenter]')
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
            'days_remaining' => $this->daysRemaining,
        ];
    }
}
