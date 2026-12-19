<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            if (! Schema::hasColumn('asesmen_rajals', 'keluhan_penyerta_snomed_code')) {
                $table->string('keluhan_penyerta_snomed_code')->nullable()->after('keluhan_utama_snomed_term');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'keluhan_penyerta_snomed_term')) {
                $table->string('keluhan_penyerta_snomed_term')->nullable()->after('keluhan_penyerta_snomed_code');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('asesmen_rajals', 'keluhan_penyerta_snomed_code') ? 'keluhan_penyerta_snomed_code' : null,
                Schema::hasColumn('asesmen_rajals', 'keluhan_penyerta_snomed_term') ? 'keluhan_penyerta_snomed_term' : null,
            ]));

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
