<?php

namespace Database\Seeders;

use App\Models\Payable;
use App\Models\PayablePayment;
use App\Models\Party;
use App\Models\Transaction;
use App\Models\Category;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PayableSeeder extends Seeder
{
    public function run(): void
    {
        $vendor1 = Party::where('name', 'PT Sumber Listrik')->first();
        $vendor2 = Party::where('name', 'CV Maju Jaya')->first();

        $bankWallet = Wallet::where('name', 'Bank BCA')->first();
        $catBayarHutang = Category::where('name', 'Pembayaran Hutang')->first();

        // Hutang open
        Payable::create([
            'party_id'     => $vendor1->id,
            'issue_date'   => Carbon::today()->subDays(10),
            'due_date'     => Carbon::today()->addDays(20),
            'amount_total' => 500000,
            'status'       => 'open',
            'reference'    => 'INV-001-Listrik',
            'notes'        => 'Tagihan listrik kantor'
        ]);

        // Hutang sebagian dibayar
        $hutang2 = Payable::create([
            'party_id'     => $vendor2->id,
            'issue_date'   => Carbon::today()->subDays(8),
            'due_date'     => Carbon::today()->addDays(10),
            'amount_total' => 1200000,
            'status'       => 'partial',
            'reference'    => 'INV-002-Barang',
            'notes'        => 'Pembelian peralatan kantor'
        ]);

        $trxBayarHutang2 = Transaction::create([
            'wallet_id'   => $bankWallet->id,
            'category_id' => $catBayarHutang->id,
            'type'        => 'out',
            'amount'      => 500000,
            'date'        => Carbon::today()->subDays(2),
            'description' => 'Bayar sebagian hutang INV-002'
        ]);

        PayablePayment::create([
            'payable_id'    => $hutang2->id,
            'transaction_id' => $trxBayarHutang2->id,
            'amount_applied' => 500000
        ]);
    }
}
