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
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['image', 'video'])->default('image');
            $table->string('file_path')->nullable(); // For images
            $table->string('video_url')->nullable(); // For YouTube/Vimeo URLs
            $table->string('thumbnail_path')->nullable(); // Thumbnail for videos
            $table->json('metadata')->nullable(); // Additional metadata (dimensions, duration, etc.)
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamp('taken_at')->nullable(); // When photo/video was taken
            $table->string('photographer')->nullable(); // Who took the photo/video
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
