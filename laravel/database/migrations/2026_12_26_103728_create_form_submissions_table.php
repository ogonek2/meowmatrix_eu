<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('type', 32); // consultation|brief
            $table->string('status', 32)->default('new'); // new|reviewed|spam
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('company')->nullable();
            $table->json('payload');
            $table->string('source')->default('meowmatrix.eu');
            $table->string('locale', 8)->default('en');
            $table->string('page_url')->nullable();
            $table->string('utm_source')->nullable();
            $table->string('utm_medium')->nullable();
            $table->string('utm_campaign')->nullable();
            $table->string('referrer')->nullable();
            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->boolean('consent_privacy')->default(false);
            $table->boolean('consent_marketing')->default(false);
            $table->timestamp('consented_at')->nullable();
            $table->boolean('is_spam')->default(false);
            $table->string('spam_reason')->nullable();
            $table->boolean('telegram_sent')->default(false);
            $table->text('telegram_error')->nullable();
            $table->timestamps();

            $table->index(['type', 'created_at']);
            $table->index(['status', 'is_spam']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_submissions');
    }
};
