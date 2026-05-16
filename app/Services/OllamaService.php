<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;

class OllamaService
{
    public function generate(string $prompt): string {
        $response= Http::timeout(300)->post(
            'http://localhost:11434/api/generate',
            [
                'model' => 'qwen2.5-coder:1.5b',
                'prompt' => $prompt,
                'stream' => false,
            ]
        );

        return $response->json()['response'] ?? 'No response';
    }

}
