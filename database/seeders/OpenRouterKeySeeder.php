<?php

namespace Database\Seeders;

use App\Models\AIApiKey;
use App\Models\AIProvider;
use Illuminate\Database\Seeder;

class OpenRouterKeySeeder extends Seeder
{
    public function run()
    {
        $provider = AIProvider::where('slug', 'openrouter')->first();
        if ($provider) {
            AIApiKey::create([
                'provider_id' => $provider->id,
                'name' => 'OpenRouter Key',
                'encrypted_api_key' => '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',
                'status' => 'active'
            ]);
        }
    }
}
