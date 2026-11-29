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
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->string('display_mode', 20)->default('text'); // 'text' (teks & badge) atau 'banner' (upload gambar)
            $table->string('badge_text')->nullable()->default('LIMITED TIME OFFER');
            $table->string('title')->nullable()->default('Paket Servis Hemat');
            $table->string('highlight_title')->nullable()->default('Akhir Bulan');
            $table->text('description')->nullable();
            $table->string('discount_value', 50)->nullable()->default('40%');
            $table->string('discount_label', 50)->nullable()->default('OFF');
            $table->text('benefits')->nullable(); // Disimpan baris per baris
            $table->string('button_text')->nullable()->default('Klaim Promo');
            $table->string('button_link')->nullable()->default('https://wa.me/6281297306767');
            $table->string('banner_image')->nullable(); // Path gambar jika mode banner
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};
