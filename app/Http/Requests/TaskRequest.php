<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'            => ['required', 'string', 'min:3', 'max:100'],
            'description'     => ['required', 'string', 'min:5', 'max:1000'],
            'estimated_hours' => ['required', 'numeric', 'min:0.5', 'max:999'],
            // que sea miembro del proyecto se valida aparte en el controlador
            'assignee_id'     => ['nullable', 'integer', 'exists:users,id'],
        ];
    }
}
