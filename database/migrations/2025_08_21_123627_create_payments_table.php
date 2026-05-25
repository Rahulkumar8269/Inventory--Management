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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_number')->unique();
            $table->unsignedBigInteger('invoice_id'); // Foreign key to invoices
            $table->date('date');
            $table->decimal('amount', 15, 2);
            $table->enum('status', ['Pending', 'Approved'])->default('Pending');

            $table->enum('payment_mode', ['Cash', 'UPI', 'Cheque', 'RTGS', 'NEFT', 'Other']);

            $table->string('ref_no')->nullable();
            $table->longText('remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
