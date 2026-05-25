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
        Schema::create('item_basic_price_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('basic_price_id');
            $table->unsignedBigInteger('item_name_id');

            $table->decimal('old_price', 10, 2)->default(0);
            $table->decimal('new_price', 10, 2)->nullable();
            $table->enum('status', ['pending', 'approved'])->default('pending');
            $table->longText('remark')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_basic_price_statuses');
    }
};
