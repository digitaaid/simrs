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
        Schema::table('pengaturan_satu_sehats', function (Blueprint $table) {
            $table->text('userKey')->nullable()->change();
            $table->text('secretKey')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaturan_satu_sehats', function (Blueprint $table) {
            $table->string('userKey')->nullable()->change();
            $table->string('secretKey')->nullable()->change();
        });
    }
};
