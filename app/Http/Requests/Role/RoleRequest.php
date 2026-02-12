<?php

namespace App\Http\Requests\Role;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;

class RoleRequest extends FormRequest
{
    public $validator;
    public function authorize(): bool
    {
        return true;
    }

    public function failedValidation(Validator $validator)
    {
        $this->validator = $validator;
    }

    public function rules(): array
    {
        if ($this->isMethod('post')) {
            return $this->createRules();
        }

        return $this->updateRules();
    }
    private function createRules(): array
    {
        return [
            'name' => 'required|max:100|unique:user_roles,name',
            'access' => 'required',
        ];
    }

    private function updateRules(): array
    {
        return [
            'name' => 'required|max:100',
            'access' => 'required',
        ];
    }
}
