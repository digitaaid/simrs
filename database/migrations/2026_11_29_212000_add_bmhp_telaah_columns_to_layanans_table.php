<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            if (! Schema::hasColumn('layanans', 'bmhp_ditelaah_at')) {
                $table->timestamp('bmhp_ditelaah_at')->nullable()->after('depo');
            }
            if (! Schema::hasColumn('layanans', 'bmhp_ditelaah_oleh')) {
                $table->string('bmhp_ditelaah_oleh')->nullable()->after('bmhp_ditelaah_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            foreach (['bmhp_ditelaah_at', 'bmhp_ditelaah_oleh'] as $col) {
                if (Schema::hasColumn('layanans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
