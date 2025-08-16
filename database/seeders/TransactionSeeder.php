<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $kas   = Wallet::where('name', 'Kas Utama')->first();
        $bank  = Wallet::where('name', 'Bank BCA')->first();

        $penjualanCat = Category::where('name', 'Penjualan')->first();
        $gajiCat      = Category::where('name', 'Gaji')->first();
        $listrikCat   = Category::where('name', 'Listrik')->first();

        // Pemasukan Penjualan (Cash In)
        Transaction::create([
            'wallet_id'   => $kas->id,
            'category_id' => $penjualanCat->id,
            'type'        => 'in',
            'amount'      => 1500000,
            'date'        => Carbon::today()->subDays(5),
            'description' => 'Penjualan tunai harian'
        ]);

        // Pengeluaran Gaji (Cash Out)
        Transaction::create([
            'wallet_id'   => $bank->id,
            'category_id' => $gajiCat->id,
            'type'        => 'out',
            'amount'      => 2000000,
            'date'        => Carbon::today()->subDays(3),
            'description' => 'Pembayaran gaji karyawan'
        ]);

        // Bayar Listrik (Cash Out)
        Transaction::create([
            'wallet_id'   => $bank->id,
            'category_id' => $listrikCat->id,
            'type'        => 'out',
            'amount'      => 750000,
            'date'        => Carbon::today()->subDays(2),
            'description' => 'Bayar tagihan listrik'
        ]);
    }
}
