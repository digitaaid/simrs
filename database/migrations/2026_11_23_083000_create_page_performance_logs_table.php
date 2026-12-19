<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_performance_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('request_type', 20)->default('page'); // page | livewire
            $table->string('method', 10)->default('GET');
            $table->string('route_name', 150)->nullable()->index();
            $table->string('path', 255)->index();
            $table->string('livewire_component', 150)->nullable()->index();
            $table->string('livewire_action', 100)->nullable();
            $table->unsignedSmallInteger('status_code')->default(200);
            $table->unsignedInteger('duration_ms')->default(0)->index();
            $table->unsignedInteger('query_count')->default(0);
            $table->unsignedInteger('query_time_ms')->default(0);
            $table->unsignedInteger('slowest_query_ms')->default(0);
            $table->text('slowest_query_sql')->nullable();
            $table->decimal('memory_mb', 8, 2)->default(0);
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['created_at', 'duration_ms'], 'ppl_created_duration_idx');
            $table->index(['request_type', 'created_at'], 'ppl_type_created_idx');
            $table->index(['path', 'created_at'], 'ppl_path_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_performance_logs');
    }
};
