<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'sku' => 'required|string|unique:products',
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'integer|min:0',
            'status' => 'in:active,inactive,discontinued',
        ];
    }

    public function messages(): array
    {
        return [
            'sku.required' => 'A unique SKU is required.',
            'sku.unique' => 'A product with this SKU already exists.',
            'name.required' => 'The product name is required.',
            'price.required' => 'A valid price is required.',
            'price.min' => 'The product price cannot be negative.',
            'stock_quantity.min' => 'Initial stock quantity cannot be under 0.',
            'status.in' => 'Status must be active, inactive, or discontinued.',
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new \Illuminate\Http\Exceptions\HttpResponseException(response()->json([
            'status' => 'error',
            'message' => 'Validation error',
            'errors' => $validator->errors()
        ], 422));
    }
}
