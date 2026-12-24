<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TelaahResep extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'adm_kejelasan_tulisan' => 'boolean',
        'adm_identitas_pasien' => 'boolean',
        'adm_identitas_dokter' => 'boolean',
        'adm_tanggal_resep' => 'boolean',
        'far_bentuk_sediaan' => 'boolean',
        'far_kekuatan_dosis' => 'boolean',
        'far_jumlah_obat' => 'boolean',
        'far_stabilitas_kompatibilitas' => 'boolean',
        'kli_tepat_indikasi' => 'boolean',
        'kli_tepat_dosis' => 'boolean',
        'kli_aturan_penggunaan' => 'boolean',
        'kli_duplikasi_obat' => 'boolean',
        'kli_alergi_obat' => 'boolean',
        'kli_interaksi_obat' => 'boolean',
        'kli_kontraindikasi' => 'boolean',
        'pio_diberikan' => 'boolean',
    ];

    public function resepObat(): BelongsTo
    {
        return $this->belongsTo(ResepObat::class, 'resep_obat_id');
    }
}
