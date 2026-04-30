<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habit_id')->constrained()->cascadeOnDelete();
            $table->date('log_date');

            // Status: completed, skipped, failed, partial
            $table->enum('status', ['completed', 'skipped', 'failed', 'partial'])->default('completed');

            // For numeric/timer habits, the actual value done
            $table->decimal('value', 10, 2)->nullable();

            $table->text('note')->nullable();

            $table->timestamps();

            $table->unique(['habit_id', 'log_date']);
            $table->index('log_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habit_logs');
    }
};
