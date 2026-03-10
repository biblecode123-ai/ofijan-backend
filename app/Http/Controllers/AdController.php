<?php

namespace App\Http\Controllers;

use App\Http\Resources\AdResource;
use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $ads = Ad::with(['creator'])->get();
        return AdResource::collection($ads);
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
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'ad_type' => 'required|in:banner,popup,video,text',
            'media_url' => 'nullable|string',
            'placement' => 'required|in:header,sidebar,footer,content',
            'start_date' => 'required|date',
            'expiration_date' => 'required|date|after:start_date',
            'created_by' => 'required|exists:users,id',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $ad = Ad::create($request->all());
        return new AdResource($ad);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $ad = Ad::with(['creator'])->findOrFail($id);
        return new AdResource($ad);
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
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'ad_type' => 'sometimes|required|in:banner,popup,video,text',
            'media_url' => 'nullable|string',
            'placement' => 'sometimes|required|in:header,sidebar,footer,content',
            'start_date' => 'sometimes|required|date',
            'expiration_date' => 'sometimes|required|date|after:start_date',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $ad = Ad::findOrFail($id);
        $ad->update($request->all());
        
        return new AdResource($ad);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $ad = Ad::findOrFail($id);
        $ad->delete();

        return response()->json(['message' => 'Ad deleted successfully']);
    }

    /**
     * Get active ads for specific placement.
     *
     * @param  string  $placement
     * @return \Illuminate\Http\Response
     */
    public function getActiveAds($placement)
    {
        $validator = Validator::make(['placement' => $placement], [
            'placement' => 'required|in:header,sidebar,footer,content',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $ads = Ad::where('placement', $placement)
            ->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('expiration_date', '>=', now())
            ->with(['creator'])
            ->get();

        return AdResource::collection($ads);
    }

    /**
     * Toggle ad active status.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function toggleActive($id)
    {
        $ad = Ad::findOrFail($id);
        $ad->is_active = !$ad->is_active;
        $ad->save();

        return new AdResource($ad);
    }

    /**
     * Get ads statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function statistics()
    {
        $totalAds = Ad::count();
        $activeAds = Ad::where('is_active', true)->count();
        $expiredAds = Ad::where('expiration_date', '<', now())->count();
        
        $adsByType = Ad::select('ad_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('ad_type')
            ->get();

        $adsByPlacement = Ad::select('placement')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('placement')
            ->get();

        return response()->json([
            'total_ads' => $totalAds,
            'active_ads' => $activeAds,
            'expired_ads' => $expiredAds,
            'ads_by_type' => $adsByType,
            'ads_by_placement' => $adsByPlacement,
        ]);
    }
}
