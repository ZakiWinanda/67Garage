<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galleries = [
            [
                'title'       => 'Area Workshop & Service Bay Modern 67 Garage',
                'category'    => 'Fasilitas Bengkel',
                'image_path'  => 'images/galleries/facility_main.jpg',
                'description' => 'Fasilitas bengkel bersih berstandar internasional dengan hydraulic lift modern, peralatan diagnostik canggih, dan ruang kerja ber-AC.',
            ],
            [
                'title'       => 'Overhaul Mesin V8 & Kalibrasi Torsi Presisi',
                'category'    => 'Servis Mesin',
                'image_path'  => 'images/galleries/engine_overhaul.jpg',
                'description' => 'Pengerjaan overhaul dan rebuild mesin performa tinggi menggunakan kunci torsi digital dan standar pabrikan.',
            ],
            [
                'title'       => 'Pemeriksaan Kaki-Kaki, Suspensi & Brakes Understeel',
                'category'    => 'Kaki-Kaki & Ban',
                'image_path'  => 'images/galleries/understeel_lift.jpg',
                'description' => 'Pengecekan mendalam sistem suspensi, tierod, bushing arm, dan kaliberasi sistem pengereman berkecepatan tinggi.',
            ],
            [
                'title'       => 'Diagnosa Komputer Scanner OBD & Perawatan AC Mobil',
                'category'    => 'AC & Kelistrikan',
                'image_path'  => 'images/galleries/diagnostics_ac.jpg',
                'description' => 'Diagnosa sistem elektrikal, ECU re-mapping check, dan pengisian freon otomatis dengan manifold digital akurat.',
            ],
        ];

        foreach ($galleries as $item) {
            Gallery::create($item);
        }
    }
}
