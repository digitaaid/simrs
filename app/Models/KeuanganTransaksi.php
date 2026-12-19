<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KeuanganTransaksi extends Model
{
    use LogsSimrsActivity;
    use SoftDeletes;

    protected $table = 'keuangan_transaksis';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
    ];

    public function akun()
    {
        return $this->belongsTo(KeuanganAkun::class, 'akun_id');
    }

    public function akunLawan()
    {
        return $this->belongsTo(KeuanganAkun::class, 'akun_lawan_id');
    }

    public static function generateNoBukti(string $jenis = 'PEMASUKAN'): string
    {
        $kodeJenis = match ($jenis) {
            'PEMASUKAN' => 'KM',
            'PENGELUARAN' => 'KK',
            default => 'JU',
        };
        $prefix = $kodeJenis.'-'.now()->format('Ymd').'-';
        $count = static::withTrashed()->where('no_bukti', 'like', $prefix.'%')->count() + 1;
        do {
            $kode = $prefix.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
            $count++;
        } while (static::withTrashed()->where('no_bukti', $kode)->exists());

        return $kode;
    }
}
