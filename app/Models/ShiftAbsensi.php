<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nama
 * @property string $slug
 * @property string $jam_masuk
 * @property string $jam_pulang
 * @property string $pic
 * @property string $user
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class ShiftAbsensi extends Model
{
    use HasFactory, LogsSimrsActivity;

    protected $guarded = ['id'];
}
