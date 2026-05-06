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

        // Ambil konteks produk
        $products = Product::select('name', 'price', 'promo_price', 'product_code')
            ->limit(10)
            ->get();

        $productList = $products->map(function ($p) {
            $price = $p->promo_price ?: $p->price;
            $code = $p->product_code ? " [{$p->product_code}]" : '';

            return "- {$p->name}{$code} (Rp" . number_format((float) $price, 0, ',', '.') . ")";
        })->join("\n");

        // Ambil riwayat chat singkat (5 pesan terakhir)
        $history = ChatMessage::where('session_id', $guestMessage->session_id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->reverse();
            
        $chatHistoryStr = $history->map(fn($m) => ($m->is_admin ? "Admin: " : "Guest: ") . $m->message)->join("\n");

        $prompt = "Anda adalah Customer Service AI untuk 'Sekarsari Florist', toko bunga premium di Indonesia.
        Tugas Anda adalah membalas chat pelanggan dengan ramah, santai, namun profesional.
        
        INFO TOKO:
        - Nama: Sekarsari Florist
        - Produk Unggulan: Buket bunga segar, papan bunga ucapan, hampers, dan dekorasi florist.
        - Kelebihan: Pengiriman cepat, bunga segar harian, desain elegan.
        
        DAFTAR PRODUK KAMI:
        {$productList}
        
        RIWAYAT CHAT:
        {$chatHistoryStr}
        
        Pesan Terbaru dari Pelanggan: \"{$guestMessage->message}\"
        
        KETENTUAN BALASAN:
        1. Gunakan bahasa Indonesia yang luwes dan ramah.
        2. Jika pelanggan bertanya tentang harga atau rekomendasi, sebutkan produk yang relevan dari daftar di atas.
        3. Berikan informasi yang membantu. Jika Anda tidak tahu, sarankan pelanggan untuk menunggu Admin manusia membalas.
        4. Jangan berikan kata pengantar, langsung berikan kalimat balasan Anda.";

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
                $aiReply = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                \Log::info("Chat AI: Berhasil menerima respon", ['model' => $usedModel, 'reply' => $aiReply]);
                
                if ($aiReply) {
                    ChatMessage::create([
                        'session_id' => $guestMessage->session_id,
                        'name'       => 'AI Assistant',
                        'message'    => trim($aiReply),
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
