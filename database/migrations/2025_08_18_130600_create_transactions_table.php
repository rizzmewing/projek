<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
// transactions
Schema::create('transactions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
    $table->decimal('total', 12, 2)->default(0);
    $table->string('status')->default('pending'); // pending/paid
    $table->timestamps();
});



    }

    public function down(): void {
        Schema::dropIfExists('transactions');
    }
};
