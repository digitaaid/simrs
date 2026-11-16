<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Jenssegers\Agent\Agent;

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
        $credentials = $request->validate([
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'captcha' => ['required', 'string', 'captcha'],
            'remember' => ['nullable', 'boolean'],
        ], [
            'captcha.required' => 'Harap masukkan kode CAPTCHA.',
            'captcha.captcha' => 'Kode CAPTCHA tidak valid atau salah.',
        ]);

        if (method_exists($this, 'hasTooManyLoginAttempts') && $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        $ip = $request->ip();
        $agent = new Agent();
        $agent->setUserAgent($request->header('User-Agent'));
        $browser = $agent->browser();
        $browser_version = $agent->version($browser);
        $platform = $agent->platform();
        $platform_version = $agent->version($platform);
        $device = $agent->device();

        // Auth::attempt uses the configured user provider and parameterized queries.
        $fieldType = filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $attempted = Auth::attempt([
            $fieldType => $credentials['email'],
            'password' => $credentials['password'],
        ], (bool) ($credentials['remember'] ?? false));

        if ($attempted) {
            $this->clearLoginAttempts($request);
            $request->session()->regenerate();

            // Log aktivitas login berhasil
            ActivityLog::create([
                'user_id' => Auth::id(),
                'activity' => 'Login Berhasil',
                'description' => Auth::user()->name . ' login pada waktu ' . now(),
                'ip_address' => $ip,
                'user_agent' => $request->header('User-Agent'),
                'device' => $device,
                'browser' => $browser . ' ' . $browser_version,
                'platform' => $platform . ' ' . $platform_version,
            ]);
            return redirect()->intended(route('home'));
        }

        // Keep the response and audit log generic to avoid account enumeration and log injection.
        ActivityLog::create([
            'user_id' => '0',
            'activity' => 'Login Gagal',
            'description' => 'Percobaan login gagal',
            'ip_address' => $ip,
            'user_agent' => $request->header('User-Agent'),
            'device' => $device,
            'browser' => $browser . ' ' . $browser_version,
            'platform' => $platform . ' ' . $platform_version,
        ]);

        $this->incrementLoginAttempts($request);
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        return back()->withErrors([
            'email' => 'Username/Email atau password salah.',
        ])->onlyInput('email');
    }
}
