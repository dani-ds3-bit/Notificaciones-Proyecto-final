<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'min:3', 'max:100'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            // status solo se manda al editar, al crear siempre entra como agendado
            'status'      => ['sometimes', 'required', 'in:agendado,en_proceso,finalizado'],
        ];
    }
}
