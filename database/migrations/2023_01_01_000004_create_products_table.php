<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('materials')->nullable();
            $table->text('fit_notes')->nullable();
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('gender', ['men', 'women', 'unisex', 'kids'])->default('unisex');
            $table->string('sport')->nullable(); // Basketball, Running, etc.
            $table->decimal('base_price', 10, 2);
            $table->decimal('compare_at_price', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_limited_edition')->default(false);
            $table->enum('status', ['draft', 'active', 'inactive', 'scheduled'])->default('draft');
            $table->timestamp('launch_date')->nullable();
            $table->timestamp('embargo_date')->nullable();
            $table->integer('popularity_score')->default(0);
            $table->integer('view_count')->default(0);
            $table->string('video_url')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->json('tags')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
