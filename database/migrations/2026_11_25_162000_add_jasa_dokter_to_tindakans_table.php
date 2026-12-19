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
        Schema::table('tindakans', function (Blueprint $table) {
            if (! Schema::hasColumn('tindakans', 'jasa_dokter')) {
                $table->string('jasa_dokter')->default(0)->after('jasa_pelayanan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tindakans', function (Blueprint $table) {
            if (Schema::hasColumn('tindakans', 'jasa_dokter')) {
                $table->dropColumn('jasa_dokter');
            }
        });
    }
};
