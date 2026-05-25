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
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Foreign key  
            $table->unsignedBigInteger('warehouse_id'); // Foreign key  
            $table->unsignedBigInteger('customer_id')->nullable(); // Foreign key  
            $table->unsignedBigInteger('refrence_id')->nullable();  // Foreign key  
            $table->unsignedBigInteger('item_id'); // Foreign key 
            $table->unsignedBigInteger('size_id'); // Foreign key 
            $table->string('length')->nullable();
            $table->decimal('quantity', 15, 3);
            $table->enum('type', ['Stock Adjustment', 'Add Stock', 'Dispatched']);
            $table->enum('operation', ['Addition', 'Subtraction']);
            $table->longText('remark')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};
