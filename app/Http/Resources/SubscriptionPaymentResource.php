<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionPaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'plan_id' => $this->plan_id,
            'amount' => (float) $this->amount,
            'payment_method' => $this->payment_method,
            'transaction_id' => $this->transaction_id,
            'screenshot' => $this->screenshot,
            'status' => $this->status,
            'notes' => $this->notes,
            'admin_id' => $this->admin_id,
            'approved_at' => $this->approved_at?->toIso8601String(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user' => $this->whenLoaded('user'),
            'plan' => new PlanResource($this->whenLoaded('plan')),
            'admin' => $this->whenLoaded('admin'),
        ];
    }
}
