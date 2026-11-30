@extends('layouts.app')
@use('App\Support\Format')

@section('title', 'Target Tabungan')
@section('heading', 'Target Tabungan')

@section('content')
    <div class="grid grid-3" style="margin-bottom: 20px;">
        <div class="stat balance">
            <div class="label">Saldo Tersedia</div>
            <div class="value">{{ Format::rupiah($balance) }}</div>
        </div>
        <div class="stat">
            <div class="label">Total Terkumpul di Semua Target</div>
            <div class="value text-income">{{ Format::rupiah($totalSaved) }}</div>
        </div>
        <div class="stat">
            <div class="label">Total Nominal Target</div>
            <div class="value">{{ Format::rupiah($totalTarget) }}</div>
        </div>
    </div>
    <div class="note" style="margin: -8px 0 20px;">
        Setiap setoran tabungan <strong>mengurangi saldo</strong> Anda dan dicatat otomatis sebagai pengeluaran kategori
        <strong>Tabungan</strong>. Setoran tidak bisa melebihi saldo tersedia.
    </div>

    <div class="grid grid-2">
        <div class="card">
            <div class="card-title"><h2>Buat Target Baru</h2></div>
            <form method="POST" action="{{ route('goals.store') }}" novalidate>
                @csrf
                <div class="form-group">
                    <label for="goal_name">Nama Target</label>
                    <input type="text" id="goal_name" name="goal_name" maxlength="100" value="{{ old('goal_name') }}" placeholder="Contoh: Laptop Baru" required>
                </div>
                <div class="form-group">
                    <label for="target_amount">Nominal Tujuan (Rp)</label>
                    <input type="number" id="target_amount" name="target_amount" min="1" step="any" value="{{ old('target_amount') }}" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="current_amount">Tabungan Awal (Rp)</label>
                        <input type="number" id="current_amount" name="current_amount" min="0" step="any" value="{{ old('current_amount', 0) }}">
                    </div>
                    <div class="form-group">
                        <label for="deadline">Tenggat Waktu (opsional)</label>
                        <input type="date" id="deadline" name="deadline" value="{{ old('deadline') }}">
                    </div>
                </div>
                <p class="text-muted">Tabungan awal adalah uang yang sudah Anda kumpulkan sebelumnya dan tidak mengurangi saldo.</p>
                <button type="submit" class="btn">Simpan Target</button>
            </form>
        </div>

        <div class="card">
            <div class="card-title"><h2>Daftar Target</h2></div>
            @forelse ($goals as $goal)
                <div class="item">
                    <div class="item-head">
                        <strong>{{ $goal->goal_name }}</strong>
                        <span class="badge {{ $goal->isAchieved() ? 'badge-income' : 'badge-warning' }}">{{ $goal->getStatus() }}</span>
                    </div>
                    <div class="progress"><span style="width: {{ $goal->getProgress() }}%"></span></div>
                    <div class="text-muted">
                        {{ Format::rupiah($goal->current_amount) }} dari {{ Format::rupiah($goal->target_amount) }} ({{ $goal->getProgress() }}%)
                        @unless ($goal->isAchieved())
                            &middot; kurang {{ Format::rupiah($goal->getRemaining()) }}
                        @endunless
                        @if ($goal->deadline)
                            &middot; tenggat {{ Format::tanggal($goal->deadline) }}
                        @endif
                    </div>

                    @unless ($goal->isAchieved())
                        @php $remaining = $goal->getRemaining(); @endphp
                        @if ($balance >= $remaining)
                            <div class="note">
                                Saldo Anda ({{ Format::rupiah($balance) }}) cukup untuk melunasi sisa target
                                ({{ Format::rupiah($remaining) }}). Setelah setor, saldo menjadi {{ Format::rupiah($balance - $remaining) }}.
                            </div>
                        @elseif ($balance > 0)
                            <div class="note warn">
                                Saldo Anda ({{ Format::rupiah($balance) }}) belum cukup untuk sisa target ({{ Format::rupiah($remaining) }}).
                                Kurang {{ Format::rupiah($remaining - $balance) }} lagi.
                            </div>
                        @else
                            <div class="note warn">Saldo Anda belum tersedia untuk disetor ke target ini.</div>
                        @endif

                        <form method="POST" action="{{ route('goals.deposit', $goal) }}" class="inline-form">
                            @csrf
                            <input type="number" name="amount" min="1" max="{{ max(1, (int) floor($balance)) }}" step="any" placeholder="Nominal setoran (Rp)" required>
                            <button type="submit" class="btn btn-sm">Setor dari Saldo</button>
                        </form>
                    @endunless

                    <div style="display:flex; gap:8px; margin-top:8px;">
                        <a href="{{ route('goals.edit', $goal) }}" class="btn btn-light btn-sm">Edit</a>
                        <form method="POST" action="{{ route('goals.destroy', $goal) }}" data-confirm="Hapus target tabungan ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="empty">Belum ada target tabungan.</p>
            @endforelse
        </div>
    </div>
@endsection
