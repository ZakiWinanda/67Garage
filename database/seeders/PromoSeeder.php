<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Promo::updateOrCreate(
            ['id' => 1],
            [
                'is_active'       => true,
                'display_mode'    => 'text',
                'badge_text'      => 'LIMITED TIME OFFER',
                'title'           => 'Paket Servis Hemat',
                'highlight_title' => 'Akhir Bulan',
                'description'     => 'Ganti oli + tune up + cek 20 titik. Hemat hingga 40% untuk kendaraan Toyota & Honda.',
                'discount_value'  => '40%',
                'discount_label'  => 'OFF',
                'benefits'        => "Ganti Oli Gratis\nCek 20 Titik\nCuci Mobil Gratis",
                'button_text'     => 'Klaim Promo',
                'button_link'     => 'https://wa.me/6281297306767',
                'banner_image'    => null,
            ]
        );
    }
}
