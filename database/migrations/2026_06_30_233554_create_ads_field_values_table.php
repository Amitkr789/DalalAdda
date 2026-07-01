<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ads_field_values', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ad_id')
                ->constrained('ads')
                ->cascadeOnDelete();

            $table->foreignId('field_id')
                ->constrained('category_form_fields')
                ->cascadeOnDelete();

            $table->longText('value')->nullable();

            $table->timestamps();

            $table->unique(['ad_id', 'field_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ads_field_values');
    }
};