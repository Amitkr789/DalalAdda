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
        Schema::table('users', function (Blueprint $table) {
              $table->string('profile_photo')->nullable();
                $table->text('bio')->nullable();

                $table->json('locations')->nullable();

                $table->text('address')->nullable();

                $table->string('whatsapp_number')->nullable();

                $table->json('social_links')->nullable();

                $table->string('instagram')->nullable();

                $table->string('telegram')->nullable();

                $table->string('facebook')->nullable();

                $table->string('website')->nullable();
                
                });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
