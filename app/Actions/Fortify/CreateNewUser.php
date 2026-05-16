<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:150', 'min:3'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'location' => ['required', 'string'],
            'number' => ['required', 'string', 'regex:/^\+\d{2,3}\d{8,9}$/'],
        ], [
        'number.regex' => 'O número deve conter apenas números, começar com + e conter o DDI ex: +55...)',

        'number.required' => 'O telefone é obrigatório.',

        'number.d' => 'O telefone deve conter apenas números.',

        'name.min' => 'O nome precisa de pelo menos 3 caracteres.',

        'email.email' => 'Insira um endereço de e-mail válido.',

        'email.max'=> 'O email é muito longo',

        'senha.min'=> 'A senha deve conter pelo menos 6 caracteres',

        'location.required' => 'A localização não pode ficar em branco.',

        ])->validate();
        
        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'location' => $input['location'],
            'number' => $input['number'],
            'role' => 'user',
            'is_admin' => isset($input['is_admin']) ? 1 : 0,
        ]);
    }
}
