<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('category_forms', function (Blueprint $table) {
            // Rename column category_id → subcategory_id
            $table->renameColumn('category_id', 'subcategory_id');
        });
    }

    public function down(): void
    {
        Schema::table('category_forms', function (Blueprint $table) {
            $table->renameColumn('subcategory_id', 'category_id');
        });
    }
};