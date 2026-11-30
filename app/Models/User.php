<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    public function savingsGoals(): HasMany
    {
        return $this->hasMany(SavingsGoal::class);
    }

    /**
     * Saldo = total pemasukan - total pengeluaran, dihitung sampai tanggal $until
     * (format Y-m-d, inklusif). Tanpa argumen berarti seluruh transaksi.
     */
    public function balance(?string $until = null): float
    {
        $income = (float) Transaction::ofUser($this->id)
            ->where('type', Transaction::TYPE_INCOME)->between(null, $until)->sum('amount');
        $expense = (float) Transaction::ofUser($this->id)
            ->where('type', Transaction::TYPE_EXPENSE)->between(null, $until)->sum('amount');

        return $income - $expense;
    }
}
