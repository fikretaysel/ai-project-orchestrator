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
        Schema::table('workflow_tasks', function (Blueprint $table) {
            $table->foreignId('depends_on_task_id')
                ->nullable()
                ->constrained('workflow_tasks')
                ->nullOnDelete();

            $table->json('input')->nullable();
            $table->json('output')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workflow_tasks', function (Blueprint $table) {
            $table->dropForeign(['depends_on_task_id']);

            $table->dropColumn([
                'depends_on_task_id',
                'input',
                'output'
            ]);
        });
    }
};
