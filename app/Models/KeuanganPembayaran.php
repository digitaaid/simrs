<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KeuanganPembayaran extends Model
{
    use LogsSimrsActivity;
    use SoftDeletes;

    protected $table = 'keuangan_pembayarans';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'total_layanan' => 'decimal:2',
        'total_farmasi' => 'decimal:2',
        'diskon' => 'decimal:2',
        'total_tagihan' => 'decimal:2',
        'jumlah_bayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
        'sisa_piutang' => 'decimal:2',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }

    public function kasirShift()
    {
        return $this->belongsTo(KasirShift::class, 'kasir_shift_id');
    }

    public function resepFarmasi()
    {
        return $this->belongsTo(ResepFarmasi::class, 'resep_farmasi_id');
    }

    public function details()
    {
        return $this->hasMany(KeuanganPembayaranDetail::class, 'pembayaran_id');
    }

    public static function metodeOptions(): array
    {
        return [
            'TUNAI' => 'Tunai (Cash)',
            'QRIS' => 'QRIS',
            'TRANSFER' => 'Transfer Bank',
            'DEBIT' => 'Kartu Debit / EDC',
            'BPJS' => 'Klaim BPJS / JKN',
            'ASURANSI' => 'Asuransi / Perusahaan',
            'PIUTANG' => 'Piutang Pasien',
        ];
    }

    public static function generateNoKwitansi(string $sumber = 'rajal'): string
    {
        $prefix = 'KW-'.strtoupper(substr($sumber, 0, 3)).'-'.now()->format('Ymd').'-';
        $count = static::withTrashed()->where('no_kwitansi', 'like', $prefix.'%')->count() + 1;
        do {
            $kode = $prefix.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
            $count++;
        } while (static::withTrashed()->where('no_kwitansi', $kode)->exists());

        return $kode;
    }
}
