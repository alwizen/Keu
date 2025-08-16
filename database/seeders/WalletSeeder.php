<?php

namespace Database\Seeders;

use App\Models\Wallet;
use Illuminate\Database\Seeder;

class WalletSeeder extends Seeder
{
    public function run(): void
    {
        Wallet::create(['name' => 'Kas Utama', 'type' => 'cash']);
        Wallet::create(['name' => 'Bank BCA', 'type' => 'bank']);
    }
}
