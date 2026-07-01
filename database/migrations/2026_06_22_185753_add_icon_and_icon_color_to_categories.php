<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // image column ko rename/replace karo
            $table->string('icon')->nullable()->after('name');       // e.g. "fa-solid fa-tag"
            $table->string('icon_color')->nullable()->after('icon'); // e.g. "#4338ca"
        });

        // Agar purana image column hai to drop karo
        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories', 'image')) {
                $table->dropColumn('image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['icon', 'icon_color']);
            $table->string('image')->nullable();
        });
    }
};