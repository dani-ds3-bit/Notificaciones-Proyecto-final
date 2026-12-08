<?php

// mensajes de validacion en español, se usan con APP_LOCALE=es

return [

    'alpha_dash'       => 'El campo :attribute solo puede tener letras, numeros, guiones y guiones bajos',
    'confirmed'        => 'La confirmacion de :attribute no coincide',
    'current_password' => 'La contraseña es incorrecta',
    'digits'           => 'El campo :attribute debe tener :digits digitos',
    'email'            => 'El campo :attribute debe ser un correo valido',
    'exists'           => 'El :attribute seleccionado no existe',
    'in'               => 'El :attribute seleccionado no es valido',
    'integer'          => 'El campo :attribute debe ser un numero entero',
    'lowercase'        => 'El campo :attribute debe ir en minusculas',
    'numeric'          => 'El campo :attribute debe ser un numero',
    'regex'            => 'El formato de :attribute no es valido',
    'required'         => 'El campo :attribute es obligatorio',
    'required_if'      => 'El campo :attribute es obligatorio cuando :other es :value',
    'string'           => 'El campo :attribute debe ser texto',
    'unique'           => 'Ese :attribute ya esta en uso',

    'max' => [
        'numeric' => 'El campo :attribute no debe ser mayor a :max',
        'string'  => 'El campo :attribute no debe tener mas de :max caracteres',
    ],

    'min' => [
        'numeric' => 'El campo :attribute debe ser al menos :min',
        'string'  => 'El campo :attribute debe tener al menos :min caracteres',
    ],

    // Reglas de Password::defaults()
    'password' => [
        'letters'       => 'La :attribute debe tener al menos una letra',
        'mixed'         => 'La :attribute debe tener mayusculas y minusculas',
        'numbers'       => 'La :attribute debe tener al menos un numero',
        'symbols'       => 'La :attribute debe tener al menos un simbolo',
        'uncompromised' => 'Esa :attribute aparecio en una filtracion de datos, elige otra',
    ],

    // Para que required_if diga "cuando estado es finalizado" y no "cuando status es finalizado"
    'values' => [
        'status' => [
            'finalizado' => 'Finalizado',
        ],
    ],

    // nombres de los campos para que diga apellido en lugar de last_name
    'attributes' => [
        'name'                  => 'nombre',
        'last_name'             => 'apellido',
        'username'              => 'nombre de usuario',
        'phone'                 => 'telefono',
        'email'                 => 'correo electronico',
        'password'              => 'contraseña',
        'password_confirmation' => 'confirmacion de contraseña',
        'current_password'      => 'contraseña actual',
        'description'           => 'descripcion',
        'status'                => 'estado',
        'estimated_hours'       => 'horas estimadas',
        'actual_hours'          => 'horas reales',
        'assignee_id'           => 'encargado',
        'user_id'               => 'usuario',
    ],

];
