<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberPointHistoryRequest extends FormRequest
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
			'member_point_id' => ['required', 'exists:member_points,id'],
			'points' => ['required', 'integer'],
			'type' => ['required', 'string', 'in:expire,redeem,add'],
			'description' => ['required', 'string'],
		];
    }
}
