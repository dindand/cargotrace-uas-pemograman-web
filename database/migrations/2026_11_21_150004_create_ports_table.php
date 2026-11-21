<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ports', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // e.g. IDJKT, SGSIN, NLRTM, CNSHA, USLAX
            $table->string('name');
            $table->string('country_code', 3);
            $table->string('country_name');
            $table->string('city');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('water_depth', 5, 2)->nullable(); // meters
            $table->string('harbor_size')->default('Large'); // Small, Medium, Large, Very Large
            $table->enum('port_congestion_level', ['LOW', 'MODERATE', 'HIGH', 'SEVERE'])->default('LOW');
            $table->decimal('weather_temp', 5, 2)->nullable();
            $table->string('weather_condition')->nullable();
            $table->decimal('wave_height', 4, 2)->nullable(); // meters
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ports');
    }
};
