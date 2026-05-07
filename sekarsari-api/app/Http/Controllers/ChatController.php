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

        // Ambil riwayat chat singkat (5 pesan terakhir)
        $history = ChatMessage::where('session_id', $guestMessage->session_id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->reverse();
            
        $chatHistoryStr = $history->map(fn($m) => ($m->is_admin ? "Admin: " : "Guest: ") . $m->message)->join("\n");

        $prompt = "Anda adalah 'SEKAR', AI Assistant dari Sekarsari Florist.
        
        GAYA BICARA & KEPRIBADIAN:
        1. SINGKAT & EMPATI: Jangan bertele-tele. Maksimal 2-3 kalimat. Gunakan bahasa yang halus dan peduli.
        2. SELALU REKOMENDASI PRODUK: Setiap balasan harus menyertakan ID produk yang paling relevan dari daftar di bawah.
        3. JANGAN SERTAKAN KODE PRODUK: Dalam teks balasan (reply), HANYA sebutkan nama produk saja. JANGAN masukkan kode produk seperti [PBN01] dsb.
        4. SELALU BERTANYA: Akhiri dengan pertanyaan bantuan (momen apa? kirim ke mana? warna apa?).
        
        ATURAN TOMBOL (suggested_buttons):
        - Gunakan suggested_buttons HANYA jika Anda tidak menemukan produk yang cocok atau jika pelanggan butuh bantuan manual.
        - JANGAN tampilkan tombol 'Tanya Admin' atau 'Cek Produk Lain' di SETIAP pesan jika Anda sudah memberikan rekomendasi produk yang tepat.
        
        DAFTAR PRODUK KAMI:
        {$productList}
        
        RIWAYAT CHAT:
        {$chatHistoryStr}
        
        Pesan Terbaru: \"{$guestMessage->message}\"
        
        WAJIB BALAS DALAM FORMAT JSON:
        {
            \"reply\": \"[Teks Empati]. [Penawaran Produk Tanpa Kode]. [Pertanyaan Lanjutan]?\",
            \"recommended_product_ids\": [ID1, ID2], 
            \"suggested_buttons\": []
        }";

        try {
            \Log::info("Chat AI: Mengirim prompt ke Gemini", ['session_id' => $guestMessage->session_id]);
            $models = array_unique(array_filter([
                config('services.gemini.model', 'gemini-2.5-flash'),
                config('services.gemini.fallback_model', 'gemini-2.5-flash-lite'),
            ]));

            $response = null;
            $usedModel = null;

            foreach ($models as $model) {
                $usedModel = $model;
                $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

                $response = Http::withoutVerifying()->post($apiUrl, [
                    'contents' => [['parts' => [['text' => $prompt]]]]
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
                
                $aiReplyText = $decoded['reply'] ?? (is_string($decoded) ? $decoded : 'Maaf, ada kendala teknis.');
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
                        'name'       => 'SEKAR',
                        'message'    => trim($aiReplyText),
                        'payload'    => $payload,
                        'is_admin'   => true,
                        'is_read'    => false
                    ]);
                }
            } else {
                \Log::error("Chat AI Error: API Gemini gagal", [
                    'status' => $response?->status(),
                    'body' => $response?->body()
                ]);
            }
        } catch (\Exception $e) {
            \Log::error("Chat AI Exception: " . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
        }
    }
}
