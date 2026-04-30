<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();

            $table->string('name');
            $table->text('description')->nullable();
            $table->string('color', 7)->default('#6366f1');
            $table->string('icon', 50)->default('check-circle');

            // Habit type: yes_no, numeric, timer
            $table->enum('type', ['yes_no', 'numeric', 'timer'])->default('yes_no');

            // For numeric/timer: target value & unit (e.g. 30 minutes, 8 glasses)
            $table->decimal('target_value', 10, 2)->nullable();
            $table->string('unit', 30)->nullable(); // glasses, minutes, pages, km
            $table->enum('target_type', ['at_least', 'less_than', 'exactly', 'any'])->default('at_least');

            // Frequency: daily, specific_days, x_per_week, x_per_month, every_x_days
            $table->enum('frequency', ['daily', 'specific_days', 'x_per_week', 'x_per_month', 'every_x_days'])->default('daily');
            // For specific_days: JSON array of weekdays [1,2,3,4,5] (Mon=1..Sun=7)
            $table->json('frequency_days')->nullable();
            // For x_per_week / x_per_month
            $table->integer('frequency_count')->nullable();
            // For every_x_days
            $table->integer('frequency_interval')->nullable();

            // Reminder time (HH:MM)
            $table->time('reminder_time')->nullable();

            // Priority: low, normal, high
            $table->enum('priority', ['low', 'normal', 'high'])->default('normal');

            $table->date('start_date');
            $table->date('end_date')->nullable();

            $table->boolean('is_archived')->default(false);
            $table->integer('sort_order')->default(0);

            $table->timestamps();

            $table->index(['user_id', 'is_archived']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habits');
    }
};
