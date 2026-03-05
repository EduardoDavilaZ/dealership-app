<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveCarRequest extends FormRequest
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
            'id' => 'nullable|integer|exists:cars,id',

            'id_make' => 'required|integer|exists:makes,id',
            'id_model' => 'required|integer|exists:models,id',
            'id_color' => 'required|integer|exists:colors,id',

            'year' => 'required|integer|min:1901|max:2155',

            'price' => 'required|numeric|min:500|max:999999',

            'has_offer' => 'sometimes|boolean',
            'is_new' => 'sometimes|boolean',
        ];
    }
}
