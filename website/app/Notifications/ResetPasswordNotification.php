<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    /**
     * Token reset password.
     *
     * @var string
     */
    public string $token;

    /**
     * Buat instance notifikasi baru.
     */
    public function __construct(string $token)
    {
        $this->token = $token;
    }

    /**
     * Tentukan kanal pengiriman notifikasi.
     *
     * @return array<int, string>
     */
    public function via(mixed $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Bangun pesan email notifikasi.
     */
    public function toMail(mixed $notifiable): MailMessage
    {
        $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $expire = config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);

        return (new MailMessage)
            ->subject('Permintaan Reset Password - SMP Negeri 1 Loceret')
            ->view('emails.reset-password', [
                'resetUrl' => $resetUrl,
                'user'     => $notifiable,
                'count'    => $expire,
            ]);
    }
}

