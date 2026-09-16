<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
    ==================================================
    Site Setting Histories — har save/restore se PEHLE
    current state ka poora snapshot yahan save ho jata hai.
    Isi table ki wajah se "reverse / undo" possible hai.
    ==================================================
    */
    public function up(): void
    {
        Schema::create('site_setting_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_setting_id')->constrained()->cascadeOnDelete();
            $table->json('data');              // us waqt ke saare fields ka snapshot
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('note')->nullable(); // e.g. "Logo, Primary color updated"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_setting_histories');
    }
};