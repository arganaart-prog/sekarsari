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
        $validated = $request->validate([
            'session_id' => ['nullable', 'string', 'max:80', 'regex:/^[A-Za-z0-9_-]+$/'],
        ]);

        $sessionId = $validated['session_id'] ?? null;
        if (!$sessionId) {
            return response()->json([]);
        }

        $messages = ChatMessage::where('session_id', $sessionId)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'session_id' => ['required', 'string', 'max:80', 'regex:/^[A-Za-z0-9_-]+$/'],
            'name' => ['nullable', 'string', 'max:80'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+().\s-]+$/'],
            'message' => ['required', 'string', 'max:1200'],
        ]);

        $message = ChatMessage::create($validated);

        try {
            $this->generateAIResponse($message);
        } catch (\Exception $e) {
            \Log::error('Chat Store Error: '.$e->getMessage());
        }

        return response()->json($message);
    }

    private function generateAIResponse(ChatMessage $guestMessage): void
    {
        $apiKey = config('services.gemini.key') ?? env('GEMINI_API_KEY');
        if (!$apiKey) {
            \Log::warning('Gemini API Key tidak ditemukan.');
            $this->sendFallbackMessage($guestMessage);
            return;
        }

        $products = Product::with('cities')
            ->select('id', 'name', 'price', 'promo_price', 'product_code')
            ->limit(120)
            ->get();

        $productList = $products->map(function ($product) {
            $price = $product->promo_price ?: $product->price;
            $cities = $product->cities->pluck('name')->join(', ');

            return "- ID: {$product->id} | Name: {$product->name} | Price: Rp"
                .number_format((float) $price, 0, ',', '.')
                ." | Cities: {$cities}";
        })->join("\n");

        $history = ChatMessage::where('session_id', $guestMessage->session_id)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get()
            ->reverse();

        $chatHistory = $history
            ->map(fn ($message) => ($message->is_admin ? 'Sekar: ' : 'Pelanggan: ').mb_substr($message->message, 0, 1200))
            ->join("\n");

        $customerName = trim((string) ($guestMessage->name ?? 'Kak'));
        $firstName = strtok($customerName, ' ') ?: 'Kak';

        $prompt = <<<PROMPT
Kamu adalah Sekar, konsultan bunga virtual dari Sekarsari Florist.
Balas dalam bahasa Indonesia yang ramah, singkat, dan natural seperti chat WhatsApp.
Maksimal 2-3 kalimat. Jangan sebut kode produk. Jika relevan, rekomendasikan produk dari data produk.

Tombol yang boleh dipakai hanya: ["Lihat Koleksi Lainnya", "Tanya Admin", "Cek Promo"].
Jika sudah ada rekomendasi produk, kosongkan suggested_buttons.

Nama pelanggan: {$firstName}

DATA PRODUK:
{$productList}

RIWAYAT CHAT:
{$chatHistory}

PESAN TERAKHIR:
"{$guestMessage->message}"

Balas hanya JSON valid:
{
  "reply": "balasan singkat",
  "recommended_product_ids": [1, 2],
  "suggested_buttons": []
}
PROMPT;

        try {
            $models = array_unique(array_filter([
                config('services.gemini.model', 'gemini-1.5-flash'),
                config('services.gemini.fallback_model', 'gemini-1.5-flash-lite'),
                'gemini-1.5-flash',
            ]));

            $response = null;

            foreach ($models as $model) {
                $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

                $response = Http::post($apiUrl, [
                    'contents' => [['parts' => [['text' => $prompt]]]],
                    'generationConfig' => [
                        'temperature' => 0.85,
                        'topP' => 0.92,
                        'topK' => 40,
                    ],
                ]);

                if ($response->successful()) {
                    break;
                }

                \Log::warning('Chat AI: Model Gemini gagal, mencoba fallback jika tersedia', [
                    'model' => $model,
                    'status' => $response->status(),
                ]);
            }

            if (!$response || !$response->successful()) {
                \Log::error('Chat AI Error: API Gemini gagal', [
                    'status' => $response?->status(),
                ]);
                $this->sendFallbackMessage($guestMessage);
                return;
            }

            $data = $response->json();
            $rawReply = $data['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
            $rawReply = str_replace(['```json', '```'], '', $rawReply);
            $decoded = json_decode(trim($rawReply), true);

            $aiReplyText = is_array($decoded)
                ? ($decoded['reply'] ?? 'Maaf Kak, ada gangguan teknis sebentar ya.')
                : 'Maaf Kak, ada gangguan teknis sebentar ya.';
            $productIds = $this->safeProductIds(is_array($decoded) ? ($decoded['recommended_product_ids'] ?? []) : []);
            $buttons = $this->safeButtons(is_array($decoded) ? ($decoded['suggested_buttons'] ?? []) : []);

            $payload = [];
            if ($productIds) {
                $payload['products'] = Product::whereIn('id', $productIds)
                    ->select('id', 'name', 'price', 'promo_price', 'image')
                    ->get()
                    ->map(fn ($product) => [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'promo_price' => $product->promo_price,
                        'image_url' => $product->image ? asset('storage/'.$product->image) : null,
                    ]);
            }

            if ($buttons) {
                $payload['buttons'] = $buttons;
            }

            ChatMessage::create([
                'session_id' => $guestMessage->session_id,
                'name' => 'Sekar',
                'message' => mb_substr(trim((string) $aiReplyText), 0, 1200),
                'payload' => $payload ?: null,
                'is_admin' => true,
                'is_read' => false,
            ]);
        } catch (\Exception $e) {
            \Log::error('Chat AI Exception: '.$e->getMessage());
            $this->sendFallbackMessage($guestMessage);
        }
    }

    private function sendFallbackMessage(ChatMessage $guestMessage): void
    {
        $customerName = trim((string) ($guestMessage->name ?? 'Kak'));
        $firstName = strtok($customerName, ' ') ?: 'Kak';
        $message = mb_strtolower((string) $guestMessage->message);

        $reply = str_contains($message, 'halo') || str_contains($message, 'hai') || str_contains($message, 'hello')
            ? "Halo {$firstName}, Sekar siap bantu. Kakak sedang cari bunga untuk ucapan apa dan dikirim ke kota mana?"
            : "Baik {$firstName}, Sekar bantu arahkan ya. Kakak bisa sebutkan jenis bunga, budget, dan kota tujuan pengirimannya.";

        ChatMessage::create([
            'session_id' => $guestMessage->session_id,
            'name' => 'Sekar',
            'message' => $reply,
            'payload' => [
                'buttons' => ['Lihat Koleksi Lainnya', 'Tanya Admin', 'Cek Promo'],
            ],
            'is_admin' => true,
            'is_read' => false,
        ]);
    }

    private function sendErrorMessage(string $sessionId): void
    {
        ChatMessage::create([
            'session_id' => $sessionId,
            'name' => 'Sekar',
            'message' => 'Maaf Kak, Sekar sedang sibuk sebentar. Coba kirim pesan lagi dalam beberapa saat ya.',
            'is_admin' => true,
            'is_read' => false,
        ]);
    }

    /**
     * @return array<int, int>
     */
    private function safeProductIds(mixed $ids): array
    {
        if (!is_array($ids)) {
            return [];
        }

        return array_slice(array_values(array_unique(array_filter(
            array_map(fn ($id) => filter_var($id, FILTER_VALIDATE_INT), $ids),
            fn ($id) => $id !== false && $id > 0
        ))), 0, 4);
    }

    /**
     * @return array<int, string>
     */
    private function safeButtons(mixed $buttons): array
    {
        if (!is_array($buttons)) {
            return [];
        }

        $allowed = ['Lihat Koleksi Lainnya', 'Tanya Admin', 'Cek Promo'];

        return array_values(array_intersect($allowed, array_map('strval', $buttons)));
    }
}
