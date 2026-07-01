<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('category_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                  ->unique()
                  ->constrained('categories')
                  ->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('category_form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_form_id')
                  ->constrained('category_forms')
                  ->cascadeOnDelete();
            $table->string('name');          // auto-slug: "price_range"
            $table->string('label');         // "Price Range"
            $table->enum('type', [
                'text', 'textarea', 'number',
                'select', 'multiselect',
                'file', 'phone', 'email',
                'date', 'url',
            ]);
            $table->json('options')->nullable();   // for select / multiselect
            $table->boolean('is_required')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('placeholder')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_form_fields');
        Schema::dropIfExists('category_forms');
    }
};