<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('source')->nullable();
            $table->text('url')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->string('category')->default('logistics'); // logistics, trade, shipping, economy, geopolitics
            $table->string('country_code', 3)->nullable();
            $table->text('content_preview')->nullable();
            $table->integer('positive_score')->default(0);
            $table->integer('negative_score')->default(0);
            $table->enum('sentiment', ['Positive', 'Neutral', 'Negative'])->default('Neutral');
            $table->json('matched_positive_words')->nullable();
            $table->json('matched_negative_words')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_articles');
    }
};
