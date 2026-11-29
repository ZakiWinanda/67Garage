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
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('booking_type', 20)->default('regular')->after('service_id'); // regular, emergency
            $table->decimal('latitude', 10, 8)->nullable()->after('booking_time');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            $table->text('emergency_address')->nullable()->after('longitude');
            $table->string('emergency_phone', 20)->nullable()->after('emergency_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['booking_type', 'latitude', 'longitude', 'emergency_address', 'emergency_phone']);
        });
    }
};
