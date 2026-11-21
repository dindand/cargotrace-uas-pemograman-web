<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained('countries')->cascadeOnDelete();
            $table->decimal('weather_risk', 5, 2)->default(0); // 30% weight
            $table->decimal('inflation_risk', 5, 2)->default(0); // 20% weight
            $table->decimal('political_news_risk', 5, 2)->default(0); // 40% weight
            $table->decimal('currency_risk', 5, 2)->default(0); // 10% weight
            $table->decimal('total_risk_score', 5, 2)->default(0);
            $table->enum('risk_level', ['LOW', 'MEDIUM', 'HIGH'])->default('LOW');
            $table->json('calculation_breakdown')->nullable();
            $table->dateTime('calculated_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_scores');
    }
};
