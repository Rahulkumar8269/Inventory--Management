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
        Schema::create('dispatch_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dispatch_id'); // Foreign key  
            $table->string('file_path');
            $table->string('file_name');
            $table->longText('atch_remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispatch_attachments');
    }
};
