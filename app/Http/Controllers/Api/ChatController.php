<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function getConversations()
    {
        $user = Auth::user();
        $conversations = Conversation::where('user_one_id', $user->id)
            ->orWhere('user_two_id', $user->id)
            ->with(['userOne', 'userTwo', 'product', 'lastMessage'])
            ->latest('updated_at')
            ->get();

        // Add unread count for each conversation
        $conversations->each(function ($conv) use ($user) {
            $conv->unread_count = $conv->messages()
                ->where('sender_id', '!=', $user->id)
                ->where('is_read', false)
                ->count();
        });

        return response()->json($conversations);
    }

    public function getMessages(Conversation $conversation)
    {
        $user = Auth::user();

        // Check if user is part of the conversation
        if ($conversation->user_one_id !== $user->id && $conversation->user_two_id !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $messages = $conversation->messages()->with('sender')->orderBy('created_at', 'asc')->get();

        // Mark messages as read
        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json($messages);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'product_id' => 'nullable|exists:products,id',
            'message' => 'required|string',
        ]);

        $sender_id = Auth::id();
        $receiver_id = $request->receiver_id;
        $product_id = $request->product_id;

        // Ensure user_one_id is always the smaller integer for consistent lookup if not product-specific
        // But here we might want to keep it simple or use a specific logic.
        // Let's find or create conversation.

        $u1 = min($sender_id, $receiver_id);
        $u2 = max($sender_id, $receiver_id);

        $conversation = Conversation::firstOrCreate([
            'user_one_id' => $u1,
            'user_two_id' => $u2,
            'product_id' => $product_id,
        ]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $sender_id,
            'message' => $request->message,
        ]);

        // Update conversation timestamp for sorting
        $conversation->touch();

        return response()->json($message->load('sender'));
    }
}
