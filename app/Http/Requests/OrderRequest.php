<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function rules()
    {
        return [
            'user_id' => ['nullable', 'exists:users'],
            'status' => ['nullable'],
            'total_in_cents' => ['required'],
        ];
    }

    public function authorize()
    {
        return true;
    }
}
