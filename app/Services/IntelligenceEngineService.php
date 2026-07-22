<?php

namespace App\Services;

use App\Models\IntelligenceConnection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IntelligenceEngineService
{
    protected function getClient(IntelligenceConnection $connection)
    {
        return Http::withToken($connection->api_token)
            ->baseUrl($connection->api_url . '/api/v1');
    }

    protected function getConnection()
    {
        return IntelligenceConnection::where('status', 'ACTIVE')->firstOrFail();
    }

    public function syncCompetitors()
    {
        $connection = $this->getConnection();
        $response = $this->getClient($connection)->get('/competitors');

        if ($response->successful()) {
            // Update local competitors from API data
        }
    }

    public function syncInsights()
    {
        $connection = $this->getConnection();
        $response = $this->getClient($connection)->get('/insights');

        if ($response->successful()) {
            // Store new AI insights
        }
    }

    public function syncReports()
    {
        $connection = $this->getConnection();
        $response = $this->getClient($connection)->get('/reports');

        if ($response->successful()) {
            // Store new reports
        }
    }

    public function syncAlerts()
    {
        $connection = $this->getConnection();
        $response = $this->getClient($connection)->get('/alerts');

        if ($response->successful()) {
            // Store new alerts
        }
    }

    public function triggerCrawler($competitorId)
    {
        $connection = $this->getConnection();
        $response = $this->getClient($connection)->post('/crawl/website', [
            'competitor_id' => $competitorId
        ]);

        return $response->successful();
    }
}
