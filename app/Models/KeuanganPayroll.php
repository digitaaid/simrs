<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KeuanganPayroll extends Model
{
    use LogsSimrsActivity;
    use SoftDeletes;

    protected $table = 'keuangan_payrolls';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'gaji_pokok' => 'decimal:2',
        'tunjangan' => 'decimal:2',
        'jasa_medis' => 'decimal:2',
        'lembur_insentif' => 'decimal:2',
        'potongan_bpjs' => 'decimal:2',
        'potongan_pajak' => 'decimal:2',
        'potongan_lain' => 'decimal:2',
        'total_terima' => 'decimal:2',
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function generateNoSlip(string $periode): string
    {
        $ym = str_replace('-', '', $periode);
        $prefix = 'SLIP-'.$ym.'-';
        $count = static::withTrashed()->where('no_slip', 'like', $prefix.'%')->count() + 1;
        do {
            $kode = $prefix.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
            $count++;
        } while (static::withTrashed()->where('no_slip', $kode)->exists());

        return $kode;
    }
}
