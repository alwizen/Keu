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
        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('wallet_id')->constrained()->restrictOnDelete();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->enum('type', ['in', 'out'])->index();
            $t->decimal('amount', 20, 2); // Rupiah
            $t->date('date')->index();
            $t->string('reference', 100)->nullable();
            $t->text('description')->nullable();
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
