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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('supplier_id')->constrained();
            $table->foreignId('purchase_request_id')->nullable()->constrained();
            $table->decimal('total_amount',15,2);
            $table->decimal('paid_amount',15,2);
            $table->decimal('due_amount',15,2);
            $table->enum('payment_status',['PAID','PARTIAL','UNPAID'])->default('UNPAID');
            $table->dateTime('purchase_date');
            $table->dateTime('due_date')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
