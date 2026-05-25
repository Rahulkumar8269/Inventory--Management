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
        Schema::create('saudas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('created_by');

            $table->string('sauda_number')->unique();
            $table->date('date');
            $table->date('delivery_date')->nullable();



            $table->longText('remark')->nullable();
            $table->enum('status', ['Pending', 'Approved', 'Partial Dispatched', 'Completed', 'Closed With Condition'])->default('Pending');
            $table->enum('payment_type', ['Next Day', 'Advanced', 'Loading Payment', 'Other'])->nullable();
            $table->string('other_payment_type')->nullable();
            $table->string('contact_person')->nullable();

            $table->decimal('sauda_quantity', 15, 3)->default(0);
            $table->decimal('remaining', 15, 3)->default(0);
            $table->decimal('total_quantity', 15, 3)->default(0);
            $table->decimal('total_basic_price', 15, 2)->default(0);
            $table->decimal('total_rate', 15, 2)->default(0);
            $table->decimal('total_price_mt', 15, 2)->default(0);
            $table->decimal('grand_total_amount', 15, 2)->default(0);


            // // Billing Address
            // $table->string('invoice_name')->nullable();
            // $table->longText('invoice_address')->nullable();
            // $table->string('invoice_state')->nullable();
            // $table->string('invoice_city')->nullable();
            // $table->string('invoice_pincode')->nullable();

            // // Delivery Address
            // $table->string('delivery_name')->nullable();
            // $table->longText('delivery_address')->nullable();
            // $table->string('delivery_state')->nullable();
            // $table->string('delivery_city')->nullable();
            // $table->string('delivery_pincode')->nullable();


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
        Schema::dropIfExists('saudas');
    }
};
