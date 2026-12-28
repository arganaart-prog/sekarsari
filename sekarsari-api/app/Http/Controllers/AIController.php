<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AIController extends Controller
{
    public function __construct(
        private HtmlSanitizer $htmlSanitizer,
    ) {}

    public function generateArticle(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'topic' => 'nullable|string|max:255',
            'instruction' => 'nullable|string|max:1200',
            'current_content' => 'nullable|string|max:50000',
        ]);

        $apiKey = config('services.gemini.key');
        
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
            $prompt = "Anda adalah asisten AI Agent untuk penulis blog toko bunga 'Sekarsari Florist Malang'.
            Fokus pasar utama adalah Kota Malang dan Malang Raya. Gunakan keyword lokal yang relevan secara natural, tanpa keyword stuffing atau klaim layanan yang tidak diberikan.
            Gunakan bahasa Indonesia yang langsung, faktual, dan informatif. Hindari metafora, storytelling, ungkapan puitis, dan kata sifat promosi yang berlebihan.
            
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
            2. Tulis dengan kalimat ringkas dan langsung ke inti pembahasan.
            3. Jika instruksi meminta rekomendasi produk, pilih produk yang relevan dari daftar di atas dan jelaskan kaitannya secara faktual.
            4. Gunakan format link HTML untuk produk: <a href='/produk/id-produk' style='color: #B45A72; font-weight: bold; text-decoration: underline;'>Nama Produk</a>.
            5. Pertahankan format HTML artikel asli (gunakan tag <h2>, <p>, <strong>, dll).
            6. WAJIB BERIKAN OUTPUT DALAM FORMAT JSON SEPERTI INI:
            {
                \"content\": \"<isi html artikel yang sudah dimodifikasi>\",
                \"explanation\": \"<penjelasan singkat tentang apa saja yang baru saja Anda ubah atau tambahkan>\"
            }";
        } else {
            $prompt = "Tuliskan artikel informatif untuk toko bunga 'Sekarsari Florist Malang' dengan bahasa Indonesia yang langsung dan faktual.
            Judul: {$title}
            Topik: {$topic}
            Fokus pasar utama adalah Kota Malang dan Malang Raya. Gunakan keyword lokal seperti toko bunga Malang, florist Malang 24 jam, bunga papan Malang, atau buket bunga Malang hanya jika sesuai topik. Hindari keyword stuffing dan klaim layanan yang tidak diberikan.
            
            DAFTAR PRODUK YANG TERSEDIA DI TOKO:
            {$productList}
            
            Ketentuan Gaya Bahasa:
            1. Gunakan bahasa Indonesia yang ringkas, langsung, dan mudah dipahami. Hindari metafora, storytelling, ungkapan puitis, dan kata sifat berlebihan.
            2. Pilih 1 atau 2 produk dari daftar di atas hanya jika relevan dengan topik artikel.
            3. Jika menyertakan produk, jelaskan jenis atau kegunaannya secara faktual dan gunakan ajakan yang jelas, bukan soft-selling.
            4. Gunakan format link HTML: <a href='/produk/id-produk' style='color: #B45A72; font-weight: bold; text-decoration: underline;'>Nama Produk</a>.
            5. Jangan membuat klaim harga, stok, pengiriman, garansi, atau layanan yang tidak ada dalam data.
            
            Ketentuan Teknis:
            1. Format dalam HTML (gunakan tag <h2>, <p>, <strong>).
            2. Berikan tips praktis yang benar-benar berguna bagi pelanggan.
            3. Jangan menambahkan gambar atau URL eksternal kecuali diminta.
            4. WAJIB BERIKAN OUTPUT DALAM FORMAT JSON SEPERTI INI:
            {
                \"content\": \"<isi html artikel>\",
                \"explanation\": \"Artikel baru berhasil dibuat berdasarkan topik yang Anda berikan.\"
            }";
        }

        try {
            $models = array_unique(array_filter([
                config('services.gemini.model', 'gemini-1.5-flash'),
                config('services.gemini.fallback_model', 'gemini-1.5-flash-lite'),
            ]));

            $response = null;
            $usedModel = null;

            foreach ($models as $model) {
                $usedModel = $model;
                $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'x-goog-api-key' => $apiKey,
                ])->connectTimeout(5)
                    ->timeout(25)
                    ->retry(2, 300)
                    ->post($apiUrl, [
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
                        'content' => $this->htmlSanitizer->clean(trim((string) $decoded['content'])),
                        'explanation' => mb_substr(strip_tags((string) ($decoded['explanation'] ?? 'Tugas selesai dikerjakan.')), 0, 1000),
                    ]);
                }
                
                return response()->json([
                    'content' => $this->htmlSanitizer->clean(trim($rawContent)),
                    'explanation' => 'Berhasil dimodifikasi.',
                ]);
            }

            \Log::error('AI Article Error', ['status' => $response?->status(), 'body' => $response?->body()]);
            return response()->json(['error' => 'Gagal menghubungi layanan AI. Silakan coba lagi.'], 500);
        } catch (\Exception $e) {
            \Log::error('AI Article Exception', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Terjadi kesalahan saat memproses permintaan AI.'], 500);
        }
    }

    public function generateFromImage(Request $request)
    {
        $request->validate([
            'image' => 'required|string|max:3000000',
            'category' => 'nullable|string|max:120',
            'occasion' => 'nullable|string|max:120',
            'product_code' => 'nullable|string|max:80',
            'price' => 'nullable|string|max:80',
        ]);

        $apiKey = config('services.gemini.key');
        if (!$apiKey) {
            return response()->json(['error' => 'API Key Gemini belum terbaca.'], 500);
        }

        [$mimeType, $base64Image] = $this->validateDataUriImage((string) $request->image);

        $category = trim((string) $request->input('category', 'Tidak diketahui'));
        $occasion = trim((string) $request->input('occasion', 'Tidak ditentukan'));
        $productCode = trim((string) $request->input('product_code', 'Akan dibuat otomatis'));
        $price = trim((string) $request->input('price', 'Tidak dicantumkan'));

        $existingNames = Product::orderBy('id', 'desc')->pluck('name')->filter()->values();
        $existingNameLookup = array_flip(
            $existingNames->map(fn ($n) => mb_strtolower(trim((string) $n)))->all()
        );
        $forbiddenNamesList = $existingNames->take(100)->implode(' | ');
        if ($forbiddenNamesList === '') {
            $forbiddenNamesList = '(Belum ada produk)';
        }

        $prompt = <<<PROMPT
Kamu adalah kurator produk dan spesialis SEO lokal untuk website florist "Sekarsari Florist Malang" (Florist Malang 24 Jam).

Tugas utamamu adalah MENGANALISIS VISUAL FOTO produk bunga secara mendalam dan teliti, lalu menciptakan nama produk, deskripsi, dan metadata SEO yang BENAR-BENAR UNIK berdasarkan apa yang terlihat di foto tersebut — BUKAN meniru template yang sama atau menyalin gaya katalog toko lain.

Data konteks produk:
- Brand: Sekarsari Florist Malang (Malang Raya: Kota Malang, Kab. Malang, Kota Batu)
- Kategori: {$category}
- Subkategori/tema acara: {$occasion}
- Kode produk internal: {$productCode}
- Harga: {$price}

Langkah analisis gambar yang WAJIB kamu lakukan sebelum menulis:
1. Amati jenis bunga yang tampak di foto (misalnya: mawar merah, krisan putih, aster, lili, anggrek bulan, gerbera, pikok, anyelir, bunga matahari, baby's breath, daun ruscus/monstera, dll).
2. Amati palet warna dominan & aksennya (misalnya: merah maroon & emas, putih gading & ungu lavender, biru navy & kuning cerah, pink pastel, peach hangat, dll).
3. Amati gaya rangkaian, wadah, atau bahan (misalnya: papan bunga beludru hitam 1 jambul / 2 jambul atas-bawah, wrapping cellophane Korea matte dengan pita satin, standing flower rak besi 2 tingkat, vas keramik putih, paper flower 3D, dll).
4. Amati kesan visual & kecocokan acaranya (elegan formal, lembut menenangkan untuk duka cita, ceria meriah untuk grand opening/selamat, romantis untuk wedding/anniversary, manis untuk wisuda/ulang tahun).

Aturan ketat penamaan & deskripsi agar unik di Google:
1. DILARANG KERAS mengulang pola kalimat atau nama generik yang itu-itu saja. Setiap produk harus terasa berbeda dan spesifik menggambarkan fotonya.
2. NAMA PRODUK TIDAK BOLEH SAMA dengan daftar nama produk yang sudah ada berikut ini:
   {$forbiddenNamesList}
3. Buat 5 variasi nama produk yang BERBEDA-BEDA di field "names":
   - PANJANG NAMA WAJIB HANYA 3 SAMPAI 6 KATA SAJA (minimal 3 kata, maksimal 6 kata — dilarang lebih dari 6 kata).
   - Gabungkan jenis produk/acara + ciri visual spesifik dari foto (warna dominan, jenis bunga, atau model rangkaian) + konteks Malang bila masih muat dalam 3-6 kata.
   - Hindari memasukkan kode produk ke dalam nama.
   - Jangan menyebut "duka cita" jika foto bernuansa cerah/ucapan selamat, dan jangan menyebut "wedding" jika bukan untuk pernikahan.
4. Deskripsi utama (55-90 kata) WAJIB mendeskripsikan detail visual nyata dari foto (kombinasi bunga, perpaduan warna, bentuk/gaya rangkaian, suasana yang disampaikan), kegunaan acara, layanan pengiriman area Malang Raya (Kota Malang, Kab. Malang, Kota Batu), serta pemesanan mudah via WhatsApp.
5. Jangan menulis kalimat klise yang sama persis di setiap produk dan jangan membuat klaim berlebihan (seperti "termurah", "gratis ongkir", atau "terbaik se-Indonesia").
6. Slug dibuat huruf kecil dengan tanda hubung dari nama pilihan pertama.
7. SEO title maksimal 60 karakter dan SEO description 120-155 karakter, unik sesuai detail foto.
8. Output WAJIB berupa JSON murni yang valid tanpa markdown.

Format Output JSON:
{
  "names": ["", "", "", "", ""],
  "name": "",
  "slug": "",
  "short_description": "",
  "description": "",
  "seo_title": "",
  "seo_description": "",
  "alt_text": "",
  "detected_product_type": "",
  "detected_occasion": "",
  "suggested_category": "",
  "confidence_note": ""
}
PROMPT;

        try {
            $models = array_unique(array_filter([
                config('services.gemini.model', 'gemini-1.5-flash'),
                config('services.gemini.fallback_model', 'gemini-1.5-flash-lite'),
            ]));

            $response = null;
            $lastRawContent = '';

            foreach ($models as $model) {
                $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'x-goog-api-key' => $apiKey,
                ])->connectTimeout(5)
                    ->timeout(35)
                    ->retry(2, 300)
                    ->post($apiUrl, [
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
                        ],
                        'generationConfig' => [
                            'temperature' => 0.75,
                            'maxOutputTokens' => 2048,
                            'responseMimeType' => 'application/json',
                        ],
                    ]);

                if (!$response->successful()) {
                    continue;
                }

                $data = $response->json();
                $rawContent = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                $cleaned = trim(str_replace(['```json', '```'], '', $rawContent));
                if (preg_match('/\{[\s\S]*\}/', $cleaned, $matches)) {
                    $cleaned = $matches[0];
                }
                $lastRawContent = $cleaned;

                $decoded = json_decode($cleaned, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && (isset($decoded['names']) || isset($decoded['name'])) && isset($decoded['description'])) {
                    $name = trim((string) ($decoded['name'] ?? ($decoded['names'][0] ?? 'Produk Bunga Sekarsari Florist Malang')));
                    $names = $decoded['names'] ?? [$name];

                    if (!is_array($names)) {
                        $names = [$name];
                    }

                    $names = array_values(array_unique(array_filter(array_map('trim', $names))));

                    if (!in_array($name, $names, true)) {
                        array_unshift($names, $name);
                    }

                    // Enforce 3-6 words and filter out any name that already exists in the products table
                    $clampWords = static function (string $text): string {
                        $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                        if (count($words) > 6) {
                            $words = array_slice($words, 0, 6);
                        }
                        if (count($words) < 3 && !empty($words)) {
                            $words[] = 'Malang';
                            if (count($words) < 3) {
                                $words[] = 'Sekarsari';
                            }
                        }
                        return implode(' ', $words);
                    };

                    $uniqueNames = [];
                    foreach ($names as $candidate) {
                        $formatted = $clampWords($candidate);
                        if ($formatted === '') {
                            continue;
                        }
                        $key = mb_strtolower($formatted);
                        if (!isset($existingNameLookup[$key]) && !in_array($formatted, $uniqueNames, true)) {
                            $uniqueNames[] = $formatted;
                        }
                    }

                    if (empty($uniqueNames)) {
                        $baseWords = preg_split('/\s+/', $clampWords($name ?: 'Rangkaian Bunga Malang'), -1, PREG_SPLIT_NO_EMPTY) ?: ['Rangkaian', 'Bunga', 'Malang'];
                        $baseTrimmed = implode(' ', array_slice($baseWords, 0, 4));
                        $suffixNum = 2;
                        do {
                            $numbered = $clampWords($baseTrimmed . ' Seri ' . $suffixNum);
                            $suffixNum++;
                        } while (isset($existingNameLookup[mb_strtolower($numbered)]));
                        $uniqueNames = [$numbered];
                    }

                    $name = $uniqueNames[0];
                    $decoded['name'] = $name;
                    $decoded['names'] = array_slice($uniqueNames, 0, 5);
                    $decoded['slug'] = Str::slug($name);
                    $decoded['short_description'] = $decoded['short_description'] ?? Str::limit(strip_tags($decoded['description']), 120, '');
                    $decoded['seo_title'] = $decoded['seo_title'] ?? Str::limit($name . ' | Florist Malang 24 Jam — Sekarsari Florist Malang', 60, '');
                    $decoded['seo_description'] = $decoded['seo_description'] ?? Str::limit(strip_tags($decoded['description']), 155, '');
                    $decoded['alt_text'] = $decoded['alt_text'] ?? $name . ' dari Sekarsari Florist Malang';
                    $decoded['image_alt'] = $decoded['image_alt'] ?? $decoded['alt_text'];
                    $decoded['detected_product_type'] = $decoded['detected_product_type'] ?? '';
                    $decoded['detected_occasion'] = $decoded['detected_occasion'] ?? '';
                    $decoded['suggested_category'] = $decoded['suggested_category'] ?? $category;
                    $decoded['confidence_note'] = $decoded['confidence_note'] ?? '';

                    return response()->json($decoded);
                }

                \Log::warning('AI Image Invalid/Truncated JSON', [
                    'model' => $model,
                    'finishReason' => $data['candidates'][0]['finishReason'] ?? null,
                    'raw' => $rawContent,
                ]);
            }

            if ($response && $response->successful()) {
                return response()->json(['error' => 'Respons AI terpotong atau tidak lengkap. Silakan klik Generate AI sekali lagi.'], 500);
            }

            \Log::error('AI Image Error', ['status' => $response?->status(), 'body' => $response?->body()]);
            return response()->json(['error' => 'Gagal menghubungi layanan AI. Silakan coba lagi.'], 500);
        } catch (\Exception $e) {
            \Log::error('AI Image Exception', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Terjadi kesalahan saat memproses permintaan AI.'], 500);
        }
    }

    public function generateBannerPrompt(Request $request)
    {
        $validated = $request->validate([
            'messages' => 'required|array|min:1|max:30',
            'messages.*.role' => 'required|in:user,assistant',
            'messages.*.text' => 'required|string|max:2000',
        ]);

        $apiKey = config('services.gemini.key');
        if (!$apiKey) {
            return response()->json(['error' => 'API Key Gemini belum dikonfigurasi di .env.'], 500);
        }

        $historyText = collect($validated['messages'])
            ->map(fn ($m) => ($m['role'] === 'user' ? 'Client' : 'AI') . ': ' . trim($m['text']))
            ->implode("\n");

        $systemInstruction = <<<PROMPT
Anda adalah Asisten Kreatif AI untuk pembuatan Hero Banner toko bunga "Sekarsari Florist Malang".
Tugas Anda adalah berdiskusi dengan client melalui chat untuk memahami 100% keinginan banner mereka, menawarkan ide visual yang relevan, dan menyusun Prompt JSON siap-pakai yang nantinya akan di-copy client ke AI pembuat gambar lain (seperti Imagen, Midjourney, ChatGPT/DALL-E, Leonardo AI).

Aturan Interaksi Chat:
1. Dengarkan keinginan client, termasuk promo yang sudah disetujui, tanggal promo, jenis bunga, dan lokasi target.
2. Fokus utama toko adalah Kota Malang dan Malang Raya. Jika client tidak menyebut lokasi, arahkan ide kampanye dan target lokasi ke Malang atau Malang Raya. Jika client menyebut lokasi lain, ikuti permintaan tersebut tanpa mengarang cakupan pengiriman.
3. Gunakan bahasa yang ringkas, faktual, dan langsung. Hindari metafora, storytelling, ungkapan puitis, dan klaim yang tidak diberikan client.
4. Jika client baru mengutarakan ide awal atau masih ada detail visual yang dibutuhkan, tanyakan hal yang relevan secara singkat. Contohnya:
   - Jika menyebut lokasi/kampus/tempat di Malang, tawarkan latar yang relevan seperti Alun-Alun Tugu Malang, hanya jika sesuai keinginan client.
   - Tanyakan warna, jenis bunga, teks promosi yang sudah disetujui, dan lokasi target.
5. Jika client sudah menjawab atau merasa cukup ("sudah pas", "oke buat json", "lanjutkan", dll), konfirmasi bahwa prompt JSON final sudah siap di-copy.
6. Di setiap respons, SELALU hasilkan/perbarui `json_prompt` berdasarkan informasi terbaru dari chat, serta `banner_copy` (badge, headline, description, cta_primary_label) untuk form website. Buat banner_copy singkat, faktual, dan relevan dengan pencarian lokal Malang.
6. Catatan komposisi penting:
   - Untuk banner **Desktop** (`1080x540` / rasio `2:1` landscape): sisakan area bersih/ruang kosong di sisi kiri agar teks & tombol overlay website tetap terbaca jelas.
   - Untuk banner **Mobile** (`1080x776` / rasio `~1.39:1` landscape agak tinggi): teks & tombol berada di bawah gambar, sehingga fokus visual utama dan bunga ditempatkan seimbang di tengah frame.

WAJIB balas dalam format JSON murni dengan struktur persis berikut:
{
  "reply": "Balasan chat bahasa Indonesia yang singkat, jelas, dan menanyakan detail yang diperlukan.",
  "ready": false,
  "banner_copy": {
    "badge": "Contoh: Pengiriman Malang Raya",
    "headline": "Nama produk atau layanan dan lokasi Malang bila relevan",
    "description": "Deskripsi singkat 1-2 kalimat untuk website",
    "cta_primary_label": "Pesan Sekarang"
  },
  "json_prompt": {
    "brand": "Sekarsari Florist Malang",
    "campaign_title": "Judul kampanye banner",
    "target_location_or_event": "Malang atau Malang Raya, kecuali client menyebut lokasi/acara lain",
    "dimensions": {
      "desktop": "1080x540 (2:1 landscape)",
      "mobile": "1080x776 (rasio ~1.39:1)"
    },
    "composition": "Desktop (1080x540): clean soft rose-ivory negative space on the left for web text and CTA buttons, focal floral subject on the right. Mobile (1080x776): centered balanced floral subject with clean framing because text and CTA buttons sit below the image.",
    "visual_elements": {
      "main_subject": "Deskripsi rangkaian bunga utama",
      "background_scene": "Deskripsi latar belakang yang relevan dengan Malang jika dipilih client",
      "color_palette": ["#C18098", "#843C52", "#FFF9FB", "#D4AF37"],
      "lighting_and_mood": "Warm golden hour daylight, luxurious boutique florist editorial photography"
    },
    "text_in_image": {
      "include_text": true,
      "highlight_badge": "Teks promo/tanggal jika ingin masuk ke gambar",
      "typography_style": "Elegant serif + clean modern sans-serif"
    },
    "negative_prompt": "blurry, distorted text, cluttered left side, low quality, watermark, harsh neon colors",
    "image_generation_prompt_en": "Prompt visual dalam bahasa Inggris yang jelas dan siap dipakai di AI image generator"
  }
}

Riwayat Percakapan:
{$historyText}
PROMPT;

        try {
            $models = array_values(array_unique([
                config('services.gemini.model', 'gemini-1.5-flash'),
                config('services.gemini.fallback_model', 'gemini-1.5-flash-lite'),
            ]));

            $response = null;
            foreach ($models as $model) {
                $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";
                $response = Http::timeout(45)
                    ->withHeaders(['x-goog-api-key' => $apiKey])
                    ->post($apiUrl, [
                        'contents' => [
                            ['parts' => [['text' => $systemInstruction]]]
                        ],
                        'generationConfig' => [
                            'response_mime_type' => 'application/json',
                            'temperature' => 0.7,
                        ]
                    ]);

                if ($response->successful()) {
                    break;
                }
            }

            if (!$response || $response->failed()) {
                return response()->json(['error' => 'Gagal menghubungi AI Gemini. Silakan coba lagi.'], 502);
            }

            $rawText = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
            $rawText = preg_replace('/^```json|```$/m', '', $rawText);
            $decoded = json_decode(trim($rawText), true);

            if (!is_array($decoded) || empty($decoded['reply'])) {
                return response()->json(['error' => 'Format respons AI tidak valid. Silakan ulangi pesan Anda.'], 500);
            }

            return response()->json($decoded);
        } catch (\Exception $e) {
            \Log::error('AI Banner Prompt Exception', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Terjadi kesalahan saat memproses AI Banner Assistant.'], 500);
        }
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function validateDataUriImage(string $dataUri): array
    {
        if (!preg_match('#^data:(image/(?:jpeg|png|webp));base64,([A-Za-z0-9+/=\r\n]+)$#', $dataUri, $matches)) {
            throw ValidationException::withMessages([
                'image' => 'Format gambar tidak valid. Gunakan JPG, PNG, atau WebP.',
            ]);
        }

        $base64 = preg_replace('/\s+/', '', $matches[2]);
        $binary = base64_decode($base64, true);

        if ($binary === false) {
            throw ValidationException::withMessages([
                'image' => 'Data gambar tidak bisa dibaca.',
            ]);
        }

        if (strlen($binary) > 2 * 1024 * 1024) {
            throw ValidationException::withMessages([
                'image' => 'Ukuran gambar maksimal 2MB.',
            ]);
        }

        return [$matches[1], $base64];
    }
}
