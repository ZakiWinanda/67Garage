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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('discount_type', ['fixed', 'percentage'])->default('fixed'); // 'fixed' (Rp) atau 'percentage' (%)
            $table->decimal('discount_value', 12, 2); // nominal Rp atau angka persen (misal 20)
            $table->decimal('max_discount', 12, 2)->nullable(); // maksimal potongan jika tipe persen
            $table->decimal('min_purchase', 12, 2)->default(0); // minimal total biaya servis
            $table->integer('quota')->nullable(); // kuota jumlah pemakaian (null = tak terbatas)
            $table->integer('used_count')->default(0); // jumlah yang sudah dipakai
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
