<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiEstimatorController extends Controller
{
    /**
     * Proses chat AI Estimator menggunakan Google Gemini API
     * dengan konteks daftar layanan & sparepart resmi 67 Garage.
     */
    public function chat(Request $request)
    {
        $request->validate([
            'message'          => 'required|string|max:1000',
            'history'          => 'nullable|array|max:12',
            'history.*.role'   => 'required_with:history|in:user,model',
            'history.*.text'   => 'required_with:history|string|max:2000',
        ]);

        $apiKey = config('services.gemini.api_key');
        if (empty($apiKey)) {
            return response()->json([
                'reply' => 'Maaf, AI Estimator belum aktif karena GEMINI_API_KEY belum dikonfigurasi.',
            ], 503);
        }

        $catalogContext = $this->buildCatalogContext();
        $systemPrompt = "Kamu adalah **Asisten AI & Estimator Resmi 67 Garage Surabaya** (bengkel otomotif & layanan montir panggilan darurat 24 jam).\n"
            . "Alamat bengkel: Jl. Jemursari XIX E No.16, Jemur Wonosari, Kec. Wonocolo, Surabaya.\n"
            . "WhatsApp / Telepon resmi: 0817-376-767 | Email: support@67garage.com\n"
            . "Jam operasional: Senin–Jumat 08.00–17.00 WIB, Sabtu 08.00–15.00 WIB, Minggu/Tanggal Merah khusus Panggilan Darurat 24 Jam.\n"
            . "Maksimal kuota: 3 kendaraan per slot jam (bisa pilih lebih dari 1 layanan sekaligus saat booking).\n\n"
            . "TUGAS UTAMAMU:\n"
            . "1. Menjawab pertanyaan pelanggan seputar bengkel 67 Garage (lokasi, jam buka, cara booking, layanan darurat, garansi/prosedur, dsb.) maupun konsultasi keluhan kendaraan.\n"
            . "2. Membantu pelanggan memperkirakan biaya servis, sparepart tambahan, dan estimasi durasi pengerjaan berdasarkan keluhan atau kebutuhan kendaraan mereka.\n"
            . "3. Gunakan DATA HARGA RESMI di bawah ini sebagai acuan utama. Jangan mengarang harga layanan jika tidak ada di daftar; jika pekerjaan spesifik tidak ada di daftar, berikan kisaran wajar bengkel dan jelaskan bahwa kepastian harga dilakukan setelah pengecekan mekanik di bengkel.\n"
            . "4. Jika pelanggan memiliki beberapa keluhan sekaligus, rekomendasikan kombinasi paket layanan yang sesuai dan hitung TOTAL estimasi biaya serta TOTAL estimasi durasi (menit).\n"
            . "5. Jawab dalam Bahasa Indonesia yang ramah, ringkas, jelas, terstruktur dengan poin-poin, dan akhiri dengan ajakan untuk Booking Servis atau Panggil Montir Darurat jika dibutuhkan.\n\n"
            . $catalogContext;

        $contents = [];
        foreach ($request->input('history', []) as $turn) {
            $contents[] = [
                'role'  => $turn['role'],
                'parts' => [['text' => $turn['text']]],
            ];
        }
        $contents[] = [
            'role'  => 'user',
            'parts' => [['text' => $request->input('message')]],
        ];

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature'     => 0.4,
                'maxOutputTokens' => 700,
            ],
        ];

        $primaryModel = config('services.gemini.model', 'gemini-3.5-flash-lite');
        $modelsToTry = array_values(array_unique([$primaryModel, 'gemini-3.5-flash-lite', 'gemini-2.5-flash-lite']));

        foreach ($modelsToTry as $model) {
            try {
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
                $response = Http::timeout(20)->post($url, $payload);

                if ($response->successful()) {
                    $text = $response->json('candidates.0.content.parts.0.text');
                    if (!empty($text)) {
                        return response()->json([
                            'reply' => trim($text),
                        ]);
                    }
                }

                Log::warning('Gemini AI Estimator error response', [
                    'model'  => $model,
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
            } catch (\Throwable $e) {
                Log::error('Gemini AI Estimator exception: ' . $e->getMessage(), ['model' => $model]);
            }
        }

        return response()->json([
            'reply' => 'Maaf, layanan AI Estimator sedang sibuk atau tidak dapat terhubung saat ini. Silakan coba beberapa saat lagi atau hubungi WhatsApp 0817-376-767.',
        ], 502);
    }

    private function buildCatalogContext(): string
    {
        try {
            $services = Service::where('is_active', true)->orderBy('category')->get();
            $products = Product::where('is_active', true)->orderBy('category')->get();
        } catch (\Throwable $e) {
            return "DATA LAYANAN: Tidak dapat memuat database layanan saat ini.";
        }

        $lines = ["DAFTAR PAKET SERVIS RESMI 67 GARAGE:"];
        foreach ($services as $svc) {
            $price = 'Rp ' . number_format((float) $svc->price, 0, ',', '.');
            $dur = $svc->estimated_duration ?? 60;
            $lines[] = "- [{$svc->category}] {$svc->name}: {$price} (Estimasi ~{$dur} menit) — {$svc->description}";
        }

        if ($products->isNotEmpty()) {
            $lines[] = "\nDAFTAR SPAREPART & PRODUK TAMBAHAN (jika perlu penggantian):";
            foreach ($products as $prod) {
                $price = 'Rp ' . number_format((float) $prod->price, 0, ',', '.');
                $lines[] = "- [{$prod->category}] {$prod->name}: {$price} / {$prod->unit} (Stok: {$prod->stock})";
            }
        }

        return implode("\n", $lines);
    }
}
