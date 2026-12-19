<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('activity_logs')) {
            return;
        }

        $driver = DB::getDriverName();
        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        $hasPrimary = count(DB::select("SHOW INDEX FROM `activity_logs` WHERE Key_name = 'PRIMARY'")) > 0;
        $column = DB::selectOne("SHOW COLUMNS FROM `activity_logs` LIKE 'id'");
        $isAutoIncrement = $column && str_contains(strtolower((string) ($column->Extra ?? '')), 'auto_increment');

        if (! $hasPrimary && ! $isAutoIncrement) {
            DB::statement('ALTER TABLE `activity_logs` ADD PRIMARY KEY (`id`), MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        } elseif (! $hasPrimary) {
            DB::statement('ALTER TABLE `activity_logs` ADD PRIMARY KEY (`id`)');
        } elseif (! $isAutoIncrement) {
            DB::statement('ALTER TABLE `activity_logs` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan ke kondisi tanpa AUTO_INCREMENT demi integritas data.
    }
};
