<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
    ==================================================
    Site Settings — poori site ka branding ek hi row me
    (singleton pattern: hamesha pehli row use hoti hai)
    ==================================================
    */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->nullable();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('primary_color', 20)->default('#ff2e88');
            $table->string('secondary_color', 20)->default('#1B1D24');
            $table->string('accent_color', 20)->default('#FF5A36');
            $table->string('heading_font')->default('Space Grotesk');
            $table->string('body_font')->default('Inter');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};