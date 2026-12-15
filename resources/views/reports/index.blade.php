@extends('layouts.app')
@use('App\Support\Format')

@section('title', 'Laporan Keuangan')
@section('heading', 'Laporan Keuangan')

@section('content')
    <div class="card">
        <form method="GET" action="{{ route('reports.index') }}" class="filter-form" style="grid-template-columns: repeat(3, 1fr) auto;">
            <div class="form-group">
                <label for="start_date">Dari Tanggal</label>
                <input type="date" id="start_date" name="start_date" value="{{ $start }}">
            </div>
            <div class="form-group">
                <label for="end_date">Sampai Tanggal</label>
                <input type="date" id="end_date" name="end_date" value="{{ $end }}">
            </div>
            <div class="form-group">
                <label for="year">Tahun Grafik</label>
                <input type="number" id="year" name="year" min="2000" max="2100" value="{{ $year }}">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-block">Tampilkan</button>
            </div>
        </form>
    </div>

    <div class="grid grid-3" style="margin-bottom: 20px;">
        <div class="stat">
            <div class="label">Total Pemasukan</div>
            <div class="value text-income">{{ Format::rupiah($report['total_income']) }}</div>
        </div>
        <div class="stat">
            <div class="label">Total Pengeluaran</div>
            <div class="value text-expense">{{ Format::rupiah($report['total_expense']) }}</div>
        </div>
        <div class="stat balance">
            <div class="label">Selisih (Pemasukan - Pengeluaran)</div>
            <div class="value">{{ Format::rupiah($report['balance_difference']) }}</div>
        </div>
    </div>
    <p class="text-muted" style="margin-top:-8px;">Periode: {{ Format::tanggal($start) }} s.d. {{ Format::tanggal($end) }}</p>

    <div class="card">
        <div class="card-title"><h2>Rincian per Kategori</h2></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kategori</th><th>Jenis</th><th class="text-right">Total</th></tr></thead>
                <tbody>
                @forelse ($report['by_category'] as $row)
                    <tr>
                        <td>{{ $row['category'] }}</td>
                        <td><span class="badge {{ $row['type'] === 'pemasukan' ? 'badge-income' : 'badge-expense' }}">{{ ucfirst($row['type']) }}</span></td>
                        <td class="text-right">{{ Format::rupiah($row['total']) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-title"><h2>Grafik Bulanan Tahun {{ $year }}</h2></div>
        @if ($monthly['max'] > 0)
            <div class="chart">
                @foreach ($monthly['months'] as $m)
                    <div class="col" title="{{ $m['label'] }}: Pemasukan {{ Format::rupiah($m['income']) }}, Pengeluaran {{ Format::rupiah($m['expense']) }}">
                        <div class="bars">
                            <div class="bar in" style="height: {{ round($m['income'] / $monthly['max'] * 100, 1) }}%"></div>
                            <div class="bar out" style="height: {{ round($m['expense'] / $monthly['max'] * 100, 1) }}%"></div>
                        </div>
                        <div class="lbl">{{ $m['label'] }}</div>
                    </div>
                @endforeach
            </div>
            <div class="legend">
                <span><i style="background: var(--income)"></i>Pemasukan</span>
                <span><i style="background: var(--expense)"></i>Pengeluaran</span>
                <span>Nilai tertinggi: {{ Format::rupiah($monthly['max']) }}</span>
            </div>
        @else
            <p class="empty">Belum ada data transaksi pada tahun {{ $year }}.</p>
        @endif
    </div>
@endsection
