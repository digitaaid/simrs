<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KeuanganAkun extends Model
{
    use LogsSimrsActivity;
    use SoftDeletes;

    protected $table = 'keuangan_akuns';

    protected $guarded = ['id'];

    protected $casts = [
        'saldo_awal' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function transaksis()
    {
        return $this->hasMany(KeuanganTransaksi::class, 'akun_id');
    }

    public static function tipeOptions(): array
    {
        return [
            'aset' => 'Aset / Harta',
            'kewajiban' => 'Kewajiban / Hutang',
            'ekuitas' => 'Ekuitas / Modal',
            'pendapatan' => 'Pendapatan',
            'beban' => 'Beban / Biaya',
        ];
    }
}
