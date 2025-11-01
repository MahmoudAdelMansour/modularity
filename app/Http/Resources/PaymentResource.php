<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Payment;

/** @mixin Payment */
class PaymentResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'total_in_cents' => $this->total_in_cents,
            'status' => $this->status,
            'payment_gateway' => $this->payment_gateway,
            'payment_id' => $this->payment_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'user_id' => $this->user_id,
            'order_id' => $this->order_id,

            'order' => new OrderResource($this->whenLoaded('order')),
        ];
    }
}
