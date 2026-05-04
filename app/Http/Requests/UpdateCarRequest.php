<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reg_number' => 'required|regex:/^[A-Z0-9-]+$/|max:10',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'owner_id' => 'required|exists:owners,id',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'reg_number.required' => 'License plate is required',
            'reg_number.regex' => 'Invalid license plate format',
            'brand.required' => 'Brand is required',
            'model.required' => 'Model is required',
            'owner_id.required' => 'Owner must be selected',
        ];
    }
}
