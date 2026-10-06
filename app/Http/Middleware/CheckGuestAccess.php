<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\GuestUsage;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckGuestAccess
{
    public function handle(Request $request, Closure $next)
    {
        // 1. If authenticated, skip guest logic
        if ($request->user()) {
            return $next($request);
        }

        // 2. Identify guest_id
        $guestId = $request->cookie('ofijan_guest_id');
        if (!$guestId) {
            $guestId = (string) Str::uuid();
        }

        // 3. Get or create guest usage record
        $usage = GuestUsage::firstOrCreate(['guest_id' => $guestId], ['questions_used' => 0]);

        // 4. Check if premium
        $examId = $request->route('id') ?? $request->route('examId');
        
        if ($examId) {
            $exam = Exam::find($examId);
            if ($exam && $exam->isPremium) {
                return response()->json([
                    "success" => false,
                    "message" => "This exam is available only to premium users.",
                    "code" => "PREMIUM_REQUIRED"
                ], 403);
            }
        }

        // 5. Atomic increment and check
        $affected = GuestUsage::where('guest_id', $guestId)
            ->where('questions_used', '<', 10)
            ->increment('questions_used');

        if (!$affected) {
            // Check if it's already >= 10
            $usage = GuestUsage::where('guest_id', $guestId)->first();
            if ($usage && $usage->questions_used >= 10) {
                return response()->json([
                    "success" => false,
                    "message" => "You have reached the free 10-question limit. Please register or log in to continue.",
                    "code" => "GUEST_LIMIT_REACHED",
                    "requires_auth" => true
                ], 403);
            }
        }

        // 6. Proceed, and ensure cookie is set
        $response = $next($request);
        $response->cookie('ofijan_guest_id', $guestId, 60 * 24 * 30); // 30 days
        return $response;
    }
}
