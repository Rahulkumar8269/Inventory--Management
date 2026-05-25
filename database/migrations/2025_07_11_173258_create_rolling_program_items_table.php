<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('rolling_program_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rolling_id');
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('size_id');
            $table->string('length')->nullable();

            $table->decimal('quantity', 15, 3)->default(0);
            $table->longText('remark_item')->nullable();
            $table->enum('status', ['Pending', 'Approved'])->default('Pending');

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rolling_program_items');
    }
};
