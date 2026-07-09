<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_post_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_post_id')->nullable()
                ->constrained('blog_posts')->cascadeOnDelete();

            // 'gallery' = attached via gallery uploader, 'inline' = uploaded through the editor
            $table->enum('type', ['gallery', 'inline'])->default('gallery');

            $table->string('path');       // optimized original
            $table->string('path_webp')->nullable();
            $table->string('alt')->nullable();
            $table->string('title')->nullable();
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_post_images');
    }
};
