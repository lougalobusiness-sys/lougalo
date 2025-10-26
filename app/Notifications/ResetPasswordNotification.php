<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends BaseResetPassword
{
    /**
     * Contenu de l'email de réinitialisation de mot de passe
     */
    public function toMail($notifiable)
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $expirationMinutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('🔐 Réinitialisation de votre mot de passe LougaLo')
            ->greeting("Bonjour {$notifiable->name},")
            ->line('Vous recevez cet email car nous avons reçu une **demande de réinitialisation de mot de passe** pour votre compte LougaLo.')
            ->line('')
            ->line('Pour réinitialiser votre mot de passe, cliquez sur le bouton ci-dessous :')
            ->action('🔄 Réinitialiser mon mot de passe', $url)
            ->line('')
            ->line("⏰ Ce lien de réinitialisation expirera dans **{$expirationMinutes} minutes**.")
            ->line('')
            ->line('**Vous n\'avez pas demandé cette réinitialisation ?**')
            ->line('Si vous n\'êtes pas à l\'origine de cette demande, ignorez simplement cet email. Votre mot de passe actuel restera inchangé et votre compte reste sécurisé.')
            ->line('')
            ->line('**Conseils de sécurité :**')
            ->line('✅ Ne partagez jamais votre mot de passe')
            ->line('✅ Utilisez un mot de passe unique et complexe')
            ->line('✅ Changez régulièrement votre mot de passe')
            ->line('')
            ->salutation('Cordialement,  
L\'équipe LougaLo 🌾  
*Votre sécurité est notre priorité*');
    }
}
