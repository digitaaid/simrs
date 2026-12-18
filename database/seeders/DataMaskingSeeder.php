<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Services\DataMaskingService;
use Illuminate\Database\Seeder;

class DataMaskingSeeder extends Seeder
{
    /**
     * Jalankan anonimisasi data sensitif khusus environment non-produksi.
     */
    public function run(DataMaskingService $maskingService): void
    {
        $summary = $maskingService->maskAll();

        if ($this->command !== null) {
            foreach ($summary as $table => $count) {
                $this->command->info("Data masking [{$table}]: {$count} baris disamarkan.");
            }
        }
    }
}
