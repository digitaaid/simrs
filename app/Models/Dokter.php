<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $nama
 * @property string $kode
 * @property string|null $kodejkn
 * @property string|null $nik
 * @property string|null $user_id
 * @property string|null $idpractitioner
 * @property string|null $title
 * @property string $gender
 * @property string|null $sip
 * @property string|null $image
 * @property bool $status
 * @property string $user
 * @property string $pic
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Dokter extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
}
