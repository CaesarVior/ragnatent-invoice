<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use ProtoneMedia\LaravelMixins\Request\ConvertsBase64ToFiles;

class UserRequest extends FormRequest
{
    use ConvertsBase64ToFiles; // Library untuk convert base64 menjadi File

    public $validator;
    public function authorize(): bool
    {
        return true;
    }
    /**
     * Setting custom attribute pesan error yang ditampilkan
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'password' => 'Kolom Password',
        ];
    }

    /**
     * Tampilkan pesan error ketika validasi gagal
     *
     * @return void
     */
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
            'name' => 'required|max:100|unique:users,name',
            'nis' => 'nullable|exists:users,nis',
            'photo' => 'nullable|file|image',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:8',  
                'regex:/[a-z]/',  
                'regex:/[A-Z]/', 
                'regex:/[0-9]/',  
            ],
            'user_roles_id' => 'required',
        ];
        
    }

    private function updateRules(): array
    {
        return [
            'name' => 'string|max:100',
            'photo' => 'nullable|file|image',
            'nis' => 'nullable',
            'email' => 'email',
            'password' => [
                'string',
                'min:8',  
                'regex:/[a-z]/',  
                'regex:/[A-Z]/', 
                'regex:/[0-9]/',  
            ],
        ];
    }

    /**
     * inisialisasi key "photo" dengan value base64 sebagai "FILE"
     */
    protected function base64FileKeys(): array
    {
        return [
            'photo' => 'foto-user.jpg',
        ];
    }

    public function messages()
    {
        return [
            'password.min' => 'Password must be at least 8 characters long.',
            'password.regex' => 'Password must contain uppercase letters, lowercase letters, numbers, and special characters.',
        ];
        
    }
    
}
