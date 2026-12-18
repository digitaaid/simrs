<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturans', function (Blueprint $table) {
            if (! Schema::hasColumn('pengaturans', 'landing_page_aktif')) {
                $table->boolean('landing_page_aktif')->default(true)->after('kop_baris_kontak');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengaturans', function (Blueprint $table) {
            if (Schema::hasColumn('pengaturans', 'landing_page_aktif')) {
                $table->dropColumn('landing_page_aktif');
            }
        });
    }
};
