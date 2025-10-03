<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendEmailToAdminAfterRegistretionNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public $code;
    public $email;

    public function __construct($codeTosend, $sendToemail)
    {
        $this->code = $codeTosend;
        $this->email = $sendToemail;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Creation de compte administrateur')
                    ->line('Bonjour')
                    ->line('Votre compte à été créer avec succé sur la platforme gestion d\'employer et de salaire')
                    ->line('Cliquez sur le boutton si dessous pour valider ton compte')
                    ->line('Saisissez le code'.$this->code.'et renseigner dans le formulaire qui apparaître')
                    ->action('Cliquez ici', url('/validate-account' . '/'. $this->email ))
                    ->line('Merci d\'utiliser nos services!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
