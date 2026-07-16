<?php

namespace App\Http\Resources\V1\Payment;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'plan_id' => $this->plan_id,
            'amount' => $this->amount,
            'transaction_id' => $this->transaction_id,
            'payment_method' => $this->payment_method,
            'screenshot' => $this->screenshot,
            'notes' => $this->notes,
            'status' => $this->status,
            'admin_id' => $this->admin_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                ];
            }),

            'plan' => $this->whenLoaded('plan', function () {
                return [
                    'id' => $this->plan->id,
                    'name' => $this->plan->name,
                    'price' => $this->plan->price,
                    'duration_days' => $this->plan->duration_days,
                ];
            }),

            'admin' => $this->whenLoaded('admin', function () {
                return [
                    'id' => $this->admin->id,
                    'name' => $this->admin->name,
                    'email' => $this->admin->email,
                ];
            }),

            'is_pending' => $this->status === 'pending',
            'is_approved' => $this->status === 'approved',
            'is_rejected' => $this->status === 'rejected',
            'status_label' => $this->getStatusLabel(),
            'amount_formatted' => '$' . number_format($this->amount, 2),
            'has_screenshot' => !empty($this->screenshot),
            'screenshot_url' => $this->screenshot ? asset('storage/' . $this->screenshot) : null,
        ];
    }

    private function getStatusLabel()
    {
        $labels = [
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
        ];

        return $labels[$this->status] ?? 'Unknown';
    }
}
