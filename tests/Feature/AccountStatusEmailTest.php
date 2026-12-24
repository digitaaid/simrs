<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\AccountStatusNotification;
use App\Notifications\QueuedVerifyEmailNotification;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AccountStatusEmailTest extends TestCase
{
    use DatabaseTransactions;

    public function test_account_status_notification_implements_should_queue(): void
    {
        $notification = new AccountStatusNotification(AccountStatusNotification::STATUS_REGISTERED);

        $this->assertInstanceOf(ShouldQueue::class, $notification);
    }

    public function test_registration_sends_registered_notification_email(): void
    {
        Notification::fake();

        Validator::extend('captcha', static fn (): bool => true);

        $suffix = bin2hex(random_bytes(5));
        $email = "user_{$suffix}@example.com";
        $username = 'usr_'.$suffix;

        $response = $this->post(route('register'), [
            'name' => 'Pengguna Baru',
            'username' => $username,
            'phone' => '081234567890',
            'email' => $email,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'captcha' => 'dummy',
        ]);

        $response->assertRedirect('/home');

        $user = User::where('email', $email)->firstOrFail();

        Notification::assertSentTo(
            $user,
            AccountStatusNotification::class,
            static function (AccountStatusNotification $notification) use ($user): bool {
                $mail = $notification->toMail($user);

                return $notification->status === AccountStatusNotification::STATUS_REGISTERED
                    && str_contains($mail->subject, 'Pendaftaran Akun Berhasil');
            }
        );
    }

    public function test_admin_verifying_user_sends_verified_notification_email(): void
    {
        Notification::fake();

        $admin = $this->createUser(['email_verified_at' => now()]);
        Permission::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->givePermissionTo('admin');
        $target = $this->createUser(['email_verified_at' => null]);

        $this->actingAs($admin)
            ->post(route('rilt.user.verify', $target))
            ->assertRedirect();

        $target->refresh();
        $this->assertNotNull($target->email_verified_at);
        $this->assertSame($admin->name, $target->user_verify);

        Notification::assertSentTo(
            $target,
            AccountStatusNotification::class,
            static function (AccountStatusNotification $notification) use ($target, $admin): bool {
                $mail = $notification->toMail($target);

                return $notification->status === AccountStatusNotification::STATUS_VERIFIED
                    && $notification->actorName === $admin->name
                    && str_contains($mail->subject, 'Akun Anda Telah Diverifikasi');
            }
        );
    }

    public function test_admin_deactivating_user_sends_deactivated_notification_email(): void
    {
        Notification::fake();

        $admin = $this->createUser(['email_verified_at' => now()]);
        Permission::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->givePermissionTo('admin');
        $target = $this->createUser(['email_verified_at' => now(), 'user_verify' => $admin->name]);

        $this->actingAs($admin)
            ->post(route('rilt.user.verify', $target))
            ->assertRedirect();

        $target->refresh();
        $this->assertNull($target->email_verified_at);
        $this->assertNull($target->user_verify);

        Notification::assertSentTo(
            $target,
            AccountStatusNotification::class,
            static function (AccountStatusNotification $notification) use ($target, $admin): bool {
                $mail = $notification->toMail($target);

                return $notification->status === AccountStatusNotification::STATUS_DEACTIVATED
                    && $notification->actorName === $admin->name
                    && str_contains($mail->subject, 'Akun Anda Dinonaktifkan');
            }
        );
    }

    public function test_password_reset_request_sends_queued_reset_password_notification_email(): void
    {
        Notification::fake();

        $user = $this->createUser(['email_verified_at' => now()]);

        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response->assertSessionHas('status');

        Notification::assertSentTo(
            $user,
            ResetPasswordNotification::class,
            static function (ResetPasswordNotification $notification) use ($user): bool {
                $mail = $notification->toMail($user);

                return $notification instanceof ShouldQueue
                    && str_contains($mail->subject, 'Permintaan Reset Password')
                    && str_contains((string) $mail->actionUrl, route('password.reset', ['token' => $notification->token, 'email' => $user->email], false));
            }
        );
    }

    public function test_verify_notice_page_shows_gmail_button_and_wait_message_when_resent(): void
    {
        $user = $this->createUser(['email_verified_at' => null]);

        $response = $this->actingAs($user)
            ->withSession(['resent' => true])
            ->get(route('verification.notice'));

        $response->assertOk()
            ->assertSee('Silakan tunggu 1 menit berikutnya lalu periksa kotak masuk atau folder Spam email Anda.')
            ->assertSee('https://mail.google.com', false)
            ->assertSee('Buka Gmail');
    }

    public function test_resend_verification_email_dispatches_queued_notification(): void
    {
        Notification::fake();

        $user = $this->createUser(['email_verified_at' => null]);

        $response = $this->actingAs($user)
            ->post(route('verification.resend'));

        $response->assertSessionHas('resent', true);

        Notification::assertSentTo(
            $user,
            QueuedVerifyEmailNotification::class,
            static function (QueuedVerifyEmailNotification $notification) use ($user): bool {
                $mail = $notification->toMail($user);

                return $notification instanceof ShouldQueue
                    && str_contains($mail->subject, 'Verifikasi Alamat Email Anda')
                    && ! empty($mail->actionUrl);
            }
        );
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createUser(array $attributes = []): User
    {
        $suffix = bin2hex(random_bytes(5));

        return User::factory()->create(array_merge([
            'name' => 'User '.$suffix,
            'username' => 'usr_'.$suffix,
            'phone' => '08120000'.random_int(1000, 9999),
            'email' => "usr_{$suffix}@example.com",
            'password' => Hash::make('Password123!'),
        ], $attributes));
    }
}
