<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalLibur extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $table = 'jadwal_liburs';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggalawal' => 'date',
        'tanggalakhir' => 'date',
    ];
}
