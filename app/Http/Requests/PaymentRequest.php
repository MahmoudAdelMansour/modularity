<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    public function rules()
    {
        return [
            'total_in_cents' => ['nullable', 'integer'],
            'status' => ['nullable'],
            'payment_gateway' => ['nullable'],
            'payment_id' => ['nullable'],
            'user_id' => ['nullable', 'exists:users'],
            'order_id' => ['nullable', 'exists:orders'],
        ];
    }

    public function authorize()
    {
        return true;
    }
}
