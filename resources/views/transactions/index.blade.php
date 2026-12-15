@extends('layouts.app')
@use('App\Support\Format')

@section('title', 'Transaksi')
@section('heading', 'Riwayat Transaksi')

@section('content')
    <div style="display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap;">
        <a href="{{ route('transactions.create', ['type' => 'pemasukan']) }}" class="btn">+ Tambah Pemasukan</a>
        <a href="{{ route('transactions.create', ['type' => 'pengeluaran']) }}" class="btn btn-light">+ Tambah Pengeluaran</a>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('transactions.index') }}" class="filter-form">
            <div class="form-group">
                <label for="start_date">Dari Tanggal</label>
                <input type="date" id="start_date" name="start_date" value="{{ $filters['start_date'] ?? '' }}">
            </div>
            <div class="form-group">
                <label for="end_date">Sampai Tanggal</label>
                <input type="date" id="end_date" name="end_date" value="{{ $filters['end_date'] ?? '' }}">
            </div>
            <div class="form-group">
                <label for="type">Jenis</label>
                <select id="type" name="type">
                    <option value="">Semua</option>
                    <option value="pemasukan" {{ ($filters['type'] ?? '') === 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="pengeluaran" {{ ($filters['type'] ?? '') === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
            </div>
            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id">
                    <option value="">Semua</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) ($filters['category_id'] ?? '') === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }} ({{ $category->type }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-block">Filter</button>
            </div>
            <div class="form-group">
                <a href="{{ route('transactions.index') }}" class="btn btn-light btn-block">Reset</a>
            </div>
        </form>
    </div>

    <div class="grid grid-2" style="margin-bottom: 20px;">
        <div class="stat">
            <div class="label">Total Pemasukan (hasil filter)</div>
            <div class="value text-income">{{ Format::rupiah($totalIncome) }}</div>
        </div>
        <div class="stat">
            <div class="label">Total Pengeluaran (hasil filter)</div>
            <div class="value text-expense">{{ Format::rupiah($totalExpense) }}</div>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th><th>Jenis</th><th>Kategori</th><th>Keterangan</th>
                        <th class="text-right">Nominal</th><th></th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($transactions as $t)
                    <tr>
                        <td>{{ Format::tanggal($t->transaction_date) }}</td>
                        <td>
                            <span class="badge {{ $t->isIncome() ? 'badge-income' : 'badge-expense' }}">{{ ucfirst($t->type) }}</span>
                        </td>
                        <td>{{ $t->category->name }}</td>
                        <td>{{ $t->description ?: '-' }}</td>
                        <td class="text-right {{ $t->isIncome() ? 'text-income' : 'text-expense' }}">{{ Format::rupiah($t->amount) }}</td>
                        <td class="actions">
                            <a href="{{ route('transactions.edit', $t) }}" class="btn btn-light btn-sm">Edit</a>
                            <form method="POST" action="{{ route('transactions.destroy', $t) }}" data-confirm="Hapus transaksi ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Tidak ada transaksi yang sesuai.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($transactions->hasPages())
            <div style="margin-top: 14px; display:flex; gap:10px; justify-content:space-between; align-items:center; flex-wrap:wrap;">
                <span class="text-muted">Halaman {{ $transactions->currentPage() }} dari {{ $transactions->lastPage() }}</span>
                <div style="display:flex; gap:8px;">
                    @if ($transactions->onFirstPage())
                        <span class="btn btn-light btn-sm" style="opacity:.5;">&laquo; Sebelumnya</span>
                    @else
                        <a href="{{ $transactions->previousPageUrl() }}" class="btn btn-light btn-sm">&laquo; Sebelumnya</a>
                    @endif
                    @if ($transactions->hasMorePages())
                        <a href="{{ $transactions->nextPageUrl() }}" class="btn btn-light btn-sm">Berikutnya &raquo;</a>
                    @else
                        <span class="btn btn-light btn-sm" style="opacity:.5;">Berikutnya &raquo;</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
