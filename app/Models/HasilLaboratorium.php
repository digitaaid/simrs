<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nama
 * @property string $norm
 * @property string|null $nik
 * @property string|null $nomorkartu
 * @property Carbon $tanggal
 * @property string $filename
 * @property string $fileurl
 * @property string $pemeriksaan
 * @property string $hasil
 * @property string $user
 * @property string $pic
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class HasilLaboratorium extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $guarded = ['id'];
}
