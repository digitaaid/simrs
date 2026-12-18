<?php

namespace App\Livewire\User;

use App\Services\TwoFactorAuthService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class ProfilIndex extends Component
{
    public $user;

    public $id;

    public $name;

    public $email;

    public $phone;

    public $username;

    public $password;

    public string $activeTab = 'akun';

    public ?string $pendingTwoFactorSecret = null;

    public ?string $qrCodeSvg = null;

    public string $twoFactorCode = '';

    public string $disableTwoFactorPassword = '';

    public array $recoveryCodes = [];

    public function render()
    {
        return view('livewire.user.profil-index')
            ->title('Profil');
    }

    public function save(): void
    {
        $user = Auth::user();
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ];
        if ($this->password) {
            $rules['password'] = ['required', Password::defaults()];
        }
        $this->validate($rules);

        $user->name = $this->name;
        $user->username = $this->username;
        $user->phone = $this->phone;
        $user->email = $this->email;
        if ($this->password) {
            $user->password = $this->password;
        }
        $user->save();

        activity('Update Profile')->causedBy($user->id)->log('User '.$user->name.' telah memperbaharui profile');
        flash('Profil berhasil diperbarui!', 'success');
    }

    public function startTwoFactorSetup(TwoFactorAuthService $totp): void
    {
        $user = Auth::user();
        $secret = $totp->generateSecret();
        $this->pendingTwoFactorSecret = $secret;
        $issuer = (string) config('security.mfa.issuer', config('app.name', 'SIMRS'));
        $account = $user->email ?: $user->username;
        $otpAuthUrl = $totp->getOtpAuthUrl($issuer, $account, $secret);
        $this->qrCodeSvg = $totp->getQrCodeSvg($otpAuthUrl);
        $this->twoFactorCode = '';
        $this->activeTab = 'keamanan';
    }

    public function confirmTwoFactorSetup(TwoFactorAuthService $totp): void
    {
        $this->activeTab = 'keamanan';
        $this->validate([
            'twoFactorCode' => ['required', 'digits:6'],
        ], [
            'twoFactorCode.required' => 'Masukkan 6 digit kode dari aplikasi Authenticator.',
            'twoFactorCode.digits' => 'Kode Authenticator harus 6 digit angka.',
        ]);

        if (! $this->pendingTwoFactorSecret || ! $totp->verifyCode($this->pendingTwoFactorSecret, $this->twoFactorCode)) {
            $this->addError('twoFactorCode', 'Kode verifikasi tidak valid atau sudah kedaluwarsa.');
            flash('Kode 2FA tidak valid. Silakan coba lagi.', 'danger');

            return;
        }

        $user = Auth::user();
        $recoveryCodes = $totp->generateRecoveryCodes();

        $user->two_factor_secret = $this->pendingTwoFactorSecret;
        $user->two_factor_recovery_codes = json_encode($recoveryCodes);
        $user->two_factor_confirmed_at = now();
        $user->save();

        session()->put('auth.two_factor_verified', true);

        $this->user = $user->fresh();
        $this->recoveryCodes = $recoveryCodes;
        $this->pendingTwoFactorSecret = null;
        $this->qrCodeSvg = null;
        $this->twoFactorCode = '';

        activity('2FA Enabled')->causedBy($user->id)->log("User {$user->name} mengaktifkan 2FA TOTP.");
        Log::channel('security')->info('2FA Enabled', [
            'timestamp' => now()->toIso8601String(),
            'user_id' => $user->id,
        ]);
        flash('Autentikasi Dua Faktor (2FA) berhasil diaktifkan! Simpan recovery codes Anda dengan aman.', 'success');
    }

    public function disableTwoFactor(): void
    {
        $this->activeTab = 'keamanan';
        $user = Auth::user();

        if (! $this->disableTwoFactorPassword || ! Hash::check($this->disableTwoFactorPassword, $user->password)) {
            $this->addError('disableTwoFactorPassword', 'Password konfirmasi tidak sesuai.');
            flash('Password konfirmasi salah.', 'danger');

            return;
        }

        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        session()->forget('auth.two_factor_verified');

        $this->user = $user->fresh();
        $this->disableTwoFactorPassword = '';
        $this->recoveryCodes = [];
        $this->pendingTwoFactorSecret = null;
        $this->qrCodeSvg = null;

        activity('2FA Disabled')->causedBy($user->id)->log("User {$user->name} menonaktifkan 2FA TOTP.");
        Log::channel('security')->warning('2FA Disabled', [
            'timestamp' => now()->toIso8601String(),
            'user_id' => $user->id,
        ]);
        flash('Autentikasi Dua Faktor (2FA) telah dinonaktifkan.', 'warning');
    }

    public function mount(): void
    {
        $user = Auth::user();
        $this->user = $user;
        $this->id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->username = $user->username;

        if ($user->hasTwoFactorEnabled() && $user->two_factor_recovery_codes) {
            $decoded = json_decode((string) $user->two_factor_recovery_codes, true);
            $this->recoveryCodes = is_array($decoded) ? $decoded : [];
        }
    }
}
