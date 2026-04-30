<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Habit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'name', 'description', 'color', 'icon',
        'type', 'target_value', 'unit', 'target_type',
        'frequency', 'frequency_days', 'frequency_count', 'frequency_interval',
        'reminder_time', 'priority', 'start_date', 'end_date',
        'is_archived', 'sort_order',
    ];

    protected $casts = [
        'frequency_days' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_archived' => 'boolean',
        'target_value' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(HabitLog::class);
    }

    /**
     * Whether this habit is scheduled for the given date.
     */
    public function isScheduledFor(Carbon $date): bool
    {
        if ($date->lt($this->start_date)) return false;
        if ($this->end_date && $date->gt($this->end_date)) return false;

        return match ($this->frequency) {
            'daily' => true,
            'specific_days' => in_array($date->dayOfWeekIso, $this->frequency_days ?? []),
            'every_x_days' => ((int) $this->start_date->diffInDays($date)) % max(1, (int) $this->frequency_interval) === 0,
            // For x_per_week / x_per_month we treat every day as "available" — completion measured against count
            'x_per_week', 'x_per_month' => true,
            default => true,
        };
    }

    public function logFor(Carbon $date): ?HabitLog
    {
        return $this->logs()->where('log_date', $date->toDateString())->first();
    }

    public function isCompletedOn(Carbon $date): bool
    {
        $log = $this->logFor($date);
        if (!$log) return false;
        if ($log->status !== 'completed' && $log->status !== 'partial') return false;

        if ($this->type === 'yes_no') {
            return $log->status === 'completed';
        }

        // numeric / timer
        if ($this->target_value === null) return $log->status === 'completed';

        return match ($this->target_type) {
            'at_least' => $log->value >= $this->target_value,
            'less_than' => $log->value < $this->target_value,
            'exactly' => (float)$log->value === (float)$this->target_value,
            'any' => $log->value > 0,
            default => false,
        };
    }

    /**
     * Current streak: consecutive scheduled days completed up to (and including) today.
     */
    public function currentStreak(): int
    {
        $streak = 0;
        $cursor = Carbon::today();
        // Walk backward up to ~2 years to keep it bounded
        $maxLookback = 730;

        while ($maxLookback-- > 0) {
            if ($cursor->lt($this->start_date)) break;

            if ($this->isScheduledFor($cursor)) {
                if ($this->isCompletedOn($cursor)) {
                    $streak++;
                } else {
                    // Today not yet completed shouldn't break streak; only past days break it
                    if ($cursor->isToday()) {
                        $cursor->subDay();
                        continue;
                    }
                    break;
                }
            }
            $cursor->subDay();
        }

        return $streak;
    }

    /**
     * Best (longest) streak ever.
     */
    public function bestStreak(): int
    {
        $best = 0;
        $current = 0;
        $cursor = $this->start_date->copy();
        $today = Carbon::today();

        while ($cursor->lte($today)) {
            if ($this->isScheduledFor($cursor)) {
                if ($this->isCompletedOn($cursor)) {
                    $current++;
                    $best = max($best, $current);
                } else {
                    $current = 0;
                }
            }
            $cursor->addDay();
        }
        return $best;
    }

    /**
     * Completion rate (0..1) over the last $days days (scheduled days only).
     */
    public function completionRate(int $days = 30): float
    {
        $scheduled = 0;
        $completed = 0;
        $cursor = Carbon::today()->subDays($days - 1);
        $today = Carbon::today();

        while ($cursor->lte($today)) {
            if ($this->isScheduledFor($cursor)) {
                $scheduled++;
                if ($this->isCompletedOn($cursor)) $completed++;
            }
            $cursor->addDay();
        }
        return $scheduled === 0 ? 0 : $completed / $scheduled;
    }
}
