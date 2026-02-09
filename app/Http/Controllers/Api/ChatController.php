<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Chat\SendMessageRequest;
use App\Services\ChatService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    use ApiResponse;
    protected $chatService;

    public function __construct(ChatService $chatService)
    {
        $this->chatService = $chatService;
    }

    /**
     * إرسال رسالة جديدة
     */
    public function send(SendMessageRequest $request)
    {
        $message = $this->chatService->sendMessage(
            auth()->id(),
            $request->receiver_id,
            $request->message
        );

        return $this->successResponse($message, 'Message sent successfully', 201);
    }


    public function getMessages($receiverId)
    {
        $messages = $this->chatService->getConversation(auth()->id(), $receiverId);

        return $this->successResponse($messages, 'Messages retrieved successfully');
    }

    public function markAsRead($messageId)
    {
        $message = $this->chatService->markAsRead($messageId, auth()->id());

        if (!$message) {
            return $this->errorResponse('Message not found or unauthorized', 403);
        }

        return $this->successResponse($message, 'Message marked as read');
    }
}
