<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShipmentRequest extends FormRequest
{
    public function rules()
    {
        return [
            'order_id' => ['nullable', 'exists:orders'],
            'provider' => ['nullable'],
            'provider_shipment_id' => ['nullable'],
        ];
    }

    public function authorize()
    {
        return true;
    }
}
