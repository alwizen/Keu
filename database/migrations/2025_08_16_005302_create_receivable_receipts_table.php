<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('receivable_receipts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('receivable_id')->constrained('receivables')->cascadeOnDelete();
            $t->foreignId('transaction_id')->constrained('transactions')->restrictOnDelete(); // harus type='in'
            $t->decimal('amount_applied', 20, 2);
            $t->timestamps();

            $t->index(['receivable_id', 'transaction_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receivable_receipts');
    }
};
