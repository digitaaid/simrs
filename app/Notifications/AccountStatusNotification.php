<?php

namespace App\Notifications;

use App\Models\Pengaturan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use InvalidArgumentException;

class AccountStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public const STATUS_REGISTERED = 'registered';

    public const STATUS_VERIFIED = 'verified';

    public const STATUS_DEACTIVATED = 'deactivated';

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public string $status,
        public ?string $actorName = null,
    ) {
        if (! in_array($status, [
            self::STATUS_REGISTERED,
            self::STATUS_VERIFIED,
            self::STATUS_DEACTIVATED,
        ], true)) {
            throw new InvalidArgumentException("Unsupported account status notification: {$status}");
        }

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
        $username = (string) ($notifiable->username ?? '-');
        $template = $this->resolveTemplate($appName, $username);

        $mail = (new MailMessage)
            ->subject($template['subject'])
            ->greeting("Halo, {$userName}");

        foreach ($template['lines'] as $line) {
            $mail->line($line);
        }

        if ($template['actionText'] !== null && $template['actionUrl'] !== null) {
            $mail->action($template['actionText'], $template['actionUrl']);
        }

        return $mail->salutation("Salam,\nTim {$appName}");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'status' => $this->status,
            'actor_name' => $this->actorName,
        ];
    }

    /**
     * @return array{subject: string, lines: array<int, string>, actionText: string|null, actionUrl: string|null}
     */
    protected function resolveTemplate(string $appName, string $username): array
    {
        return match ($this->status) {
            self::STATUS_REGISTERED => [
                'subject' => "[{$appName}] Pendaftaran Akun Berhasil",
                'lines' => [
                    "Pendaftaran akun Anda pada {$appName} dengan username \"{$username}\" telah berhasil dicatat.",
                    'Saat ini akun Anda sedang menunggu proses verifikasi oleh Administrator sebelum dapat digunakan untuk mengakses sistem.',
                    'Anda akan menerima email pemberitahuan kembali setelah akun Anda diverifikasi.',
                ],
                'actionText' => null,
                'actionUrl' => null,
            ],
            self::STATUS_VERIFIED => [
                'subject' => "[{$appName}] Akun Anda Telah Diverifikasi",
                'lines' => [
                    "Akun Anda pada {$appName} dengan username \"{$username}\" telah diverifikasi dan diaktifkan oleh Administrator.",
                    'Anda sekarang dapat masuk dan menggunakan layanan sistem sesuai hak akses yang diberikan.',
                ],
                'actionText' => 'Masuk ke Aplikasi',
                'actionUrl' => route('login'),
            ],
            self::STATUS_DEACTIVATED => [
                'subject' => "[{$appName}] Akun Anda Dinonaktifkan",
                'lines' => [
                    "Akun Anda pada {$appName} dengan username \"{$username}\" telah dinonaktifkan oleh Administrator.",
                    'Untuk sementara Anda tidak dapat mengakses fitur sistem hingga akun diaktifkan kembali.',
                    'Jika Anda merasa ini adalah kekeliruan atau membutuhkan akses kembali, silakan hubungi Administrator.',
                ],
                'actionText' => null,
                'actionUrl' => null,
            ],
        };
    }
}
