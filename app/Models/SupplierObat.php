<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nama
 * @property string $alamat
 * @property string|null $distributor
 * @property string|null $kontak
 * @property string|null $email
 * @property string|null $nohp
 * @property string $pic
 * @property string $user
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class SupplierObat extends Model
{
    use HasFactory;
    use LogsSimrsActivity;
    use SoftDeletes;

    protected $fillable = [
        'nama',
        'alamat',
        'kontak',
        'email',
        'nohp',
        'pic',
        'user',
        'distributor',
    ];
}
