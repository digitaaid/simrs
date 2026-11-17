<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $kunjungan_id
 * @property \Illuminate\Support\Carbon $tanggal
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
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Soap extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];

}
