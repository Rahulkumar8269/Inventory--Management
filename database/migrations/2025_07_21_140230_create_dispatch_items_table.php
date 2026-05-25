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
        Schema::create('dispatch_items', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->unsignedBigInteger('dispatch_id');
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('sauda_id')->nullable();
            $table->string('group')->nullable();
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('size_id');


            $table->enum('status', ['Pending', 'Dispatched'])->default('Pending');


            // Quantity fields
            $table->string('length')->default(0);
            $table->decimal('sauda_quantity', 15, 3)->default(0);
            $table->decimal('sauda_item_quantity', 15, 3)->default(0);
            $table->decimal('dis_quantity', 15, 3)->default(0);

            // Pricing fields
            $table->decimal('sauda_negotiate_price', 15, 2)->default(0);
            $table->decimal('loading_charge', 15, 2)->default(0);
            $table->decimal('insurance', 15, 2)->default(0);
            $table->decimal('commission', 15, 2)->default(0);
            $table->decimal('over_billing', 15, 2)->default(0);
            $table->decimal('other_charges', 15, 2)->default(0);

            $table->decimal('final_price', 15, 2)->default(0);
            $table->decimal('total_price', 15, 2)->default(0);

            // Payment Term
            $table->string('payment_type')->nullable();
            $table->string('other_payment_type')->nullable();

            // Remarks
            $table->longText('remark_item')->nullable();


            // Timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispatch_items');
    }
};
