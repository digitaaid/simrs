<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadPasien extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $table = 'file_upload_pasiens';

    protected $guarded = ['id'];

    public function resolvedFileUrl(): string
    {
        $raw = trim((string) ($this->fileurl ?? ''));
        if ($raw === '') {
            return '';
        }

        if (Str::contains($raw, '103.39.50.206')) {
            $raw = str_replace('103.39.50.206', '192.168.5.26', $raw);
            if (! Str::startsWith($raw, ['http://', 'https://'])) {
                $raw = 'http://'.ltrim($raw, '/');
            }

            return $raw;
        }

        if (Str::startsWith($raw, ['http://', 'https://'])) {
            return $raw;
        }

        return Storage::url($raw);
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }

    public function pasien()
    {
        return $this->hasOne(Pasien::class, 'norm', 'norm');
    }
}
