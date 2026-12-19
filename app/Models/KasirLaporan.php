<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KasirLaporan extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $table = 'kasir_laporans';

    protected $fillable = [
        'kode_laporan',
        'kasir_shift_id',
        'user_id',
        'nama_kasir',
        'waktu_buka',
        'waktu_tutup',
        'modal_awal',
        'jumlah_transaksi',
        'jumlah_rajal',
        'jumlah_ranap',
        'jumlah_igd',
        'total_layanan',
        'total_farmasi',
        'total_diskon',
        'total_tagihan',
        'total_tunai',
        'total_non_tunai',
        'total_bpjs',
        'total_asuransi_piutang',
        'total_penerimaan',
        'saldo_sistem',
        'saldo_aktual_kas',
        'selisih_kas',
        'catatan',
    ];

    protected $casts = [
        'waktu_buka' => 'datetime',
        'waktu_tutup' => 'datetime',
        'modal_awal' => 'decimal:2',
        'total_layanan' => 'decimal:2',
        'total_farmasi' => 'decimal:2',
        'total_diskon' => 'decimal:2',
        'total_tagihan' => 'decimal:2',
        'total_tunai' => 'decimal:2',
        'total_non_tunai' => 'decimal:2',
        'total_bpjs' => 'decimal:2',
        'total_asuransi_piutang' => 'decimal:2',
        'total_penerimaan' => 'decimal:2',
        'saldo_sistem' => 'decimal:2',
        'saldo_aktual_kas' => 'decimal:2',
        'selisih_kas' => 'decimal:2',
    ];

    public function shift(): BelongsTo
    {
        return $this->belongsTo(KasirShift::class, 'kasir_shift_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function generateKodeLaporan(): string
    {
        $prefix = 'LPK-'.now()->format('Ymd').'-';
        $count = static::withTrashed()->where('kode_laporan', 'like', $prefix.'%')->count() + 1;

        do {
            $kode = $prefix.str_pad((string) $count, 3, '0', STR_PAD_LEFT);
            $exists = static::withTrashed()->where('kode_laporan', $kode)->exists();
            $count++;
        } while ($exists);

        return $kode;
    }
}
