<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Membuat akun demo beserta contoh data.
     * Login: demo@myfinance.test / password123
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@myfinance.test'],
            ['name' => 'Pengguna Demo', 'password' => 'password123'],
        );

        Category::createDefaultsFor($user);

        if (Transaction::where('user_id', $user->id)->exists()) {
            return;
        }

        $cat = fn (string $name, string $type) => Category::where('user_id', $user->id)
            ->where('name', $name)->where('type', $type)->first()->id;

        $samples = [
            // [bulan lalu (0 = bulan ini), hari, jenis, kategori, nominal, keterangan]
            [0, 1, 'pemasukan', 'Gaji', 5000000, 'Gaji bulanan'],
            [0, 2, 'pengeluaran', 'Makanan', 45000, 'Makan siang'],
            [0, 3, 'pengeluaran', 'Transportasi', 25000, 'Ojek online'],
            [0, 5, 'pengeluaran', 'Tagihan', 350000, 'Listrik dan internet'],
            [0, 7, 'pengeluaran', 'Hiburan', 120000, 'Nonton bioskop'],
            [0, 9, 'pengeluaran', 'Makanan', 80000, 'Makan malam keluarga'],
            [1, 1, 'pemasukan', 'Gaji', 5000000, 'Gaji bulanan'],
            [1, 6, 'pemasukan', 'Bonus', 750000, 'Bonus proyek'],
            [1, 8, 'pengeluaran', 'Belanja', 600000, 'Belanja bulanan'],
            [1, 12, 'pengeluaran', 'Makanan', 300000, 'Makan di luar'],
            [2, 1, 'pemasukan', 'Gaji', 5000000, 'Gaji bulanan'],
            [2, 10, 'pengeluaran', 'Kesehatan', 200000, 'Periksa dokter'],
            [2, 15, 'pengeluaran', 'Pendidikan', 450000, 'Buku kuliah'],
        ];

        foreach ($samples as [$monthsAgo, $day, $type, $category, $amount, $description]) {
            $date = now()->startOfMonth()->subMonthsNoOverflow($monthsAgo)->day($day);

            Transaction::create([
                'user_id' => $user->id,
                'category_id' => $cat($category, $type),
                'amount' => $amount,
                'type' => $type,
                'transaction_date' => $date->toDateString(),
                'description' => $description,
            ]);
        }

        $period = now()->format('Y-m');
        Budget::create(['user_id' => $user->id, 'category_id' => $cat('Makanan', 'pengeluaran'), 'limit_amount' => 1000000, 'period' => $period]);
        Budget::create(['user_id' => $user->id, 'category_id' => $cat('Hiburan', 'pengeluaran'), 'limit_amount' => 100000, 'period' => $period]);
        Budget::create(['user_id' => $user->id, 'category_id' => $cat('Transportasi', 'pengeluaran'), 'limit_amount' => 400000, 'period' => $period]);

        SavingsGoal::create([
            'user_id' => $user->id,
            'goal_name' => 'Laptop Baru',
            'target_amount' => 10000000,
            'current_amount' => 3500000,
            'deadline' => now()->addMonths(6)->toDateString(),
        ]);
        SavingsGoal::create([
            'user_id' => $user->id,
            'goal_name' => 'Dana Darurat',
            'target_amount' => 5000000,
            'current_amount' => 5000000,
            'deadline' => null,
        ]);
    }
}
