<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ads_field_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ad_id')
                  ->constrained('ads')
                  ->onDelete('cascade');
            $table->foreignId('field_id')
                  ->constrained('category_form_fields')
                  ->onDelete('cascade');
            $table->json('value')->nullable();
            $table->timestamps();

            $table->unique(['ad_id', 'field_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('ads_field_values');
    }
};