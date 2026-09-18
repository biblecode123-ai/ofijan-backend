<?php

namespace Database\Seeders;

use App\Models\AIApiKey;
use App\Models\AIProvider;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the NVIDIA NIM API key into the ai_api_keys table.
 *
 * This ensures AI features (visualization, explanation, content analysis)
 * work out of the box on production — even if the OPENAI_API_KEY env var
 * is not set or the system_settings table has an empty ai_api_key row.
 *
 * The key is encrypted using Laravel's APP_KEY before storage.
 *
 * Usage:
 *   php artisan db:seed --class="Database\\Seeders\\AIApiKeySeeder"
 *   php artisan db:seed --class="Database\\Seeders\\AIApiKeySeeder" --force
 */
class AIApiKeySeeder extends Seeder
{
    // Default NVIDIA key — overridden by OPENAI_API_KEY env var when available.
    private const DEFAULT_NVIDIA_KEY = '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';
    private const DEFAULT_NVIDIA_MODEL = 'nvidia/llama-3.3-nemotron-super-49b-v1.5';
    private const DEFAULT_NVIDIA_BASE_URL = 'https://integrate.api.nvidia.com/v1';

    public function run(): void
    {
        // Determine the API key: env var takes precedence, then hardcoded default.
        $apiKey = env('OPENAI_API_KEY') ?: self::DEFAULT_NVIDIA_KEY;

        if (empty($apiKey)) {
            $this->command->warn('AIApiKeySeeder: No API key available. Skipping.');
            return;
        }

        $model = env('OPENAI_MODEL') ?: self::DEFAULT_NVIDIA_MODEL;
        $baseUrl = env('OPENAI_BASE_URL') ?: self::DEFAULT_NVIDIA_BASE_URL;

        // ── 1. Ensure the NVIDIA provider exists ──────────────────────
        $provider = AIProvider::firstOrCreate(
            ['slug' => 'nvidia'],
            [
                'name'           => 'NVIDIA NIM',
                'website'        => 'https://build.nvidia.com/',
                'base_url'       => $baseUrl,
                'default_model'  => $model,
                'priority'       => 1,
                'enabled'        => true,
                'supports_chat'  => true,
                'supports_stream'=> true,
                'supports_vision'=> true,
                'description'    => 'NVIDIA NIM inference microservices for optimized AI model deployment.',
            ]
        );

        // Also update the base_url/model in case they changed since last seed.
        if ($provider->base_url !== $baseUrl || $provider->default_model !== $model) {
            $provider->update([
                'base_url'      => $baseUrl,
                'default_model' => $model,
            ]);
        }

        // ── 2. Check if this key already exists ──────────────────────
        // We compare the decrypted value to avoid inserting duplicates.
        $existingKey = AIApiKey::where('provider_id', $provider->id)
            ->where('status', 'active')
            ->get()
            ->first(fn (AIApiKey $k) => $k->encrypted_api_key === $apiKey);

        if ($existingKey) {
            $this->command->info("AIApiKeySeeder: NVIDIA key already seeded (ID: {$existingKey->id}). Skipping.");
            return;
        }

        // ── 3. Insert the key ────────────────────────────────────────
        // The 'encrypted' cast on encrypted_api_key auto-encrypts via APP_KEY.
        $apiKeyRecord = AIApiKey::create([
            'provider_id'      => $provider->id,
            'name'             => 'NVIDIA NIM — Primary (from seeder)',
            'encrypted_api_key'=> $apiKey, // auto-encrypted by model cast
            'priority'         => 0,
            'daily_limit'      => 1000,
            'monthly_limit'    => 30000,
            'used_today'       => 0,
            'used_this_month'  => 0,
            'status'           => 'active',
            'is_backup'        => false,
            'notes'            => 'Auto-seeded by AIApiKeySeeder. Model: ' . $model,
        ]);

        $this->command->info("AIApiKeySeeder: ✅ Seeded NVIDIA API key (ID: {$apiKeyRecord->id})");
        $this->command->info("  Provider: {$provider->name} ({$provider->slug})");
        $this->command->info("  Model: {$model}");
        $this->command->info("  Base URL: {$baseUrl}");
        $this->command->info("  Key: nvapi-..." . substr($apiKey, -8));
    }
}
