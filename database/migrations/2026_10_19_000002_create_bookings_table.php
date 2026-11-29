<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('vehicle_brand'); // Toyota, Honda, Mitsubishi, dll
            $table->string('vehicle_model'); // Avanza, Civic, Pajero, dll
            $table->string('license_plate'); // D 1234 ABC
            $table->date('booking_date');
            $table->string('booking_time', 10); // 09:00, 10:30, 14:00, dll
            $table->text('complaint')->nullable(); // Keluhan atau catatan servis
            $table->string('status', 20)->default('pending'); // pending, confirmed, in_progress, completed, cancelled
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
