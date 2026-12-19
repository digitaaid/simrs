<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nama
 * @property string $slug
 * @property string $jam_masuk
 * @property string $jam_pulang
 * @property string $pic
 * @property string $user
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class ShiftAbsensi extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
}
