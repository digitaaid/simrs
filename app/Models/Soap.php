<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $kunjungan_id
 * @property Carbon $tanggal
 * @property string $ppa
 * @property string|null $tipe
 * @property string|null $subject
 * @property string|null $object
 * @property string|null $assesment
 * @property string|null $plan
 * @property string|null $implementation
 * @property string|null $evaluation
 * @property string|null $revised
 * @property string|null $pic
 * @property string|null $user
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Soap extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];
}
