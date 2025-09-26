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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('short_description')->nullable();
            $table->string('sku')->unique();
            $table->decimal('price', 12, 2);
            $table->decimal('discount_price', 12, 2)->nullable();
            $table->enum('discount_type', ['fixed', 'percentage'])->nullable();
            $table->integer('stock')->default(0);
            $table->integer('min_order')->default(1);
            $table->decimal('weight', 8, 2)->nullable(); // in grams
            $table->json('dimensions')->nullable(); // {length, width, height} in cm
            $table->string('featured_image')->nullable();
            $table->json('gallery')->nullable(); // array of image paths
            $table->json('specifications')->nullable(); // additional product specs
            $table->string('brand')->nullable();
            $table->enum('condition', ['new', 'used', 'refurbished'])->default('new');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_digital')->default(false);
            $table->integer('sort_order')->default(0);
            $table->integer('views')->default(0);
            $table->integer('sales_count')->default(0);
            
            // SEO fields
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->json('meta_keywords')->nullable();
            
            // Marketplace links
            $table->string('shopee_url')->nullable();
            $table->string('tokopedia_url')->nullable();
            $table->string('lazada_url')->nullable();
            $table->string('bukalapak_url')->nullable();
            $table->string('blibli_url')->nullable();
            
            // Additional fields
            $table->timestamp('available_from')->nullable();
            $table->timestamp('available_until')->nullable();
            $table->json('tags')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['product_category_id', 'is_active']);
            $table->index(['is_featured', 'is_active']);
            $table->index(['price']);
            $table->index(['stock']);
            $table->index(['views']);
            $table->index(['sales_count']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
