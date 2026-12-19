<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            if (!Schema::hasColumn('obats', 'is_double_ppn')) {
                $table->boolean('is_double_ppn')->default(false)->after('ppn');
            }
        });
    }

    public function down(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            if (Schema::hasColumn('obats', 'is_double_ppn')) {
                $table->dropColumn('is_double_ppn');
            }
        });
    }
};
