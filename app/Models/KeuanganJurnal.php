<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class KeuanganJurnal extends Model
{
    use LogsSimrsActivity;
    use SoftDeletes;

    protected $table = 'keuangan_jurnals';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal' => 'date',
        'total_debit' => 'decimal:2',
        'total_kredit' => 'decimal:2',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(KeuanganJurnalDetail::class, 'jurnal_id');
    }

    public function reversedFrom(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reversed_from_id');
    }

    public static function generateNoJurnal(): string
    {
        $prefix = 'JRN-'.now()->format('Ymd').'-';
        $count = static::withTrashed()->where('no_jurnal', 'like', $prefix.'%')->count() + 1;

        do {
            $kode = $prefix.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
            $count++;
        } while (static::withTrashed()->where('no_jurnal', $kode)->exists());

        return $kode;
    }
}
