<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminChatController extends Controller
{
    // List semua sesi chat (kelompokkan berdasarkan session_id)
    public function index()
    {
        // Gunakan subquery untuk mendapatkan pesan terakhir dari setiap sesi
        $sessions = ChatMessage::select('session_id', 'name', 'phone', 'message as last_message', 'is_read', 'created_at as last_message_at')
            ->whereIn('id', function($query) {
                $query->select(DB::raw('MAX(id)'))
                    ->from('chat_messages')
                    ->groupBy('session_id');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($sessions);
    }

    // Detail pesan dalam satu sesi
    public function show($sessionId)
    {
        abort_unless(preg_match('/^[A-Za-z0-9_-]{1,80}$/', (string) $sessionId), 404);

        $messages = ChatMessage::where('session_id', $sessionId)
            ->orderBy('created_at', 'asc')
            ->get();

        // Tandai sudah dibaca
        ChatMessage::where('session_id', $sessionId)->update(['is_read' => true]);

        return response()->json($messages);
    }

    // Admin membalas pesan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'session_id' => ['required', 'string', 'max:80', 'regex:/^[A-Za-z0-9_-]+$/'],
            'message'    => ['required', 'string', 'max:1200'],
        ]);

        $validated['is_admin'] = true;
        $validated['is_read'] = true;
        
        // Ambil info nama/phone dari pesan terakhir user di sesi ini
        $lastUserMsg = ChatMessage::where('session_id', $validated['session_id'])
            ->where('is_admin', false)
            ->first();
            
        $validated['name'] = $lastUserMsg ? $lastUserMsg->name : 'Admin';
        $validated['phone'] = $lastUserMsg ? $lastUserMsg->phone : null;

        $message = ChatMessage::create($validated);

        return response()->json($message);
    }
}
