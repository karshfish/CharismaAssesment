<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'sku' => 'string|unique:products,sku,' . $this->product?->id,
            'name' => 'string',
            'description' => 'nullable|string',
            'price' => 'numeric|min:0',
            'stock_quantity' => 'integer|min:0',
            'low_stock_threshold' => 'integer|min:0',
            'status' => 'in:active,inactive,discontinued',
        ];
    }

    public function messages(): array
    {
        return [
            'sku.unique' => 'The provided SKU is already taken by another product.',
            'price.min' => 'The product price cannot be negative.',
            'stock_quantity.min' => 'Stock quantity cannot be under 0.',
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
