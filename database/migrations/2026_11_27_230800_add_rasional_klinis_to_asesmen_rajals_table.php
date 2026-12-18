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
            if (! Schema::hasColumn('asesmen_rajals', 'rasional_klinis')) {
                $table->text('rasional_klinis')->nullable()->after('diagnosa_keperawatan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            if (Schema::hasColumn('asesmen_rajals', 'rasional_klinis')) {
                $table->dropColumn('rasional_klinis');
            }
        });
    }
};
