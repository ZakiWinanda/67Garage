<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Busi NGK Iridium IX',
                'sku' => 'PRT-BSI-001',
                'category' => 'Pengapian & Busi',
                'price' => 115000,
                'stock' => 24,
                'unit' => 'pcs',
                'description' => 'Busi iridium performa tinggi untuk pengapian lebih optimal saat tune up.',
                'is_active' => true,
            ],
            [
                'name' => 'Kampas Rem Depan (Brake Pad)',
                'sku' => 'PRT-REM-001',
                'category' => 'Rem & Kaki-Kaki',
                'price' => 285000,
                'stock' => 12,
                'unit' => 'set',
                'description' => 'Kampas rem depan OEM quality, minim debu dan pengereman pakem.',
                'is_active' => true,
            ],
            [
                'name' => 'Oli Mesin Full Synthetic 5W-30 (1L)',
                'sku' => 'PRT-OLI-001',
                'category' => 'Oli & Pelumas',
                'price' => 145000,
                'stock' => 30,
                'unit' => 'botol',
                'description' => 'Oli mesin full synthetic perlindungan maksimal untuk mesin modern.',
                'is_active' => true,
            ],
            [
                'name' => 'Filter Oli Mesin OEM',
                'sku' => 'PRT-FLT-001',
                'category' => 'Filter',
                'price' => 55000,
                'stock' => 20,
                'unit' => 'pcs',
                'description' => 'Saringan oli mesin pengganti saat servis berkala.',
                'is_active' => true,
            ],
            [
                'name' => 'Minyak Rem DOT 4 (300ml)',
                'sku' => 'PRT-REM-002',
                'category' => 'Rem & Kaki-Kaki',
                'price' => 45000,
                'stock' => 15,
                'unit' => 'botol',
                'description' => 'Cairan hidrolik rem DOT 4 tahan panas.',
                'is_active' => true,
            ],
        ];

        foreach ($products as $item) {
            Product::firstOrCreate(['sku' => $item['sku']], $item);
        }
    }
}

