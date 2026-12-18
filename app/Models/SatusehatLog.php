<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int|null $kunjungan_id
 * @property string|null $kodekunjungan
 * @property string $resource_type
 * @property string|null $local_table
 * @property int|null $local_id
 * @property string|null $satusehat_id
 * @property string $method
 * @property string $status
 * @property string|null $request_payload
 * @property string|null $response_payload
 * @property string|null $error_message
 * @property \Illuminate\Support\Carbon|null $synced_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class SatusehatLog extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'synced_at' => 'datetime',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
}
