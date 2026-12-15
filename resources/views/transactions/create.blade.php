@extends('layouts.app')

@section('title', 'Tambah Transaksi')
@section('heading', 'Tambah Transaksi')

@section('content')
    <div class="card" style="max-width: 640px;">
        @include('transactions._form', [
            'action' => route('transactions.store'),
            'method' => 'POST',
        ])
    </div>
@endsection
