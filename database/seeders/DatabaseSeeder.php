<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            ['name' => 'Demo User', 'password' => Hash::make('password')]
        );

        $cats = collect([
            ['name' => 'Health',      'color' => '#10b981', 'icon' => 'heart'],
            ['name' => 'Fitness',     'color' => '#ef4444', 'icon' => 'activity'],
            ['name' => 'Mindfulness', 'color' => '#8b5cf6', 'icon' => 'sun'],
            ['name' => 'Learning',    'color' => '#f59e0b', 'icon' => 'book'],
        ])->map(fn ($c) => Category::firstOrCreate(['user_id' => $user->id, 'name' => $c['name']], $c));

        $habits = [
            ['name' => 'Drink water',     'type' => 'numeric', 'target_value' => 8,  'unit' => 'glasses', 'color' => '#0ea5e9', 'category' => 'Health'],
            ['name' => 'Meditate',        'type' => 'timer',   'target_value' => 10, 'unit' => 'minutes', 'color' => '#8b5cf6', 'category' => 'Mindfulness'],
            ['name' => 'Read',            'type' => 'timer',   'target_value' => 30, 'unit' => 'minutes', 'color' => '#f59e0b', 'category' => 'Learning'],
            ['name' => 'Workout',         'type' => 'yes_no',  'color' => '#ef4444', 'frequency' => 'specific_days', 'frequency_days' => [1, 3, 5], 'category' => 'Fitness'],
            ['name' => 'No phone in bed', 'type' => 'yes_no',  'color' => '#6366f1', 'category' => 'Mindfulness'],
        ];

        foreach ($habits as $h) {
            $cat = $cats->firstWhere('name', $h['category'] ?? null);
            $habit = Habit::firstOrCreate(
                ['user_id' => $user->id, 'name' => $h['name']],
                array_merge([
                    'category_id' => $cat?->id,
                    'color' => $h['color'] ?? '#6366f1',
                    'type' => $h['type'] ?? 'yes_no',
                    'target_value' => $h['target_value'] ?? null,
                    'unit' => $h['unit'] ?? null,
                    'target_type' => 'at_least',
                    'frequency' => $h['frequency'] ?? 'daily',
                    'frequency_days' => $h['frequency_days'] ?? null,
                    'priority' => 'normal',
                    'start_date' => Carbon::today()->subDays(45),
                ], [])
            );

            // Seed logs for past 30 days, ~70% completion
            for ($i = 30; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                if (!$habit->isScheduledFor($date)) continue;
                if (rand(1, 10) <= 7) {
                    HabitLog::firstOrCreate(
                        ['habit_id' => $habit->id, 'log_date' => $date->toDateString()],
                        [
                            'status' => 'completed',
                            'value' => $habit->type !== 'yes_no' ? $habit->target_value : null,
                        ]
                    );
                }
            }
        }

        // Demo tasks
        Task::firstOrCreate(
            ['user_id' => $user->id, 'title' => 'Buy groceries'],
            ['priority' => 'normal', 'due_date' => Carbon::today()]
        );
        Task::firstOrCreate(
            ['user_id' => $user->id, 'title' => 'Pay credit card bill'],
            ['priority' => 'high', 'due_date' => Carbon::today()->addDays(2)]
        );
    }
}
