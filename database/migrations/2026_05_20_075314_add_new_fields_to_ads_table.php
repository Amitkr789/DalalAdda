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
        Schema::table('ads', function (Blueprint $table) {
             

        $table->json('meta_keywords')
              ->nullable()
              ->after('keyword');

        $table->boolean('phone_verified')
              ->default(0)
              ->after('phone_number');

        $table->boolean('whatsapp_verified')
              ->default(0)
              ->after('whatsapp_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ads', function (Blueprint $table) {
             $table->dropColumn([

            'subcategory_id',
            'meta_keywords',
            'phone_verified',
            'whatsapp_verified'

        ]);
        });
    }
};
