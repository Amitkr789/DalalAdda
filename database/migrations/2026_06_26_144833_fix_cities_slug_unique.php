<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixCitiesSlugUnique extends Migration
{
    public function up()
    {
        Schema::table('cities', function (Blueprint $table) {
            // Pehla unique constraint hatao
            $table->dropUnique('cities_slug_unique');

            // Ab state_id + slug ka composite unique lagao
            $table->unique(['state_id', 'slug'], 'cities_state_slug_unique');
        });
    }

    public function down()
    {
        Schema::table('cities', function (Blueprint $table) {
            $table->dropUnique('cities_state_slug_unique');
            $table->unique('slug', 'cities_slug_unique');
        });
    }
}