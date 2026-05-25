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
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('quotation_id')->nullable();
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('created_by');

            $table->string('so_name');
            $table->string('so_number')->unique();
            $table->enum('so_type', ['Direct', 'Quotation']);
            $table->date('date')->nullable();
            $table->date('delivery_date')->nullable();

            $table->string('payment')->nullable();
            $table->enum('payment_type', ['Regular', 'Advanced', 'Onloading'])->nullable();
            $table->enum('gst_type', ['central_gst', 'state_gst'])->nullable();

            $table->longText('remark')->nullable();
            $table->text('terms_conditions')->nullable();

            $table->decimal('total_quantity', 15, 2)->default(0);
            $table->decimal('total_basic_price', 15, 2)->default(0);
            $table->decimal('total_rate', 15, 2)->default(0);
            $table->decimal('grand_total_amount', 15, 2)->default(0);

            $table->integer('total_item')->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);

            $table->decimal('total_igst', 15, 2)->default(0);
            $table->decimal('total_sgst', 15, 2)->default(0);
            $table->decimal('total_cgst', 15, 2)->default(0);

            $table->decimal('loading_cutting', 15, 2)->default(0);
            $table->decimal('insurance', 15, 2)->default(0);
            $table->decimal('additional_charges', 15, 2)->default(0);

            $table->decimal('grand_total', 15, 2)->default(0);

            $table->enum('status', ['Pending', 'Approved', 'Partial Pending', 'Completed', 'Cancelled', 'On Hold', 'Closed', 'Closed With Conditions'])->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_order_models');
    }
};
