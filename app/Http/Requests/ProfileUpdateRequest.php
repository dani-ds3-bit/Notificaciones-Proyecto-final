<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'      => ['required', 'string', 'max:50', 'regex:/^[\pL\s]+$/u'],
            'last_name' => ['required', 'string', 'max:50', 'regex:/^[\pL\s]+$/u'],
            // ignora el id actual para que deje guardar sin cambiar el username o correo
            'username'  => ['required', 'alpha_dash', 'min:3', 'max:30',
                            Rule::unique(User::class)->ignore($this->user()->id)],
            'phone'     => ['required', 'digits:10'],
            'email'     => ['required', 'string', 'lowercase', 'email', 'max:255',
                            Rule::unique(User::class)->ignore($this->user()->id)],
        ];
    }
}
