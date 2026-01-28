<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Conversation;
use Modules\Products\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_send_message_and_create_conversation()
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        // Ensure Categories and Products exist (using manual creation since factories might not be set up for modules)
        $category = \Modules\Categories\Models\Category::create(['name' => 'Test Cat', 'slug' => 'test-cat']);
        $product = Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'price' => 100,
            'user_id' => $receiver->id,
            'category_id' => $category->id
        ]);

        Sanctum::actingAs($sender);

        $response = $this->postJson('/api/messages', [
            'receiver_id' => $receiver->id,
            'product_id' => $product->id,
            'message' => 'Hello, is this available?'
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('conversations', [
            'product_id' => $product->id,
        ]);
        $this->assertDatabaseHas('messages', [
            'message' => 'Hello, is this available?',
            'sender_id' => $sender->id
        ]);
    }

    public function test_user_can_fetch_their_conversations()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Conversation::create([
            'user_one_id' => min($user->id, $otherUser->id),
            'user_two_id' => max($user->id, $otherUser->id),
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/conversations');

        $response->assertStatus(200);
        $response->assertJsonCount(1);
    }
}
