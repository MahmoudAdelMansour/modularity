<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderLineRequest extends FormRequest
{
    public function rules()
    {
        return [
            'order_id' => ['nullable', 'exists:orders'],
            'product_id' => ['nullable', 'exists:products'],
            'product_price_in_cents' => ['nullable'],
            'quantity' => ['nullable'],
        ];
    }

    public function authorize()
    {
        return true;
    }
}
