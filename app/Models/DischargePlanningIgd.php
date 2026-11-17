<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $kunjungan_id
 * @property string $kodekunjungan
 * @property \Illuminate\Support\Carbon|null $tgl_masuk
 * @property \Illuminate\Support\Carbon|null $tgl_keluar
 * @property string|null $diagnosa_masuk
 * @property string|null $diagnosa_keluar
 * @property string|null $keadaan_pulang
 * @property string|null $kriteria_pemulangan
 * @property \Illuminate\Support\Carbon|null $kontrol_tanggal
 * @property string|null $kontrol_waktu
 * @property string|null $kontrol_unit
 * @property string|null $kontak_darurat_instruksi
 * @property string|null $lanjutan_perawatan
 * @property string|null $aturan_diet
 * @property array|null $obat_pulang
 * @property string|null $hasil_lab
 * @property string|null $lain_lain
 * @property \Illuminate\Support\Carbon|null $tanggal_ttd
 * @property string|null $pasien_keluarga
 * @property string|null $perawat
 * @property string|null $dokter
 * @property string|null $pic
 * @property int|null $user
 * @property string|null $id_careplan
 * @property string|null $id_servicerequest_rtl
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class DischargePlanningIgd extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_masuk' => 'date',
        'tgl_keluar' => 'date',
        'kontrol_tanggal' => 'date',
        'tanggal_ttd' => 'date',
        'obat_pulang' => 'array',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public static function keadaanPulangOptions(): array
    {
        return [
            'Sembuh',
            'Meneruskan berobat jalan',
            'Rujuk',
            'Pulang paksa',
            'Lari',
            'Meninggal',
        ];
    }
}
