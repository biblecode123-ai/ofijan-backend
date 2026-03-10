<?php

namespace App\Http\Controllers;

use App\Http\Resources\TelegramCampaignResource;
use App\Models\TelegramCampaign;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TelegramCampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $campaigns = TelegramCampaign::with(['creator'])->orderBy('created_at', 'desc')->get();
        return TelegramCampaignResource::collection($campaigns);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'campaign_name' => 'required|string|max:255',
            'campaign_type' => 'required|in:announcement,promotional,reminder,notification,survey',
            'target_audience' => 'required|in:all,students,teachers,admins,specific_roles',
            'message_content' => 'required|string|max:5000',
            'media_url' => 'nullable|url',
            'button_text' => 'nullable|string|max:50',
            'button_url' => 'nullable|url',
            'scheduled_at' => 'nullable|date|after:now',
            'is_active' => 'boolean',
            'send_immediately' => 'boolean',
            'target_roles' => 'nullable|array',
            'target_specific_users' => 'nullable|array',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Validate button URL if button text is provided
        if ($request->has('button_text') && !$request->has('button_url')) {
            return response()->json(['errors' => ['button_url is required when button_text is provided']], 422);
        }

        $campaign = TelegramCampaign::create($request->all());
        return new TelegramCampaignResource($campaign);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $campaign = TelegramCampaign::with(['creator'])->findOrFail($id);
        return new TelegramCampaignResource($campaign);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'campaign_name' => 'sometimes|required|string|max:255',
            'campaign_type' => 'sometimes|required|in:announcement,promotional,reminder,notification,survey',
            'target_audience' => 'sometimes|required|in:all,students,teachers,admins,specific_roles',
            'message_content' => 'sometimes|required|string|max:5000',
            'media_url' => 'nullable|url',
            'button_text' => 'nullable|string|max:50',
            'button_url' => 'nullable|url',
            'scheduled_at' => 'nullable|date|after:now',
            'is_active' => 'boolean',
            'send_immediately' => 'boolean',
            'target_roles' => 'nullable|array',
            'target_specific_users' => 'nullable|array',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Validate button URL if button text is provided
        if ($request->has('button_text') && !$request->has('button_url')) {
            return response()->json(['errors' => ['button_url is required when button_text is provided']], 422);
        }

        $campaign = TelegramCampaign::findOrFail($id);
        $campaign->update($request->all());
        
        return new TelegramCampaignResource($campaign);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $campaign = TelegramCampaign::findOrFail($id);
        $campaign->delete();

        return response()->json(['message' => 'Telegram campaign deleted successfully']);
    }

    /**
     * Get campaigns by type.
     *
     * @param  string  $campaignType
     * @return \Illuminate\Http\Response
     */
    public function getByType($campaignType)
    {
        $validator = Validator::make(['campaign_type' => $campaignType], [
            'campaign_type' => 'required|in:announcement,promotional,reminder,notification,survey',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $campaigns = TelegramCampaign::where('campaign_type', $campaignType)
            ->with(['creator'])
            ->orderBy('created_at', 'desc')
            ->get();

        return TelegramCampaignResource::collection($campaigns);
    }

    /**
     * Get campaigns by target audience.
     *
     * @param  string  $targetAudience
     * @return \Illuminate\Http\Response
     */
    public function getByTargetAudience($targetAudience)
    {
        $validator = Validator::make(['target_audience' => $targetAudience], [
            'target_audience' => 'required|in:all,students,teachers,admins,specific_roles',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $campaigns = TelegramCampaign::where('target_audience', $targetAudience)
            ->with(['creator'])
            ->orderBy('created_at', 'desc')
            ->get();

        return TelegramCampaignResource::collection($campaigns);
    }

    /**
     * Get active campaigns.
     *
     * @return \Illuminate\Http\Response
     */
    public function getActive()
    {
        $campaigns = TelegramCampaign::where('is_active', true)
            ->with(['creator'])
            ->orderBy('created_at', 'desc')
            ->get();

        return TelegramCampaignResource::collection($campaigns);
    }

    /**
     * Get scheduled campaigns.
     *
     * @return \Illuminate\Http\Response
     */
    public function getScheduled()
    {
        $campaigns = TelegramCampaign::whereNotNull('scheduled_at')
            ->where('scheduled_at', '>', now())
            ->with(['creator'])
            ->orderBy('scheduled_at', 'asc')
            ->get();

        return TelegramCampaignResource::collection($campaigns);
    }

    /**
     * Get sent campaigns.
     *
     * @return \Illuminate\Http\Response
     */
    public function getSent()
    {
        $campaigns = TelegramCampaign::whereNotNull('sent_at')
            ->with(['creator'])
            ->orderBy('sent_at', 'desc')
            ->get();

        return TelegramCampaignResource::collection($campaigns);
    }

    /**
     * Search campaigns.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:2',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $campaigns = TelegramCampaign::where('campaign_name', 'like', '%' . $request->query . '%')
            ->orWhere('message_content', 'like', '%' . $request->query . '%')
            ->orWhereHas('creator', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->query . '%')
                    ->orWhere('email', 'like', '%' . $request->query . '%');
            })
            ->with(['creator'])
            ->orderBy('created_at', 'desc')
            ->get();

        return TelegramCampaignResource::collection($campaigns);
    }

    /**
     * Get campaign statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getStatistics()
    {
        $totalCampaigns = TelegramCampaign::count();
        $activeCampaigns = TelegramCampaign::where('is_active', true)->count();
        $scheduledCampaigns = TelegramCampaign::whereNotNull('scheduled_at')->where('scheduled_at', '>', now())->count();
        $sentCampaigns = TelegramCampaign::whereNotNull('sent_at')->count();

        $campaignsByType = TelegramCampaign::select('campaign_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('campaign_type')
            ->get();

        $campaignsByAudience = TelegramCampaign::select('target_audience')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('target_audience')
            ->get();

        $campaignsByCreator = TelegramCampaign::select('created_by')
            ->selectRaw('COUNT(*) as count')
            ->with(['creator:id,name'])
            ->groupBy('created_by')
            ->limit(10)
            ->get();

        $recentCampaigns = TelegramCampaign::with(['creator'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'overview' => [
                'total_campaigns' => $totalCampaigns,
                'active_campaigns' => $activeCampaigns,
                'scheduled_campaigns' => $scheduledCampaigns,
                'sent_campaigns' => $sentCampaigns,
            ],
            'campaigns_by_type' => $campaignsByType,
            'campaigns_by_audience' => $campaignsByAudience,
            'top_creators_by_campaigns' => $campaignsByCreator,
            'recent_campaigns' => TelegramCampaignResource::collection($recentCampaigns),
        ]);
    }

    /**
     * Get dashboard overview.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDashboardOverview()
    {
        $totalCampaigns = TelegramCampaign::count();
        $todayCampaigns = TelegramCampaign::whereDate('created_at', today())->count();
        $activeCampaigns = TelegramCampaign::where('is_active', true)->count();
        $scheduledToday = TelegramCampaign::whereDate('scheduled_at', today())->count();
        
        $campaignsByType = TelegramCampaign::select('campaign_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('campaign_type')
            ->get();

        $recentCampaigns = TelegramCampaign::with(['creator'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $upcomingCampaigns = TelegramCampaign::whereNotNull('scheduled_at')
            ->where('scheduled_at', '>', now())
            ->where('scheduled_at', '<=', now()->addDays(7))
            ->with(['creator'])
            ->orderBy('scheduled_at', 'asc')
            ->limit(5)
            ->get();

        return response()->json([
            'overview' => [
                'total_campaigns' => $totalCampaigns,
                'today_campaigns' => $todayCampaigns,
                'active_campaigns' => $activeCampaigns,
                'scheduled_today' => $scheduledToday,
            ],
            'campaigns_by_type' => $campaignsByType,
            'recent_campaigns' => TelegramCampaignResource::collection($recentCampaigns),
            'upcoming_campaigns' => TelegramCampaignResource::collection($upcomingCampaigns),
        ]);
    }

    /**
     * Send a campaign immediately.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function sendCampaign($id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:telegram_campaigns,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $campaign = TelegramCampaign::findOrFail($id);

        if (!$campaign->is_active) {
            return response()->json(['errors' => ['Campaign is not active']], 422);
        }

        if ($campaign->sent_at) {
            return response()->json(['errors' => ['Campaign has already been sent']], 422);
        }

        // In a real implementation, this would integrate with Telegram API
        // For now, we'll just mark it as sent
        $campaign->sent_at = now();
        $campaign->save();

        return response()->json([
            'message' => 'Campaign sent successfully',
            'campaign' => new TelegramCampaignResource($campaign)
        ]);
    }

    /**
     * Schedule a campaign.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function scheduleCampaign(Request $request, $id)
    {
        $validator = Validator::make(array_merge($request->all(), ['id' => $id]), [
            'id' => 'required|exists:telegram_campaigns,id',
            'scheduled_at' => 'required|date|after:now',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $campaign = TelegramCampaign::findOrFail($id);

        if (!$campaign->is_active) {
            return response()->json(['errors' => ['Campaign is not active']], 422);
        }

        if ($campaign->sent_at) {
            return response()->json(['errors' => ['Cannot schedule a campaign that has already been sent']], 422);
        }

        $campaign->scheduled_at = $request->scheduled_at;
        $campaign->save();

        return response()->json([
            'message' => 'Campaign scheduled successfully',
            'campaign' => new TelegramCampaignResource($campaign)
        ]);
    }

    /**
     * Cancel a scheduled campaign.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function cancelCampaign($id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:telegram_campaigns,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $campaign = TelegramCampaign::findOrFail($id);

        if ($campaign->sent_at) {
            return response()->json(['errors' => ['Cannot cancel a campaign that has already been sent']], 422);
        }

        $campaign->scheduled_at = null;
        $campaign->is_active = false;
        $campaign->save();

        return response()->json([
            'message' => 'Campaign cancelled successfully',
            'campaign' => new TelegramCampaignResource($campaign)
        ]);
    }

    /**
     * Duplicate a campaign.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function duplicateCampaign($id)
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:telegram_campaigns,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $originalCampaign = TelegramCampaign::findOrFail($id);

        $newCampaign = $originalCampaign->replicate();
        $newCampaign->campaign_name = $originalCampaign->campaign_name . ' (Copy)';
        $newCampaign->scheduled_at = null;
        $newCampaign->sent_at = null;
        $newCampaign->is_active = false;
        $newCampaign->save();

        return response()->json([
            'message' => 'Campaign duplicated successfully',
            'campaign' => new TelegramCampaignResource($newCampaign)
        ]);
    }

    /**
     * Get campaigns by creator.
     *
     * @param  int  $creatorId
     * @return \Illuminate\Http\Response
     */
    public function getByCreator($creatorId)
    {
        $validator = Validator::make(['creator_id' => $creatorId], [
            'creator_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $campaigns = TelegramCampaign::where('created_by', $creatorId)
            ->with(['creator'])
            ->orderBy('created_at', 'desc')
            ->get();

        return TelegramCampaignResource::collection($campaigns);
    }
}
