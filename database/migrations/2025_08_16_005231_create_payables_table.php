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
        Schema::create('payables', function (Blueprint $t) {
            $t->id();
            $t->foreignId('party_id')->constrained('parties')->restrictOnDelete(); // vendor
            $t->date('issue_date')->index();       // tanggal tagihan
            $t->date('due_date')->nullable()->index();
            $t->decimal('amount_total', 20, 2);
            $t->enum('status', ['open', 'partial', 'paid', 'void'])->default('open')->index();
            $t->string('reference', 100)->nullable(); // nomor invoice
            $t->text('notes')->nullable();
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payables');
    }
};
