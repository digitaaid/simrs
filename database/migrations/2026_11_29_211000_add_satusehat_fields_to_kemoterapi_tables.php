<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resep_kemoterapis', function (Blueprint $table) {
            if (! Schema::hasColumn('resep_kemoterapis', 'satusehat_bundle_id')) {
                $table->string('satusehat_bundle_id', 100)->nullable()->after('apoteker');
            }
            if (! Schema::hasColumn('resep_kemoterapis', 'satusehat_synced_at')) {
                $table->timestamp('satusehat_synced_at')->nullable()->after('satusehat_bundle_id');
            }
        });

        Schema::table('resep_kemoterapi_details', function (Blueprint $table) {
            if (! Schema::hasColumn('resep_kemoterapi_details', 'id_medication')) {
                $table->string('id_medication', 100)->nullable()->after('tgl_expire');
            }
            if (! Schema::hasColumn('resep_kemoterapi_details', 'id_medication_request')) {
                $table->string('id_medication_request', 100)->nullable()->after('id_medication');
            }
            if (! Schema::hasColumn('resep_kemoterapi_details', 'id_medication_dispense')) {
                $table->string('id_medication_dispense', 100)->nullable()->after('id_medication_request');
            }
        });
    }

    public function down(): void
    {
        Schema::table('resep_kemoterapi_details', function (Blueprint $table) {
            foreach (['id_medication', 'id_medication_request', 'id_medication_dispense'] as $col) {
                if (Schema::hasColumn('resep_kemoterapi_details', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('resep_kemoterapis', function (Blueprint $table) {
            foreach (['satusehat_bundle_id', 'satusehat_synced_at'] as $col) {
                if (Schema::hasColumn('resep_kemoterapis', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
