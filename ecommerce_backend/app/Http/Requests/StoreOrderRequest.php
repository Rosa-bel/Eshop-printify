<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'line_items' => ['required', 'array', 'min:1', 'max:50'],
            'line_items.*.product_id' => ['required', 'string', 'max:100'],
            'line_items.*.variant_id' => ['required', 'integer', 'min:1'],
            'line_items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'shipping_method' => ['sometimes', 'integer', 'min:1'],
            'is_printify_express' => ['sometimes', 'boolean'],
            'is_economy_shipping' => ['sometimes', 'boolean'],
            'send_shipping_notification' => ['sometimes', 'boolean'],
            'address_to.first_name' => ['required', 'string', 'max:255'],
            'address_to.last_name' => ['required', 'string', 'max:255'],
            'address_to.email' => ['required', 'email', 'max:255'],
            'address_to.phone' => ['required', 'string', 'max:50'],
            'address_to.country' => ['required', 'string', 'size:2'],
            'address_to.region' => ['nullable', 'string', 'max:255'],
            'address_to.address1' => ['required', 'string', 'max:255'],
            'address_to.address2' => ['nullable', 'string', 'max:255'],
            'address_to.city' => ['required', 'string', 'max:255'],
            'address_to.zip' => ['required', 'string', 'max:30'],
        ];
    }
}
