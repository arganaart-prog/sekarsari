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
            'city' => 'nullable|string|max:160',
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
        $city = trim((string) $request->input('city', 'Malang'));
        $productCode = trim((string) $request->input('product_code', 'Akan dibuat otomatis'));
        $price = trim((string) $request->input('price', 'Tidak dicantumkan'));

        $prompt = <<<PROMPT
Kamu adalah asisten SEO untuk website florist Indonesia bernama Sekarsari Florist Malang.

Tugasmu adalah menganalisis gambar produk bunga yang diupload admin, lalu membuat nama produk, slug, deskripsi, dan meta SEO yang relevan dengan gambar, kategori, dan kota target.

Gunakan bahasa Indonesia yang natural, jelas, dan cocok untuk pembeli florist di Indonesia.

Data produk:
- Brand: Sekarsari Florist Malang
- Kategori: {$category}
- Subkategori/tema acara: {$occasion}
- Kota target: {$city}
- Kode produk: {$productCode}
- Harga: {$price}

Aturan umum:
1. Jangan gunakan nama puitis berbahasa Inggris seperti "Azure Ascend Garland", "Ethereal Bloom Serenade", atau "Crimson Rose Reverie".
2. Nama produk harus mengandung keyword yang dicari orang Indonesia.
3. Nama produk harus sesuai dengan kategori dan gambar.
4. Jangan menyebut duka cita jika gambar tidak menunjukkan produk duka cita.
5. Jangan menyebut wedding jika gambar tidak menunjukkan produk wedding.
6. Jangan mengarang kota selain kota target yang diberikan admin.
7. Jangan membuat klaim seperti termurah, gratis ongkir, pengiriman 24 jam, ready stock, atau garansi kecuali data tersebut diberikan.
8. Deskripsi harus jelas, membantu pembeli, dan SEO-friendly.
9. Deskripsi jangan terlalu puitis.
10. Panjang deskripsi utama 80-130 kata.
11. Jika produk bisa custom tulisan, sebutkan secara natural khusus untuk produk yang memang lazim memakai tulisan seperti bunga papan, standing flower, atau dekorasi custom.
12. Jika pemesanan diarahkan ke WhatsApp, sebutkan secara natural.
13. Kode produk jangan dimasukkan ke nama produk, cukup gunakan sebagai referensi internal.
14. Output harus JSON valid tanpa markdown.
15. Berikan 5 pilihan nama produk dalam field "names"; pilihan pertama harus paling SEO-friendly dan paling aman.
16. Slug harus huruf kecil, pakai tanda hubung, tanpa karakter khusus, dan dibuat dari nama produk pilihan pertama.
17. SEO title maksimal 60 karakter jika memungkinkan.
18. SEO description 120-155 karakter jika memungkinkan.

Panduan nama berdasarkan kategori:

Jika kategori adalah "Bunga Papan":
Gunakan pola seperti:
- Bunga Papan Duka Cita {$city}
- Bunga Papan Ucapan Selamat {$city}
- Bunga Papan Wedding {$city}
- Bunga Papan Grand Opening {$city}
- Papan Bunga Belasungkawa {$city}
Tambahkan pembeda seperti Elegan, Premium, Minimalis, Putih Ungu, Pink Pastel, Merah Kuning, atau Eksklusif jika sesuai gambar.

Jika kategori adalah "Standing Flower":
Gunakan pola seperti:
- Standing Flower Congratulations {$city}
- Standing Flower Duka Cita {$city}
- Standing Flower Pembukaan Toko {$city}
- Standing Flower Ucapan Selamat {$city}
- Standing Flower Premium {$city}
Tambahkan pembeda berdasarkan warna, bentuk, atau tema acara.

Jika kategori adalah "Hand Bouquet" atau "Buket Bunga":
Gunakan pola seperti:
- Buket Bunga Mawar {$city}
- Buket Bunga Wisuda {$city}
- Hand Bouquet Anniversary
- Buket Bunga Romantis
- Buket Bunga Mawar Pink
- Buket Bunga Graduation
Tambahkan pembeda seperti Pink Pastel, Mawar Merah, Putih Elegan, Premium, atau Minimalis jika sesuai gambar.

Jika kategori adalah "Bunga Meja":
Gunakan pola seperti:
- Bunga Meja Dekorasi Elegan
- Bunga Meja Pernikahan
- Bunga Meja Kantor
- Bunga Meja Mawar
- Rangkaian Bunga Meja Premium
Tambahkan pembeda berdasarkan warna dan fungsi.

Jika kategori adalah "Paper Flower":
Gunakan pola seperti:
- Paper Flower Dekorasi
- Paper Flower Backdrop
- Paper Flower Wedding
- Paper Flower Ulang Tahun
- Dekorasi Paper Flower Custom
Tambahkan pembeda berdasarkan tema, warna, atau acara.

