<?php

namespace Database\Seeders;

use App\Models\Party;
use Illuminate\Database\Seeder;

class PartySeeder extends Seeder
{
    public function run(): void
    {
        // Vendors
        Party::create(['name' => 'PT Sumber Listrik', 'role' => 'vendor']);
        Party::create(['name' => 'CV Maju Jaya', 'role' => 'vendor']);

        // Customers
        Party::create(['name' => 'Toko Berkah', 'role' => 'customer']);
        Party::create(['name' => 'PT Sukses Selalu', 'role' => 'customer']);
    }
}
