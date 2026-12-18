<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('activity_logs') || ! Schema::hasTable('activity_log')) {
            return;
        }

        if (DB::table('activity_log')->exists()) {
            return;
        }

        DB::table('activity_logs')
            ->orderBy('id')
            ->chunkById(500, function ($rows) {
                $payload = [];

                foreach ($rows as $row) {
                    $userId = (int) ($row->user_id ?? 0);

                    $payload[] = [
                        'log_name' => $row->activity ?: 'default',
                        'description' => (string) ($row->description ?? ''),
                        'subject_type' => null,
                        'subject_id' => null,
                        'event' => null,
                        'causer_type' => $userId > 0 ? User::class : null,
                        'causer_id' => $userId > 0 ? $userId : null,
                        'attribute_changes' => null,
                        'properties' => null,
                        'ip_address' => $row->ip_address,
                        'user_agent' => $row->user_agent,
                        'device' => $row->device,
                        'browser' => $row->browser,
                        'platform' => $row->platform,
                        'created_at' => $row->created_at,
                        'updated_at' => $row->updated_at,
                    ];
                }

                if ($payload !== []) {
                    DB::table('activity_log')->insert($payload);
                }
            });
    }

    public function down(): void
    {
        // Data migrasi dari activity_logs dibiarkan aman saat rollback.
    }
};
