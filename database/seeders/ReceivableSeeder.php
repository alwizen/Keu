<?php

namespace Database\Seeders;

use App\Models\Receivable;
use App\Models\ReceivableReceipt;
use App\Models\Party;
use App\Models\Transaction;
use App\Models\Category;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ReceivableSeeder extends Seeder
{
    public function run(): void
    {
        $customer1 = Party::where('name', 'Toko Berkah')->first();
        $customer2 = Party::where('name', 'PT Sukses Selalu')->first();

        $kasWallet = Wallet::where('name', 'Kas Utama')->first();
        $catPembayaranPiutang = Category::where('name', 'Pembayaran Piutang')->first();

        // Piutang open
        Receivable::create([
            'party_id'     => $customer1->id,
            'issue_date'   => Carbon::today()->subDays(7),
            'due_date'     => Carbon::today()->addDays(14),
            'amount_total' => 800000,
            'status'       => 'open',
            'reference'    => 'INV-101-Penjualan',
            'notes'        => 'Penjualan kredit barang A'
        ]);

        // Piutang sebagian dibayar
        $piutang2 = Receivable::create([
            'party_id'     => $customer2->id,
            'issue_date'   => Carbon::today()->subDays(6),
            'due_date'     => Carbon::today()->addDays(10),
            'amount_total' => 1500000,
            'status'       => 'partial',
            'reference'    => 'INV-102-Penjualan',
            'notes'        => 'Penjualan kredit barang B'
        ]);

        $trxTerimaPiutang2 = Transaction::create([
            'wallet_id'   => $kasWallet->id,
            'category_id' => $catPembayaranPiutang->id,
            'type'        => 'in',
            'amount'      => 500000,
            'date'        => Carbon::today()->subDays(1),
            'description' => 'Terima sebagian pembayaran INV-102'
        ]);

        ReceivableReceipt::create([
            'receivable_id' => $piutang2->id,
            'transaction_id' => $trxTerimaPiutang2->id,
            'amount_applied' => 500000
        ]);
    }
}
