<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('keywords', function (Blueprint $table) {

            // Run only if columns don't exist yet
            if (!Schema::hasColumn('keywords', 'boost')) {
                $table->unsignedInteger('boost')
                      ->default(1)
                      ->after('days')
                      ->comment('Boost multiplier, e.g. 2 = 2x visibility');
            }

            if (!Schema::hasColumn('keywords', 'description')) {
                $table->text('description')
                      ->nullable()
                      ->after('boost')
                      ->comment('Short plan description shown to users');
            }
        });
    }

    public function down(): void
    {
        Schema::table('keywords', function (Blueprint $table) {
            $table->dropColumn(['boost', 'description']);
        });
    }
};