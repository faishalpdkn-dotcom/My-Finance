<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard per bulan. Bulan dipilih lewat ?bulan=YYYY-MM (default: bulan berjalan).
     * Pemasukan, pengeluaran, transaksi, dan anggaran hanya untuk bulan terpilih.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $period = $this->resolvePeriod($request->query('bulan'));
        $monthStart = Carbon::parse($period.'-01')->startOfMonth();
        $start = $monthStart->toDateString();
        $end = $monthStart->copy()->endOfMonth()->toDateString();

        $monthIncome = (float) Transaction::ofUser($user->id)
            ->where('type', Transaction::TYPE_INCOME)->between($start, $end)->sum('amount');
        $monthExpense = (float) Transaction::ofUser($user->id)
            ->where('type', Transaction::TYPE_EXPENSE)->between($start, $end)->sum('amount');

        $recent = Transaction::with('category')
            ->ofUser($user->id)
            ->between($start, $end)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $budgets = Budget::with('category')
            ->where('user_id', $user->id)
            ->where('period', $period)
            ->get()
            ->map(function (Budget $budget) {
                $usage = $budget->getUsage();

                return [
                    'budget' => $budget,
                    'usage' => $usage,
                    'percent' => $budget->getPercentUsed($usage),
                ];
            });

        $goals = SavingsGoal::where('user_id', $user->id)->orderByDesc('id')->limit(3)->get();

        return view('dashboard', [
            'period' => $period,
            'start' => $start,
            'end' => $end,
            'prevPeriod' => $monthStart->copy()->subMonthNoOverflow()->format('Y-m'),
            'nextPeriod' => $monthStart->copy()->addMonthNoOverflow()->format('Y-m'),
            'isCurrentMonth' => $period === now()->format('Y-m'),
            // Saldo kumulatif sampai akhir bulan yang dipilih
            'balance' => $user->balance($end),
            'monthIncome' => $monthIncome,
            'monthExpense' => $monthExpense,
            'monthDifference' => $monthIncome - $monthExpense,
            'recent' => $recent,
            'budgets' => $budgets,
            'goals' => $goals,
        ]);
    }

    private function resolvePeriod(?string $period): string
    {
        if ($period && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period)) {
            return $period;
        }

        return now()->format('Y-m');
    }
}
