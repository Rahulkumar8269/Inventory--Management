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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('dispatch_id');

            $table->enum('status', ['Partial Received', 'Approved', 'Full Received', 'Overdue', 'Dispute', 'Pending', 'Closed'])->default('Pending');
            $table->string('invoice_number')->unique();
            $table->date('date');
            $table->decimal('quantity', 15, 3);
            $table->decimal('amount', 15, 2);
            $table->decimal('balance', 15, 2);
            $table->date('due_date');
            $table->enum('payment_type', ['Next Day', 'Advanced', 'Loading Payment', 'Other'])->nullable();
            $table->string('other_payment_type')->nullable();
            $table->string('term_day')->nullable();
            $table->longText('remark')->nullable();
            
            
            // Invoice Address
            $table->string('invoice_name')->nullable();
            $table->text('invoice_address')->nullable();
            $table->string('invoice_state')->nullable();
            $table->string('invoice_city')->nullable();
            $table->string('invoice_pincode')->nullable();
            
            $table->string('party_name')->nullable();
            $table->string('broker')->nullable();
            $table->string('broker_name')->nullable();
            
            // Invoice Change Status
            $table->date('status_changed_date')->nullable();
            $table->longText('status_changed_remark')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
