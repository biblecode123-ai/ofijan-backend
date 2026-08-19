<?php

namespace Database\Seeders;

use App\Models\AIProvider;
use Illuminate\Database\Seeder;

class AIProviderSeeder extends Seeder
{
    public function run(): void
    {
        $providers = [
            [
                'name' => 'Google Gemini',
                'slug' => 'gemini',
                'website' => 'https://ai.google.dev/',
                'base_url' => 'https://generativelanguage.googleapis.com/',
                'default_model' => 'gemini-2.0-flash',
                'priority' => 3,
                'supports_chat' => true,
                'supports_stream' => true,
                'supports_vision' => true,
                'supports_embeddings' => true,
                'supports_function_calling' => true,
                'supports_json' => true,
                'description' => 'Google\'s Gemini family of multimodal AI models. Supports text, vision, and embeddings.',
            ],
            [
                'name' => 'OpenAI',
                'slug' => 'openai',
                'website' => 'https://platform.openai.com/',
                'base_url' => 'https://api.openai.com/v1/',
                'default_model' => 'gpt-4o-mini',
                'priority' => 10,
                'supports_chat' => true,
                'supports_stream' => true,
                'supports_vision' => true,
                'supports_embeddings' => true,
                'supports_audio' => true,
                'supports_image_generation' => true,
                'supports_function_calling' => true,
                'description' => 'Industry-standard AI provider with GPT-4o, GPT-4.1-mini, DALL-E, Whisper, and more.',
            ],
            [
                'name' => 'NVIDIA NIM',
                'slug' => 'nvidia',
                'website' => 'https://build.nvidia.com/',
                'base_url' => 'https://integrate.api.nvidia.com/v1/',
                'default_model' => config('services.openai.model', 'nvidia/llama-3.3-nemotron-super-49b-v1.5'),
                'priority' => 1,
                'supports_chat' => true,
                'supports_stream' => true,
                'supports_embeddings' => true,
                'supports_vision' => true,
                'description' => 'NVIDIA NIM inference microservices for optimized AI model deployment.',
            ],
            [
                'name' => 'Groq',
                'slug' => 'groq',
                'website' => 'https://console.groq.com/',
                'base_url' => 'https://api.groq.com/openai/v1/',
                'default_model' => 'mixtral-8x7b-32768',
                'priority' => 2,
                'supports_chat' => true,
                'supports_stream' => true,
                'supports_json' => true,
                'description' => 'Ultra-fast inference via LPU architecture. Known for Mixtral and Llama models at blazing speeds.',
            ],
            [
                'name' => 'OpenRouter',
                'slug' => 'openrouter',
                'website' => 'https://openrouter.ai/',
                'base_url' => 'https://openrouter.ai/api/v1/',
                'default_model' => 'deepseek/deepseek-chat-v3-0324:free',
                'priority' => 4,
                'supports_chat' => true,
                'supports_stream' => true,
                'supports_vision' => true,
                'description' => 'Unified API gateway to 200+ models across providers. Includes free tier models.',
            ],
            [
                'name' => 'DeepSeek',
                'slug' => 'deepseek',
                'website' => 'https://platform.deepseek.com/',
                'base_url' => 'https://api.deepseek.com/',
                'default_model' => 'deepseek-chat',
                'priority' => 5,
                'supports_chat' => true,
                'description' => 'Advanced reasoning and coding models with strong performance in mathematical and technical domains.',
            ],
            [
                'name' => 'Mistral AI',
                'slug' => 'mistral',
                'website' => 'https://console.mistral.ai/',
                'base_url' => 'https://api.mistral.ai/v1/',
                'default_model' => 'mistral-small-latest',
                'priority' => 6,
                'supports_chat' => true,
                'supports_stream' => true,
                'supports_function_calling' => true,
                'supports_json' => true,
                'description' => 'French AI lab known for efficient, open-weight models like Mistral and Mixtral.',
            ],
            [
                'name' => 'Together AI',
                'slug' => 'together',
                'website' => 'https://api.together.ai/',
                'base_url' => 'https://api.together.xyz/v1/',
                'default_model' => 'mistralai/Mixtral-8x7B-Instruct-v0.1',
                'priority' => 7,
                'supports_chat' => true,
                'supports_stream' => true,
                'description' => 'Cloud platform for running open-source models at scale with competitive pricing.',
            ],
            [
                'name' => 'HuggingFace',
                'slug' => 'huggingface',
                'website' => 'https://huggingface.co/',
                'base_url' => 'https://api-inference.huggingface.co/',
                'default_model' => 'mistralai/Mistral-7B-Instruct-v0.3',
                'priority' => 8,
                'supports_chat' => true,
                'supports_stream' => true,
                'description' => 'Open-source model hub with thousands of community models available via inference API.',
            ],
            [
                'name' => 'Cohere',
                'slug' => 'cohere',
                'website' => 'https://cohere.com/',
                'base_url' => 'https://api.cohere.com/v2/',
                'default_model' => 'command-r-plus',
                'priority' => 9,
                'supports_chat' => true,
                'supports_embeddings' => true,
                'supports_function_calling' => true,
                'supports_json' => true,
                'description' => 'Enterprise-focused AI with strong RAG, embeddings, and multilingual capabilities.',
            ],
            [
                'name' => 'Cerebras',
                'slug' => 'cerebras',
                'website' => 'https://cloud.cerebras.ai/',
                'base_url' => 'https://api.cerebras.ai/v1/',
                'default_model' => 'llama3.1-8b',
                'priority' => 11,
                'supports_chat' => true,
                'supports_stream' => true,
                'supports_json' => true,
                'description' => 'CS-3 wafer-scale chip for massive compute. Fast inference with Llama and future models.',
            ],
            [
                'name' => 'Cloudflare Workers AI',
                'slug' => 'cloudflare',
                'website' => 'https://developers.cloudflare.com/workers-ai/',
                'base_url' => 'https://api.cloudflare.com/',
                'default_model' => '@cf/meta/llama-3.1-8b-instruct',
                'priority' => 12,
                'supports_chat' => true,
                'supports_stream' => true,
                'description' => 'Edge-based AI inference running on Cloudflare\'s global network for low-latency access.',
            ],
        ];

        foreach ($providers as $data) {
            AIProvider::firstOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }

        $this->command->info('Seeded ' . count($providers) . ' AI providers.');
    }
}
