<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('shipment_number')->unique();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('carrier_id')->constrained('carriers');
            $table->foreignId('origin_location_id')->constrained('locations');
            $table->foreignId('destination_location_id')->constrained('locations');
            $table->enum('transport_mode', ['SEA', 'AIR', 'LAND'])->default('SEA');
            $table->string('cargo_type');
            $table->decimal('total_weight_kg', 12, 2)->default(0);
            $table->decimal('total_volume_cbm', 10, 2)->default(0);
            $table->dateTime('estimated_departure');
            $table->dateTime('actual_departure')->nullable();
            $table->dateTime('expected_arrival'); // Baseline deadline
            $table->dateTime('estimated_arrival'); // Dynamic ETA
            $table->dateTime('actual_arrival')->nullable();
            $table->enum('current_status', [
                'CREATED',
                'BOOKED',
                'PICKED_UP',
                'IN_TRANSIT',
                'DELIVERED',
                'CANCELLED'
            ])->default('CREATED');
            $table->integer('delay_threshold_hours')->default(12);
            $table->boolean('is_delayed')->default(false);
            $table->decimal('delay_duration_hours', 8, 2)->default(0);
            $table->enum('delay_severity', ['NONE', 'LOW', 'MEDIUM', 'HIGH'])->default('NONE');
            $table->text('delay_reason')->nullable();
            $table->decimal('current_latitude', 10, 7)->nullable();
            $table->decimal('current_longitude', 10, 7)->nullable();
            $table->string('current_location_name')->nullable();
            $table->boolean('is_simulation')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
