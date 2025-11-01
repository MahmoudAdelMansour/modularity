<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Shipment;

/** @mixin Shipment */
class ShipmentResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'provider' => $this->provider,
            'provider_shipment_id' => $this->provider_shipment_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'order_id' => $this->order_id,

            'order' => new OrderResource($this->whenLoaded('order')),
        ];
    }
}
