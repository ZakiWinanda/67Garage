<?php

namespace Database\Seeders;

use App\Models\Voucher;
use App\Models\Promo;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        Voucher::updateOrCreate(['code' => 'GARAGE67'], [
            'title'          => 'Diskon Pembukaan 67 Garage',
            'description'    => 'Potongan langsung Rp 50.000 untuk servis berkala maupun panggilan darurat.',
            'discount_type'  => 'fixed',
            'discount_value' => 50000,
            'min_purchase'   => 100000,
            'quota'          => 100,
            'used_count'     => 0,
            'valid_until'    => now()->addMonths(3)->toDateString(),
            'is_active'      => true,
        ]);

        Voucher::updateOrCreate(['code' => 'HEMAT20'], [
            'title'          => 'Diskon Servis Hemat 20%',
            'description'    => 'Diskon 20% maksimal potongan Rp 40.000 untuk semua layanan perawatan mobil.',
            'discount_type'  => 'percentage',
            'discount_value' => 20,
            'max_discount'   => 40000,
            'min_purchase'   => 100000,
            'quota'          => 50,
            'used_count'     => 0,
            'valid_until'    => now()->addMonths(2)->toDateString(),
            'is_active'      => true,
        ]);

        Voucher::updateOrCreate(['code' => 'DARURAT25'], [
            'title'          => 'Potongan Siaga Roadside Emergency',
            'description'    => 'Diskon Rp 25.000 untuk layanan panggilan mekanik darurat di jalan.',
            'discount_type'  => 'fixed',
            'discount_value' => 25000,
            'min_purchase'   => 100000,
            'quota'          => null,
            'used_count'     => 0,
            'valid_until'    => now()->addMonths(6)->toDateString(),
            'is_active'      => true,
        ]);

        $promo = Promo::find(1);
        if ($promo) {
            $promo->voucher_code = 'GARAGE67';
            $promo->save();
        }
    }
}
