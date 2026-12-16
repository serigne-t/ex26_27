<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;  // Permet que l'usuari passi l'autorització
    }

    public function rules(): array
    {
        return [
           'name' => 'required|string|max:255',
           'lastname' => 'required|string|max:255',
           'dni' => 'required|string|max:255|unique:users,dni,' . $this->user->id,//unique:users,dni,'.$this->user->id permet que el camp dni sigui únic a la taula users, excepte per l'usuari actual que s'està actualitzant.
           'phone' => 'nullable|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nom és obligatori.',
            'lastname.required' => 'El cognom és obligatori.',
            'dni.required' => 'El DNI és obligatori.',
            'dni.unique' => 'Aquest DNI ja està registrat.',
            'phone.required' => 'El telèfon és obligatori.',
        ];
    }
}
