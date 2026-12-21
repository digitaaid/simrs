<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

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
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Dokter extends Model
{
    use HasFactory, LogsSimrsActivity, SoftDeletes;

    protected $guarded = ['id'];
}
