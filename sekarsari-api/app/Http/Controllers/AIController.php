<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Product;

class AIController extends Controller
{
    public function generateArticle(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'topic' => 'nullable|string',
            'instruction' => 'nullable|string',
            'current_content' => 'nullable|string',
        ]);

        $apiKey = config('services.gemini.key') ?? env('GEMINI_API_KEY');
        
        if (!$apiKey) {
            return response()->json(['error' => 'API Key Gemini belum terbaca. Coba jalankan "php artisan config:clear" atau pastikan .env sudah disimpan.'], 500);
        }

        $title = $request->title;
        $topic = $request->topic ?? $title;

        // Ambil daftar produk untuk konteks AI
        $products = Product::select('id', 'name', 'price')->limit(15)->get();
        $productList = $products->map(fn($p) => "- {$p->name} (Link: /produk/{$p->id}, Harga: Rp" . number_format($p->price, 0, ',', '.') . ")")->join("\n");

        $instruction = $request->instruction;
        $currentContent = $request->current_content;

        if ($instruction || $currentContent) {
            $prompt = "Anda adalah asisten AI Agent untuk penulis blog toko bunga 'Sekarsari Florist'.
            
            Artikel saat ini:
            \"\"\"
            {$currentContent}
            \"\"\"
            
            Instruksi Khusus dari Pengguna:
            {$instruction}
            
            DAFTAR PRODUK YANG TERSEDIA DI TOKO:
            {$productList}
            
            Tugas Anda:
            1. Modifikasi atau tambahkan pada artikel di atas secara tepat sesuai dengan Instruksi Khusus.
            2. Jaga gaya bahasa agar tetap luwes, mengalir, dan ramah.
            3. Jika instruksi meminta merekomendasikan produk, pilih produk yang relevan dari daftar di atas dan sisipkan dengan ajakan yang halus (soft-selling).
            4. Gunakan format link HTML untuk produk: <a href='/produk/id-produk' style='color: #B45A72; font-weight: bold; text-decoration: underline;'>Nama Produk</a>.
            5. Pertahankan format HTML artikel asli (gunakan tag <h2>, <p>, <strong>, dll).
            6. WAJIB BERIKAN OUTPUT DALAM FORMAT JSON SEPERTI INI:
            {
                \"content\": \"<isi html artikel yang sudah dimodifikasi>\",
                \"explanation\": \"<penjelasan singkat tentang apa saja yang baru saja Anda ubah atau tambahkan>\"
            }";
        } else {
            $prompt = "Tuliskan artikel blog yang sangat menarik, santai, dan 'manusiawi' untuk sebuah toko bunga bernama 'Sekarsari Florist'. 
            Judul: {$title}
            Topik: {$topic}
            
            DAFTAR PRODUK YANG TERSEDIA DI TOKO:
            {$productList}
            
            Ketentuan Gaya Bahasa & Agentic Behavior:
            1. Gunakan bahasa Indonesia yang luwes, mengalir, dan ramah (seperti gaya tulisan blogger profesional atau influencer).
            2. BERTINDAKLAH SEBAGAI AI AGENT: Analisis topik artikel, lalu pilih secara cerdas 1 atau 2 produk dari daftar di atas yang paling relevan dengan isi artikel.
            3. Sisipkan link produk tersebut ke dalam artikel dengan kata-kata ajakan yang halus dan persuasif (soft-selling) yang mengarahkan pembaca untuk membeli produk tersebut. 
            4. Gunakan format link HTML: <a href='/produk/id-produk' style='color: #B45A72; font-weight: bold; text-decoration: underline;'>Nama Produk</a>.
            5. Hubungkan bunga dengan emosi, momen spesial, atau kehangatan hati (storytelling).
            
            Ketentuan Teknis:
            1. Format dalam HTML (gunakan tag <h2>, <p>, <strong>).
            2. Sertakan 1 atau 2 gambar yang relevan menggunakan tag <img>. Gunakan URL dari Unsplash yang berkualitas tinggi.
            3. Berikan tips praktis yang benar-benar berguna bagi pelanggan.
            4. WAJIB BERIKAN OUTPUT DALAM FORMAT JSON SEPERTI INI:
            {
                \"content\": \"<isi html artikel>\",
                \"explanation\": \"Artikel baru berhasil dibuat berdasarkan topik yang Anda berikan.\"
            }";
        }

        try {
            $models = array_unique(array_filter([
                config('services.gemini.model', 'gemini-2.5-flash'),
                config('services.gemini.fallback_model', 'gemini-2.5-flash-lite'),
            ]));

            $response = null;
            $usedModel = null;

            foreach ($models as $model) {
                $usedModel = $model;
                $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

                $response = Http::withoutVerifying()->withHeaders([
                    'Content-Type' => 'application/json',
                ])->post($apiUrl, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ]
                ]);

                if ($response->successful()) {
                    break;
                }
            }

            if ($response && $response->successful()) {
                $data = $response->json();
                $rawContent = $data['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
                
                // Bersihkan markdown code blocks jika ada
                $rawContent = str_replace(['```json', '```html', '```'], '', $rawContent);
                $decoded = json_decode(trim($rawContent), true);
                
                if ($decoded && isset($decoded['content'])) {
                    return response()->json([
                        'content' => trim($decoded['content']),
                        'explanation' => $decoded['explanation'] ?? 'Tugas selesai dikerjakan.'
                    ]);
                }
                
                return response()->json(['content' => trim($rawContent), 'explanation' => 'Berhasil dimodifikasi.']);
            }

            return response()->json(['error' => 'Gagal menghubungi AI: ' . ($response ? $response->body() : 'No response')], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function generateFromImage(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
        ]);

        $apiKey = config('services.gemini.key') ?? env('GEMINI_API_KEY');
        if (!$apiKey) {
            return response()->json(['error' => 'API Key Gemini belum terbaca.'], 500);
        }

        $base64Image = preg_replace('/^data:image\/\w+;base64,/', '', $request->image);
        $mimeType = mime_content_type('data://application/octet-stream;base64,' . $base64Image) ?: 'image/jpeg';

        $prompt = "Anda adalah pakar merangkai bunga dan copywriter handal. Analisis gambar buket bunga ini.
        Tugas Anda:
        1. Berikan 5 pilihan nama produk (bisa bahasa Inggris atau campuran) yang sangat elegan, eksklusif, dan sesuai dengan visual di gambar (misalnya warna bunga, jenis bunga, atau nuansa wadahnya). Contoh: Crimson Royal Bouquet, Velvet Rose Harmony. Nama tidak boleh pasaran.
        2. Buatkan deskripsi produk 1 paragraf (bahasa Indonesia) yang memikat (soft-selling), mendeskripsikan secara detail keindahan bunga yang ada di gambar, dan cocok untuk toko Sekarsari Florist.
        
        WAJIB kembalikan dalam format JSON murni:
        {
            \"names\": [\"Nama 1\", \"Nama 2\", \"Nama 3\", \"Nama 4\", \"Nama 5\"],
            \"description\": \"Teks deskripsi...\"
        }";

        try {
            $models = array_unique(array_filter([
                config('services.gemini.model', 'gemini-2.5-flash'),
                config('services.gemini.fallback_model', 'gemini-2.5-flash-lite'),
            ]));

            $response = null;

            foreach ($models as $model) {
                $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

                $response = Http::withoutVerifying()->withHeaders([
                    'Content-Type' => 'application/json',
                ])->post($apiUrl, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                                [
                                    'inlineData' => [
                                        'mimeType' => $mimeType,
                                        'data' => $base64Image
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]);

                if ($response->successful()) {
                    break;
                }
            }

            if ($response && $response->successful()) {
                $data = $response->json();
                $rawContent = $data['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
                
                $rawContent = str_replace(['```json', '```'], '', $rawContent);
                $decoded = json_decode(trim($rawContent), true);
                
                if ($decoded && isset($decoded['names']) && isset($decoded['description'])) {
                    return response()->json($decoded);
                }
                return response()->json(['error' => 'Format AI tidak sesuai: ' . $rawContent], 500);
            }

            return response()->json(['error' => 'Gagal menghubungi AI: ' . ($response ? $response->body() : 'No response')], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
