<?php

namespace App\Http\Requests\Organization;

use Illuminate\Foundation\Http\FormRequest;

class GetOrganizationsInRadius extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'lat' => ['bail', 'required', 'numeric', 'between:-90,90'],  
            'lng' => ['bail', 'required', 'numeric', 'between:-180,180'], 
            'radius' => ['bail', 'sometimes', 'numeric', 'min:0.1'],     // радиус в км, опционально по дефолту 5 км
        ];
    }
}
