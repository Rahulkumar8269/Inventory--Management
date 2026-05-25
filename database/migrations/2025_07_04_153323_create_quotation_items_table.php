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
        Schema::create('quotation_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('quotation_id');
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('size_id')->nullable();

            $table->decimal('quantity', 12, 3)->default(0);
            $table->decimal('basic_price', 12, 2)->default(0);
            $table->decimal('rate', 12, 2)->default(0);

            $table->string('gst_percent')->nullable();
            $table->decimal('sgst', 15, 2)->default(0);
            $table->decimal('cgst', 15, 2)->default(0);
            $table->decimal('igst', 15, 2)->default(0);
            $table->decimal('total_price', 15, 2)->default(0);

            $table->longText('remark_item')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotation_items');
    }
};
