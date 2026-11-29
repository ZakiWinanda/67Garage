<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name'               => 'Ganti Oli Mesin & Filter',
                'category'           => 'Perawatan Rutin',
                'price'              => 150000,
                'estimated_duration' => 45,
                'description'        => 'Penggantian oli mesin baru, filter oli, dan pengecekan volume cairan pendingin serta rem.',
                'is_active'          => true,
            ],
            [
                'name'               => 'Tune Up Mesin Injeksi',
                'category'           => 'Perawatan Rutin',
                'price'              => 250000,
                'estimated_duration' => 60,
                'description'        => 'Pembersihan throttle body, busi, intake manifold, dan reset kalibrasi ECU agar performa tarikan kembali responsif.',
                'is_active'          => true,
            ],
            [
                'name'               => 'Servis Sistem Pengereman',
                'category'           => 'Pengereman',
                'price'              => 200000,
                'estimated_duration' => 60,
                'description'        => 'Pembersihan kanvas rem depan & belakang, pelumasan kaliper, dan penggantian atau kuras minyak rem.',
                'is_active'          => true,
            ],
            [
                'name'               => 'Servis & Cuci AC Mobil',
                'category'           => 'AC Mobil',
                'price'              => 350000,
                'estimated_duration' => 90,
                'description'        => 'Pembersihan evaporator, penggantian filter kabin, cek tekanan freon, dan desinfeksi saluran AC.',
                'is_active'          => true,
            ],
            [
                'name'               => 'Spooring 3D & Balancing Roda',
                'category'           => 'Kaki-kaki',
                'price'              => 180000,
                'estimated_duration' => 45,
                'description'        => 'Penyelarasan sudut roda dengan sistem 3D modern dan penyeimbangan 4 roda untuk stabilitas berkendara.',
                'is_active'          => true,
            ],
            [
                'name'               => 'Pemeriksaan Kelistrikan & Aki',
                'category'           => 'Kelistrikan',
                'price'              => 100000,
                'estimated_duration' => 30,
                'description'        => 'Diagnosa tegangan aki, dinamo starter, alternator, dan seluruh jalur sekring pengaman kendaraan.',
                'is_active'          => true,
            ],
            [
                'name'               => 'Inspeksi Kendaraan Menyeluruh (General Checkup)',
                'category'           => 'Inspeksi',
                'price'              => 150000,
                'estimated_duration' => 60,
                'description'        => 'Pengecekan lebih dari 50 titik kritis kendaraan mencakup mesin, transmisi, kolong/kaki-kaki, dan bodi.',
                'is_active'          => true,
            ],
            [
                'name'               => 'Panggilan Mekanik Darurat (Emergency Roadside)',
                'category'           => 'Layanan Darurat',
                'price'              => 100000,
                'estimated_duration' => 30,
                'description'        => 'Panggilan teknisi mekanik darurat langsung ke lokasi mobil/motor yang mogok atau mengalami kendala di jalan area Surabaya.',
                'is_active'          => true,
            ],
        ];

        foreach ($services as $item) {
            Service::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}
