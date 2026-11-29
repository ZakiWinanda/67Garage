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
            $table->foreignId('voucher_id')->nullable()->after('service_id')->constrained('vouchers')->nullOnDelete();
            $table->string('voucher_code')->nullable()->after('voucher_id');
            $table->decimal('subtotal_price', 12, 2)->default(0)->after('emergency_phone');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('subtotal_price');
            $table->decimal('total_price', 12, 2)->default(0)->after('discount_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['voucher_id']);
            $table->dropColumn([
                'voucher_id',
                'voucher_code',
                'subtotal_price',
                'discount_amount',
                'total_price',
            ]);
        });
    }
};
