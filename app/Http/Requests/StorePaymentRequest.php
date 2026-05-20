<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'plan' => ['required', 'string'],
            'card_name' => ['required', 'string'],
            'card_number' => ['required', 'string'],
            'card_expiration' => ['required', 'string'],
            'card_cvv' => ['required', 'numeric', 'digits:3'],
        ];
    }
}
