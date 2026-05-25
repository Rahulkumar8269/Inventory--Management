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
        Schema::create('dispatches', function (Blueprint $table) {
            $table->id();
            // Foreign keys
            $table->json('sauda_id')->nullable();  
            $table->unsignedBigInteger('party_id')->nullable();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('created_by');

            // Basic dispatch info
            $table->string('dispatch_number')->unique();
            // $table->time('time');
            $table->date('date');
            $table->longText('remark')->nullable();
            $table->string('bill_to')->nullable();

            // Status fields
            $table->enum('dispatch_for', ['Self', 'Party'])->nullable();
            $table->enum('status', ['Pending', 'Approved'])->default('Pending');

            $table->enum('bill_status', ['Bill Pending', 'Bill Generated'])->nullable();

            // Transport details
            $table->string('broker')->nullable();
            $table->string('transporter_name')->nullable();
            $table->string('vehicle')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('eway_bill')->nullable();
            $table->longText('transport_remark')->nullable();

            // Billing Address
            $table->string('invoice_name')->nullable();
            $table->longText('invoice_address')->nullable();
            $table->string('invoice_state')->nullable();
            $table->string('invoice_city')->nullable();
            $table->string('invoice_pincode')->nullable();

            // Delivery Address
            $table->string('delivery_name')->nullable();
            $table->longText('delivery_address')->nullable();
            $table->string('delivery_state')->nullable();
            $table->string('delivery_city')->nullable();
            $table->string('delivery_pincode')->nullable();

            $table->decimal('total__dis_quantity', 15, 3)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);

            $table->decimal('insurance_on_sale', 15, 2)->default(0);
            $table->decimal('round_total_amount', 15, 2)->default(0);


            $table->enum('gst_type', ['Central', 'State'])->nullable();
            $table->string('percent')->nullable();
            $table->decimal('i_gst', 15, 2)->default(0);
            $table->decimal('s_gst', 15, 2)->default(0);
            $table->decimal('c_gst', 15, 2)->default(0);
            $table->decimal('grand_total_amount', 15, 2)->default(0);

            // Terms and conditions
            $table->text('terms_conditions')->nullable();

            // Timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispatches');
    }
};
