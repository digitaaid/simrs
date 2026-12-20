<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Admin;

use App\Http\Controllers\Controller;
use App\Services\TwoFactorAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class ProfilController extends Controller
{
    private const PENDING_SECRET_KEY = 'profil.pending_two_factor_secret';

    public function index(Request $request, TwoFactorAuthService $totp): Response
    {
        $user = $request->user();
        $enabled = (bool) $user->hasTwoFactorEnabled();

        $recoveryCodes = [];
        if ($enabled && $user->two_factor_recovery_codes) {
            $decoded = json_decode((string) $user->two_factor_recovery_codes, true);
            $recoveryCodes = is_array($decoded) ? $decoded : [];
        }

        $pendingSecret = null;
        $qrCodeSvg = null;
        if (! $enabled && $request->session()->has(self::PENDING_SECRET_KEY)) {
            $pendingSecret = (string) $request->session()->get(self::PENDING_SECRET_KEY);
            $issuer = (string) config('security.mfa.issuer', config('app.name', 'SIMRS'));
            $account = $user->email ?: $user->username;
            $qrCodeSvg = $totp->getQrCodeSvg($totp->getOtpAuthUrl($issuer, $account, $pendingSecret));
        }

        return Inertia::render('admin/ProfilIndex', [
            'profile' => [
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
            'twoFactor' => [
                'enabled' => $enabled,
                'confirmed_at' => $enabled ? $user->two_factor_confirmed_at?->translatedFormat('d F Y H:i') : null,
                'recovery_codes' => $recoveryCodes,
                'pending_secret' => $pendingSecret,
                'qr_code_svg' => $qrCodeSvg,
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ];
        if ($request->filled('password')) {
            $rules['password'] = ['required', Password::defaults()];
        }
        $data = $request->validate($rules);

        $user->name = $data['name'];
        $user->username = $data['username'];
        $user->phone = $data['phone'] ?? null;
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        activity('Update Profile')->causedBy($user->id)->log('User '.$user->name.' telah memperbaharui profile');

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function startTwoFactor(Request $request, TwoFactorAuthService $totp): RedirectResponse
    {
        $request->session()->put(self::PENDING_SECRET_KEY, $totp->generateSecret());

        return back();
    }

    public function confirmTwoFactor(Request $request, TwoFactorAuthService $totp): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Masukkan 6 digit kode dari aplikasi Authenticator.',
            'code.digits' => 'Kode Authenticator harus 6 digit angka.',
        ]);

        $secret = $request->session()->get(self::PENDING_SECRET_KEY);

        if (! $secret || ! $totp->verifyCode((string) $secret, (string) $request->input('code'))) {
            return back()
                ->withErrors(['code' => 'Kode verifikasi tidak valid atau sudah kedaluwarsa.'])
                ->with('error', 'Kode 2FA tidak valid. Silakan coba lagi.');
        }

        $user = $request->user();
        $recoveryCodes = $totp->generateRecoveryCodes();

        $user->two_factor_secret = $secret;
        $user->two_factor_recovery_codes = json_encode($recoveryCodes);
        $user->two_factor_confirmed_at = now();
        $user->save();

        $request->session()->forget(self::PENDING_SECRET_KEY);
        $request->session()->put('auth.two_factor_verified', true);

        activity('2FA Enabled')->causedBy($user->id)->log("User {$user->name} mengaktifkan 2FA TOTP.");
        Log::channel('security')->info('2FA Enabled', [
            'timestamp' => now()->toIso8601String(),
            'user_id' => $user->id,
        ]);

        return back()->with('success', 'Autentikasi Dua Faktor (2FA) berhasil diaktifkan! Simpan recovery codes Anda dengan aman.');
    }

    public function cancelTwoFactor(Request $request): RedirectResponse
    {
        $request->session()->forget(self::PENDING_SECRET_KEY);

        return back();
    }

    public function disableTwoFactor(Request $request): RedirectResponse
    {
        $user = $request->user();
        $password = (string) $request->input('password', '');

        if ($password === '' || ! Hash::check($password, $user->password)) {
            return back()
                ->withErrors(['password' => 'Password konfirmasi tidak sesuai.'])
                ->with('error', 'Password konfirmasi salah.');
        }

        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        $request->session()->forget('auth.two_factor_verified');
        $request->session()->forget(self::PENDING_SECRET_KEY);

        activity('2FA Disabled')->causedBy($user->id)->log("User {$user->name} menonaktifkan 2FA TOTP.");
        Log::channel('security')->warning('2FA Disabled', [
            'timestamp' => now()->toIso8601String(),
            'user_id' => $user->id,
        ]);

        return back()->with('warning', 'Autentikasi Dua Faktor (2FA) telah dinonaktifkan.');
    }
}
