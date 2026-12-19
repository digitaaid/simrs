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
        Schema::table('triase_igds', function (Blueprint $table) {
            $table->string('sistole')->nullable()->after('tekanan_darah');
            $table->string('diastole')->nullable()->after('sistole');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('triase_igds', function (Blueprint $table) {
            $table->dropColumn(['sistole', 'diastole']);
        });
    }
};
