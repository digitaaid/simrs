<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KeuanganHutangPembayaran extends Model
{
    use LogsSimrsActivity;
    use SoftDeletes;

    protected $table = 'keuangan_hutang_pembayarans';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'nominal' => 'decimal:2',
    ];

    public function hutang(): BelongsTo
    {
        return $this->belongsTo(KeuanganHutangSupplier::class, 'hutang_supplier_id');
    }

    public static function generateNoBukti(): string
    {
        $prefix = 'BHT-'.now()->format('Ymd').'-';
        $count = static::withTrashed()->where('no_bukti', 'like', $prefix.'%')->count() + 1;

        do {
            $kode = $prefix.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
            $count++;
        } while (static::withTrashed()->where('no_bukti', $kode)->exists());

        return $kode;
    }
}
