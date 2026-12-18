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
 * @property string|null $userKey
 * @property string|null $secretKey
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class PengaturanWhatsapp extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
}
