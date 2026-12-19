<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\TwoFactorAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if (! $user || ! $user->hasTwoFactorEnabled() || $request->session()->get('auth.two_factor_verified', false)) {
            return redirect()->route('home');
        }

        return view('auth.two-factor-challenge');
    }

    public function verify(Request $request, TwoFactorAuthService $totp): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:32'],
        ], [
            'code.required' => 'Kode autentikasi atau recovery code wajib diisi.',
        ]);

        $user = $request->user();
        if (! $user || ! $user->hasTwoFactorEnabled()) {
            return redirect()->route('home');
        }

        $input = strtoupper(trim((string) $request->input('code')));

        if ($totp->verifyCode((string) $user->two_factor_secret, $input)) {
            $request->session()->put('auth.two_factor_verified', true);
            activity('2FA Verified')
                ->causedBy($user)
                ->log('Verifikasi 2FA TOTP berhasil.');

            return redirect()->intended(route('home'));
        }

        $recoveryCodes = json_decode((string) $user->two_factor_recovery_codes, true);
        if (is_array($recoveryCodes)) {
            $index = array_search($input, $recoveryCodes, true);
            if ($index !== false) {
                unset($recoveryCodes[$index]);
                $user->two_factor_recovery_codes = json_encode(array_values($recoveryCodes));
                $user->save();

                $request->session()->put('auth.two_factor_verified', true);
                activity('2FA Recovery Used')
                    ->causedBy($user)
                    ->log('Verifikasi 2FA menggunakan recovery code.');
                Log::channel('security')->info('2FA recovery code used', [
                    'timestamp' => now()->toIso8601String(),
                    'user_id' => $user->id,
                    'ip' => $request->ip(),
                ]);

                return redirect()->intended(route('home'));
            }
        }

        Log::channel('security')->warning('Failed 2FA verification', [
            'timestamp' => now()->toIso8601String(),
            'user_id' => $user->id,
            'ip' => $request->ip(),
        ]);

        return back()->withErrors([
            'code' => 'Kode 2FA atau recovery code tidak valid.',
        ]);
    }
}
