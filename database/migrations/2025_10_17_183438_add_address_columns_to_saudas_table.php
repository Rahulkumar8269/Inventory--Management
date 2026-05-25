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
        Schema::table('saudas', function (Blueprint $table) {
            // Billing Address
            $table->string('invoice_name')->nullable()->after('grand_total_amount');
            $table->longText('invoice_address')->nullable()->after('invoice_name');
            $table->string('invoice_state')->nullable()->after('invoice_address');
            $table->string('invoice_city')->nullable()->after('invoice_state');
            $table->string('invoice_pincode')->nullable()->after('invoice_city');

            // Delivery Address
            $table->string('delivery_name')->nullable()->after('invoice_pincode');
            $table->longText('delivery_address')->nullable()->after('delivery_name');
            $table->string('delivery_state')->nullable()->after('delivery_address');
            $table->string('delivery_city')->nullable()->after('delivery_state');
            $table->string('delivery_pincode')->nullable()->after('delivery_city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('saudas', function (Blueprint $table) {
            $table->dropColumn([
                'invoice_name',
                'invoice_address',
                'invoice_state',
                'invoice_city',
                'invoice_pincode',
                'delivery_name',
                'delivery_address',
                'delivery_state',
                'delivery_city',
                'delivery_pincode',
            ]);
        });
    }
};
