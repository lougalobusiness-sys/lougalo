<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentValidatedNotification extends Notification
{
    use Queueable;

    private $payment;

    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('💳 Votre paiement a été validé sur LougaLo !')
            ->greeting("Bonjour {$notifiable->name},")
            ->line('🎉 **Bonne nouvelle !** Votre paiement a été validé avec succès.')
            ->line('')
            ->line('**📋 Détails du paiement :**')
            ->line("💰 Montant : **" . number_format($this->payment->amount, 0, ',', ' ') . " FCFA**")
            ->line("📞 Numéro : {$this->payment->phone}")
            ->line("🏦 Méthode : " . strtoupper($this->payment->payment_method))
            ->line("📅 Date : " . $this->payment->created_at->format('d/m/Y à H:i'))
            ->line("🔖 Référence : #{$this->payment->id}")
            ->line('')
            ->line('**✅ Ce que vous avez obtenu :**')
            ->line($this->getPaymentBenefits())
            ->line('')
            ->action('📊 Voir mon tableau de bord', url('/dashboard'))
            ->line('')
            ->line('**🧾 Reçu de paiement :**')
            ->line('Un reçu détaillé est disponible dans votre espace vendeur.')
            ->line('')
            ->line('**📞 Questions sur votre paiement ?**')
            ->line('Contactez-nous : support@lougalo.sn ou +221 XX XXX XX XX')
            ->salutation('Merci pour votre confiance ! 🌾 L\'équipe LougaLo');
    }

    private function getPaymentBenefits()
    {
        $benefits = '';
        
        // Détermine les avantages selon le montant
        if ($this->payment->amount >= 10000) {
            $benefits .= "🎁 **Pack Premium** : Publications illimitées pendant 30 jours\n";
            $benefits .= "⭐ Badge \"Vendeur Premium\" sur votre profil\n";
            $benefits .= "📢 Mise en avant de vos annonces\n";
        } elseif ($this->payment->amount >= 5000) {
            $benefits .= "📦 **Pack Standard** : 10 publications supplémentaires\n";
            $benefits .= "⏱️ Valable 30 jours\n";
        } else {
            $benefits .= "📝 Publications supplémentaires ajoutées à votre compte\n";
        }
        
        return $benefits;
    }

    public function toArray($notifiable)
    {
        return [
            'payment_id' => $this->payment->id,
            'amount' => $this->payment->amount,
            'payment_method' => $this->payment->payment_method,
        ];
    }
}
