@extends('layouts.app')

@section('title', 'Edit Transaksi')
@section('heading', 'Edit Transaksi')

@section('content')
    <div class="card" style="max-width: 640px;">
        @include('transactions._form', [
            'action' => route('transactions.update', $transaction),
            'method' => 'PUT',
        ])
    </div>
@endsection
