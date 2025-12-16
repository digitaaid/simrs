<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class LaporanKunjungan implements FromCollection, WithHeadings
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
        // ambil data dengan relasi yang diperlukan
        $kunjungan = Kunjungan::with(['pasien', 'dokters', 'units', 'pic1'])
            ->when($this->tanggal, function ($q) {
                return $q->whereDate('tgl_masuk', $this->tanggal);
            })->get();

        // map ke format yang sesuai dengan headings (urut sesuai headings)
        return $kunjungan->values()->map(function ($k, $index) {
            return [
                $index + 1, // No
                $k->tgl_masuk ? Carbon::parse($k->tgl_masuk)->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s') : null, // Tanggal Masuk
                $k->kode, // Kodebooking
                $k->norm, // No RM
                $k->nama, // Nama
                $k->nomorkartu, // No BPJS
                $k->pasien->nohp ?? null, // No HP
                $k->units->nama ?? $k->unit, // Unit
                $k->dokters->nama ?? $k->dokter, // Dokter
                $k->sep, // SEP
                $k->pic1->name ?? $k->user1, // Pendaftaran
            ];
        });
    }
    public function headings(): array
    {
        return [
            'No',
            'Tanggal Masuk',
            'Kodebooking',
            'No RM',
            'Nama',
            'No BPJS',
            'No HP',
            'Unit',
            'Dokter',
            'SEP',
            'Pendaftaran',
        ];
    }
}
