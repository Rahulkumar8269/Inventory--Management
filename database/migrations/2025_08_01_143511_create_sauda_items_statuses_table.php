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
        Schema::create('sauda_items_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Foreign key  
            $table->unsignedBigInteger('sauda_id'); // Foreign key  
            $table->unsignedBigInteger('sauda_itm_id'); // Foreign key 
            $table->enum('status', ['Pending', 'Approved', 'Partial Dispatched',  'Completed'])->default('Pending');
            $table->longText('remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sauda_items_statuses');
    }
};
