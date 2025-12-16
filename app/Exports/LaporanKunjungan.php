<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Maatwebsite\Excel\Concerns\FromCollection;

class LaporanKunjungan implements FromCollection
{
    protected $tanggal;

    public function __construct($tanggal = null)
    {
        $this->tanggal = $tanggal;
    }
    /**
     * @return \Illuminate\Support\Collection
     */

    public function collection()
    {
        //
        $kunjungan = Kunjungan::whereDate('tgl_masuk', $this->tanggal)
            ->get();
        dd($kunjungan);
    }
}
