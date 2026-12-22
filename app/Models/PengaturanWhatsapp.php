<?php

namespace App\Models;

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
 */
class PengaturanWhatsapp extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $guarded = ['id'];
}
