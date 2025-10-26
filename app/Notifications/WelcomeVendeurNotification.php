<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeVendeurNotification extends Notification
{
    use Queueable;

    private $temporaryPassword;

    /**
     * Créer une nouvelle notification
     */
    public function __construct($temporaryPassword)
    {
        $this->temporaryPassword = $temporaryPassword;
    }

    /**
     * Canaux de notification (email uniquement)
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Contenu de l'email de bienvenue
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🎉 Bienvenue sur LougaLo !')
            ->greeting("Bonjour {$notifiable->name},")
            ->line('Votre compte vendeur a été créé avec succès sur **LougaLo**, la marketplace locale de Louga !')
            ->line('')
            ->line('**Voici vos identifiants de connexion :**')
            ->line("📧 **Email** : {$notifiable->email}")
            ->line("🔐 **Mot de passe** : {$this->temporaryPassword}")
            ->line('')
            ->action('🚀 Se connecter maintenant', url('/connexion'))
            ->line('')
            ->line('⚠️ **Important** : Pour votre sécurité, nous vous recommandons de changer votre mot de passe après votre première connexion.')
            ->line('')
            ->line('**Que pouvez-vous faire maintenant ?**')
            ->line('✅ Publier vos annonces gratuitement')
            ->line('✅ Gérer votre boutique en ligne')
            ->line('✅ Recevoir des contacts d\'acheteurs')
            ->line('✅ Promouvoir vos produits et services')
            ->line('')
            ->line('**Besoin d\'aide ?**')
            ->line('📞 Contactez-nous : +221 XX XXX XX XX')
            ->line('📧 Email : contact@lougalo.sn')
            ->line('💬 WhatsApp : +221 XX XXX XX XX')
            ->line('')
            ->salutation('Cordialement,  
L\'équipe LougaLo 🌾  
*Connectons Louga !*');
    }
}
