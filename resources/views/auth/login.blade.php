@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="auth-card">
        <div class="brand"><span class="logo">MF</span> My Finance</div>
        <p class="subtitle">Masuk ke akun Anda untuk mengelola keuangan pribadi.</p>

        @include('partials.alerts')

        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            <div class="form-group">
                <label class="checkbox"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-block">Masuk</button>
        </form>

        <div class="auth-foot">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></div>
    </div>
@endsection
