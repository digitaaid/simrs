<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nama
 * @property string $norm
 * @property string|null $nik
 * @property string|null $nomorkartu
 * @property \Illuminate\Support\Carbon $tanggal
 * @property string $filename
 * @property string $fileurl
 * @property string $pemeriksaan
 * @property string $hasil
 * @property string $user
 * @property string $pic
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class HasilLaboratorium extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

}
