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
        ]);

        $apiKey = config('services.gemini.key') ?? env('GEMINI_API_KEY');
        
        if (!$apiKey) {
            return response()->json(['error' => 'API Key Gemini belum terbaca. Coba jalankan "php artisan config:clear" atau pastikan .env sudah disimpan.'], 500);
        }

        $title = $request->title;
        $topic = $request->topic ?? $title;

        // Ambil daftar produk untuk konteks AI
        $products = Product::select('name', 'slug', 'price')->limit(15)->get();
        $productList = $products->map(fn($p) => "- {$p->name} (Link: /produk/{$p->slug}, Harga: Rp" . number_format($p->price, 0, ',', '.') . ")")->join("\n");

        $prompt = "Tuliskan artikel blog yang sangat menarik, santai, dan 'manusiawi' untuk sebuah toko bunga bernama 'Sekarsari Florist'. 
        Judul: {$title}
        Topik: {$topic}
        
        DAFTAR PRODUK YANG TERSEDIA DI TOKO:
        {$productList}
        
        Ketentuan Gaya Bahasa & Agentic Behavior:
        1. Gunakan bahasa Indonesia yang luwes, mengalir, dan ramah (seperti gaya tulisan blogger profesional atau influencer).
        2. BERTINDAKLAH SEBAGAI AI AGENT: Analisis topik artikel, lalu pilih secara cerdas 1 atau 2 produk dari daftar di atas yang paling relevan dengan isi artikel.
        3. Sisipkan link produk tersebut ke dalam artikel dengan kata-kata ajakan yang halus dan persuasif (soft-selling) yang mengarahkan pembaca untuk membeli produk tersebut. 
        4. Gunakan format link HTML: <a href='/produk/slug-produk' style='color: #B45A72; font-weight: bold; text-decoration: underline;'>Nama Produk</a>.
        5. Hubungkan bunga dengan emosi, momen spesial, atau kehangatan hati (storytelling).
        
        Ketentuan Teknis:
        1. Format dalam HTML (gunakan tag <h2>, <p>, <strong>).
        2. Sertakan 1 atau 2 gambar yang relevan menggunakan tag <img>. Gunakan URL dari Unsplash yang berkualitas tinggi.
        3. Berikan tips praktis yang benar-benar berguna bagi pelanggan.
        4. Jangan berikan kata pengantar atau penutup, langsung berikan konten HTML-nya saja.";

        try {
            $response = Http::withoutVerifying()->withHeaders([
                'Content-Type' => 'application/json',
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $content = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                
                // Bersihkan markdown code blocks jika ada
                $content = str_replace(['```html', '```'], '', $content);
                
                return response()->json(['content' => trim($content)]);
            }

            return response()->json(['error' => 'Gagal menghubungi AI: ' . $response->body()], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
