<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'estimated_duration')) {
                $table->unsignedInteger('estimated_duration')->nullable()->after('booking_time');
            }
        });

        if (!Schema::hasTable('booking_service')) {
            Schema::create('booking_service', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
                $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
                $table->decimal('price', 12, 2)->default(0);
                $table->unsignedInteger('estimated_duration')->default(60);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_service');

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'estimated_duration')) {
                $table->dropColumn('estimated_duration');
            }
        });
    }
};
