<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int|null $parent_id
 * @property string $nama
 * @property string $kode
 * @property string|null $kodejkn
 * @property string|null $idorganization
 * @property string|null $idlocation
 * @property string|null $satusehat_location_type
 * @property string|null $jenis
 * @property string|null $lokasi
 * @property string $status
 * @property string $user
 * @property string $pic
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Unit extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
}
