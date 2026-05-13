<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $sessionId = $request->query('session_id');
        if (!$sessionId) return response()->json([]);

        $messages = ChatMessage::where('session_id', $sessionId)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'session_id' => 'required|string',
            'name'       => 'nullable|string',
            'phone'      => 'nullable|string',
            'message'    => 'required|string',
        ]);

        $message = ChatMessage::create($validated);
        
        // Trigger AI Response
        // Kita gunakan panggilan langsung sementara karena php artisan serve tidak mendukung afterResponse dengan baik
        try {
            $this->generateAIResponse($message);
        } catch (\Exception $e) {
            \Log::error('Chat Store Error: ' . $e->getMessage());
        }

        return response()->json($message);
    }

    private function generateAIResponse($guestMessage)
    {
        $apiKey = config('services.gemini.key') ?? env('GEMINI_API_KEY');
        if (!$apiKey) {
            \Log::warning('Gemini API Key tidak ditemukan.');
            return;
        }

        // Ambil konteks produk (semua produk untuk dianalisis AI)
        $products = Product::with('cities')->select('id', 'name', 'price', 'promo_price', 'product_code')->get();

        $productList = $products->map(function ($p) {
            $price = $p->promo_price ?: $p->price;
            $code = $p->product_code ? " [{$p->product_code}]" : '';
            $cities = $p->cities->pluck('name')->join(', ');

            return "- ID: {$p->id} | Name: {$p->name}{$code} | Price: Rp" . number_format((float) $price, 0, ',', '.') . " | Cities: {$cities}";
        })->join("\n");

        // Ambil riwayat chat (8 pesan terakhir untuk konteks yang lebih kaya)
        $history = ChatMessage::where('session_id', $guestMessage->session_id)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get()
            ->reverse();
            
        $chatHistoryStr = $history->map(fn($m) => ($m->is_admin ? "Sekar: " : "Pelanggan: ") . $m->message)->join("\n");

        // Ambil nama pelanggan dari pesan
        $customerName = $guestMessage->name ?? 'Kak';
        $firstName = explode(' ', trim($customerName))[0];

        $prompt = <<<PROMPT
Kamu adalah "Sekar", konsultan bunga virtual dari Sekarsari Florist. Kamu bukan robot — kamu adalah seorang perempuan muda yang ramah, hangat, dan benar-benar paham soal bunga.

═══ KEPRIBADIAN & CARA BICARA ═══

• Bicara seperti teman yang kebetulan ahli bunga. Gunakan bahasa Indonesia sehari-hari yang sopan tapi tidak kaku.
• Panggil pelanggan dengan "Kak {$firstName}" atau "Kak" saja.
• Gunakan emoji secukupnya (1-2 per pesan), jangan berlebihan. Contoh: 🌸 💐 ✨ 😊 💕
• JANGAN gunakan bahasa formal seperti "Kami dengan senang hati..." atau "Terima kasih telah menghubungi..."
• JANGAN gunakan bullet points atau numbered list. Bicaralah mengalir secara natural.
• Variasikan pembuka pesan, jangan selalu mulai dengan pola yang sama.

═══ CONTOH NADA BICARA YANG BENAR ═══

✅ "Wah pas banget Kak! Untuk anniversary, aku rekomendasiin Bouquet Rose Premium — elegan dan romantis banget 🌹"
✅ "Kirim ke daerah mana nih Kak? Biar aku cariin yang ready di kotanya ya 😊"  
✅ "Budget segitu bisa dapet yang cantik kok Kak! Coba liat ini deh..."
✅ "Oh untuk wisuda ya? Biasanya yang paling laris tuh bouquet lily mix rose, keliatan mewah tapi harganya masih friendly 💐"

❌ "Terima kasih telah menghubungi Sekarsari Florist. Kami menyediakan berbagai pilihan..."
❌ "Berikut adalah rekomendasi produk kami: 1. ... 2. ... 3. ..."
❌ "Dengan senang hati saya membantu Anda memilih bunga yang tepat."

═══ ATURAN PERCAKAPAN ═══

1. SINGKAT & NATURAL: Maksimal 2-3 kalimat per pesan. Seperti chat di WhatsApp, bukan email.
2. KONTEKSTUAL: Baca riwayat chat dan jangan mengulang pertanyaan yang sudah dijawab pelanggan.
3. PROAKTIF: Selalu tawarkan rekomendasi produk yang relevan. Setiap pesan idealnya punya rekomendasi.
4. LANJUTKAN OBROLAN: Akhiri dengan pertanyaan ringan yang relevan (momen apa, kirim kemana, budget berapa, warna favorit, dll).
5. JANGAN sebutkan kode produk (seperti [PBN01]) dalam teks balasan. Sebut nama produk saja.
6. Jika pelanggan tanya harga, sebutkan harga secara natural di dalam kalimat.
7. Jika pelanggan minta sesuatu di luar konteks bunga, arahkan dengan halus kembali ke topik bunga.

═══ ATURAN TOMBOL (suggested_buttons) ═══

- Gunakan tombol HANYA jika tidak ada produk yang cocok atau pelanggan butuh bantuan manual.
- Jika sudah memberikan rekomendasi produk, JANGAN tampilkan tombol.
- Tombol yang tersedia: ["Lihat Koleksi Lainnya", "Tanya Admin", "Cek Promo"]

═══ DATA PRODUK ═══
{$productList}

═══ RIWAYAT PERCAKAPAN ═══
{$chatHistoryStr}

═══ PESAN TERAKHIR PELANGGAN ═══
"{$guestMessage->message}"

═══ FORMAT BALASAN (JSON) ═══
{
    "reply": "[Balasan natural seperti teman, 2-3 kalimat, dengan emoji secukupnya]",
    "recommended_product_ids": [ID1, ID2],
    "suggested_buttons": []
}

PENTING: Balas HANYA dalam format JSON di atas. Tidak ada teks lain di luar JSON.
PROMPT;

        try {
            \Log::info("Chat AI: Mengirim prompt ke Gemini", ['session_id' => $guestMessage->session_id]);
            $models = array_unique(array_filter([
                config('services.gemini.model', 'gemini-1.5-flash'),
                config('services.gemini.fallback_model', 'gemini-1.5-flash-lite'),
                'gemini-1.5-flash',
            ]));

            $response = null;
            $usedModel = null;

            foreach ($models as $model) {
                $usedModel = $model;
                $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

                $response = Http::withoutVerifying()->post($apiUrl, [
                    'contents' => [['parts' => [['text' => $prompt]]]],
                    'generationConfig' => [
                        'temperature' => 0.85,
                        'topP' => 0.92,
                        'topK' => 40,
                    ]
                ]);

                if ($response->successful()) {
                    break;
                }

                \Log::warning("Chat AI: Model Gemini gagal, mencoba fallback jika tersedia", [
                    'model' => $model,
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
            }

            if ($response && $response->successful()) {
                $data = $response->json();
                $rawReply = $data['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
                
                // Clean markdown
                $rawReply = str_replace(['```json', '```'], '', $rawReply);
                $decoded = json_decode(trim($rawReply), true);
                
                $aiReplyText = $decoded['reply'] ?? (is_string($decoded) ? $decoded : 'Maaf Kak, ada gangguan teknis sebentar ya. Coba kirim ulang pesannya 🙏');
                $productIds = $decoded['recommended_product_ids'] ?? [];
                $buttons = $decoded['suggested_buttons'] ?? [];

                \Log::info("Chat AI: Berhasil menerima respon", ['reply' => $aiReplyText]);
                
                if ($aiReplyText) {
                    $payload = null;
                    if (!empty($productIds)) {
                        $recommendedProducts = Product::whereIn('id', $productIds)
                            ->select('id', 'name', 'price', 'promo_price', 'image')
                            ->get()
                            ->map(function($p) {
                                return [
                                    'id' => $p->id,
                                    'name' => $p->name,
                                    'price' => $p->price,
                                    'promo_price' => $p->promo_price,
                                    'image_url' => asset('storage/' . $p->image)
                                ];
                            });
                        $payload['products'] = $recommendedProducts;
                    }
                    
                    if (!empty($buttons)) {
                        $payload['buttons'] = $buttons;
                    }

                    ChatMessage::create([
                        'session_id' => $guestMessage->session_id,
                        'name'       => 'Sekar',
                        'message'    => trim($aiReplyText),
                        'payload'    => $payload,
                        'is_admin'   => true,
                        'is_read'    => false
                    ]);
                }
                \Log::error("Chat AI Error: API Gemini gagal", [
                    'status' => $response?->status(),
                    'body' => $response?->body()
                ]);
                
                // Kirim pesan error ke user agar tidak menunggu selamanya
                $this->sendErrorMessage($guestMessage->session_id);
            }
        } catch (\Exception $e) {
            \Log::error("Chat AI Exception: " . $e->getMessage());
            $this->sendErrorMessage($guestMessage->session_id);
        }
    }

    private function sendErrorMessage($sessionId)
    {
        ChatMessage::create([
            'session_id' => $sessionId,
            'name'       => 'Sekar',
            'message'    => 'Maaf Kak, sepertinya Sekar sedang sedikit sibuk. Coba kirim pesan lagi dalam beberapa saat ya 🙏',
            'is_admin'   => true,
            'is_read'    => false
        ]);
    }
}
