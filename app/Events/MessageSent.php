<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast; 
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    /**
     * نمرر الرسالة التي تم حفظها للحدث
     */
    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    /**
     * تحديد القناة التي سيتم البث عليها
     * هنا القناة خاصة بالمستقبل فقط لضمان الخصوصية
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . $this->message->receiver_id),
        ];
    }

    /**
     * اسم الحدث الذي سيستقبله الفرونت إند
     */
    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    /**
     * البيانات التي تريد إرسالها عبر السوكت
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'message' => $this->message->message,
            'sender_id' => $this->message->sender_id,
            'receiver_id' => $this->message->receiver_id,
            'created_at' => $this->message->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
