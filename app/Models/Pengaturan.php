<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nama
 * @property string|null $nama_panjang
 * @property string|null $ip_public
 * @property string|null $logo_icon
 * @property string|null $auth_img
 * @property string|null $anjungan_color
 * @property string|null $anjungan_qr
 * @property string|null $anjungan_img_info
 * @property string|null $logo_karcis
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Pengaturan extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

}
