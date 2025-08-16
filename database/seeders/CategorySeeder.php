<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Income categories
        Category::create(['name' => 'Penjualan', 'type' => 'in']);
        Category::create(['name' => 'Pembayaran Piutang', 'type' => 'in']);

        // Expense categories
        Category::create(['name' => 'Gaji', 'type' => 'out']);
        Category::create(['name' => 'Listrik', 'type' => 'out']);
        Category::create(['name' => 'Pembayaran Hutang', 'type' => 'out']);
    }
}
