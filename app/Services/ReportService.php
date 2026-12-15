<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;

/**
 * Penyusun laporan keuangan (kelas Report pada class diagram SDD).
 */
class ReportService
{
    public const MONTH_LABELS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    /**
     * Rekap pemasukan, pengeluaran, selisih, dan rincian per kategori pada periode tertentu.
     *
     * @return array{start_date:string,end_date:string,total_income:float,total_expense:float,balance_difference:float,by_category:array<int,array{category:string,type:string,total:float}>}
     */
    public function generate(User $user, string $start, string $end): array
    {
        $transactions = Transaction::query()
            ->with('category')
            ->ofUser($user->id)
            ->between($start, $end)
            ->get();

        $income = (float) $transactions->where('type', Transaction::TYPE_INCOME)->sum(fn ($t) => (float) $t->amount);
        $expense = (float) $transactions->where('type', Transaction::TYPE_EXPENSE)->sum(fn ($t) => (float) $t->amount);

        $byCategory = $transactions
            ->groupBy('category_id')
            ->map(fn ($group) => [
                'category' => $group->first()->category->name,
                'type' => $group->first()->type,
                'total' => (float) $group->sum(fn ($t) => (float) $t->amount),
            ])
            ->sortByDesc('total')
            ->values()
            ->all();

        return [
            'start_date' => $start,
            'end_date' => $end,
            'total_income' => $income,
            'total_expense' => $expense,
            'balance_difference' => $income - $expense,
            'by_category' => $byCategory,
        ];
    }

    /**
     * Data grafik bulanan (12 bulan) untuk satu tahun.
     *
     * @return array{months:array<int,array{label:string,income:float,expense:float}>,max:float}
     */
    public function monthly(User $user, int $year): array
    {
        $rows = Transaction::query()
            ->ofUser($user->id)
            ->between("$year-01-01", "$year-12-31")
            ->get(['transaction_date', 'type', 'amount']);

        $months = [];
        foreach (self::MONTH_LABELS as $index => $label) {
            $months[$index + 1] = ['label' => $label, 'income' => 0.0, 'expense' => 0.0];
        }

        foreach ($rows as $row) {
            $month = (int) $row->transaction_date->format('n');
            $key = $row->type === Transaction::TYPE_INCOME ? 'income' : 'expense';
            $months[$month][$key] += (float) $row->amount;
        }

        $max = 0.0;
        foreach ($months as $month) {
            $max = max($max, $month['income'], $month['expense']);
        }

        return ['months' => array_values($months), 'max' => $max];
    }
}
