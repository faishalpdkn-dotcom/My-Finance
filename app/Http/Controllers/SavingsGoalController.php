<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Support\Format;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SavingsGoalController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $goals = SavingsGoal::where('user_id', $user->id)
            ->orderByDesc('id')
            ->get();

        return view('goals.index', [
            'goals' => $goals,
            // Saldo yang masih bisa dialokasikan ke tabungan
            'balance' => $user->balance(),
            'totalSaved' => (float) $goals->sum(fn ($g) => (float) $g->current_amount),
            'totalTarget' => (float) $goals->sum(fn ($g) => (float) $g->target_amount),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'goal_name' => ['required', 'string', 'max:100'],
            'target_amount' => ['required', 'numeric', 'min:1', 'max:999999999999'],
            'current_amount' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'deadline' => ['nullable', 'date'],
        ]);

        $data['current_amount'] = $data['current_amount'] ?? 0;

        $request->user()->savingsGoals()->create($data);

        return redirect()->route('goals.index')->with('success', 'Target tabungan berhasil dibuat.');
    }

    public function edit(Request $request, SavingsGoal $goal): View
    {
        $this->authorizeOwner($request, $goal);

        return view('goals.edit', compact('goal'));
    }

    public function update(Request $request, SavingsGoal $goal): RedirectResponse
    {
        $this->authorizeOwner($request, $goal);

        $data = $request->validate([
            'goal_name' => ['required', 'string', 'max:100'],
            'target_amount' => ['required', 'numeric', 'min:1', 'max:999999999999'],
            'current_amount' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'deadline' => ['nullable', 'date'],
        ]);

        $goal->update($data);

        return redirect()->route('goals.index')->with('success', 'Target tabungan berhasil diperbarui.');
    }

    /**
     * Setoran tabungan. Nominal setoran MENGURANGI saldo karena dicatat sebagai
     * transaksi pengeluaran pada kategori "Tabungan". Setoran ditolak jika melebihi saldo.
     */
    public function deposit(Request $request, SavingsGoal $goal): RedirectResponse
    {
        $this->authorizeOwner($request, $goal);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:999999999999'],
        ]);

        $user = $request->user();
        $amount = (float) $data['amount'];
        $available = $user->balance();

        if ($amount > $available) {
            return redirect()->route('goals.index')->withErrors([
                'amount' => 'Saldo tidak cukup untuk setoran '.Format::rupiah($amount).'. Saldo tersedia: '.Format::rupiah($available).'.',
            ]);
        }

        DB::transaction(function () use ($user, $goal, $amount) {
            $category = Category::firstOrCreate([
                'user_id' => $user->id,
                'name' => Category::SAVINGS_NAME,
                'type' => Category::TYPE_EXPENSE,
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'amount' => $amount,
                'type' => Transaction::TYPE_EXPENSE,
                'transaction_date' => now()->toDateString(),
                'description' => 'Setoran tabungan: '.$goal->goal_name,
            ]);

            $goal->updateProgress($amount);
        });

        $message = $goal->isAchieved()
            ? 'Selamat! Target "'.$goal->goal_name.'" telah tercapai. Saldo berkurang '.Format::rupiah($amount).'.'
            : 'Setoran '.Format::rupiah($amount).' berhasil. Saldo Anda berkurang dan tercatat sebagai pengeluaran kategori Tabungan.';

        return redirect()->route('goals.index')->with('success', $message);
    }

    public function destroy(Request $request, SavingsGoal $goal): RedirectResponse
    {
        $this->authorizeOwner($request, $goal);

        $goal->delete();

        return redirect()->route('goals.index')->with('success', 'Target tabungan berhasil dihapus. Transaksi setoran sebelumnya tetap tercatat di riwayat.');
    }

    private function authorizeOwner(Request $request, SavingsGoal $goal): void
    {
        abort_unless($goal->user_id === $request->user()->id, 403, 'Anda tidak berhak mengakses data ini.');
    }
}
