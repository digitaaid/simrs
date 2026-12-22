<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $kode
 * @property string $slug
 * @property string $nama
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Jaminan extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $guarded = ['id'];
}
