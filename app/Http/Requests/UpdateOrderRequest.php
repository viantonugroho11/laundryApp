<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
		return [
			'user_id' => ['required', 'exists:users,id'],
			'details' => ['required', 'array', 'min:1'],
			'details.*.laundry_package_id' => ['required', 'exists:laundry_packages,id'],
			'details.*.quantity' => ['required', 'integer', 'min:1'],
			'status' => ['required', 'string', 'in:pending,inprogress,waiting for pick up,success'],
		];
    }
}
