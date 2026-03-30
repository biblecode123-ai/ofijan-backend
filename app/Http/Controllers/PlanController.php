<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlanController extends Controller
{
    /**
     * List all active plans (public).
     * GET /api/plans
     */
    public function index()
    {
        $plans = Plan::where('is_active', true)->orderBy('price')->get();

        return response()->json(['plans' => $plans]);
    }

    /**
     * List all plans (admin).
     * GET /api/admin/plans
     */
    public function adminIndex()
    {
        $plans = Plan::orderBy('price')->get();

        return response()->json(['plans' => $plans]);
    }

    /**
     * Create a new plan (admin).
     * POST /api/admin/plans
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $plan = Plan::create($request->all());

        return response()->json([
            'message' => 'Plan created successfully',
            'plan' => $plan,
        ], 201);
    }

    /**
     * Update a plan (admin).
     * PUT /api/admin/plans/{id}
     */
    public function update(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'duration_days' => 'sometimes|required|integer|min:1',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $plan->update($request->all());

        return response()->json([
            'message' => 'Plan updated successfully',
            'plan' => $plan,
        ]);
    }

    /**
     * Delete a plan (admin).
     * DELETE /api/admin/plans/{id}
     */
    public function destroy($id)
    {
        $plan = Plan::findOrFail($id);
        $plan->delete();

        return response()->json(['message' => 'Plan deleted successfully']);
    }
}
