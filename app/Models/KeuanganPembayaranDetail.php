<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeuanganPembayaranDetail extends Model
{
    use LogsSimrsActivity;

    protected $table = 'keuangan_pembayaran_details';

    protected $guarded = ['id'];

    protected $casts = [
        'nominal' => 'decimal:2',
    ];

    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(KeuanganPembayaran::class, 'pembayaran_id');
    }
}
