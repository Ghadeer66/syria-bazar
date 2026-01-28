<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OpenAIService;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    protected OpenAIService $openAIService;

    public function __construct(OpenAIService $openAIService)
    {
        $this->openAIService = $openAIService;
    }

    public function chat(Request $request)
    {
        $request->validate([
            'messages' => 'required|array',
            'messages.*.role' => 'required|in:user,assistant',
            'messages.*.content' => 'required|string',
        ]);

        $response = $this->openAIService->chat($request->messages);

        if ($response) {
            return response()->json([
                'message' => $response
            ]);
        }

        return response()->json([
            'error' => 'Failed to get response from AI assistant.'
        ], 500);
    }
}
