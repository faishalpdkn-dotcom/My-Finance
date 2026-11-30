@extends('layouts.guest')

@section('title', 'Selamat Datang')

@section('content')
    <div class="hero">
        <h1>My Finance</h1>
        <p>Aplikasi pencatatan keuangan pribadi. Catat pemasukan dan pengeluaran, pantau saldo, atur anggaran bulanan, dan capai target tabungan Anda.</p>

        <div class="actions">
            <a href="{{ route('register') }}" class="btn btn-light">Daftar Sekarang</a>
            <a href="{{ route('login') }}" class="btn" style="background: rgba(255,255,255,.18);">Masuk</a>
        </div>

        <div class="features">
            <div><strong>Catat Transaksi</strong>Pemasukan dan pengeluaran per kategori.</div>
            <div><strong>Laporan &amp; Grafik</strong>Rekap bulanan dan selisih keuangan.</div>
            <div><strong>Anggaran &amp; Tabungan</strong>Batas pengeluaran dan progres target.</div>
        </div>
    </div>
@endsection
