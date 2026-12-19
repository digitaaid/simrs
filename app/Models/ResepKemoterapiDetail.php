<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Model;

class ResepKemoterapiDetail extends Model
{
    use LogsSimrsActivity;

    protected $table = 'resep_kemoterapi_details';

    protected $guarded = ['id'];

    protected $casts = [
        'jumlah' => 'integer',
        'harga' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tgl_expire' => 'date',
    ];

    public function resepKemoterapi()
    {
        return $this->belongsTo(ResepKemoterapi::class, 'resep_kemoterapi_id');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }
}
