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
        Schema::create('translation_settings', function (Blueprint $table) {
            $table->id();
            $table->string('language_code', 5); // id, en, fr, etc.
            $table->string('language_name', 100); // Bahasa Indonesia, English, etc.
            $table->string('flag_url')->nullable(); // URL to flag image
            $table->boolean('is_enabled')->default(true);
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->unique('language_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('translation_settings');
    }
};
