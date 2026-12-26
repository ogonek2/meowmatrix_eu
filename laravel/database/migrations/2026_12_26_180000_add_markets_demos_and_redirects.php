<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('redirects', function (Blueprint $table) {
            $table->id();
            $table->string('from_path')->unique();
            $table->string('to_path');
            $table->unsignedSmallInteger('status_code')->default(301);
            $table->boolean('is_active')->default(true);
            $table->string('source_key')->nullable()->unique();
            $table->boolean('seeded')->default(false);
            $table->timestamps();

            $table->index(['is_active', 'from_path']);
        });

        Schema::table('portfolios', function (Blueprint $table) {
            $table->boolean('is_demo')->default(false)->after('is_featured');
            $table->json('markets')->nullable()->after('is_demo');
            $table->string('demo_label')->nullable()->after('markets');
            $table->text('demo_disclaimer')->nullable()->after('demo_label');
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->json('markets')->nullable()->after('is_featured');
        });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropColumn('markets');
        });

        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropColumn(['is_demo', 'markets', 'demo_label', 'demo_disclaimer']);
        });

        Schema::dropIfExists('redirects');
    }
};
