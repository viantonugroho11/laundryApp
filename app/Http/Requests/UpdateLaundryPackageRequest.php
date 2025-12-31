<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLaundryPackageRequest extends FormRequest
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
		$id = $this->route('laundry_package')?->id;

		return [
			'name' => ['required', 'string', 'max:255'],
			'price' => ['required', 'numeric', 'min:0'],
			'description' => ['required', 'string'],
			'image' => ['required', 'string', 'max:255'],
			'is_active' => ['sometimes', 'boolean'],
			'slug' => ['required', 'string', 'max:255', Rule::unique('laundry_packages', 'slug')->ignore($id)],
			'type' => ['required', 'string', 'max:255'],
			'duration_value' => ['required', 'string', 'max:255'],
			'duration_type' => ['required', 'string', 'max:255'],
			'point_value' => ['required', 'string', 'max:255'],
		];
    }
}
