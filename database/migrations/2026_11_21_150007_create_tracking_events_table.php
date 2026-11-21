<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete();
            $table->foreignId('location_id')->nullable()->constrained('locations');
            $table->foreignId('created_by_user_id')->nullable()->constrained('users');
            $table->string('event_type'); // DEPARTURE, ARRIVAL, IN_TRANSIT_CHECKPOINT, CUSTOMS_INSPECTION, DELIVERED, EXCEPTION_TRIGGERED
            $table->string('status_transition')->nullable(); // CREATED -> BOOKED, etc.
            $table->string('location_name');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('description');
            $table->boolean('is_exception')->default(false);
            $table->dateTime('occurred_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_events');
    }
};
