<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // 1. Abhi jo bhi FK subcategory_id column par lagi hai, use dynamically dhoondh kar drop karein
        $constraints = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_NAME = 'category_forms'
            AND TABLE_SCHEMA = DATABASE()
            AND COLUMN_NAME = 'subcategory_id'
            AND REFERENCED_TABLE_NAME IS NOT NULL
        ");

        foreach ($constraints as $constraint) {
            DB::statement("ALTER TABLE category_forms DROP FOREIGN KEY `{$constraint->CONSTRAINT_NAME}`");
        }

        // 2. Orphaned rows delete karein jinka subcategory_id
        //    sub_categories table mein exist nahi karta
        DB::statement('
            DELETE cf FROM category_forms cf
            LEFT JOIN sub_categories sc ON cf.subcategory_id = sc.id
            WHERE sc.id IS NULL
        ');

        // 3. Ab sahi FK add karein (agar already correct nahi hai)
        $alreadyCorrect = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_NAME = 'category_forms'
            AND TABLE_SCHEMA = DATABASE()
            AND COLUMN_NAME = 'subcategory_id'
            AND REFERENCED_TABLE_NAME = 'sub_categories'
        ");

        if (empty($alreadyCorrect)) {
            Schema::table('category_forms', function (Blueprint $table) {
                $table->foreign('subcategory_id')
                      ->references('id')
                      ->on('sub_categories')
                      ->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        Schema::table('category_forms', function (Blueprint $table) {
            $table->dropForeign(['subcategory_id']);

            $table->foreign('subcategory_id')
                  ->references('id')
                  ->on('categories')
                  ->onDelete('cascade');
        });
    }
};