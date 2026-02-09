<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Message;
use App\Events\MessageSent;
use App\Events\MessageRead;
use Illuminate\Support\Facades\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;


    public function test_user_can_send_message_and_broadcast_event()
    {
        Event::fake();

        $user = User::factory()->create();
        $receiver = User::factory()->create();

        $response = $this->actingAs($user, 'api')->postJson('/api/chat/send', [
            'receiver_id' => $receiver->id,
            'message' => 'Test message',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['id', 'message', 'sender_id', 'receiver_id']
            ]);

        $this->assertDatabaseHas('messages', [
            'message' => 'Test message',
            'sender_id' => $user->id
        ]);

        Event::assertDispatched(MessageSent::class);
    }

    public function test_user_can_mark_message_as_read()
    {
        Event::fake();

        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $message = Message::create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'message' => 'Hello',
            'status' => 'delivered'
        ]);

        $response = $this->actingAs($receiver, 'api')->patchJson("/api/chat/read/{$message->id}");

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('messages', [
            'id' => $message->id,
            'status' => 'read'
        ]);

        Event::assertDispatched(MessageRead::class);
    }

    public function test_user_cannot_read_others_messages()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $hacker = User::factory()->create();

        $message = Message::create([
            'sender_id' => $user1->id,
            'receiver_id' => $user2->id,
            'message' => 'Private',
        ]);

        $response = $this->actingAs($hacker, 'api')->patchJson("/api/chat/read/{$message->id}");

        $response->assertStatus(403)
            ->assertJsonPath('status', 'error');
    }


    public function test_user_can_fetch_messages_history()
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        // إنشاء 3 رسائل
        Message::factory()->count(3)->create([
            'sender_id' => $user->id,
            'receiver_id' => $other->id
        ]);

        $response = $this->actingAs($user, 'api')->getJson("/api/chat/messages/{$other->id}");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ]);

        // بما أننا نستخدم paginate، الرسائل ستكون داخل data.data
        // لأن التريت يضع نتيجة paginate بالكامل داخل مفتاح data
        $this->assertCount(3, $response->json('data.data'));
    }
}
