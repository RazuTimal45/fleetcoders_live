<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'icon'=> 'nullable|string|max:255',
        'title'=> 'required|string|max:255',
        'slug'=> 'required|string|max:255',
        'meta_keyword'=> 'required|string|max:255',
        'meta_title'=> 'required|string|max:255',
        'meta_description'=> 'required|string|max:255',
        'description'=> 'required|string|max:255',
        'status'=> 'required|boolean',
        'created_by'=> 'nullable|exist:users,id',
        'updated_by'=> 'nullable|exists:users,id',
        ];
    }
}
