<?php

namespace App\Services;

use App\Events\MessageRead;
use App\Models\Message;
use App\Events\MessageSent;
use Illuminate\Support\Facades\Auth;

class ChatService
{

    public function sendMessage(int $senderId, int $receiverId, string $messageContent)
    {
        // 1. حفظ الرسالة في قاعدة البيانات
        $message = Message::create([
            'sender_id'   => $senderId,
            'receiver_id' => $receiverId,
            'message'     => $messageContent,
            'status'      => 'delivered'
        ]);

        $message->load(['sender', 'receiver']);

        broadcast(new MessageSent($message))->toOthers();

        return $message;
    }


    public function getConversation(int $userId, int $otherUserId)
    {
        return Message::where(function ($query) use ($userId, $otherUserId) {
            $query->where('sender_id', $userId)
                  ->where('receiver_id', $otherUserId);
        })
        ->orWhere(function ($query) use ($userId, $otherUserId) {
            $query->where('sender_id', $otherUserId)
                  ->where('receiver_id', $userId);
        })
        ->with(['sender', 'receiver'])
        ->orderBy('created_at', 'asc')
        ->paginate(20);
    }


    public function markAsRead(int $messageId, int $userId)
    {
        $message = Message::where('id', $messageId)
                          ->where('receiver_id', $userId)
                          ->first();
        if(!$message){
            return false;
        }
        $message->update(['status' => 'read']);

        broadcast(new MessageRead($message))->toOthers();
        return $message;
    }
}
