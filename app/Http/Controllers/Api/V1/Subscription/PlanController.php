<?php

namespace App\Http\Controllers\Api\V1\Subscription;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlanController extends BaseController
{
    public function index()
    {
        $plans = Plan::where('is_active', true)
            ->where('price', '>', 0)
            ->orderBy('price')
            ->get()
            ->map(function ($plan) {
                return [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'price' => (float) $plan->price,
                    'currency' => 'ETB',
                    'duration_days' => $plan->duration_days,
                    'billing_cycle' => 'yearly',
                    'is_premium' => true,
                    'description' => $plan->description,
                    'is_active' => $plan->is_active,
                    'features' => $plan->feature_limits ?? [],
                ];
            });

        return $this->successResponse($plans);
    }

    public function adminIndex()
    {
        $plans = Plan::orderBy('price')->get()
            ->map(function ($plan) {
                return [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'price' => (float) $plan->price,
                    'currency' => 'ETB',
                    'duration_days' => $plan->duration_days,
                    'billing_cycle' => 'yearly',
                    'is_premium' => $plan->price > 0,
                    'description' => $plan->description,
                    'is_active' => $plan->is_active,
                    'features' => $plan->feature_limits ?? [],
                    'created_at' => $plan->created_at?->toISOString(),
                    'updated_at' => $plan->updated_at?->toISOString(),
                ];
            });

        return $this->successResponse($plans);
    }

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
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $plan = Plan::create([
            'name' => $request->name,
            'price' => $request->price,
            'duration_days' => $request->duration_days,
            'description' => $request->description,
            'is_active' => $request->is_active ?? true,
        ]);

        return $this->createdResponse($plan, 'Plan created successfully');
    }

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
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $plan->update($validator->validated());

        return $this->successResponse($plan, 'Plan updated successfully');
    }

    public function destroy($id)
    {
        $plan = Plan::findOrFail($id);
        $plan->delete();

        return $this->noContentResponse('Plan deleted successfully');
    }
}
