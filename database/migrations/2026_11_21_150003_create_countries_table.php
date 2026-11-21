<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('code', 3)->unique(); // ID, DE, CN, US, SG, AU, etc.
            $table->string('code_alpha3', 3)->nullable(); // IDN, DEU, CHN, USA, SGP, AUS
            $table->string('name');
            $table->string('region')->nullable();
            $table->string('capital')->nullable();
            $table->string('currency_code', 5)->nullable(); // IDR, EUR, CNY, USD, SGD, AUD
            $table->string('currency_name')->nullable();
            $table->bigInteger('population')->nullable();
            $table->double('gdp', 18, 2)->nullable(); // GDP in USD
            $table->decimal('inflation_rate', 5, 2)->nullable(); // Percentage
            $table->double('export_value', 18, 2)->nullable();
            $table->double('import_value', 18, 2)->nullable();
            $table->decimal('risk_score', 5, 2)->default(20.00); // 0-100
            $table->enum('risk_level', ['LOW', 'MEDIUM', 'HIGH'])->default('LOW');
            $table->decimal('weather_temp', 5, 2)->nullable(); // Celsius
            $table->string('weather_condition')->nullable();
            $table->decimal('weather_wind', 5, 2)->nullable(); // km/h
            $table->decimal('weather_rain', 5, 2)->nullable(); // mm
            $table->string('weather_storm_risk')->default('LOW'); // LOW, MODERATE, HIGH
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