Jika kategori adalah "Wedding":
Gunakan pola seperti:
- Dekorasi Bunga Wedding {$city}
- Bunga Pernikahan Elegan
- Rangkaian Bunga Wedding Premium
- Bunga Papan Wedding {$city}
- Hand Bouquet Pengantin
Sesuaikan dengan produk pada gambar.

Jika kategori tidak dikenal atau kategori baru:
Buat nama produk dengan pola:
[Jenis produk yang terdeteksi] + [kegunaan/acara] + [kota jika relevan] + [ciri pembeda]
Jika tidak yakin, jangan menebak terlalu spesifik. Gunakan nama yang aman dan beri confidence_note.

Output JSON:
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
                            'temperature' => 0.4,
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

                    $decoded['name'] = $name;
                    $decoded['names'] = array_slice($names, 0, 5);
                    $decoded['slug'] = $decoded['slug'] ?? Str::slug($name);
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
1. Dengarkan keinginan client (misal: promo gratis ongkir, tujuan kampus/gedung seperti UPN Veteran Jatim, tanggal promo, jenis bunga seperti bunga papan/buket/standing flower, dll).
2. Jika client baru mengutarakan ide awal atau masih ada detail visual yang bisa memperkaya banner, JAWAB dengan ramah dan TAWARKAN ide spesifik yang relevan. Contohnya:
   - Jika menyebut lokasi/kampus/tempat (misal UPN Veteran Jatim), tawarkan: "Apakah background banner-nya ingin ditambahkan ilustrasi/foto gedung ikonik UPN Veteran Jatim sebagai latar belakang?"
   - Tawarkan juga pilihan nuansa warna khas Sekarsari (rose-pink elegan, putih ivory, emas), jenis rangkaian bunga yang ditonjolkan (bunga papan/hand bouquet), serta apakah tanggal promo & tulisan "Gratis Ongkir" ingin ditonjolkan di dalam gambar atau cukup di overlay website.
3. Jika client sudah menjawab tawaran Anda atau sudah merasa cukup ("sudah pas", "oke buat json", "lanjutkan", dll), konfirmasi bahwa prompt JSON final sudah siap di-copy.
4. Di setiap respons, SELALU hasilkan/perbarui `json_prompt` berdasarkan informasi terbaru dari chat, serta `banner_copy` (badge, headline, description, cta_primary_label) untuk form website.
5. Catatan komposisi penting:
   - Untuk banner **Desktop** (`1080x540` / rasio `2:1` landscape): sisakan area bersih/ruang kosong di sisi kiri agar teks & tombol overlay website tetap terbaca jelas.
   - Untuk banner **Mobile** (`1080x776` / rasio `~1.39:1` landscape agak tinggi): teks & tombol berada di bawah gambar, sehingga fokus visual utama dan bunga ditempatkan seimbang di tengah frame.

WAJIB balas dalam format JSON murni dengan struktur persis berikut:
{
  "reply": "Balasan chat bahasa Indonesia yang ramah, interaktif, dan menawarkan opsi visual relevan kepada client.",
  "ready": false,
  "banner_copy": {
    "badge": "Contoh: Gratis Ongkir · UPN Veteran Jatim",
    "headline": "Headline singkat & menarik untuk website",
    "description": "Deskripsi singkat 1-2 kalimat untuk website",
    "cta_primary_label": "Pesan Sekarang"
  },
  "json_prompt": {
    "brand": "Sekarsari Florist Malang",
    "campaign_title": "Judul kampanye banner",
    "target_location_or_event": "Lokasi/acara/tanggal jika ada",
    "dimensions": {
      "desktop": "1080x540 (2:1 landscape)",
      "mobile": "1080x776 (rasio ~1.39:1)"
    },
    "composition": "Desktop (1080x540): clean soft rose-ivory negative space on the left for web text and CTA buttons, focal floral subject on the right. Mobile (1080x776): centered balanced floral subject with clean framing because text and CTA buttons sit below the image.",
    "visual_elements": {
      "main_subject": "Deskripsi rangkaian bunga utama",
      "background_scene": "Deskripsi latar belakang (misal gedung UPN Veteran Jatim jika dipilih)",
      "color_palette": ["#C18098", "#843C52", "#FFF9FB", "#D4AF37"],
      "lighting_and_mood": "Warm golden hour daylight, luxurious boutique florist editorial photography"
    },
    "text_in_image": {
      "include_text": true,
      "highlight_badge": "Teks promo/tanggal jika ingin masuk ke gambar",
      "typography_style": "Elegant serif + clean modern sans-serif"
    },
    "negative_prompt": "blurry, distorted text, cluttered left side, low quality, watermark, harsh neon colors",
    "image_generation_prompt_en": "Prompt lengkap dalam bahasa Inggris yang sangat detail dan siap langsung di-paste ke AI image generator"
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
