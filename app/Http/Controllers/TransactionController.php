<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Riwayat transaksi + filter tanggal, kategori, dan jenis.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'category_id' => ['nullable', 'integer'],
            'type' => ['nullable', 'in:pemasukan,pengeluaran'],
        ]);

        $user = $request->user();

        $query = Transaction::query()
            ->ofUser($user->id)
            ->between($filters['start_date'] ?? null, $filters['end_date'] ?? null);

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        $totalIncome = (float) (clone $query)->where('type', Transaction::TYPE_INCOME)->sum('amount');
        $totalExpense = (float) (clone $query)->where('type', Transaction::TYPE_EXPENSE)->sum('amount');

        $transactions = $query
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = $user->categories()->orderBy('type')->orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'categories', 'totalIncome', 'totalExpense', 'filters'));
    }

    public function create(Request $request): View
    {
        $type = $request->query('type') === Transaction::TYPE_EXPENSE
            ? Transaction::TYPE_EXPENSE
            : Transaction::TYPE_INCOME;

        return view('transactions.create', [
            'type' => $type,
            'categories' => $request->user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function store(TransactionRequest $request): RedirectResponse
    {
        $request->user()->transactions()->create($request->validated());

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        $this->authorizeOwner($request, $transaction);

        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => $request->user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function update(TransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeOwner($request, $transaction);

        $transaction->update($request->validated());

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeOwner($request, $transaction);

        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Pastikan transaksi milik pengguna yang sedang login (SDD 2.3).
     */
    private function authorizeOwner(Request $request, Transaction $transaction): void
    {
        abort_unless($transaction->user_id === $request->user()->id, 403, 'Anda tidak berhak mengakses data ini.');
    }
}
