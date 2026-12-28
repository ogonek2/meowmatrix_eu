<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('source_key')->nullable()->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('role');
            $table->text('short_bio')->nullable();
            $table->longText('bio')->nullable();
            $table->string('photo')->nullable();
            $table->json('technologies')->nullable();
            $table->string('color', 32)->default('#0ea5e9');
            $table->unsignedSmallInteger('experience_years')->nullable();
            $table->string('seniority_level')->nullable();
            $table->string('location')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('show_on_detail_page')->default(true);
            $table->boolean('seeded')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
