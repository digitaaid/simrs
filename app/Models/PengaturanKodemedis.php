<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nama
 * @property string $kode
 * @property string|null $baseUrl
 * @property string|null $authUrl
 * @property string|null $apiKeyFaskes
 * @property string|null $email
 * @property string|null $apiKeyEmail
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class PengaturanKodemedis extends Model
{
    use HasFactory;

    protected $table = 'pengaturan_kodemedis';

    protected $guarded = ['id'];
}
