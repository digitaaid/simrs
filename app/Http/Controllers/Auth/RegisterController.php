<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\AccountStatusNotification;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest');
    }

    // Tambahkan metode register untuk menangkap Request
    public function register(Request $request)
    {
        // Validasi input
        $validator = $this->validator($request->all());

        if ($validator->fails()) {
            $request->session()->forget('captcha');
            $email = Str::limit(preg_replace('/[\r\n]+/', ' ', (string) $request->input('email', '-')), 80);
            $firstError = $validator->errors()->first();

            // Catat log aktivitas registrasi gagal
            activity('Register Gagal')
                ->causedByAnonymous()
                ->log(Str::limit("Gagal register ({$email}): {$firstError}", 250));

            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except(['password', 'password_confirmation', 'captcha']));
        }

        // Buat pengguna baru
        $user = $this->create($request->all());

        // Kirim notifikasi email pendaftaran berhasil (menunggu verifikasi admin)
        $user->notify(new AccountStatusNotification(AccountStatusNotification::STATUS_REGISTERED));

        // Log aktivitas registrasi berhasil
        activity('Register Berhasil')
            ->causedBy($user)
            ->log(Str::limit("Berhasil register akun {$user->name} ({$user->username}, {$user->email})", 250));

        // Login pengguna setelah registrasi (opsional)
        $this->guard()->login($user);

        // Redirect ke halaman yang ditentukan
        return redirect($this->redirectPath());
    }

    protected function validator(array $data)
    {
        return Validator::make(
            $data,
            [
                'name' => ['required', 'string', 'max:255'],
                'username' => ['required', 'string', 'alpha_dash', 'max:16', 'min:3', 'unique:users'],
                'phone' => ['required'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'confirmed', Password::defaults()],
                'captcha' => ['required', 'captcha'],
            ],
            [
                'captcha.required' => 'Harap masukkan kode CAPTCHA.',
                'captcha.captcha' => 'Kode CAPTCHA tidak valid atau salah.',
            ]
        );
    }

    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
