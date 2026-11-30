<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    protected $fillable = ['user_id', 'category_id', 'limit_amount', 'period'];

    protected function casts(): array
    {
        return [
            'limit_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Total pengeluaran pada kategori dan bulan anggaran ini.
     */
    public function getUsage(): float
    {
        $start = Carbon::parse($this->period.'-01')->startOfMonth();

        return (float) Transaction::query()
            ->where('user_id', $this->user_id)
            ->where('category_id', $this->category_id)
            ->where('type', Transaction::TYPE_EXPENSE)
            ->between($start->toDateString(), $start->copy()->endOfMonth()->toDateString())
            ->sum('amount');
    }

    /**
     * Sisa anggaran (bisa negatif bila anggaran terlampaui).
     */
    public function getRemainingBudget(): float
    {
        return (float) $this->limit_amount - $this->getUsage();
    }

    /**
     * Persentase penggunaan anggaran terhadap batas.
     */
    public function getPercentUsed(?float $usage = null): float
    {
        $limit = (float) $this->limit_amount;
        if ($limit <= 0) {
            return 0.0;
        }

        return round((($usage ?? $this->getUsage()) / $limit) * 100, 1);
    }
}
