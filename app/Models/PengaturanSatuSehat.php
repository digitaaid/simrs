<?php

namespace App\Models;

use App\Casts\SafeEncryptedString;
use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nama
 * @property string $kode
 * @property string|null $baseUrl
 * @property string|null $authUrl
 * @property string|null $userKey
 * @property string|null $secretKey
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $url
 * @property string|null $address
 * @property string|null $postalCode
 * @property string|null $province
 * @property string|null $city
 * @property string|null $district
 * @property string|null $village
 */
class PengaturanSatuSehat extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'userKey' => SafeEncryptedString::class,
        'secretKey' => SafeEncryptedString::class,
    ];

    /**
     * Ambil kredensial SATUSEHAT dengan prioritas environment/secret manager,
     * lalu fallback ke konfigurasi terenkripsi di database.
     *
     * @return array{organization_id: ?string, auth_url: ?string, base_url: ?string, client_id: ?string, client_secret: ?string}
     */
    public static function resolveCredentials(): array
    {
        $orgId = config('security.satusehat.organization_id');
        $authUrl = config('security.satusehat.auth_url');
        $baseUrl = config('security.satusehat.base_url');
        $clientId = config('security.satusehat.client_id');
        $clientSecret = config('security.satusehat.client_secret');

        $db = null;
        if (! $orgId || ! $authUrl || ! $baseUrl || ! $clientId || ! $clientSecret) {
            try {
                $db = self::first();
            } catch (\Throwable) {
                $db = null;
            }
        }

        return [
            'organization_id' => $orgId ?: $db?->kode,
            'auth_url' => $authUrl ?: $db?->authUrl,
            'base_url' => $baseUrl ?: $db?->baseUrl,
            'client_id' => $clientId ?: $db?->userKey,
            'client_secret' => $clientSecret ?: $db?->secretKey,
        ];
    }
}
