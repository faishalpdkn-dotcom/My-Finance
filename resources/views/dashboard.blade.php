@extends('layouts.app')
@use('App\Support\Format')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    {{-- Pemilih bulan --}}
    <div class="card month-picker">
        <a href="{{ route('dashboard', ['bulan' => $prevPeriod]) }}" class="btn btn-light btn-sm">&laquo; {{ Format::bulan($prevPeriod) }}</a>

        <form method="GET" action="{{ route('dashboard') }}" class="month-form">
            <label for="bulan" style="margin:0;">Bulan:</label>
            <input type="month" id="bulan" name="bulan" value="{{ $period }}" style="width:auto;">
            <button type="submit" class="btn btn-sm">Tampilkan</button>
            @unless ($isCurrentMonth)
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">Bulan ini</a>
            @endunless
        </form>

        <a href="{{ route('dashboard', ['bulan' => $nextPeriod]) }}" class="btn btn-light btn-sm">{{ Format::bulan($nextPeriod) }} &raquo;</a>
    </div>

    <h2 style="margin-bottom: 12px;">Ringkasan {{ Format::bulan($period) }}</h2>

    <div class="grid grid-4" style="margin-bottom: 20px;">
        <div class="stat balance">
            <div class="label">Saldo s.d. akhir {{ Format::bulan($period) }}</div>
            <div class="value">{{ Format::rupiah($balance) }}</div>
        </div>
        <div class="stat">
            <div class="label">Pemasukan {{ Format::bulan($period) }}</div>
            <div class="value text-income">{{ Format::rupiah($monthIncome) }}</div>
        </div>
        <div class="stat">
            <div class="label">Pengeluaran {{ Format::bulan($period) }}</div>
            <div class="value text-expense">{{ Format::rupiah($monthExpense) }}</div>
        </div>
        <div class="stat">
            <div class="label">Selisih Bulan Ini</div>
            <div class="value {{ $monthDifference < 0 ? 'text-expense' : 'text-income' }}">{{ Format::rupiah($monthDifference) }}</div>
        </div>
    </div>

    <div style="display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap;">
        <a href="{{ route('transactions.create', ['type' => 'pemasukan']) }}" class="btn">+ Tambah Pemasukan</a>
        <a href="{{ route('transactions.create', ['type' => 'pengeluaran']) }}" class="btn btn-light">+ Tambah Pengeluaran</a>
    </div>

    <div class="card">
        <div class="card-title">
            <h2>Transaksi {{ Format::bulan($period) }}</h2>
            <a href="{{ route('transactions.index', ['start_date' => $start, 'end_date' => $end]) }}">Lihat semua bulan ini</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th class="text-right">Nominal</th></tr>
                </thead>
                <tbody>
                @forelse ($recent as $t)
                    <tr>
                        <td>{{ Format::tanggal($t->transaction_date) }}</td>
                        <td>{{ $t->category->name }}</td>
                        <td>{{ $t->description ?: '-' }}</td>
                        <td class="text-right {{ $t->isIncome() ? 'text-income' : 'text-expense' }}">
                            {{ $t->isIncome() ? '+' : '-' }} {{ Format::rupiah($t->amount) }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Belum ada transaksi pada {{ Format::bulan($period) }}.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-2">
        <div class="card">
            <div class="card-title">
                <h2>Anggaran {{ Format::bulan($period) }}</h2>
                <a href="{{ route('budgets.index', ['period' => $period]) }}">Kelola</a>
            </div>
            @forelse ($budgets as $row)
                <div class="item">
                    <div class="item-head">
                        <strong>{{ $row['budget']->category->name }}</strong>
                        <span class="text-muted">{{ Format::rupiah($row['usage']) }} / {{ Format::rupiah($row['budget']->limit_amount) }}</span>
                    </div>
                    <div class="progress {{ $row['percent'] > 100 ? 'over' : ($row['percent'] >= 80 ? 'warn' : '') }}">
                        <span style="width: {{ min(100, $row['percent']) }}%"></span>
                    </div>
                </div>
            @empty
                <p class="text-muted">Belum ada anggaran untuk {{ Format::bulan($period) }}.</p>
            @endforelse
        </div>

        <div class="card">
            <div class="card-title">
                <h2>Target Tabungan</h2>
                <a href="{{ route('goals.index') }}">Kelola</a>
            </div>
            @forelse ($goals as $goal)
                <div class="item">
                    <div class="item-head">
                        <strong>{{ $goal->goal_name }}</strong>
                        <span class="badge {{ $goal->isAchieved() ? 'badge-income' : 'badge-warning' }}">{{ $goal->getStatus() }}</span>
                    </div>
                    <div class="progress"><span style="width: {{ $goal->getProgress() }}%"></span></div>
                    <div class="text-muted">{{ Format::rupiah($goal->current_amount) }} dari {{ Format::rupiah($goal->target_amount) }} ({{ $goal->getProgress() }}%)</div>
                </div>
            @empty
                <p class="text-muted">Belum ada target tabungan.</p>
            @endforelse
        </div>
    </div>
@endsection
