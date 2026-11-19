<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            // Novos campos para a FET
            // 'nacionalidade' => ['required', 'string', 'max:100'],
            // Únicos na tabela users (ignorando o próprio utilizador); sem estas regras
            // um valor repetido rebentava com a constraint UNIQUE e dava erro 500.
            'bi'            => ['required', 'string', 'max:20', Rule::unique(User::class)->ignore($this->user()->id)],
            'student_id'    => ['required', 'string', 'max:20', Rule::unique(User::class)->ignore($this->user()->id)],
            'curso'         => ['required', 'string'],
            'regime'        => ['required', 'in:laboral,pos-laboral'],
            'contacto'      => [
                'required',
                'numeric',
                'regex:/^(82|83|84|85|86|87)\d{7}$/'
            ],
            'habilitacoes'  => ['required', 'string', 'max:255'],
        ];
    }
}
