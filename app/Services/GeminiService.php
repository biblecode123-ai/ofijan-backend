<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
    }

    /**
     * Enhance content using Gemini API.
     *
     * @param string $content
     * @param string $mode
     * @return string|null
     */
    public function enhance(string $content, string $mode = 'general'): ?string
    {
        if (empty($this->apiKey)) {
            Log::error('Gemini API key is missing.');
            return null;
        }

        $prompt = $this->getPrompt($mode, $content);

        try {
            $response = Http::timeout(30)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post("{$this->baseUrl}?key={$this->apiKey}", [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 2048,
                    ]
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
            }

            Log::error('Gemini API error: ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('Gemini Service Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get specific prompt based on mode.
     */
    protected function getPrompt(string $mode, string $content): string
    {
        $base = "You are a professional blog editor. Improve the following blog post by fixing grammar, improving clarity, and making it engaging while keeping the original meaning. Do not make it too long. Output ONLY the improved blog content without any preamble or conversational text.\n\nContent to enhance:\n\n";

        $variations = [
            'seo' => "You are an SEO expert. Optimize the following blog post for search engines. Focus on keyword placement, better headings, and readability while maintaining the original meaning. Output ONLY the improved content.\n\nContent to optimize:\n\n",
            'professional' => "You are a professional business editor. Rewrite the following blog post to be more formal, authoritative, and professional. Keep the original meaning but improve the vocabulary and tone. Output ONLY the improved content.\n\nContent to professionalize:\n\n",
            'shorter' => "Summarize and condense the following blog post. Keep it concise, punchy, and engaging while preserving all key information. Output ONLY the shortened content.\n\nContent to shorten:\n\n",
        ];

        $prefix = $variations[$mode] ?? $base;
        return $prefix . $content;
    }
}
