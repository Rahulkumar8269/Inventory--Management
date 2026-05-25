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
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('enq_id');
            $table->unsignedBigInteger('customer_id'); 
            $table->unsignedBigInteger('created_by'); // user ID
            $table->string('quotation_number')->unique();
            $table->string('quotation_name');
            $table->date('date')->nullable();

            $table->unsignedInteger('total_products')->default(0);

            $table->text('terms_and_conditions')->nullable();
            $table->longText('remark')->nullable();

            $table->enum('status', ['pending', 'approved', 'quotation generated', 'so generated'])->default('pending');
            $table->enum('gst_type', ['central_gst', 'state_gst'])->nullable();


            $table->decimal('total_quantity', 15, 3)->default(0);
            $table->decimal('total_basic_price', 15, 2)->default(0);
            $table->decimal('total_rate', 15, 2)->default(0);
            $table->decimal('grand_total_amount', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
