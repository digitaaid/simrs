<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MutasiObatDetail extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $table = 'mutasi_obat_details';

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_expire' => 'date',
    ];

    public function mutasi()
    {
        return $this->belongsTo(MutasiObat::class, 'mutasi_obat_id');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }
}
