<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            if (! Schema::hasColumn('asesmen_rajals', 'keluhan_penyerta_snomed_items')) {
                $table->json('keluhan_penyerta_snomed_items')->nullable()->after('keluhan_penyerta_snomed_term');
            }
        });
    }

    public function down(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            if (Schema::hasColumn('asesmen_rajals', 'keluhan_penyerta_snomed_items')) {
                $table->dropColumn('keluhan_penyerta_snomed_items');
            }
        });
    }
};
