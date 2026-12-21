<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaturanEklaim extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected string $activityLogName = 'INACBG Pengaturan';
}
