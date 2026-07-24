<?php

namespace App\Http\Controllers\Api\V1\Intelligence;

use App\Http\Controllers\Controller;
use App\Services\IntelligenceEngineService;
use Illuminate\Http\Request;

class IntelligenceController extends Controller
{
    protected $service;

    public function __construct(IntelligenceEngineService $service)
    {
        $this->service = $service;
    }

    public function dashboard()
    {
        // Return metrics for the dashboard
        return response()->json(['data' => 'Dashboard metrics']);
    }

    public function social() { return response()->json(['data' => 'Social monitoring']); }
    public function websites() { return response()->json(['data' => 'Website monitoring']); }
    
    public function crawlers() { return response()->json(['data' => 'Crawlers status']); }
    
    public function triggerCrawler(Request $request) 
    {
        $competitorId = $request->input('competitor_id');
        $this->service->triggerCrawler($competitorId);
        return response()->json(['message' => 'Crawler triggered']);
    }

    public function insights() { return response()->json(['data' => 'AI insights']); }
    public function reports() { return response()->json(['data' => 'Reports']); }
    public function alerts() { return response()->json(['data' => 'Alerts']); }
    public function settings() { return response()->json(['data' => 'Settings']); }
    public function updateSettings(Request $request) { return response()->json(['message' => 'Settings updated']); }
}
