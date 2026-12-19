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
            if (! Schema::hasColumn('asesmen_rajals', 'ada_status_psikologis')) {
                $table->boolean('ada_status_psikologis')->default(false)->after('status_psikologi');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'status_psikologi_snomed_code')) {
                $table->string('status_psikologi_snomed_code', 50)->nullable()->after('ada_status_psikologis');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'status_psikologi_snomed_term')) {
                $table->text('status_psikologi_snomed_term')->nullable()->after('status_psikologi_snomed_code');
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
                Schema::hasColumn('asesmen_rajals', 'ada_status_psikologis') ? 'ada_status_psikologis' : null,
                Schema::hasColumn('asesmen_rajals', 'status_psikologi_snomed_code') ? 'status_psikologi_snomed_code' : null,
                Schema::hasColumn('asesmen_rajals', 'status_psikologi_snomed_term') ? 'status_psikologi_snomed_term' : null,
            ]));

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
