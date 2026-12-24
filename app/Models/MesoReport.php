<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MesoReport extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_kejadian' => 'date',
    ];

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }

    public function resepObat(): BelongsTo
    {
        return $this->belongsTo(ResepObat::class, 'resep_obat_id');
    }
}
