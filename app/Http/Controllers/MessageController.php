<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\Conversation;
use App\Models\Message;

class MessageController extends Controller
{
    public function unreadCount()
    {
        $user = Auth::user();
        if (!$user) return response()->json(['count' => 0]);

        if ($user->role == 2) {
            $photographer = $user->photographer;
            if (!$photographer) return response()->json(['count' => 0]);
            
            $count = Message::whereHas('conversation', function($q) use ($photographer) {
                $q->where('photographer_id', $photographer->id);
            })->where('sender_id', '!=', $user->id)->whereNull('read_at')->count();
        } else {
            $count = Message::whereHas('conversation', function($q) use ($user) {
                $q->where('customer_id', $user->id);
            })->where('sender_id', '!=', $user->id)->whereNull('read_at')->count();
        }

        return response()->json(['count' => $count]);
    }

    public function index()
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login');

        // Lấy danh sách conversation
        if ($user->role == 2) {
            // Photographer
            $photographer = $user->photographer;
            $conversations = Conversation::where('photographer_id', $photographer->id)
                                ->with(['customer', 'booking', 'messages' => function($q) {
                                    $q->latest()->first();
                                }])
                                ->get();
        } else {
            // Customer
            $conversations = Conversation::where('customer_id', $user->id)
                                ->with(['photographer.user', 'booking', 'messages' => function($q) {
                                    $q->latest()->first();
                                }])
                                ->get();
        }

        return view('messages.index', compact('conversations'));
    }

    public function show($id)
    {
        $user = Auth::user();
        $conversation = Conversation::with(['messages.sender', 'booking', 'customer', 'photographer.user'])->findOrFail($id);

        // Kiểm tra quyền
        if ($user->role == 2) {
            if ($conversation->photographer_id != $user->photographer->id) abort(403);
        } else {
            if ($conversation->customer_id != $user->id) abort(403);
        }

        // Đánh dấu tin nhắn đã đọc
        $conversation->messages()->where('sender_id', '!=', $user->id)->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json($conversation);
    }

    public function store(Request $request, $id)
    {
        $request->validate(['message' => 'required|string']);
        $user = Auth::user();
        $conversation = Conversation::findOrFail($id);

        // Kiểm tra quyền
        if ($user->role == 2) {
            if ($conversation->photographer_id != $user->photographer->id) abort(403);
        } else {
            if ($conversation->customer_id != $user->id) abort(403);
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'message' => $request->message,
        ]);

        // Send notification to the other party
        $receiver = null;
        if ($user->role == 2) {
            // Photographer sent it, receiver is Customer
            $receiver = \App\Models\User::find($conversation->customer_id);
        } else {
            // Customer sent it, receiver is Photographer's user
            $photographer = \App\Models\Photographer::find($conversation->photographer_id);
            if ($photographer) {
                $receiver = $photographer->user;
            }
        }

        if ($receiver) {
            $receiver->notify(new \App\Notifications\NewMessageNotification($message));
        }

        return response()->json($message->load('sender'));
    }
}
