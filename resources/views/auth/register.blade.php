@extends('layouts.guest')

@section('title', 'Registrasi')

@section('content')
    <div class="auth-card">
        <div class="brand"><span class="logo">MF</span> My Finance</div>
        <p class="subtitle">Buat akun baru untuk mulai mencatat keuangan Anda.</p>

        @include('partials.alerts')

        <form method="POST" action="{{ route('register.store') }}" novalidate>
            @csrf
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            </div>
            <div class="form-group">
                <label for="password">Password (minimal 8 karakter)</label>
                <input type="password" id="password" name="password" required autocomplete="new-password">
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-block">Daftar</button>
        </form>

        <div class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></div>
    </div>
@endsection
