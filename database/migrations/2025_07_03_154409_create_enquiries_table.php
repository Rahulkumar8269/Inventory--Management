<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('enquiry_number')->unique();
            $table->string('enquiry_name');
            $table->string('description')->nullable();
            $table->date('enquiry_date');
            $table->enum('gst_type', ['central_gst', 'state_gst'])->nullable();
            $table->longText('remark')->nullable(); // Manual or Mobile App
            $table->integer('total_products');

            $table->enum('status', ['pending', 'approved', 'qutation generated', 'so generated']); // New, In Progress, Closed

            // Company Details 
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('created_by'); // User who created the enquiry

            $table->enum('source', ['call', 'whatsapp', 'email', 'offline']);

            // Total Calculations
            $table->decimal('total_quantity', 10, 2)->default(0);
            $table->decimal('total_basic_price', 10, 2)->default(0);
            $table->decimal('total_rate', 10, 2)->default(0);
            $table->decimal('grand_total_amount', 10, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
