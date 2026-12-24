<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $unit_id
 * @property string $koderuang
 * @property string $namaruang
 * @property string $kodekelas
 * @property string $kapasitastotal
 * @property string $kapasitaspria
 * @property string $kapasitaswanita
 * @property string $kapasitaspriawanita
 * @property string $status
 * @property string $pic
 * @property string $user
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Kamar extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    public function beds()
    {
        return $this->hasMany(Bed::class);
    }
}
