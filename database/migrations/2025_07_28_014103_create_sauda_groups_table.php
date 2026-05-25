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
        Schema::create('sauda_groups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sauda_id');

            $table->string('sauda_group')->nullable();
            $table->decimal('sauda_basic_price', 15, 2)->default(0);
            $table->decimal('agreed_basic_price', 15, 2)->default(0);


            $table->longText('sauda_remark')->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sauda_groups');
    }
};
