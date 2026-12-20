<?php

namespace App\Notifications;

use App\Models\Pengaturan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public string $token)
    {
        $this->afterCommit();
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
        $appName = Pengaturan::current()->namaSingkat();
        $userName = (string) ($notifiable->name ?? 'Pengguna');
        $expireMinutes = (int) config('auth.passwords.'.config('auth.defaults.passwords', 'users').'.expire', 60);
        $resetUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject("[{$appName}] Permintaan Reset Password")
            ->greeting("Halo, {$userName}")
            ->line("Kami menerima permintaan untuk mereset password akun Anda pada {$appName}.")
            ->action('Reset Password', $resetUrl)
            ->line("Tautan reset password ini akan kedaluwarsa dalam {$expireMinutes} menit.")
            ->line('Jika Anda tidak merasa meminta reset password, abaikan email ini.')
            ->salutation("Salam,\nTim {$appName}");
    }
}
