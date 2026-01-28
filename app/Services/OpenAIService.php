<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAIService
{
    protected string $apiKey;
    protected string $apiUrl = 'https://api.openai.com/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = config('services.openai.key');
    }

    public function chat(array $messages): ?string
    {
        $systemPrompt = [
            'role' => 'system',
            'content' => "You are the Bazar Marketplace Assistant. Bazar is a modern e-commerce platform where users can buy and sell new and used products. 
            Key features:
            - Many-to-many categories and products.
            - Real-time member-to-member messaging system.
            - Advanced image management with a dedicated images table.
            - Multi-currency support (USD, SYP).
            - Mobile-responsive design with glassmorphism and animations.
            
            Your goal is to help users navigate the site, understand how to buy/sell, and answer common questions about Bazar's features. Be professional, friendly, and helpful."
        ];

        array_unshift($messages, $systemPrompt);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl, [
                        'model' => 'gpt-4o-mini',
                        'messages' => $messages,
                        'temperature' => 0.7,
                    ]);

            if ($response->successful()) {
                return $response->json('choices.0.message.content');
            }

            Log::error('OpenAI API Error: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('OpenAI connection error: ' . $e->getMessage());
            return null;
        }
    }
}
