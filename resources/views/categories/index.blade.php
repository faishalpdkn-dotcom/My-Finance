@extends('layouts.app')

@section('title', 'Kategori')
@section('heading', 'Kategori Transaksi')

@section('content')
    <div class="card" style="max-width: 640px;">
        <div class="card-title"><h2>Tambah Kategori</h2></div>
        <form method="POST" action="{{ route('categories.store') }}" novalidate>
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label for="type">Jenis</label>
                    <select id="type" name="type" required>
                        <option value="pemasukan" {{ old('type') === 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="pengeluaran" {{ old('type', 'pengeluaran') === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="name">Nama Kategori</label>
                    <input type="text" id="name" name="name" maxlength="50" value="{{ old('name') }}" required>
                </div>
            </div>
            <button type="submit" class="btn">Tambah</button>
        </form>
    </div>

    <div class="grid grid-2">
        @foreach ([['Kategori Pemasukan', $incomeCategories], ['Kategori Pengeluaran', $expenseCategories]] as [$title, $list])
            <div class="card">
                <div class="card-title"><h2>{{ $title }}</h2></div>
                <div class="table-wrap">
                    <table>
                        <tbody>
                        @forelse ($list as $category)
                            <tr>
                                <td>{{ $category->name }}</td>
                                <td class="text-muted">{{ $category->transactions_count }} transaksi</td>
                                <td class="actions">
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" data-confirm="Hapus kategori ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="empty">Belum ada kategori.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
@endsection
