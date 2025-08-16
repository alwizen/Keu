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
        Schema::create('payable_payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('payable_id')->constrained('payables')->cascadeOnDelete();
            $t->foreignId('transaction_id')->constrained('transactions')->restrictOnDelete(); // harus type='out'
            $t->decimal('amount_applied', 20, 2);
            $t->timestamps();

            $t->index(['payable_id', 'transaction_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payable_payments');
    }
};
