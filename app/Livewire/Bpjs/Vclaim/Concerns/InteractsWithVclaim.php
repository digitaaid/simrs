<?php

namespace App\Livewire\Bpjs\Vclaim\Concerns;

use App\Http\Controllers\VclaimController;
use Illuminate\Http\Request;

trait InteractsWithVclaim
{
    /**
     * Panggil endpoint VClaim via VclaimController dengan error handling seragam.
     */
    protected function callVclaim(string $method, array $params = [], bool $flashSuccess = false, bool $flashError = true): ?object
    {
        try {
            $api = new VclaimController();
            $request = new Request($params);
            $res = $api->{$method}($request);

            $code = data_get($res, 'metadata.code');
            $message = data_get($res, 'metadata.message', 'Terjadi kesalahan pada server BPJS');

            if ($code == 200) {
                if ($flashSuccess) {
                    flash($message, 'success');
                }
                return $res;
            }

            if ($flashError) {
                flash($message, 'danger');
            }
            return $res;
        } catch (\Throwable $th) {
            if ($flashError) {
                flash('Gagal menghubungi VClaim BPJS: ' . $th->getMessage(), 'danger');
            }
            return null;
        }
    }

    /**
     * Konversi response array/stdClass menjadi array asosiatif agar aman di-hydrate oleh Livewire.
     */
    protected function toArrayList(mixed $items): array
    {
        if (empty($items)) {
            return [];
        }
        return json_decode(json_encode($items), true) ?? [];
    }
}
