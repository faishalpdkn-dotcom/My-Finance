{{-- Variabel: $action, $method, $categories, $type, $transaction (opsional) --}}
@php
    $selectedType = old('type', $transaction->type ?? $type ?? 'pemasukan');
    $selectedCategory = old('category_id', $transaction->category_id ?? '');
    $dateValue = old('transaction_date', isset($transaction) ? $transaction->transaction_date->toDateString() : now()->toDateString());
@endphp

<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="form-group">
        <label>Jenis Transaksi</label>
        <div class="radio-group">
            <label>
                <input type="radio" name="type" value="pemasukan" data-filter-categories {{ $selectedType === 'pemasukan' ? 'checked' : '' }}>
                <span>Pemasukan</span>
            </label>
            <label>
                <input type="radio" name="type" value="pengeluaran" data-filter-categories {{ $selectedType === 'pengeluaran' ? 'checked' : '' }}>
                <span>Pengeluaran</span>
            </label>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Pilih kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" data-type="{{ $category->type }}" {{ (string) $selectedCategory === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="transaction_date">Tanggal</label>
            <input type="date" id="transaction_date" name="transaction_date" value="{{ $dateValue }}" required>
        </div>
    </div>

    <div class="form-group">
        <label for="amount">Nominal (Rp)</label>
        <input type="number" id="amount" name="amount" min="1" step="any" inputmode="decimal"
               value="{{ old('amount', isset($transaction) ? (float) $transaction->amount : '') }}" placeholder="Contoh: 50000" required>
    </div>

    <div class="form-group">
        <label for="description">Keterangan (opsional)</label>
        <input type="text" id="description" name="description" maxlength="255" value="{{ old('description', $transaction->description ?? '') }}">
    </div>

    <div style="display:flex; gap:10px;">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-light">Batal</a>
    </div>
</form>
