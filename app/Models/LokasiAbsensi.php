<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $latitude
 * @property string $longitude
 * @property string $radius
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class LokasiAbsensi extends Model
{
    use HasFactory, LogsSimrsActivity;

    protected $guarded = ['id'];
}
