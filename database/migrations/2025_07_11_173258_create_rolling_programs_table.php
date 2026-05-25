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
        Schema::create('rolling_programs', function (Blueprint $table) {
            $table->id();
            $table->string('created_by');
            $table->string('program_number')->unique();
            $table->dateTime('date');
            $table->longText('remark')->nullable();
            $table->decimal('quantity', 15, 3)->default(0);
            $table->enum('status', ['Pending', 'Approved'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rolling_programs');
    }
};
