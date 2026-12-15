<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $period = $this->resolvePeriod($request->query('period'));

        $budgets = Budget::with('category')
            ->where('user_id', $user->id)
            ->where('period', $period)
            ->get()
            ->map(function (Budget $budget) {
                $usage = $budget->getUsage();

                return [
                    'budget' => $budget,
                    'usage' => $usage,
                    'remaining' => (float) $budget->limit_amount - $usage,
                    'percent' => $budget->getPercentUsed($usage),
                ];
            });

        $categories = $user->categories()
            ->where('type', Category::TYPE_EXPENSE)
            ->orderBy('name')
            ->get();

        return view('budgets.index', compact('budgets', 'categories', 'period'));
    }

    /**
     * Menyimpan anggaran. Jika kategori + periode sudah punya anggaran, batasnya diperbarui.
     */
    public function store(Request $request): RedirectResponse
    {
        $userId = $request->user()->id;

        $data = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(
                    fn ($q) => $q->where('user_id', $userId)->where('type', Category::TYPE_EXPENSE)
                ),
            ],
            'limit_amount' => ['required', 'numeric', 'min:1', 'max:999999999999'],
            'period' => ['required', 'date_format:Y-m'],
        ]);

        Budget::updateOrCreate(
            ['user_id' => $userId, 'category_id' => $data['category_id'], 'period' => $data['period']],
            ['limit_amount' => $data['limit_amount']],
        );

        return redirect()
            ->route('budgets.index', ['period' => $data['period']])
            ->with('success', 'Anggaran berhasil disimpan.');
    }

    public function destroy(Request $request, Budget $budget): RedirectResponse
    {
        abort_unless($budget->user_id === $request->user()->id, 403, 'Anda tidak berhak mengakses data ini.');

        $period = $budget->period;
        $budget->delete();

        return redirect()
            ->route('budgets.index', ['period' => $period])
            ->with('success', 'Anggaran berhasil dihapus.');
    }

    private function resolvePeriod(?string $period): string
    {
        if ($period && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period)) {
            return $period;
        }

        return Carbon::now()->format('Y-m');
    }
}
