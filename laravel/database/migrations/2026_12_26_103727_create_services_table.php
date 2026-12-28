<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('source_key')->nullable()->unique();
            $table->foreignId('parent_id')->nullable()->constrained('services')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('lead')->nullable();
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->json('benefits')->nullable();
            $table->json('features')->nullable();
            $table->json('process_steps')->nullable();
            $table->text('target_audience')->nullable();
            $table->string('duration_note')->nullable();
            $table->string('price_note')->nullable();
            $table->string('cta_title')->nullable();
            $table->text('cta_subtitle')->nullable();
            $table->json('extra_blocks')->nullable();
            $table->json('technologies')->nullable();
            $table->string('icon')->nullable();
            $table->string('image')->nullable();
            $table->string('color', 32)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->unsignedTinyInteger('listing_type')->default(1);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->boolean('seeded')->default(false);
            $table->timestamps();

            $table->index(['parent_id', 'sort_order']);
            $table->index(['is_active', 'listing_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
