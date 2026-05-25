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
        Schema::create('sauda_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sauda_id');


            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('size_id')->nullable();
            $table->string('length')->nullable();
            $table->string('group')->nullable();
            $table->decimal('quantity', 15, 3)->default(0)->nullable();
            $table->decimal('remaining', 15, 3)->default(0)->nullable();

            $table->decimal('basic_price', 15, 2)->default(0)->nullable();

            $table->decimal('loading_charge', 15, 2)->default(0)->nullable();
            $table->decimal('insurance', 15, 2)->default(0)->nullable();
            $table->decimal('commission', 15, 2)->default(0)->nullable();
            $table->decimal('over_billing', 15, 2)->default(0)->nullable();
            $table->decimal('other_charges', 15, 2)->default(0)->nullable();


            $table->decimal('rate', 15, 2)->default(0)->nullable();
            $table->decimal('price_mt', 15, 2)->default(0)->nullable();

            $table->enum('partial_dispatch', ['Yes', 'No'])->default('No');
            $table->enum('sauda_item_payment_type', ['Next Day', 'Advanced', 'Loading Payment',  'Other'])->nullable();
            $table->string('sauda_item_other_payment_type')->nullable();

            $table->enum('status', ['Pending', 'Approved', 'Partial Dispatched', 'Completed', 'Closed With Condition'])->default('Pending');


            $table->decimal('negotiated_price', 15, 2)->default(0)->nullable();
            $table->decimal('final_price', 15, 2)->default(0)->nullable();
            $table->decimal('total_price', 15, 2)->default(0)->nullable();

            $table->longText('remark_item')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sauda_items');
    }
};
