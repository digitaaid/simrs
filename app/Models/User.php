<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Casts\SafeEncryptedString;
use App\Models\Concerns\LogsSimrsActivity;
use App\Models\ShiftPegawai as ModelsShiftPegawai;
use App\Notifications\QueuedVerifyEmailNotification;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $name
 * @property string $username
 * @property string $email
 * @property string $phone
 * @property string|null $google_id
 * @property string|null $avatar
 * @property string|null $avatar_original
 * @property string $password
 * @property Carbon|null $email_verified_at
 * @property string|null $user_verify
 * @property string|null $pic
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'two_factor_secret' => SafeEncryptedString::class,
        'two_factor_recovery_codes' => SafeEncryptedString::class,
        'two_factor_confirmed_at' => 'datetime',
    ];

    public function hasTwoFactorEnabled(): bool
    {
        return ! empty($this->two_factor_secret) && $this->two_factor_confirmed_at !== null;
    }

    public function isPrivilegedForMfa(): bool
    {
        return $this->hasAnyRole((array) config('security.mfa.privileged_roles', ['Admin', 'Admin Super', 'Super Admin']));
    }

    public function adminlte_image()
    {
        if ($this->avatar) {
            return $this->avatar;
        } else {
            return asset('simrs/logoprofile.png');
        }
    }

    public function adminlte_profile_url()
    {
        return route('profil');
    }

    public function pegawai()
    {
        return $this->hasOne(Pegawai::class);
    }

    public function shift_pegawai()
    {
        return $this->hasMany(ModelsShiftPegawai::class);
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new QueuedVerifyEmailNotification);
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification((string) $token));
    }
}
