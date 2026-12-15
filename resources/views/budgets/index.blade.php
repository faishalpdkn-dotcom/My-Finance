@extends('layouts.app')
@use('App\Support\Format')

@section('title', 'Anggaran')
@section('heading', 'Anggaran Bulanan')

@section('content')
    <div class="grid grid-2">
        <div class="card">
            <div class="card-title"><h2>Atur Anggaran</h2></div>
            <form method="POST" action="{{ route('budgets.store') }}" novalidate>
                @csrf
                <div class="form-group">
                    <label for="period">Periode (bulan)</label>
                    <input type="month" id="period" name="period" value="{{ old('period', $period) }}" required>
                </div>
                <div class="form-group">
                    <label for="category_id">Kategori Pengeluaran</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">-- Pilih kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="limit_amount">Batas Anggaran (Rp)</label>
                    <input type="number" id="limit_amount" name="limit_amount" min="1" step="any" value="{{ old('limit_amount') }}" placeholder="Contoh: 1000000" required>
                </div>
                <button type="submit" class="btn">Simpan Anggaran</button>
                <p class="text-muted" style="margin-top:10px;">Jika kategori dan bulan yang sama sudah memiliki anggaran, batasnya akan diperbarui.</p>
            </form>
        </div>

        <div class="card">
            <div class="card-title">
                <h2>Anggaran {{ Format::bulan($period) }}</h2>
                <form method="GET" action="{{ route('budgets.index') }}" style="display:flex; gap:6px;">
                    <input type="month" name="period" value="{{ $period }}" style="width:auto;">
                    <button type="submit" class="btn btn-light btn-sm">Lihat</button>
                </form>
            </div>

            @forelse ($budgets as $row)
                <div class="item">
                    <div class="item-head">
                        <strong>{{ $row['budget']->category->name }}</strong>
                        @if ($row['percent'] > 100)
                            <span class="badge badge-expense">Melebihi anggaran</span>
                        @elseif ($row['percent'] >= 80)
                            <span class="badge badge-warning">Hampir habis</span>
                        @else
                            <span class="badge badge-income">Aman</span>
                        @endif
                    </div>
                    <div class="progress {{ $row['percent'] > 100 ? 'over' : ($row['percent'] >= 80 ? 'warn' : '') }}">
                        <span style="width: {{ min(100, $row['percent']) }}%"></span>
                    </div>
                    <div class="text-muted">
                        Terpakai {{ Format::rupiah($row['usage']) }} dari {{ Format::rupiah($row['budget']->limit_amount) }} ({{ $row['percent'] }}%)
                    </div>
                    <div class="item-head" style="margin-top:4px;">
                        <span class="{{ $row['remaining'] < 0 ? 'text-expense' : 'text-income' }}">
                            Sisa: {{ Format::rupiah($row['remaining']) }}
                        </span>
                        <form method="POST" action="{{ route('budgets.destroy', $row['budget']) }}" data-confirm="Hapus anggaran ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="empty">Belum ada anggaran untuk bulan ini.</p>
            @endforelse
        </div>
    </div>
@endsection
