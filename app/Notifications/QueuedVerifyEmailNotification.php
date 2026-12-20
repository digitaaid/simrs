<?php

namespace App\Notifications;

use App\Models\Pengaturan;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class QueuedVerifyEmailNotification extends VerifyEmail implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        $this->afterCommit();
    }

    /**
     * Build the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $appName = Pengaturan::current()->namaSingkat();
        $userName = (string) ($notifiable->name ?? 'Pengguna');
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject("[{$appName}] Verifikasi Alamat Email Anda")
            ->greeting("Halo, {$userName}")
            ->line("Silakan klik tombol di bawah ini untuk memverifikasi alamat email akun Anda pada {$appName}.")
            ->action('Verifikasi Email', $verificationUrl)
            ->line('Jika Anda tidak merasa membuat akun ini, abaikan email ini.')
            ->salutation("Salam,\nTim {$appName}");
    }
}
