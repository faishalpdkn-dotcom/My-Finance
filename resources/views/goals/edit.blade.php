@extends('layouts.app')

@section('title', 'Edit Target Tabungan')
@section('heading', 'Edit Target Tabungan')

@section('content')
    <div class="card" style="max-width: 640px;">
        <form method="POST" action="{{ route('goals.update', $goal) }}" novalidate>
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="goal_name">Nama Target</label>
                <input type="text" id="goal_name" name="goal_name" maxlength="100" value="{{ old('goal_name', $goal->goal_name) }}" required>
            </div>
            <div class="form-group">
                <label for="target_amount">Nominal Tujuan (Rp)</label>
                <input type="number" id="target_amount" name="target_amount" min="1" step="any" value="{{ old('target_amount', (float) $goal->target_amount) }}" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="current_amount">Jumlah Terkumpul (Rp)</label>
                    <input type="number" id="current_amount" name="current_amount" min="0" step="any" value="{{ old('current_amount', (float) $goal->current_amount) }}" required>
                </div>
                <div class="form-group">
                    <label for="deadline">Tenggat Waktu (opsional)</label>
                    <input type="date" id="deadline" name="deadline" value="{{ old('deadline', $goal->deadline?->toDateString()) }}">
                </div>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('goals.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
@endsection
