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
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('item_name_id');
            $table->unsignedBigInteger('size_id');
            $table->string('length')->nullable();

            $table->decimal('quantity', 15, 3)->default(0);

            $table->date('date')->nullable(); // optional date if needed
            $table->decimal('weight', 15, 3)->nullable();
            $table->longText('remark')->nullable();
            $table->enum('status', ['pending', 'approved'])->default('pending'); // e.g., "Addition", "Reduction", etc.
            $table->enum('type', ['addition', 'subtraction']); // e.g., "Addition", "Reduction", etc.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};
