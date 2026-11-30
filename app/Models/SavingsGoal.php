<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavingsGoal extends Model
{
    public const STATUS_ACHIEVED = 'Tercapai';

    public const STATUS_NOT_ACHIEVED = 'Belum Tercapai';

    protected $fillable = ['user_id', 'goal_name', 'target_amount', 'current_amount', 'deadline'];

    protected function casts(): array
    {
        return [
            'target_amount' => 'decimal:2',
            'current_amount' => 'decimal:2',
            'deadline' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Persentase progres (maksimal 100).
     */
    public function getProgress(): float
    {
        $target = (float) $this->target_amount;
        if ($target <= 0) {
            return 0.0;
        }

        return min(100.0, round(((float) $this->current_amount / $target) * 100, 1));
    }

    public function isAchieved(): bool
    {
        return (float) $this->current_amount >= (float) $this->target_amount;
    }

    public function getStatus(): string
    {
        return $this->isAchieved() ? self::STATUS_ACHIEVED : self::STATUS_NOT_ACHIEVED;
    }

    public function getRemaining(): float
    {
        return max(0.0, (float) $this->target_amount - (float) $this->current_amount);
    }

    /**
     * Menambah jumlah tabungan yang terkumpul.
     */
    public function updateProgress(float $amount): void
    {
        $this->current_amount = (float) $this->current_amount + $amount;
        $this->save();
    }
}
