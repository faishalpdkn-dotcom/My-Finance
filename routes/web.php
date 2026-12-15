<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SavingsGoalController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman awal & autentikasi (pengguna belum login)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/registrasi', [RegisterController::class, 'create'])->name('register');
    Route::post('/registrasi', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

/*
|--------------------------------------------------------------------------
| Halaman pribadi (wajib login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Transaksi (pemasukan & pengeluaran): tambah, riwayat + filter, edit, hapus
    Route::resource('transaksi', TransactionController::class)
        ->parameters(['transaksi' => 'transaction'])
        ->names('transactions')
        ->except(['show']);

    // Laporan keuangan
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');

    // Anggaran bulanan
    Route::get('/anggaran', [BudgetController::class, 'index'])->name('budgets.index');
    Route::post('/anggaran', [BudgetController::class, 'store'])->name('budgets.store');
    Route::delete('/anggaran/{budget}', [BudgetController::class, 'destroy'])->name('budgets.destroy');

    // Target tabungan
    Route::resource('tabungan', SavingsGoalController::class)
        ->parameters(['tabungan' => 'goal'])
        ->names('goals')
        ->except(['show', 'create']);
    Route::post('/tabungan/{goal}/setor', [SavingsGoalController::class, 'deposit'])->name('goals.deposit');

    // Profil pengguna
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Kategori transaksi milik pengguna
    Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});
