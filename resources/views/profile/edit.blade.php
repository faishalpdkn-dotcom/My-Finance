@extends('layouts.app')

@section('title', 'Profil')
@section('heading', 'Profil Saya')

@section('content')
    <div class="grid grid-2">
        <div class="card">
            <div class="card-title"><h2>Informasi Profil</h2></div>
            <form method="POST" action="{{ route('profile.update') }}" novalidate>
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" maxlength="100" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" maxlength="255" value="{{ old('email', $user->email) }}" required>
                </div>
                <p class="text-muted">Terdaftar sejak {{ $user->created_at?->format('d/m/Y') }}</p>
                <button type="submit" class="btn">Simpan Profil</button>
            </form>
        </div>

        <div class="card">
            <div class="card-title"><h2>Ganti Password</h2></div>
            <form method="POST" action="{{ route('profile.password') }}" novalidate>
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="current_password">Password Saat Ini</label>
                    <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
                </div>
                <div class="form-group">
                    <label for="password">Password Baru (minimal 8 karakter)</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" required>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
                </div>
                <button type="submit" class="btn">Ganti Password</button>
            </form>
        </div>
    </div>
@endsection
