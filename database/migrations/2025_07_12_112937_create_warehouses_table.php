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
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->string('prefix')->unique();
            $table->string('name')->unique();
            $table->string('gst', 15);
            $table->string('pan', 10);
            $table->string('tan', 10)->nullable();
            $table->string('address', 255);
            $table->string('pincode', 6);
            $table->string('state', 255);
            $table->string('city', 255);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};
