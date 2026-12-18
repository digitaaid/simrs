<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SbarTbak extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $table = 'sbar_tbaks';

    protected $guarded = ['id'];

    protected $casts = [
        'waktu_sbar' => 'datetime',
        'waktu_tbak' => 'datetime',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }
}
