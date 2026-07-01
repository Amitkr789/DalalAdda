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
        Schema::create('paypal_transaction', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');

            $table->string('paypal_order_id')->nullable();
            $table->string('paypal_capture_id')->nullable();

            $table->decimal('amount', 10, 2);
            $table->string('currency')->default('USD');

            $table->string('status')->default('created'); 
            // created | approved | completed | failed

            $table->json('raw_response')->nullable();

            $table->timestamps();

            $table->index('user_id');
            $table->index('paypal_order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paypal_transaction');
    }
};
