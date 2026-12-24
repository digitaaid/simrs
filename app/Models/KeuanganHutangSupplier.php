<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class KeuanganHutangSupplier extends Model
{
    use LogsSimrsActivity;
    use SoftDeletes;

    protected $table = 'keuangan_hutang_suppliers';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_faktur' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'total_hutang' => 'decimal:2',
        'total_dibayar' => 'decimal:2',
        'sisa_hutang' => 'decimal:2',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(SupplierObat::class, 'supplier_id');
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(KeuanganHutangPembayaran::class, 'hutang_supplier_id');
    }

    public static function generateNoHutang(): string
    {
        $prefix = 'HTG-'.now()->format('Ymd').'-';
        $count = static::withTrashed()->where('no_hutang', 'like', $prefix.'%')->count() + 1;

        do {
            $kode = $prefix.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
            $count++;
        } while (static::withTrashed()->where('no_hutang', $kode)->exists());

        return $kode;
    }
}
