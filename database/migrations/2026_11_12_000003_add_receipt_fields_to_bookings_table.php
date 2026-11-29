<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('additional_items_total', 12, 2)->default(0)->after('discount_amount');
            $table->string('receipt_number')->nullable()->after('total_price');
            $table->timestamp('receipt_printed_at')->nullable()->after('receipt_number');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['additional_items_total', 'receipt_number', 'receipt_printed_at']);
        });
    }
};

