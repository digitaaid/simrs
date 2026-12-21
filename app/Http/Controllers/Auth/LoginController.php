<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\IdleTimeoutService;
use App\Services\SecurityMonitorService;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    protected $maxAttempts = 3;

    protected $decayMinutes = 1;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'captcha' => ['required', 'string', 'captcha'],
            'remember' => ['nullable', 'boolean'],
        ], [
            'captcha.required' => 'Harap masukkan kode CAPTCHA.',
            'captcha.captcha' => 'Kode CAPTCHA tidak valid atau salah.',
        ]);

        $identifier = Str::limit(preg_replace('/[\r\n]+/', ' ', (string) $request->input('email', '-')), 80);

        if ($validator->fails()) {
            $request->session()->forget('captcha');
            $firstError = $validator->errors()->first();
            activity('Login Gagal')
                ->causedByAnonymous()
                ->log(Str::limit("Gagal login ({$identifier}): {$firstError}", 250));
            SecurityMonitorService::recordFailedLogin($request, $firstError);

            return back()->withErrors($validator)->onlyInput('email');
        }

        $credentials = $validator->validated();

        if (method_exists($this, 'hasTooManyLoginAttempts') && $this->hasTooManyLoginAttempts($request)) {
            activity('Login Gagal')
                ->causedByAnonymous()
                ->log(Str::limit("Gagal login ({$identifier}): Terlalu banyak percobaan login (lockout)", 250));
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        // Auth::attempt uses the configured user provider and parameterized queries.
        $fieldType = filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $attempted = Auth::attempt([
            $fieldType => $credentials['email'],
            'password' => $credentials['password'],
        ], (bool) ($credentials['remember'] ?? false));

        if ($attempted) {
            $this->clearLoginAttempts($request);
            $request->session()->regenerate();
            $request->session()->forget([
                'auth.two_factor_verified',
                IdleTimeoutService::SESSION_LOCKED_AT,
                IdleTimeoutService::SESSION_INTENDED,
            ]);
            $request->session()->put(IdleTimeoutService::SESSION_LAST_ACTIVITY, now()->getTimestamp());

            $user = Auth::user();
            activity('Login Berhasil')
                ->causedBy($user)
                ->log(Str::limit("Berhasil login sebagai {$user->name} ({$user->username})", 250));

            if (method_exists($user, 'hasTwoFactorEnabled') && $user->hasTwoFactorEnabled()) {
                return redirect()->route('two-factor.challenge');
            }

            return redirect()->intended(route('home'));
        }

        activity('Login Gagal')
            ->causedByAnonymous()
            ->log(Str::limit("Gagal login ({$identifier}): Username/Email atau password salah", 250));
        SecurityMonitorService::recordFailedLogin($request, 'Kredensial tidak valid');

        $this->incrementLoginAttempts($request);
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        return back()->withErrors([
            'email' => 'Username/Email atau password salah.',
        ])->onlyInput('email');
    }

    protected function loggedOut(Request $request)
    {
        // Note: Auth::user() is already cleared when loggedOut() runs; handled in logout() below.
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            activity('Logout')
                ->causedBy($user)
                ->log(Str::limit("Berhasil logout dari akun {$user->name} ({$user->username})", 250));
        }

        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect('/');
    }
}
