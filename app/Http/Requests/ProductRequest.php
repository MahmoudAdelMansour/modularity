<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => ['nullable'],
            'description' => ['nullable'],
            'price' => ['nullable'],
            'image' => ['nullable'],
            'stock' => ['nullable'],
        ];
    }

    public function authorize()
    {
        return true;
    }
}
