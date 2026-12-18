<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $slug
 * @property string $name
 * @property string|null $user_id
 * @property string|null $base_url
 * @property string|null $auth_url
 * @property string|null $user_key
 * @property string|null $secret_key
 * @property string|null $description
 * @property string $user
 * @property string $pic
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Integration extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
}
